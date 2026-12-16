document.addEventListener("DOMContentLoaded", function () {
    const productForm = document.getElementById("product-form");

    if (productForm) {
        productForm.addEventListener("submit", function (event) {
            const codeInput = document.getElementById("sku").value.trim().toUpperCase();
            const nameInput = document.getElementById("name").value.trim();
            const qtyVal = document.getElementById("quantity").value.trim();
            const priceVal = document.getElementById("price").value.trim();
            const errorBox = document.getElementById("js-error-msg");

            if (codeInput === "" && nameInput === "") {
                event.preventDefault();
                errorBox.textContent = "Please enter either a Code or a Product Name.";
                errorBox.style.display = "block";
                return;
            }

            const codeRegex = /^[A-Z0-9-]{2,20}$/;
            if (codeInput !== "" && !codeRegex.test(codeInput)) {
                event.preventDefault();
                errorBox.textContent = "Invalid Code format. Use 2–20 letters, numbers, or hyphens (e.g., ELEC-109).";
                errorBox.style.display = "block";
                return;
            }

            const qtyInput = Number(qtyVal);
            const priceInput = parseFloat(priceVal);
            if (qtyVal === "" || priceVal === "" || isNaN(qtyInput) || qtyInput < 0 || isNaN(priceInput) || priceInput <= 0) {
                event.preventDefault();
                errorBox.textContent = "Stock Level (0 or higher) and Price (greater than 0) are compulsory.";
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
