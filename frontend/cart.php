
<?php
require_once __DIR__ . '/../includes/auth.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$role = $_SESSION['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | StockWise</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="cart.css">

    <script src="cart.js" defer></script>
</head>

<body class="products-page">

<header class="site-header">
    <div class="header-container">

        <a href="index.php" class="logo">StockWise</a>

        <nav class="main-nav" aria-label="Main navigation">

            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="about.php">About</a>

            <?php if ($isLoggedIn): ?>

                <a href="../index.php">Dashboard</a>

                <?php if ($role === 'admin'): ?>
                    <a href="admin.php">Admin</a>
                <?php endif; ?>

                <form action="../logout.php" method="POST" class="nav-logout-form">
                    <input type="hidden" name="csrf_token"
                           value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="nav-logout-button">
                        Logout
                    </button>
                </form>

            <?php else: ?>

                <a href="../login.php">Login</a>
                <a href="../register.php">Register</a>

            <?php endif; ?>

            <a href="cart.php" class="active cart-link" aria-current="page">
                Cart (<span id="cart-count">0</span>)
            </a>

        </nav>

    </div>
</header>

<main class="cart-page">

    <section class="products-hero">
        <div class="products-hero-content">

            <p class="eyebrow">StockWise Store</p>
            <h1>Shopping Cart</h1>

            <p>
                Review your selected products before checkout.
            </p>

        </div>
    </section>

    <section class="cart-container">

        <div id="cart-items"></div>

        <div id="empty-cart" hidden>
            <h2>Your cart is empty</h2>
            <p>You haven't added any products yet.</p>

            <a href="products.php" class="product-link">
                Continue Shopping →
            </a>
        </div>

        <div id="cart-summary" hidden>

            <h2>Order Summary</h2>

            <p>
                Total Items:
                <span id="total-items">0</span>
            </p>

            <h3>
                Total Price:
                <span id="total-price">€0.00</span>
            </h3>

            <button type="button" id="checkout-button">
                Proceed to Checkout
            </button>

            <button type="button" id="clear-cart">
                Clear Cart
            </button>

        </div>

    </section>

</main>

<footer class="site-footer">
    <div class="footer-content">

        <p><strong>StockWise</strong> — Inventory Management System</p>
        <p>Developed by Team ByteStock</p>
        <p>© 2026 StockWise. All rights reserved.</p>

    </div>
</footer>

</body>
</html>
