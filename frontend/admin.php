
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Only administrators can access this page.
require_role('admin');

// Load categories directly from the database.
$categoryStmt = $pdo->query("
    SELECT category_id, category_name
    FROM categories
    ORDER BY category_name ASC
");

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | StockWise</title>

    <meta
        name="csrf-token"
        content="<?= e(csrf_token()) ?>"
    >

    <link rel="stylesheet" href="admin.css">

    <script src="admin.js" defer></script>
</head>

<body class="admin-page">

    <!-- Sidebar -->
    <aside class="admin-sidebar">

        <h2 class="admin-logo">StockWise</h2>

        <p class="admin-label">ADMIN PANEL</p>

        <nav class="admin-nav" aria-label="Admin navigation">
            <a href="#dashboard" class="active">Dashboard</a>
            <a href="#products">Products</a>
            <a href="#categories">Categories</a>
            <a href="#orders">Orders</a>
            <a href="#inventory">Inventory</a>
            <a href="#reports">Reports</a>
            <a href="index.php">Back to Website</a>
        </nav>

    </aside>

    <!-- Main Dashboard -->
    <main class="admin-main">

        <!-- Header -->
        <header class="admin-header">

            <div>
                <h1>Admin Dashboard</h1>
                <p>Welcome to StockWise Management System.</p>
            </div>

            <div class="admin-user">
                <span>
                    <?= e($_SESSION['full_name'] ?? 'Administrator') ?>
                </span>

                <form action="../logout.php" method="POST">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <button type="submit">Logout</button>
                </form>
            </div>

        </header>

        <!-- Dashboard Overview -->
        <section id="dashboard">

            <h2>Overview</h2>

            <div class="dashboard-cards">

                <div class="dashboard-card">
                    <p>Total Products</p>
                    <h3 id="total-products">0</h3>
                </div>

                <div class="dashboard-card">
                    <p>Total Orders</p>
                    <h3 id="total-orders">0</h3>
                </div>

                <div class="dashboard-card">
                    <p>Total Stock</p>
                    <h3 id="total-stock">0</h3>
                </div>

                <div class="dashboard-card">
                    <p>Low Stock Products</p>
                    <h3 id="low-stock">0</h3>
                </div>

            </div>

        </section>

        <!-- Product Management -->
        <section id="products" class="admin-section">

            <div class="section-heading">

                <h2>Product Management</h2>

                <button id="add-product-button" type="button">
                    + Add Product
                </button>

            </div>

            <!-- Product Form -->
            <div id="product-form-container" hidden>

                <h3>Add or Update Product</h3>

                <form
                    id="product-form"
                    enctype="multipart/form-data"
                >

                    <label for="product-name">
                        Product Name
                    </label>

                    <input
                        type="text"
                        id="product-name"
                        name="product_name"
                        maxlength="150"
                        required
                    >

                    <label for="product-category">
                        Category
                    </label>

                    <select
                        id="product-category"
                        name="category_id"
                        required
                    >

                        <option value="">
                            Select Category
                        </option>

                        <?php foreach ($categories as $category): ?>

                            <option value="<?= (int)$category['category_id'] ?>">
                                <?= e($category['category_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <label for="product-price">
                        Price (€)
                    </label>

                    <input
                        type="number"
                        id="product-price"
                        name="price"
                        min="0"
                        step="0.01"
                        required
                    >

                    <label for="product-stock">
                        Stock Quantity
                    </label>

                    <input
                        type="number"
                        id="product-stock"
                        name="stock_quantity"
                        min="0"
                        step="1"
                        required
                    >

                    <label for="product-description">
                        Description
                    </label>

                    <textarea
                        id="product-description"
                        name="description"
                        rows="3"
                        maxlength="5000"
                    ></textarea>

                    <!-- Product Image -->
                    <label for="product-image">
                        Product Image
                    </label>

                    <input
                        type="file"
                        id="product-image"
                        name="product_image"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <!-- Image Preview -->
                    <div class="image-preview-container">

                        <p>Image Preview:</p>

                        <img
                            id="image-preview"
                            src=""
                            alt="Selected product preview"
                            style="
                                display: none;
                                max-width: 180px;
                                max-height: 180px;
                                object-fit: contain;
                                margin-top: 10px;
                            "
                        >

                    </div>

                    <!-- Form Buttons -->
                    <button
                        type="submit"
                        id="save-product-button"
                    >
                        Save Product
                    </button>

                    <button
                        type="button"
                        id="cancel-product"
                    >
                        Cancel
                    </button>

                </form>

            </div>

            <!-- Product Table -->
            <div class="admin-table-container">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="admin-product-list">
                        <tr>
                            <td colspan="6">Loading products...</td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </section>

        <!-- Category Management -->
        <section id="categories" class="admin-section">

            <h2>Category Management</h2>

            <div id="category-list">

                <?php if (empty($categories)): ?>

                    <p>No categories available.</p>

                <?php else: ?>

                    <?php foreach ($categories as $category): ?>

                        <p>
                            <?= e($category['category_name']) ?>
                        </p>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>

        <!-- Customer Orders -->
        <section id="orders" class="admin-section">

            <h2>Customer Orders</h2>

            <div class="admin-table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="admin-order-list">
                        <tr>
                            <td colspan="6">Loading orders...</td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </section>

        <!-- Inventory -->
        <section id="inventory" class="admin-section">

            <h2>Inventory Monitoring</h2>

            <div id="inventory-list">
                <p>Inventory information will appear here.</p>
            </div>

        </section>

        <!-- Reports -->
        <section id="reports" class="admin-section">

            <h2>Inventory Reports</h2>

            <p>
                Generate a printable report of current products
                and stock quantities.
            </p>

            <button id="print-report" type="button">
                Print Inventory Report
            </button>

        </section>

        <!-- Footer -->
        <footer class="admin-footer">

            <p>
                StockWise Admin Panel |
                Team ByteStock |
                © 2026
            </p>

        </footer>

    </main>

</body>
</html>
