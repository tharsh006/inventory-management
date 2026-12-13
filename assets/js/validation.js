document.addEventListener("DOMContentLoaded", function () {
    const productForm = document.getElementById("product-form");

    if (productForm) {
        productForm.addEventListener("submit", function (event) {
            const skuInput = document.getElementById("sku").value.trim().toUpperCase();
            const qtyInput = Number(document.getElementById("quantity").value);
            const priceInput = parseFloat(document.getElementById("price").value);
            const errorBox = document.getElementById("js-error-msg");

            const skuRegex = /^[A-Z0-9-]{3,20}$/;

            if (!skuRegex.test(skuInput)) {
                event.preventDefault();
                errorBox.textContent = "Invalid SKU format. Use uppercase letters, numbers, and hyphens (e.g., ELEC-109).";
                errorBox.style.display = "block";
                return;
            }

            if (isNaN(qtyInput) || qtyInput < 0 || isNaN(priceInput) || priceInput <= 0) {
                event.preventDefault();
                errorBox.textContent = "Quantity must be 0 or higher, and Price must be greater than 0.";
                errorBox.style.display = "block";
                return;
            }

            errorBox.style.display = "none";
        });
    }
});

function sanitizeSearchText(input) {
    return input.replace(/[^a-zA-Z0-9\s-]/g, "");
}
