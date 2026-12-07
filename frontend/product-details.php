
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

    <title>Product Details | StockWise</title>

    <link rel="stylesheet" href="style.css">

    <script src="cart.js" defer></script>
    <script src="product-details.js" defer></script>
</head>

<body class="products-page">

<header class="site-header">
    <div class="container">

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

            <a href="cart.php" class="cart-link">
                Cart (<span id="cart-count">0</span>)
            </a>

        </nav>

    </div>
</header>

<main class="container product-details-container">

    <a href="products.php" class="back-link">
        ← Back to Products
    </a>

    <section class="product-details">

        <div class="product-details-layout">

            <div class="product-details-image">
                <img
                    id="detail-image"
                    src="images/headphones.png"
                    alt="Product image">
            </div>

            <div class="product-details-info">

                <span class="product-category" id="detail-category">
                    Electronics
                </span>

                <h1 id="detail-name">Loading product...</h1>

                <p
                    class="product-details-description"
                    id="detail-description">
                </p>

                <p
                    class="product-details-price"
                    id="detail-price">
                </p>

                <p class="stock-status" id="detail-stock">
                    Loading stock...
                </p>

                <div class="quantity-control">

                    <label for="quantity">Quantity</label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        value="1">

                </div>

                <button
                    type="button"
                    class="add-to-cart-btn"
                    id="detail-add-to-cart">
                    Add to Cart
                </button>

            </div>

        </div>

    </section>

</main>

<footer class="site-footer">

    <p>
        <strong>StockWise</strong> — Inventory Management System
    </p>

    <p>Developed by Team ByteStock</p>

    <p>© 2026 StockWise. All rights reserved.</p>

</footer>

</body>
</html>
