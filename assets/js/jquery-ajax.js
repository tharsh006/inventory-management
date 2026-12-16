$(document).ready(function () {
    let cachedProducts = [];

    if (!$("#toast-container").length) {
        $("body").append('<div id="toast-container"></div>');
    }

    function escapeHtml(str) {
        return String(str ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function showToast(message, type = "info", undoCallback = null) {
        const $toast = $(`<div class="toast ${type}"><span>${escapeHtml(message)}</span></div>`);
        if (undoCallback) {
            const $undoBtn = $('<button class="toast-undo-btn">Undo</button>');
            $undoBtn.on("click", function () {
                undoCallback();
                $toast.remove();
            });
            $toast.append($undoBtn);
        }
        $("#toast-container").append($toast);
        setTimeout(() => $toast.fadeOut(300, () => $toast.remove()), 5000);
    }

    function loadSuppliersDropdown() {
        $.getJSON("api/suppliers.php", function (res) {
            const $sel = $("#edit-supplier").html('<option value="">No Supplier</option>');
            (res.suppliers || []).forEach(s => {
                $sel.append(`<option value="${s.id}">${escapeHtml(s.name)}</option>`);
            });
        });
    }

    function loadDashboardData() {
        const query = sanitizeSearchText($("#live-search").val() || "");
        const category = $("#category-filter").val() || "";

        $.ajax({
            url: "api/products.php",
            method: "GET",
            dataType: "json",
            data: { q: query, category: category },
            success: function (response) {
                cachedProducts = response.products || [];
                $("#stat-total-items").text(response.stats.total_items);
                $("#stat-low-stock").text(response.stats.low_stock);
                $("#stat-total-value").text("₹" + response.stats.total_value);

                const $tbody = $("#inventory-tbody").empty();
                if (cachedProducts.length === 0) {
                    $tbody.append('<tr><td colspan="6" style="text-align:center;">No products found.</td></tr>');
                    return;
                }

                $.each(cachedProducts, function (_, item) {
                    const isLow = parseInt(item.quantity, 10) <= parseInt(item.reorder_level, 10);
                    const badgeClass = isLow ? "badge-low" : "badge-ok";
                    const badgeLabel = isLow ? `${item.quantity} left (Reorder)` : `${item.quantity} in stock`;
                    const displayCode = item.sku ? escapeHtml(item.sku) : "—";
                    const supText = item.supplier_name ? `<br><small style="color:#64748b;">${escapeHtml(item.supplier_name)}</small>` : "";

                    $tbody.append(`
                        <tr>
                            <td><strong>${displayCode}</strong></td>
                            <td>${escapeHtml(item.name)}</td>
                            <td>${escapeHtml(item.category)}${supText}</td>
                            <td>₹${parseFloat(item.price).toFixed(2)}</td>
                            <td><span class="badge ${badgeClass}">${badgeLabel}</span></td>
                            <td style="display:flex; gap:0.35rem; align-items:center;">
                                <button class="qty-btn" data-id="${item.id}" data-action="dec" aria-label="Decrease stock">-</button>
                                <button class="qty-btn" data-id="${item.id}" data-action="inc" aria-label="Increase stock">+</button>
                                <button class="edit-btn" data-id="${item.id}" style="padding:0.3rem 0.55rem; border:1px solid #bae6fd; background:#e0f2fe; color:#0369a1; border-radius:6px; cursor:pointer; font-size:0.8rem; font-weight:600;">Edit</button>
                                <button class="del-btn" data-id="${item.id}" style="padding:0.3rem 0.55rem; border:1px solid #fecaca; background:#fee2e2; color:#991b1b; border-radius:6px; cursor:pointer; font-size:0.8rem; font-weight:600;">Delete</button>
                            </td>
                        </tr>
                    `);
                });
            },
            error: function (xhr) {
                if (xhr.status === 401) window.location.href = "index.html";
            }
        });
    }

    if ($("#inventory-tbody").length) {
        loadSuppliersDropdown();
        loadDashboardData();
    }

    $("#live-search").on("keyup", loadDashboardData);
    $("#category-filter").on("change", loadDashboardData);

    $("#inventory-tbody").on("click", ".qty-btn", function () {
        const id = $(this).data("id");
        const action = $(this).data("action");
        const reverseAction = action === "inc" ? "dec" : "inc";

        $.post("api/update_qty.php", { id: id, action: action }, function (res) {
            if (res.status === "success") {
                loadDashboardData();
                showToast(`Stock ${action === "inc" ? "increased" : "decreased"} by 1`, "success", function () {
                    $.post("api/update_qty.php", { id: id, action: reverseAction }, function (undoRes) {
                        if (undoRes.status === "success") {
                            loadDashboardData();
                            showToast("Stock change undone", "info");
                        }
                    }, "json");
                });
            }
        }, "json");
    });

    $("#inventory-tbody").on("click", ".edit-btn", function () {
        const item = cachedProducts.find(p => p.id == $(this).data("id"));
        if (!item) return;
        $("#edit-id").val(item.id);
        $("#edit-code").val(item.sku || "");
        $("#edit-name").val(item.name);
        $("#edit-category").val(item.category);
        $("#edit-supplier").val(item.supplier_id || "");
        $("#edit-qty").val(item.quantity);
        $("#edit-reorder").val(item.reorder_level);
        $("#edit-price").val(item.price);
        $("#edit-modal").css("display", "flex");
    });

    $("#close-edit-modal").on("click", () => $("#edit-modal").hide());

    $("#edit-product-form").on("submit", function (e) {
        e.preventDefault();
        $.post("api/edit_product.php", {
            id: $("#edit-id").val(),
            sku: $("#edit-code").val(),
            name: $("#edit-name").val(),
            category: $("#edit-category").val(),
            supplier_id: $("#edit-supplier").val(),
            quantity: $("#edit-qty").val(),
            reorder_level: $("#edit-reorder").val(),
            price: $("#edit-price").val()
        }, function (res) {
            if (res.status === "success") {
                $("#edit-modal").hide();
                loadDashboardData();
                showToast("Product updated successfully", "success");
            } else {
                showToast(res.message || "Update failed", "error");
            }
        }, "json");
    });

    $("#inventory-tbody").on("click", ".del-btn", function () {
        const id = $(this).data("id");
        if (confirm("Are you sure you want to delete this item?")) {
            $.post("api/delete_product.php", { id: id }, function (res) {
                if (res.status === "success") {
                    loadDashboardData();
                    showToast("Product deleted", "success");
                }
            }, "json").fail(function (xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : "Delete failed";
                showToast(msg, "error");
            });
        }
    });

    $("#btn-generate-hash").on("click", function () {
        $.getJSON("api/audit_hash.php", function (data) {
            $("#audit-time").text(data.timestamp);
            $("#audit-count").text(data.record_count + " products");
            $("#audit-hash").text(data.sha256_hash);
            $("#audit-result").fadeIn();
            showToast("Audit ledger hash generated", "success");
        });
    });
});
