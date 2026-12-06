
document.addEventListener("DOMContentLoaded", function () {

    // Prevent the cart code from running twice
    if (window.stockwiseCartInitialized) {
        return;
    }

    window.stockwiseCartInitialized = true;

    const CART_KEY = "stockwiseCart";
    const PRODUCTS_KEY = "stockwiseProducts";

    // Get saved products
    function getProducts() {
        return JSON.parse(localStorage.getItem(PRODUCTS_KEY)) || [];
    }

    // Get saved cart
    function getCart() {
        return JSON.parse(localStorage.getItem(CART_KEY)) || [];
    }

    // Save cart
    function saveCart(cart) {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        updateCartCount();
    }

    // Update cart count
    function updateCartCount() {

        const cart = getCart();

        const count = cart.reduce(function (total, item) {
            return total + Number(item.quantity);
        }, 0);

        const cartCount = document.getElementById("cart-count");

        if (cartCount) {
            cartCount.textContent = count;
        }
    }

    // Add product to cart
    function addProduct(product, quantity) {

        const cart = getCart();

        const existingProduct = cart.find(function (item) {
            return String(item.id) === String(product.id);
        });

        if (existingProduct) {
            existingProduct.quantity += quantity;
        } else {
            cart.push({
                id: product.id,
                name: product.name,
                price: Number(product.price),
                image: product.image || "",
                quantity: quantity
            });
        }

        saveCart(cart);

        alert(product.name + " added to your cart!");
    }

    // Add products from the product catalogue
    document.addEventListener("click", function (event) {

        const button = event.target.closest(".add-to-cart-btn");

        if (!button) {
            return;
        }

        const card = button.closest(".product-card");

        if (!card) {
            return;
        }

        const productId = card.dataset.id;

        const product = getProducts().find(function (item) {
            return String(item.id) === String(productId);
        });

        if (!product) {
            alert("Product could not be found.");
            return;
        }

        if (Number(product.stock) <= 0) {
            alert("This product is out of stock.");
            return;
        }

        const cart = getCart();

        const existingProduct = cart.find(function (item) {
            return String(item.id) === String(product.id);
        });

        const currentQuantity = existingProduct
            ? existingProduct.quantity
            : 0;

        if (currentQuantity + 1 > Number(product.stock)) {
            alert("Not enough stock available.");
            return;
        }

        addProduct(product, 1);

    });

    // Add products from the product details page
    const detailButton = document.getElementById("detail-add-to-cart");

    if (detailButton) {

        detailButton.addEventListener("click", function () {

            const productId = new URLSearchParams(
                window.location.search
            ).get("id");

            const quantityInput = document.getElementById("quantity");

            const product = getProducts().find(function (item) {
                return String(item.id) === String(productId);
            });

            if (!product) {
                alert("Product could not be found.");
                return;
            }

            const quantity = Number(quantityInput.value);
            const availableStock = Number(product.stock);

            if (
                !Number.isInteger(quantity) ||
                quantity < 1 ||
                quantity > availableStock
            ) {
                alert("Please enter a valid quantity.");
                return;
            }

            const cart = getCart();

            const existingProduct = cart.find(function (item) {
                return String(item.id) === String(product.id);
            });

            const currentQuantity = existingProduct
                ? existingProduct.quantity
                : 0;

            if (currentQuantity + quantity > availableStock) {
                alert("Not enough stock available.");
                return;
            }

            addProduct(product, quantity);

        });
    }

    // Display products on the shopping cart page
    const cartItems = document.getElementById("cart-items");

    if (cartItems) {

        const emptyCart = document.getElementById("empty-cart");
        const cartSummary = document.getElementById("cart-summary");

        function displayCart() {

            const cart = getCart();

            cartItems.innerHTML = "";

            if (cart.length === 0) {

                if (emptyCart) emptyCart.hidden = false;
                if (cartSummary) cartSummary.hidden = true;

                return;
            }

            if (emptyCart) emptyCart.hidden = true;
            if (cartSummary) cartSummary.hidden = false;

            cart.forEach(function (item) {

                const row = document.createElement("div");
                row.className = "cart-item";

                const image = document.createElement("img");
                image.src = item.image;
                image.alt = item.name;

                const name = document.createElement("h3");
                name.textContent = item.name;

                const price = document.createElement("p");
                price.textContent =
                    "Price: €" + Number(item.price).toFixed(2);

                const quantity = document.createElement("input");
                quantity.type = "number";
                quantity.min = "1";
                quantity.value = item.quantity;
                quantity.setAttribute(
                    "aria-label",
                    "Quantity for " + item.name
                );

                const subtotal = document.createElement("p");
                subtotal.textContent =
                    "Subtotal: €" +
                    (item.price * item.quantity).toFixed(2);

                const removeButton = document.createElement("button");
                removeButton.type = "button";
                removeButton.textContent = "Remove";

                // Update quantity
                quantity.addEventListener("change", function () {

                    const newQuantity = Number(quantity.value);

                    if (
                        !Number.isInteger(newQuantity) ||
                        newQuantity < 1
                    ) {
                        quantity.value = item.quantity;
                        return;
                    }

                    item.quantity = newQuantity;

                    saveCart(cart);
                    displayCart();

                });

                // Remove product
                removeButton.addEventListener("click", function () {

                    const updatedCart = getCart().filter(function (product) {
                        return String(product.id) !== String(item.id);
                    });

                    saveCart(updatedCart);
                    displayCart();

                });

                row.appendChild(image);
                row.appendChild(name);
                row.appendChild(price);
                row.appendChild(quantity);
                row.appendChild(subtotal);
                row.appendChild(removeButton);

                cartItems.appendChild(row);

            });

            // Calculate total items
            const totalItems = cart.reduce(function (total, item) {
                return total + item.quantity;
            }, 0);

            // Calculate total price
            const totalPrice = cart.reduce(function (total, item) {
                return total + item.price * item.quantity;
            }, 0);

            document.getElementById("total-items").textContent =
                totalItems;

            document.getElementById("total-price").textContent =
                "€" + totalPrice.toFixed(2);
        }

        // Clear cart
        const clearButton = document.getElementById("clear-cart");

        if (clearButton) {

            clearButton.addEventListener("click", function () {

                saveCart([]);
                displayCart();

            });
        }

        // Go to checkout
        const checkoutButton =
            document.getElementById("checkout-button");

        if (checkoutButton) {

            checkoutButton.addEventListener("click", function () {

                window.location.href = "checkout.html";

            });
        }

        displayCart();
    }

    // Update cart count when page loads
    updateCartCount();

});
