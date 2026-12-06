
document.addEventListener("DOMContentLoaded", function () {

    const orders = JSON.parse(
        localStorage.getItem("stockwiseOrders")
    ) || [];

    const params = new URLSearchParams(window.location.search);
    const orderId = params.get("id");

    // Find the correct order
    const order = orders.find(function (item) {
        return item.orderId === orderId;
    });

    // Display error if order cannot be found
    if (!order) {
        document.querySelector(".confirmation-card").innerHTML =
            "<h1>Order Not Found</h1>" +
            "<p>We could not find this order. Please check your order history.</p>" +
            '<a href="products.html" class="continue-shopping">Continue Shopping</a>';
        return;
    }

    // Display order number
    document.getElementById("order-id").textContent = order.orderId;

    // Display customer information
    document.getElementById("customer-name").textContent =
        order.customerName;

    document.getElementById("customer-email").textContent =
        order.email;

    document.getElementById("customer-phone").textContent =
        order.phone;

    document.getElementById("customer-address").textContent =
        order.address;

    document.getElementById("payment-method").textContent =
        order.paymentMethod;

    document.getElementById("order-date").textContent =
        order.orderDate;

    // Display purchased products
    const confirmedItems = document.getElementById("confirmed-items");

    order.products.forEach(function (item) {

        const product = document.createElement("div");
        product.className = "confirmed-item";

        const details = document.createElement("div");

        const name = document.createElement("h3");
        name.textContent = item.name;

        const quantity = document.createElement("p");
        quantity.textContent = "Quantity: " + item.quantity;

        const price = document.createElement("strong");
        price.textContent =
            "€" + (item.price * item.quantity).toFixed(2);

        details.appendChild(name);
        details.appendChild(quantity);

        product.appendChild(details);
        product.appendChild(price);

        confirmedItems.appendChild(product);

    });

    // Display total price
    document.getElementById("order-total").textContent =
        "€" + Number(order.total).toFixed(2);

    // Update cart count
    const cartCount = document.getElementById("cart-count");

    if (cartCount) {
        cartCount.textContent = "0";
    }

});
