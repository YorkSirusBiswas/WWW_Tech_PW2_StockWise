
document.addEventListener("DOMContentLoaded", function () {

    const checkoutItems = document.getElementById("checkout-items");
    const totalPriceElement = document.getElementById("checkout-total-price");
    const itemCountElement = document.getElementById("checkout-item-count");
    const cartCount = document.getElementById("cart-count");
    const checkoutForm = document.getElementById("checkout-form");
    const cartDataInput = document.getElementById("cart-data");

    const placeOrderButton = checkoutForm
        ? checkoutForm.querySelector("button[type='submit']")
        : null;

    // Safely read cart from localStorage
    let cart = [];

    try {
        cart = JSON.parse(localStorage.getItem("stockwiseCart")) || [];
    } catch (error) {
        cart = [];
    }

    // Validate cart data
    cart = cart.filter(function (item) {
        return item &&
            Number.isInteger(Number(item.id)) &&
            Number(item.id) > 0 &&
            Number.isInteger(Number(item.quantity)) &&
            Number(item.quantity) > 0 &&
            Number.isFinite(Number(item.price)) &&
            Number(item.price) >= 0;
    });

    function displayOrder() {

        checkoutItems.innerHTML = "";

        if (cart.length === 0) {

            checkoutItems.textContent = "Your cart is empty.";

            totalPriceElement.textContent = "€0.00";
            itemCountElement.textContent = "0";

            if (cartCount) {
                cartCount.textContent = "0";
            }

            if (placeOrderButton) {
                placeOrderButton.disabled = true;
            }

            return;
        }

        let totalCents = 0;
        let itemCount = 0;

        cart.forEach(function (item) {

            const quantity = Number(item.quantity);
            const priceCents = Math.round(Number(item.price) * 100);
            const subtotalCents = priceCents * quantity;

            totalCents += subtotalCents;
            itemCount += quantity;

            const product = document.createElement("div");
            product.className = "checkout-product";

            const details = document.createElement("div");

            const name = document.createElement("h4");
            name.textContent = item.name || "Product";

            const quantityText = document.createElement("p");
            quantityText.textContent = "Quantity: " + quantity;

            const price = document.createElement("strong");
            price.textContent =
                "€" + (subtotalCents / 100).toFixed(2);

            details.appendChild(name);
            details.appendChild(quantityText);

            product.appendChild(details);
            product.appendChild(price);

            checkoutItems.appendChild(product);
        });

        totalPriceElement.textContent =
            "€" + (totalCents / 100).toFixed(2);

        itemCountElement.textContent = itemCount;

        if (cartCount) {
            cartCount.textContent = itemCount;
        }
    }

    // Submit order to PHP backend
    if (checkoutForm) {

        checkoutForm.addEventListener("submit", function (event) {

            if (cart.length === 0) {
                event.preventDefault();
                alert("Your shopping cart is empty.");
                return;
            }

            if (!checkoutForm.checkValidity()) {
                event.preventDefault();
                checkoutForm.reportValidity();
                return;
            }

            // Send only product IDs and quantities.
            // PHP gets the real prices from the database.
            cartDataInput.value = JSON.stringify(
                cart.map(function (item) {
                    return {
                        id: Number(item.id),
                        quantity: Number(item.quantity)
                    };
                })
            );

            if (placeOrderButton) {
                placeOrderButton.disabled = true;
                placeOrderButton.textContent = "Processing...";
            }

            // Form submits normally to checkout.php.
        });
    }

    displayOrder();

});
