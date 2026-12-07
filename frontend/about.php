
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

    <title>About Us | StockWise</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="about.css">

    <script src="cart.js" defer></script>
</head>

<body>

<header class="site-header">
    <div class="header-container">

        <a href="index.php" class="logo">StockWise</a>

        <nav class="main-nav" aria-label="Main navigation">

            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="about.php" aria-current="page">About</a>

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

    <section class="about-hero">
        <div class="about-hero-content">

            <p class="eyebrow">Get to Know Us</p>
            <h1>About StockWise</h1>

            <p>
                A simple and efficient platform designed to make
                product management and online shopping easier.
            </p>

        </div>
    </section>

    <section class="about-section">
        <div class="about-container">

            <h2>Who We Are</h2>

            <p>
                StockWise is an inventory management and online
                shopping platform developed to simplify the way
                products and stock are managed.
            </p>

            <p>
                Our system allows customers to explore products,
                add items to their shopping cart and place orders.
                Administrators can manage products, monitor stock
                levels and keep track of customer orders.
            </p>

        </div>
    </section>

    <section class="mission-section">
        <div class="about-container">

            <h2>Our Mission</h2>

            <p>
                Our mission is to make inventory management
                easier, more organized and more accessible
                through a simple and user-friendly platform.
            </p>

        </div>
    </section>

    <section class="features-section">
        <div class="about-container">

            <h2>What StockWise Offers</h2>

            <div class="about-features-grid">

                <div class="about-feature-card">
                    <h3>Product Management</h3>
                    <p>
                        Add, edit and delete products
                        through the administrator dashboard.
                    </p>
                </div>

                <div class="about-feature-card">
                    <h3>Inventory Tracking</h3>
                    <p>
                        Monitor available stock and
                        keep product quantities updated.
                    </p>
                </div>

                <div class="about-feature-card">
                    <h3>Shopping Cart</h3>
                    <p>
                        Allow customers to select products
                        and manage their shopping cart.
                    </p>
                </div>

                <div class="about-feature-card">
                    <h3>Order Processing</h3>
                    <p>
                        Place orders and receive
                        order confirmation details.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="team-section">
        <div class="about-container">

            <p class="eyebrow">Meet the Developers</p>
            <h2>Our Development Team</h2>

            <p>
                StockWise was developed by two students
                from Vilnius University, studying
                Information Systems and Cybersecurity
                at the Kaunas Faculty.
            </p>

            <div class="team-card">

                <h3>Team ByteStock</h3>

                <p>
                    Two students, one shared goal:
                    developing a simple and practical
                    inventory management solution.
                </p>

                <p class="university-name">Vilnius University</p>

                <p>
                    Information Systems and Cybersecurity
                    <br>
                    Kaunas Faculty
                </p>

            </div>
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
