
document.addEventListener("DOMContentLoaded", async function () {

    const productGrid = document.getElementById("home-product-grid");

    if (!productGrid) {
        return;
    }

    productGrid.textContent = "Loading featured products...";

    try {

        // Fetch products from the database through the PHP API.
        const response = await fetch("home-products.php");

        if (!response.ok) {
            throw new Error("Unable to load products.");
        }

        const products = await response.json();

        productGrid.innerHTML = "";

        // Display a maximum of three featured products.
        const featuredProducts = products.slice(0, 3);

        if (featuredProducts.length === 0) {
            productGrid.textContent = "No featured products available.";
            return;
        }

        featuredProducts.forEach(function (product) {

            const card = document.createElement("article");
            card.className = "product-card";

            // Product image.
            const imageContainer = document.createElement("div");
            imageContainer.className = "product-image";

            const image = document.createElement("img");
            image.src = product.image || "images/headphones.png";
            image.alt = product.name || "Product image";

            image.onerror = function () {
                this.onerror = null;
                this.src = "images/headphones.png";
            };

            imageContainer.appendChild(image);

            // Product information.
            const info = document.createElement("div");
            info.className = "product-info";

            const category = document.createElement("p");
            category.className = "product-category";
            category.textContent = product.category || "General";

            const name = document.createElement("h3");
            name.textContent = product.name || "Unnamed Product";

            const price = document.createElement("p");
            price.className = "product-price";
            price.textContent =
                "€" + Number(product.price).toFixed(2);

            // Link to product details.
            const link = document.createElement("a");
            link.href = "product-details.php?id=" +
                encodeURIComponent(product.id);

            link.className = "product-link";
            link.textContent = "View Product";

            info.appendChild(category);
            info.appendChild(name);
            info.appendChild(price);
            info.appendChild(link);

            card.appendChild(imageContainer);
            card.appendChild(info);

            productGrid.appendChild(card);

        });

    } catch (error) {

        productGrid.textContent =
            "Unable to load featured products. Please try again later.";

        console.error("Featured products error:", error);

    }

});
