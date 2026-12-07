
document.addEventListener("DOMContentLoaded", async function () {

    const params = new URLSearchParams(window.location.search);
    const productId = params.get("id");

    const image = document.getElementById("detail-image");
    const category = document.getElementById("detail-category");
    const name = document.getElementById("detail-name");
    const description = document.getElementById("detail-description");
    const price = document.getElementById("detail-price");
    const stock = document.getElementById("detail-stock");
    const quantity = document.getElementById("quantity");
    const addToCartButton = document.getElementById("detail-add-to-cart");

    function showError(message) {
        name.textContent = "Product not found";
        description.textContent = message;
        image.style.display = "none";
        price.textContent = "";
        stock.textContent = "";
        quantity.disabled = true;
        addToCartButton.disabled = true;
    }

    if (!productId || !/^[1-9]\d*$/.test(productId)) {
        showError("Invalid product ID.");
        return;
    }

    try {
        const response = await fetch(
            "product-details-data.php?id=" + encodeURIComponent(productId)
        );

        if (!response.ok) {
            throw new Error("Product could not be found.");
        }

        const product = await response.json();

        if (!product || !product.name) {
            throw new Error("Invalid product data.");
        }

        // Save database product in localStorage for cart.js
        const productsKey = "stockwiseProducts";

        let products = [];

        try {
            products = JSON.parse(localStorage.getItem(productsKey)) || [];
        } catch {
            products = [];
        }

        const cartProduct = {
            id: product.id ?? productId,
            name: product.name,
            category: product.category || "",
            price: Number(product.price),
            stock: Number(product.stock),
            description: product.description || "",
            image: product.image || "images/headphones.png"
        };

        const existingIndex = products.findIndex(function (item) {
            return String(item.id) === String(cartProduct.id);
        });

        if (existingIndex >= 0) {
            products[existingIndex] = cartProduct;
        } else {
            products.push(cartProduct);
        }

        localStorage.setItem(productsKey, JSON.stringify(products));

        // Display product information
        image.src = cartProduct.image;
        image.alt = cartProduct.name;

        image.onerror = function () {
            this.onerror = null;
            this.src = "images/headphones.png";
        };

        category.textContent = cartProduct.category;
        name.textContent = cartProduct.name;
        description.textContent = cartProduct.description;
        price.textContent = "€" + cartProduct.price.toFixed(2);

        stock.textContent = cartProduct.stock > 0
            ? "In Stock: " + cartProduct.stock + " available"
            : "Out of Stock";

        // Set quantity limits
        quantity.min = 1;
        quantity.max = cartProduct.stock;
        quantity.value = 1;

        if (cartProduct.stock <= 0) {
            quantity.disabled = true;
            addToCartButton.disabled = true;
            addToCartButton.textContent = "Out of Stock";
        } else {
            quantity.disabled = false;
            addToCartButton.disabled = false;
            addToCartButton.textContent = "Add to Cart";
        }

    } catch (error) {
        showError("This product could not be loaded.");
        console.error("Product details error:", error);
    }

});
