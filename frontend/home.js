
document.addEventListener("DOMContentLoaded", function () {

    // Get products saved by Admin Dashboard
    const products = JSON.parse(
        localStorage.getItem("stockwiseProducts")
    ) || [];

    const productGrid = document.getElementById("home-product-grid");

    if (!productGrid) {
        return;
    }

    // Clear existing products
    productGrid.innerHTML = "";

    // Select only the first 3 products
    const featuredProducts = products.slice(0, 3);

    // Show message if no products are available
    if (featuredProducts.length === 0) {

        productGrid.textContent = "No featured products available.";

        return;
    }

    // Display featured products
    featuredProducts.forEach(function (product) {

        const card = document.createElement("article");
        card.className = "product-card";

        // Product image
        const imageContainer = document.createElement("div");
        imageContainer.className = "product-image";

        const image = document.createElement("img");
        image.src = product.image || "images/headphones.png";
        image.alt = product.name;

        image.onerror = function () {
            this.onerror = null;
            this.src = "images/headphones.png";
        };

        imageContainer.appendChild(image);

        // Product information
        const info = document.createElement("div");
        info.className = "product-info";

        const category = document.createElement("p");
        category.className = "product-category";
        category.textContent = product.category;

        const name = document.createElement("h3");
        name.textContent = product.name;

        const price = document.createElement("p");
        price.className = "product-price";
        price.textContent =
            "€" + Number(product.price).toFixed(2);

        // View product link
        const link = document.createElement("a");
        link.href = "product-details.html?id=" +
            encodeURIComponent(product.id);
        link.className = "product-link";
        link.textContent = "View Product →";

        // Add information to card
        info.appendChild(category);
        info.appendChild(name);
        info.appendChild(price);
        info.appendChild(link);

        card.appendChild(imageContainer);
        card.appendChild(info);

        productGrid.appendChild(card);

    });

});
