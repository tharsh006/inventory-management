$(document).ready(function () {
    function loadDashboardData() {
        const query = sanitizeSearchText($("#live-search").val() || "");
        const category = $("#category-filter").val() || "";

        $.ajax({
            url: "api/products.php",
            method: "GET",
            dataType: "json",
            data: { q: query, category: category },
            success: function (response) {
                $("#stat-total-items").text(response.stats.total_items);
                $("#stat-low-stock").text(response.stats.low_stock);
                $("#stat-total-value").text("₹" + response.stats.total_value);

                const $tbody = $("#inventory-tbody");
                $tbody.empty();

                if (response.products.length === 0) {
                    $tbody.append('<tr><td colspan="6" style="text-align:center;">No products found.</td></tr>');
                    return;
                }

                $.each(response.products, function (_, item) {
                    const isLow = parseInt(item.quantity, 10) <= parseInt(item.reorder_level, 10);
                    const badgeClass = isLow ? "badge-low" : "badge-ok";
                    const badgeLabel = isLow ? `${item.quantity} left (Reorder)` : `${item.quantity} in stock`;

                    $tbody.append(`
                        <tr>
                            <td><strong>${item.sku}</strong></td>
                            <td>${item.name}</td>
                            <td>${item.category}</td>
                            <td>₹${parseFloat(item.price).toFixed(2)}</td>
                            <td><span class="badge ${badgeClass}">${badgeLabel}</span></td>
                            <td>
                                <button class="qty-btn" data-id="${item.id}" data-action="dec">-</button>
                                <button class="qty-btn" data-id="${item.id}" data-action="inc">+</button>
                            </td>
                        </tr>
                    `);
                });
            }
        });
    }

    if ($("#inventory-tbody").length) {
        loadDashboardData();
    }

    $("#live-search").on("keyup", loadDashboardData);
    $("#category-filter").on("change", loadDashboardData);

    $("#inventory-tbody").on("click", ".qty-btn", function () {
        const id = $(this).data("id");
        const action = $(this).data("action");

        $.post("api/update_qty.php", { id: id, action: action }, function (res) {
            if (res.status === "success") {
                loadDashboardData();
            }
        }, "json");
    });

    $("#btn-generate-hash").on("click", function () {
        $.getJSON("api/audit_hash.php", function (data) {
            $("#audit-time").text(data.timestamp);
            $("#audit-count").text(data.record_count + " products");
            $("#audit-hash").text(data.sha256_hash);
            $("#audit-result").fadeIn();
        });
    });
});
