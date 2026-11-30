
<?php
require 'config/database.php';
require 'includes/auth.php';

require_role('admin');

if (isset($_POST['add'])) {

    if (!verify_csrf()) {
        die('Invalid request');
    }

    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO products
    (product_name, category_id, price, stock_quantity)
    VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $category, $price, $stock]);

    set_flash('Product added successfully!');
    header('Location: add_product.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<h1>Add New Product</h1>

<form method="POST">

    <input type="hidden" name="csrf_token"
    value="<?= e(csrf_token()) ?>">

    Product Name:
    <input type="text" name="name" required>
    <br><br>

    Category:
    <select name="category" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['category_id'] ?>">
                <?= e($c['category_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    Price:
    <input type="number" name="price" step="0.01" min="0" required>
    <br><br>

    Stock:
    <input type="number" name="stock" min="0" required>
    <br><br>

    <button type="submit" name="add">Add Product</button>

</form>

<p><?= e(get_flash()) ?></p>
