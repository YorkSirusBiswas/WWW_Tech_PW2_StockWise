
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        $error = 'Invalid request. Please refresh the page and try again.';
    } else {

        $cart = json_decode($_POST['cart_data'] ?? '', true);
        $phone = trim($_POST['customerPhone'] ?? '');
        $address = trim($_POST['customerAddress'] ?? '');
        $payment = $_POST['paymentMethod'] ?? '';

        if (
            !is_array($cart) ||
            empty($cart) ||
            $phone === '' ||
            strlen($phone) > 30 ||
            $address === '' ||
            strlen($address) > 2000 ||
            !in_array($payment, ['Cash on Delivery', 'Bank Transfer'], true)
        ) {
            $error = 'Please provide valid checkout information.';
        } else {

            try {

                // Combine duplicate product IDs.
                $quantities = [];

                foreach ($cart as $item) {

                    if (!is_array($item)) {
                        throw new Exception('Invalid cart information.');
                    }

                    $id = filter_var(
                        $item['id'] ?? null,
                        FILTER_VALIDATE_INT
                    );

                    $qty = filter_var(
                        $item['quantity'] ?? null,
                        FILTER_VALIDATE_INT
                    );

                    if (
                        $id === false ||
                        $id < 1 ||
                        $qty === false ||
                        $qty < 1
                    ) {
                        throw new Exception('Invalid product or quantity.');
                    }

                    $quantities[$id] =
                        ($quantities[$id] ?? 0) + $qty;
                }

                // Lock products and verify actual database stock.
                ksort($quantities);

                $pdo->beginTransaction();

                $items = [];
                $totalCents = 0;

                $productQuery = $pdo->prepare(
                    "SELECT product_name, price, stock_quantity
                     FROM products
                     WHERE product_id = ?
                     FOR UPDATE"
                );

                foreach ($quantities as $id => $qty) {

                    $productQuery->execute([$id]);

                    $product = $productQuery->fetch(PDO::FETCH_ASSOC);

                    if (!$product) {
                        throw new Exception(
                            'A selected product is unavailable.'
                        );
                    }

                    if ((int)$product['stock_quantity'] < $qty) {
                        throw new Exception(
                            'Not enough stock available for ' .
                            $product['product_name'] . '.'
                        );
                    }

                    // Always use the database price.
                    $price = (float)$product['price'];

                    $totalCents +=
                        (int)round($price * 100) * $qty;

                    $items[] = [
                        'id' => $id,
                        'quantity' => $qty,
                        'price' => $price
                    ];
                }

                $total = $totalCents / 100;

                // Create the order.
                $stmt = $pdo->prepare(
                    "INSERT INTO orders
                    (
                        user_id,
                        order_status,
                        total_amount,
                        payment_method,
                        customer_phone,
                        delivery_address
                    )
                    VALUES (?, 'Pending', ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $_SESSION['user_id'],
                    number_format($total, 2, '.', ''),
                    $payment,
                    $phone,
                    $address
                ]);

                $orderId = $pdo->lastInsertId();

                // Prepare order item insertion.
                $itemInsert = $pdo->prepare(
                    "INSERT INTO order_items
                    (order_id, product_id, quantity, unit_price)
                    VALUES (?, ?, ?, ?)"
                );

                // Prepare stock update.
                $stockUpdate = $pdo->prepare(
                    "UPDATE products
                     SET stock_quantity = stock_quantity - ?
                     WHERE product_id = ?
                     AND stock_quantity >= ?"
                );

                // Prepare stock movement record.
                $movementInsert = $pdo->prepare(
                    "INSERT INTO stock_movements
                    (product_id, user_id, movement_type, quantity, notes)
                    VALUES (?, ?, 'OUT', ?, ?)"
                );

                foreach ($items as $item) {

                    // Save order item.
                    $itemInsert->execute([
                        $orderId,
                        $item['id'],
                        $item['quantity'],
                        number_format($item['price'], 2, '.', '')
                    ]);

                    // Reduce product stock.
                    $stockUpdate->execute([
                        $item['quantity'],
                        $item['id'],
                        $item['quantity']
                    ]);

                    if ($stockUpdate->rowCount() !== 1) {
                        throw new Exception(
                            'Stock changed. Please try again.'
                        );
                    }

                    // Record stock movement.
                    $movementInsert->execute([
                        $item['id'],
                        $_SESSION['user_id'],
                        $item['quantity'],
                        'Stock reduced after order #' . $orderId
                    ]);
                }

                // Save all database changes together.
                $pdo->commit();

                header(
                    'Location: order-confirmation.php?id=' .
                    urlencode((string)$orderId)
                );

                exit;

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log(
                    'StockWise checkout database error: ' .
                    $e->getMessage()
                );

                $error = 'A database error occurred. Please try again.';

            } catch (Exception $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $error = $e->getMessage();

            } catch (Throwable $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log(
                    'StockWise checkout error: ' .
                    $e->getMessage()
                );

                $error = 'Something went wrong while placing your order. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | StockWise</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="products.css">
    <link rel="stylesheet" href="cart.css">
    <link rel="stylesheet" href="checkout.css">

    <script src="checkout.js" defer></script>
</head>

<body class="products-page">

    <header class="site-header">

        <div class="header-container">

            <a href="index.html" class="logo">StockWise</a>

            <nav class="main-nav" aria-label="Main navigation">

                <a href="index.html">Home</a>

                <a href="products.php">Products</a>

                <a href="about.html">About</a>

                <form method="POST" action="../logout.php">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <button type="submit">Logout</button>

                </form>

                <a href="cart.html">
                    Cart (<span id="cart-count">0</span>)
                </a>

            </nav>

        </div>

    </header>

    <main class="checkout-page">

        <section class="products-hero">

            <div class="products-hero-content">

                <p class="eyebrow">StockWise Store</p>

                <h1>Checkout</h1>

                <p>
                    Complete your information to place your order.
                </p>

            </div>

        </section>

        <section class="checkout-container">

            <div class="checkout-form">

                <h2>Customer Information</h2>

                <?php if ($error): ?>

                    <p class="cart-message" role="alert">
                        <?= e($error) ?>
                    </p>

                <?php endif; ?>

                <form
                    id="checkout-form"
                    method="POST"
                    action="checkout.php"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <input
                        type="hidden"
                        name="cart_data"
                        id="cart-data"
                    >

                    <label for="customer-name">Full Name</label>

                    <input
                        type="text"
                        id="customer-name"
                        value="<?= e($_SESSION['full_name'] ?? '') ?>"
                        readonly
                    >

                    <label for="customer-email">Email Address</label>

                    <input
                        type="email"
                        id="customer-email"
                        value="<?= e($_SESSION['email'] ?? '') ?>"
                        readonly
                    >

                    <label for="customer-phone">Phone Number</label>

                    <input
                        type="tel"
                        id="customer-phone"
                        name="customerPhone"
                        maxlength="30"
                        placeholder="Enter your phone number"
                        required
                    >

                    <label for="customer-address">Delivery Address</label>

                    <textarea
                        id="customer-address"
                        name="customerAddress"
                        maxlength="2000"
                        placeholder="Enter your delivery address"
                        rows="4"
                        required
                    ></textarea>

                    <label for="payment-method">Payment Method</label>

                    <select
                        id="payment-method"
                        name="paymentMethod"
                        required
                    >

                        <option value="">
                            Select payment method
                        </option>

                        <option value="Cash on Delivery">
                            Cash on Delivery
                        </option>

                        <option value="Bank Transfer">
                            Bank Transfer
                        </option>

                    </select>

                    <button
                        type="submit"
                        id="place-order-button"
                    >
                        Place Order
                    </button>

                </form>

            </div>

            <div class="checkout-summary">

                <h2>Your Order</h2>

                <div id="checkout-items"></div>

                <div class="checkout-total">

                    <p>
                        Total Items:
                        <span id="checkout-item-count">0</span>
                    </p>

                    <h3>
                        Total:
                        <span id="checkout-total-price">€0.00</span>
                    </h3>

                </div>

            </div>

        </section>

    </main>

    <footer class="site-footer">

        <div class="footer-content">

            <p>
                <strong>StockWise</strong> —
                Inventory Management System
            </p>

            <p>Developed by Team ByteStock</p>

            <p>© 2026 StockWise. All rights reserved.</p>

        </div>

    </footer>

</body>
</html>
