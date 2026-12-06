
document.addEventListener("DOMContentLoaded", function () {

    // Get products from Admin Dashboard
    const products = JSON.parse(
        localStorage.getItem("stockwiseProducts")
    ) || [];

    // Get product ID from URL
    const params = new URLSearchParams(window.location.search);
    const productId = params.get("id") || "1";

    // Find the selected product
    const product = products.find(function (item) {
        return String(item.id) === String(productId);
    });

    // Get HTML elements
    const image = document.getElementById("detail-image");
    const category = document.getElementById("detail-category");
    const name = document.getElementById("detail-name");
    const description = document.getElementById("detail-description");
    const price = document.getElementById("detail-price");
    const stock = document.getElementById("detail-stock");
    const quantity = document.getElementById("quantity");
    const addToCartButton = document.getElementById("detail-add-to-cart");

    // Check if product exists
    if (!product) {

        name.textContent = "Product not found";
        description.textContent = "This product could not be found.";

        image.style.display = "none";
        price.textContent = "";
        stock.textContent = "";

        quantity.disabled = true;
        addToCartButton.disabled = true;

        return;
    }

    // Display product information
    image.src = product.image || "images/headphones.png";
    image.alt = product.name;

    category.textContent = product.category;
    name.textContent = product.name;
    description.textContent = product.description || "";
    price.textContent = "€" + Number(product.price).toFixed(2);

    // Display stock information
    stock.textContent = product.stock > 0
        ? "In Stock: " + product.stock + " available"
        : "Out of Stock";

    // Set quantity limits
    quantity.min = 1;
    quantity.max = product.stock;

    // Disable button if product is out of stock
    if (product.stock <= 0) {

        quantity.disabled = true;
        addToCartButton.disabled = true;
        addToCartButton.textContent = "Out of Stock";

    }

});
