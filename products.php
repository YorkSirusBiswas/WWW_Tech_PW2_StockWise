
<?php
require 'config/database.php';
require 'includes/auth.php';

require_login();

// Get all products from database
$sql = "SELECT products.*, categories.category_name
        FROM products
        JOIN categories
        ON products.category_id = categories.category_id";

$products = $pdo->query($sql)->fetchAll();
?>

<h1>StockWise - Product List</h1>

<table border="1" cellpadding="10">

    <tr>
        <th>Product Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
    </tr>

    <?php foreach ($products as $product): ?>

    <tr>
        <td><?= e($product['product_name']) ?></td>
        <td><?= e($product['category_name']) ?></td>
        <td>€<?= e($product['price']) ?></td>
        <td><?= e($product['stock_quantity']) ?></td>
    </tr>

    <?php endforeach; ?>

</table>

<p><a href="index.php">Back to Dashboard</a></p>
