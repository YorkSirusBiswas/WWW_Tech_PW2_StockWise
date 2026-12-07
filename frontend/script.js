
document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("product-search");
    const categoryFilter = document.getElementById("category-filter");
    const productGrid = document.getElementById("product-grid");

    // Stop if product grid does not exist
    if (!productGrid) {
        return;
    }

    // Get products loaded from the database by products.php
    let products = [];

    try {
        products = JSON.parse(
            localStorage.getItem("stockwiseProducts")
        ) || [];
    } catch (error) {
        products = [];
    }

    // Display products
    function displayProducts() {

        productGrid.innerHTML = "";

        if (products.length === 0) {
            const emptyMessage = document.createElement("p");
            emptyMessage.className = "no-products-message";
            emptyMessage.textContent = "No products are currently available.";
            productGrid.appendChild(emptyMessage);
            return;
        }

        products.forEach(function (product) {

            const card = document.createElement("article");
            card.className = "product-card";

            card.dataset.id = product.id;
            card.dataset.name = product.name || "";
            card.dataset.category = (product.category || "").toLowerCase();
            card.dataset.description = product.description || "";

            // Product image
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

            // Product information
            const info = document.createElement("div");
            info.className = "product-info";

            const category = document.createElement("span");
            category.className = "product-category";
            category.textContent = product.category || "Uncategorized";

            const name = document.createElement("h2");
            name.textContent = product.name || "Unnamed Product";

            const description = document.createElement("p");
            description.className = "product-description";
            description.textContent = product.description || "";

            const price = document.createElement("p");
            price.className = "product-price";
            price.textContent =
                "€" + Number(product.price).toFixed(2);

            // Stock information
            const stock = document.createElement("p");
            stock.className = "stock-status";

            const availableStock = Number(product.stock);

            stock.textContent = availableStock > 0
                ? "In Stock: " + availableStock + " available"
                : "Out of Stock";

            // Add to Cart button
            const addButton = document.createElement("button");
            addButton.type = "button";
            addButton.className = "add-to-cart-btn";

            if (availableStock > 0) {
                addButton.textContent = "Add to Cart";
            } else {
                addButton.textContent = "Out of Stock";
                addButton.disabled = true;
            }

            // Product details link
            const detailsLink = document.createElement("a");
            detailsLink.href =
                "product-details.php?id=" +
                encodeURIComponent(product.id);

            detailsLink.className = "product-link";
            detailsLink.textContent = "View Product →";

            // Build product card
            info.appendChild(category);
            info.appendChild(name);
            info.appendChild(description);
            info.appendChild(price);
            info.appendChild(stock);
            info.appendChild(addButton);
            info.appendChild(detailsLink);

            card.appendChild(imageContainer);
            card.appendChild(info);

            productGrid.appendChild(card);
        });
    }

    // Display database products
    displayProducts();

    // No products found message for filtering
    const noProductsMessage = document.createElement("p");
    noProductsMessage.className = "no-products-message";
    noProductsMessage.textContent =
        "No products found. Try another search or category.";

    noProductsMessage.style.display = "none";
    productGrid.appendChild(noProductsMessage);

    // Search and category filtering
    function filterProducts() {

        const searchText = searchInput
            ? searchInput.value.trim().toLowerCase()
            : "";

        const selectedCategory = categoryFilter
            ? categoryFilter.value.trim().toLowerCase()
            : "all";

        let visibleProducts = 0;

        const productCards =
            productGrid.querySelectorAll(".product-card");

        productCards.forEach(function (card) {

            const productName =
                (card.dataset.name || "").toLowerCase();

            const productCategory =
                (card.dataset.category || "").toLowerCase();

            const productDescription =
                (card.dataset.description || "").toLowerCase();

            const matchesSearch =
                productName.includes(searchText) ||
                productDescription.includes(searchText) ||
                productCategory.includes(searchText);

            const matchesCategory =
                selectedCategory === "all" ||
                productCategory === selectedCategory;

            if (matchesSearch && matchesCategory) {
                card.style.display = "";
                visibleProducts++;
            } else {
                card.style.display = "none";
            }
        });

        noProductsMessage.style.display =
            visibleProducts === 0 ? "block" : "none";
    }

    // Search event
    if (searchInput) {
        searchInput.addEventListener("input", filterProducts);
    }

    // Category filter event
    if (categoryFilter) {
        categoryFilter.addEventListener("change", filterProducts);
    }

    // Initial filtering
    filterProducts();

});
