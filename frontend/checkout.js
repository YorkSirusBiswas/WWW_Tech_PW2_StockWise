
document.addEventListener("DOMContentLoaded", function () {

    const cart = JSON.parse(localStorage.getItem("stockwiseCart")) || [];

    const checkoutItems = document.getElementById("checkout-items");
    const totalPriceElement = document.getElementById("checkout-total-price");
    const itemCountElement = document.getElementById("checkout-item-count");
    const cartCount = document.getElementById("cart-count");
    const checkoutForm = document.getElementById("checkout-form");

    // Get products from Admin Dashboard
    function getProducts() {
        return JSON.parse(localStorage.getItem("stockwiseProducts")) || [];
    }

    // Display order summary
    function displayOrder() {

        if (cart.length === 0) {
            checkoutItems.textContent = "Your cart is empty.";
            checkoutForm.querySelector("button").disabled = true;
            return;
        }

        let total = 0;
        let itemCount = 0;

        cart.forEach(function (item) {

            const subtotal = item.price * item.quantity;

            total += subtotal;
            itemCount += item.quantity;

            const product = document.createElement("div");
            product.className = "checkout-product";

            const details = document.createElement("div");

            const name = document.createElement("h4");
            name.textContent = item.name;

            const quantity = document.createElement("p");
            quantity.textContent = "Quantity: " + item.quantity;

            const price = document.createElement("strong");
            price.textContent = "€" + subtotal.toFixed(2);

            details.appendChild(name);
            details.appendChild(quantity);

            product.appendChild(details);
            product.appendChild(price);

            checkoutItems.appendChild(product);

        });

        totalPriceElement.textContent = "€" + total.toFixed(2);
        itemCountElement.textContent = itemCount;

        if (cartCount) {
            cartCount.textContent = itemCount;
        }
    }

    // Place order
    checkoutForm.addEventListener("submit", function (event) {

        event.preventDefault();

        if (cart.length === 0) {
            alert("Your shopping cart is empty.");
            return;
        }

        // Get current inventory
        const products = getProducts();

        // Check product availability
        for (const item of cart) {

            const product = products.find(function (p) {
                return String(p.id) === String(item.id);
            });

            if (!product) {
                alert(item.name + " is no longer available.");
                return;
            }

            if (Number(product.stock) < Number(item.quantity)) {
                alert(
                    "Not enough stock for " + item.name +
                    ". Available stock: " + product.stock
                );
                return;
            }
        }

        // Reduce inventory stock
        cart.forEach(function (item) {

            const product = products.find(function (p) {
                return String(p.id) === String(item.id);
            });

            product.stock = Number(product.stock) - Number(item.quantity);

        });

        // Save updated inventory
        localStorage.setItem("stockwiseProducts", JSON.stringify(products));

        // Create order
        const order = {
            orderId: "SW-" + Date.now(),
            customerName: document.getElementById("customer-name").value.trim(),
            email: document.getElementById("customer-email").value.trim(),
            phone: document.getElementById("customer-phone").value.trim(),
            address: document.getElementById("customer-address").value.trim(),
            paymentMethod: document.getElementById("payment-method").value,
            products: cart,
            total: cart.reduce(function (sum, item) {
                return sum + item.price * item.quantity;
            }, 0),
            orderDate: new Date().toLocaleString()
        };

        // Save order history
        const orders = JSON.parse(
            localStorage.getItem("stockwiseOrders")
        ) || [];

        orders.push(order);

        localStorage.setItem("stockwiseOrders", JSON.stringify(orders));

        // Clear shopping cart
        localStorage.removeItem("stockwiseCart");

        alert("Your order has been placed successfully!");

        // Redirect to confirmation page
        window.location.href =
            "order-confirmation.html?id=" + order.orderId;

    });

    // Initial display
    displayOrder();

});
