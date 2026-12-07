
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

// Validate order ID.
$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId <= 0) {
    http_response_code(400);
    exit('Invalid order ID.');
}

// Retrieve the order belonging to the logged-in customer.
$stmt = $pdo->prepare("
    SELECT
        o.order_id,
        o.order_date,
        o.order_status,
        o.total_amount,
        o.payment_method,
        o.customer_phone,
        o.delivery_address,
        u.full_name,
        u.email
    FROM orders o
    INNER JOIN users u ON o.user_id = u.user_id
    WHERE o.order_id = :order_id
      AND o.user_id = :user_id
");

$stmt->execute([
    ':order_id' => $orderId,
    ':user_id' => $_SESSION['user_id']
]);

$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    http_response_code(404);
    exit('Order not found.');
}

// Retrieve products included in the order.
$itemStmt = $pdo->prepare("
    SELECT
        oi.quantity,
        oi.unit_price,
        p.product_name
    FROM order_items oi
    INNER JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = :order_id
");

$itemStmt->execute([':order_id' => $orderId]);

$items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

// Format prices in euros.
function money($amount) {
    return '€' . number_format((float)$amount, 2);
}

$orderDate = date(
    'd M Y, H:i',
    strtotime($order['order_date'])
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Confirmation | StockWise</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="products.css">
    <link rel="stylesheet" href="order-confirmation.css">
</head>

<body class="products-page">

    <header class="site-header">

        <div class="header-container">

            <a href="index.html" class="logo">StockWise</a>

            <nav class="main-nav" aria-label="Main navigation">

                <a href="index.html">Home</a>

                <a href="products.php">Products</a>

                <a href="about.html">About</a>

                <form action="../logout.php" method="POST" style="display:inline;">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <button type="submit">Logout</button>

                </form>

            </nav>

        </div>

    </header>

    <main class="confirmation-page">

        <section class="confirmation-card">

            <div class="success-icon">&#10003;</div>

            <h1>Thank You for Your Order!</h1>

            <p class="confirmation-message">
                Your order has been placed successfully.
                We appreciate your purchase from StockWise.
            </p>

            <div class="order-number">

                <span>Order Number</span>

                <strong>
                    #<?= e($order['order_id']) ?>
                </strong>

            </div>

            <div class="customer-details">

                <h2>Customer Information</h2>

                <p>
                    <strong>Name:</strong>
                    <?= e($order['full_name']) ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= e($order['email']) ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?= e($order['customer_phone']) ?>
                </p>

                <p>
                    <strong>Delivery Address:</strong>
                    <?= nl2br(e($order['delivery_address'])) ?>
                </p>

                <p>
                    <strong>Payment Method:</strong>
                    <?= e($order['payment_method']) ?>
                </p>

                <p>
                    <strong>Order Status:</strong>
                    <?= e($order['order_status']) ?>
                </p>

                <p>
                    <strong>Order Date:</strong>
                    <?= e($orderDate) ?>
                </p>

            </div>

            <div class="confirmed-products">

                <h2>Order Details</h2>

                <div id="confirmed-items">

                    <?php if (empty($items)): ?>

                        <p>No products found for this order.</p>

                    <?php else: ?>

                        <?php foreach ($items as $item): ?>

                            <div class="checkout-product">

                                <div>

                                    <h4>
                                        <?= e($item['product_name']) ?>
                                    </h4>

                                    <p>
                                        Quantity:
                                        <?= (int)$item['quantity'] ?>
                                    </p>

                                    <p>
                                        Unit Price:
                                        <?= money($item['unit_price']) ?>
                                    </p>

                                </div>

                                <strong>
                                    <?= money(
                                        $item['unit_price'] * $item['quantity']
                                    ) ?>
                                </strong>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

                <div class="confirmed-total">

                    <span>Total Amount</span>

                    <strong>
                        <?= money($order['total_amount']) ?>
                    </strong>

                </div>

            </div>

            <div class="confirmation-actions">

                <a href="products.php" class="continue-shopping">
                    Continue Shopping
                </a>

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

    <script>
        localStorage.removeItem("stockwiseCart");
    </script>

</body>
</html>
