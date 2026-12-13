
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
    <title>StockWise - Inventory Management</title>

    <link rel="stylesheet" href="style.css">
    <script src="home.js" defer></script>
    <script src="cart.js" defer></script>
</head>

<body>

<header class="site-header">
    <div class="header-container">

        <a href="index.php" class="logo">StockWise</a>

        <nav class="main-nav" aria-label="Main navigation">

            <a href="index.php" aria-current="page">Home</a>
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

<main>

    <section class="hero">
        <div class="hero-content">

            <p class="hero-label">SMART INVENTORY MANAGEMENT</p>

            <h2>
                Manage Your Stock.<br>
                Grow Your Business With StockWise.
            </h2>

            <p class="hero-description">
                StockWise helps small businesses manage inventory,
                discover products, and keep track of customer orders
                in one simple place.
            </p>

            <a href="products.php" class="button">
                Browse Products
            </a>

        </div>
    </section>

    <section class="featured-products">

        <div class="section-heading">
            <p class="section-label">OUR COLLECTION</p>
            <h2>Featured Products</h2>

            <p>
                Explore our products and discover quality items
                for your business.
            </p>
        </div>

        <div class="product-grid" id="home-product-grid"></div>

    </section>

</main>

<footer class="site-footer">
    <div class="footer-content">

        <p><strong>StockWise</strong> — Inventory Management System</p>

        <p>Developed by Team ByteStock</p>

        <p>
            <a href="sitemap.php">Website Sitemap</a>
        </p>

        <p>©️ 2026 StockWise. All rights reserved.</p>

    </div>
</footer>

</body>
</html>
