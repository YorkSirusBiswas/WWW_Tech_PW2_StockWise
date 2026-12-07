
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Fetch products and their categories from the database.
$sql = "SELECT
            p.product_id,
            p.product_name,
            p.description,
            p.price,
            p.stock_quantity,
            p.image_path,
            c.category_name
        FROM products p
        INNER JOIN categories c
            ON p.category_id = c.category_id
        ORDER BY p.product_name ASC";

try {
    $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('StockWise products error: ' . $e->getMessage());
    $rows = [];
}

$products = [];

foreach ($rows as $row) {
    $products[] = [
        'id' => (int) $row['product_id'],
        'name' => $row['product_name'],
        'category' => $row['category_name'],
        'price' => (float) $row['price'],
        'stock' => (int) $row['stock_quantity'],
        'description' => $row['description'] ?? '',
        'image' => !empty($row['image_path'])
            ? $row['image_path']
            : 'images/headphones.png'
    ];
}

// Get unique categories for the category filter.
$categories = [];

foreach ($products as $product) {
    $categories[] = $product['category'];
}

$categories = array_unique($categories);
sort($categories);

// Check login status.
$isLoggedIn = !empty($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products | StockWise</title>

    <link rel="stylesheet" href="style.css">

    <script>
        const databaseProducts = <?= json_encode(
            $products,
            JSON_HEX_TAG |
            JSON_HEX_AMP |
            JSON_HEX_APOS |
            JSON_HEX_QUOT
        ) ?>;

        localStorage.setItem(
            "stockwiseProducts",
            JSON.stringify(databaseProducts)
        );
    </script>

    <script src="script.js" defer></script>
    <script src="cart.js" defer></script>
</head>

<body class="products-page">

    <header class="site-header">
        <div class="header-container">

            <a href="index.php" class="logo">StockWise</a>

            <nav class="main-nav" aria-label="Main navigation">

                <a href="index.php">Home</a>

                <a href="products.php" class="active" aria-current="page">
                    Products
                </a>

                <a href="about.php">About</a>

                <?php if ($isLoggedIn): ?>

                    <span class="welcome-user">
                        Welcome, <?= e($_SESSION['full_name']) ?>
                    </span>

                    <form action="../logout.php" method="POST" class="logout-form">
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e(csrf_token()) ?>"
                        >

                        <button type="submit" class="logout-button">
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

        <section class="products-hero">
            <div class="products-hero-content">

                <p class="eyebrow">StockWise Store</p>

                <h1>Our Products</h1>

                <p>
                    Explore our collection of quality products
                    for your everyday needs.
                </p>

            </div>
        </section>

        <section class="product-filters" aria-label="Product search and filters">

            <label for="product-search">Search products</label>

            <input
                type="search"
                id="product-search"
                placeholder="Search by product name..."
            >

            <label for="category-filter">Filter by category</label>

            <select id="category-filter">

                <option value="all">All Categories</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?= e(strtolower($category)) ?>">
                        <?= e($category) ?>
                    </option>
                <?php endforeach; ?>

            </select>

        </section>

        <section class="product-catalogue" aria-label="Product catalogue">

            <div class="product-grid" id="product-grid">
                <!-- Products are displayed by script.js. -->
            </div>

            <p
                id="cart-message"
                class="cart-message"
                aria-live="polite"
            ></p>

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
