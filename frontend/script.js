
document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("product-search");
    const categoryFilter = document.getElementById("category-filter");
    const productGrid = document.getElementById("product-grid");

    // Stop if the product grid does not exist on this page
    if (!productGrid) {
        return;
    }

    // Get products saved by the Admin Dashboard
    let products = JSON.parse(localStorage.getItem("stockwiseProducts")) || [];

    // Default products if no products exist yet
    if (products.length === 0) {

        products = [
            {
                id: 1,
                name: "Wireless Headphones",
                category: "Electronics",
                price: 49.99,
                stock: 15,
                description: "Enjoy clear sound and wireless convenience.",
                image: "images/headphones.png"
            },
            {
                id: 2,
                name: "Smart Watch",
                category: "Accessories",
                price: 79.99,
                stock: 8,
                description: "Stay connected and track your daily activity.",
                image: "images/watch.png"
            },
            {
                id: 3,
                name: "Desk Organizer",
                category: "Office",
                price: 19.99,
                stock: 20,
                description: "Keep your desk neat and organized.",
                image: "images/organizer.png"
            }
        ];

        localStorage.setItem("stockwiseProducts", JSON.stringify(products));
    }

    // Display products from localStorage
    function displayProducts() {

        productGrid.innerHTML = "";

        products.forEach(function (product) {

            const card = document.createElement("article");
            card.className = "product-card";

            card.dataset.id = product.id;
            card.dataset.name = product.name;
            card.dataset.price = product.price;
            card.dataset.category = product.category.toLowerCase();
            card.dataset.description = product.description || "";

            const imageContainer = document.createElement("div");
            imageContainer.className = "product-image";

            const image = document.createElement("img");
            image.src = product.image || "images/headphones.png";
            image.alt = product.name;

            imageContainer.appendChild(image);

            const info = document.createElement("div");
            info.className = "product-info";

            const category = document.createElement("span");
            category.className = "product-category";
            category.textContent = product.category;

            const name = document.createElement("h2");
            name.textContent = product.name;

            const description = document.createElement("p");
            description.className = "product-description";
            description.textContent = product.description || "";

            const price = document.createElement("p");
            price.className = "product-price";
            price.textContent = "€" + Number(product.price).toFixed(2);

            const addButton = document.createElement("button");
            addButton.type = "button";
            addButton.className = "add-to-cart-btn";
            addButton.textContent = "Add to Cart";

            const detailsLink = document.createElement("a");
            detailsLink.href = "product-details.html?id=" + product.id;
            detailsLink.className = "product-link";
            detailsLink.textContent = "View Product →";

            info.appendChild(category);
            info.appendChild(name);
            info.appendChild(description);
            info.appendChild(price);
            info.appendChild(addButton);
            info.appendChild(detailsLink);

            card.appendChild(imageContainer);
            card.appendChild(info);

            productGrid.appendChild(card);
        });
    }

    // Load products
    displayProducts();

    // Get the generated product cards
    const productCards = productGrid.querySelectorAll(".product-card");

    // No products message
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

        productCards.forEach(function (card) {

            const productName = (card.dataset.name || "").toLowerCase();

            const productCategory =
                (card.dataset.category || "").toLowerCase();

            const productDescription =
                (card.dataset.description || "").toLowerCase();

            const matchesSearch =
                productName.includes(searchText) ||
                productDescription.includes(searchText);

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

    // Initial display
    filterProducts();

});
