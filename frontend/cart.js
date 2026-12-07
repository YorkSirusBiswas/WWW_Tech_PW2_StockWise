
document.addEventListener("DOMContentLoaded", function () {

    if (window.stockwiseCartInitialized) return;
    window.stockwiseCartInitialized = true;

    const CART_KEY = "stockwiseCart";
    const PRODUCTS_KEY = "stockwiseProducts";

    function getProducts() {
        try {
            return JSON.parse(localStorage.getItem(PRODUCTS_KEY)) || [];
        } catch {
            return [];
        }
    }

    function getCart() {
        try {
            return JSON.parse(localStorage.getItem(CART_KEY)) || [];
        } catch {
            return [];
        }
    }

    function saveCart(cart) {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        updateCartCount();
    }

    function getProduct(productId) {
        return getProducts().find(function (product) {
            return String(product.id) === String(productId);
        });
    }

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

    function addProduct(product, quantity) {
        const cart = getCart();

        const existingProduct = cart.find(function (item) {
            return String(item.id) === String(product.id);
        });

        const currentQuantity = existingProduct
            ? Number(existingProduct.quantity)
            : 0;

        if (currentQuantity + quantity > Number(product.stock)) {
            alert("Not enough stock available.");
            return;
        }

        if (existingProduct) {
            existingProduct.quantity = currentQuantity + quantity;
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

    // Add products from catalogue
    document.addEventListener("click", function (event) {

        const button = event.target.closest(".add-to-cart-btn");

        if (!button) return;

        const card = button.closest(".product-card");
        if (!card) return;

        const product = getProduct(card.dataset.id);

        if (!product) {
            alert("Product could not be found.");
            return;
        }

        if (Number(product.stock) <= 0) {
            alert("This product is out of stock.");
            return;
        }

        addProduct(product, 1);
    });

    // Add product from details page
    const detailButton = document.getElementById("detail-add-to-cart");

    if (detailButton) {

        detailButton.addEventListener("click", function () {

            const productId = new URLSearchParams(
                window.location.search
            ).get("id");

            const quantityInput = document.getElementById("quantity");
            const product = getProduct(productId);

            if (!product) {
                alert("Product could not be found.");
                return;
            }

            const quantity = Number(quantityInput.value);

            if (
                !Number.isInteger(quantity) ||
                quantity < 1 ||
                quantity > Number(product.stock)
            ) {
                alert("Please enter a valid quantity.");
                return;
            }

            addProduct(product, quantity);
        });
    }

    // Display shopping cart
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
                image.src = item.image || "images/headphones.png";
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
                    (Number(item.price) * Number(item.quantity)).toFixed(2);

                const removeButton = document.createElement("button");
                removeButton.type = "button";
                removeButton.textContent = "Remove";

                // Update quantity and check available stock
                quantity.addEventListener("change", function () {

                    const newQuantity = Number(quantity.value);
                    const product = getProduct(item.id);

                    if (
                        !Number.isInteger(newQuantity) ||
                        newQuantity < 1
                    ) {
                        alert("Please enter a valid quantity.");
                        displayCart();
                        return;
                    }

                    if (
                        product &&
                        newQuantity > Number(product.stock)
                    ) {
                        alert("Only " + product.stock + " items are available.");
                        displayCart();
                        return;
                    }

                    const updatedCart = getCart();

                    const cartProduct = updatedCart.find(function (p) {
                        return String(p.id) === String(item.id);
                    });

                    if (cartProduct) {
                        cartProduct.quantity = newQuantity;
                    }

                    saveCart(updatedCart);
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

            const totalItems = cart.reduce(function (total, item) {
                return total + Number(item.quantity);
            }, 0);

            const totalPrice = cart.reduce(function (total, item) {
                return total +
                    Number(item.price) * Number(item.quantity);
            }, 0);

            const totalItemsElement =
                document.getElementById("total-items");

            const totalPriceElement =
                document.getElementById("total-price");

            if (totalItemsElement) {
                totalItemsElement.textContent = totalItems;
            }

            if (totalPriceElement) {
                totalPriceElement.textContent =
                    "€" + totalPrice.toFixed(2);
            }
        }

        // Clear cart
        const clearButton = document.getElementById("clear-cart");

        if (clearButton) {
            clearButton.addEventListener("click", function () {
                saveCart([]);
                displayCart();
            });
        }

        // Go to PHP checkout page
        const checkoutButton =
            document.getElementById("checkout-button");

        if (checkoutButton) {
            checkoutButton.addEventListener("click", function () {
                window.location.href = "checkout.php";
            });
        }

        displayCart();
    }

    updateCartCount();
});
