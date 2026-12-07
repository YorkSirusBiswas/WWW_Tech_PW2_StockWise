
<?php
require_once __DIR__ . '/includes/auth.php';

require_login();

$name = $_SESSION['full_name'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | StockWise</title>

    <link rel="stylesheet" href="frontend/style.css">
</head>

<body>

<header>
    <a href="index.php">
        <h1>StockWise</h1>
    </a>

    <nav>
        <ul>
            <li>
                <a href="index.php" aria-current="page">Dashboard</a>
            </li>

            <li>
                <a href="frontend/products.php">Products</a>
            </li>

            <li>
                <a href="frontend/index.html">Home</a>
            </li>
        </ul>
    </nav>
</header>

<main>

    <section>
        <p class="section-label">STOCKWISE ACCOUNT</p>

        <h1>Welcome, <?= e($name) ?>!</h1>

        <p>
            You are logged in as:
            <strong><?= e(ucfirst($role)) ?></strong>
        </p>
    </section>

    <?php if ($role === 'admin'): ?>

        <section class="products-section">

            <h2>Administrator Dashboard</h2>

            <p>Manage products and monitor your inventory.</p>

            <p>
                <a class="button" href="add_product.php">
                    Add New Product
                </a>
            </p>

            <p>
                <a class="button" href="frontend/admin.php">
                    Admin Management
                </a>
            </p>

            <p>
                <a class="button" href="products.php">
                    View Product List
                </a>
            </p>

        </section>

    <?php else: ?>

        <section class="products-section">

            <h2>Customer Dashboard</h2>

            <p>Browse available products and place your orders.</p>

            <p>
                <a class="button" href="frontend/products.php">
                    Browse Products
                </a>
            </p>

        </section>

    <?php endif; ?>

    <!-- Logout -->
    <section class="products-section">

        <h2>Account</h2>

        <p>You can safely log out of your StockWise account here.</p>

        <form method="POST" action="logout.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <button type="submit">Logout</button>

        </form>

    </section>

</main>

<footer>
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
