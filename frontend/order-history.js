
document.addEventListener("DOMContentLoaded", function () {

    const orderList = document.getElementById("order-list");
    const emptyHistory = document.getElementById("empty-history");
    const orderCount = document.getElementById("order-count");

    // Get saved orders
    const orders = JSON.parse(
        localStorage.getItem("stockwiseOrders")
    ) || [];

    // Update cart count
    const cart = JSON.parse(
        localStorage.getItem("stockwiseCart")
    ) || [];

    const cartCount = document.getElementById("cart-count");

    if (cartCount) {
        const totalItems = cart.reduce(function (total, item) {
            return total + item.quantity;
        }, 0);

        cartCount.textContent = totalItems;
    }

    // Display message when there are no orders
    if (orders.length === 0) {

        emptyHistory.hidden = false;
        orderList.innerHTML = "";
        orderCount.textContent = "0 orders";

        return;
    }

    emptyHistory.hidden = true;

    // Show newest orders first
    const sortedOrders = [...orders].reverse();

    orderCount.textContent =
        orders.length + (orders.length === 1 ? " order" : " orders");

    sortedOrders.forEach(function (order) {

        // Create order card
        const card = document.createElement("article");
        card.className = "order-card";

        // Order header
        const header = document.createElement("div");
        header.className = "order-card-header";

        const information = document.createElement("div");

        const orderNumber = document.createElement("h3");
        orderNumber.textContent = "Order: " + order.orderId;

        const orderDate = document.createElement("p");
        orderDate.textContent = "Date: " + order.orderDate;

        information.appendChild(orderNumber);
        information.appendChild(orderDate);

        const status = document.createElement("span");
        status.className = "order-status";
        status.textContent = "Placed";

        header.appendChild(information);
        header.appendChild(status);

        // Purchased products
        const productsContainer = document.createElement("div");
        productsContainer.className = "order-products";

        (order.products || []).forEach(function (item) {

            const product = document.createElement("div");
            product.className = "order-product";

            const details = document.createElement("div");

            const productName = document.createElement("h4");
            productName.textContent = item.name;

            const quantity = document.createElement("p");
            quantity.textContent = "Quantity: " + item.quantity;

            details.appendChild(productName);
            details.appendChild(quantity);

            const subtotal = document.createElement("strong");
            subtotal.textContent =
                "€" + (item.price * item.quantity).toFixed(2);

            product.appendChild(details);
            product.appendChild(subtotal);

            productsContainer.appendChild(product);

        });

        // Order total
        const footer = document.createElement("div");
        footer.className = "order-card-footer";

        const totalLabel = document.createElement("span");
        totalLabel.textContent = "Order Total";

        const totalPrice = document.createElement("strong");
        totalPrice.textContent =
            "€" + Number(order.total).toFixed(2);

        footer.appendChild(totalLabel);
        footer.appendChild(totalPrice);

        // Add everything to the card
        card.appendChild(header);
        card.appendChild(productsContainer);
        card.appendChild(footer);

        orderList.appendChild(card);

    });

});
