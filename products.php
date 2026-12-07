
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$sql = "SELECT
            p.product_id,
            p.product_name,
            p.description,
            p.price,
            p.stock_quantity,
            c.category_name
        FROM products p
        INNER JOIN categories c
            ON p.category_id = c.category_id
        ORDER BY p.product_name ASC";

$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | StockWise</title>
    <link rel="stylesheet" href="frontend/style.css">
</head>

<body>

<header>
    <h1>StockWise</h1>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="products.php" aria-current="page">Products</a>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="add_product.php">Add Product</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <h1>Product Inventory</h1>
    <p>View products and their current stock availability.</p>

    <?php if (empty($products)): ?>

        <p>No products are currently available.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Available Stock</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= e($product['product_name']) ?></td>

                        <td><?= e($product['category_name']) ?></td>

                        <td>
                            €<?= number_format((float)$product['price'], 2) ?>
                        </td>

                        <td><?= e($product['stock_quantity']) ?></td>

                        <td>
                            <?php if ((int)$product['stock_quantity'] > 0): ?>
                                In Stock
                            <?php else: ?>
                                Out of Stock
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

    <p><a href="index.php">Back to Dashboard</a></p>
</main>

<footer>
    <p>StockWise — Inventory Management System</p>
</footer>

</body>
</html>
