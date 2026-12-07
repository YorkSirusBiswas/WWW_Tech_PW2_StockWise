
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

require_role('admin');

// Handle product submission.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        set_flash('Invalid request. Please try again.');
        header('Location: add_product.php');
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    $category = filter_input(INPUT_POST, 'category', FILTER_VALIDATE_INT);
    $price = $_POST['price'] ?? '';
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    // Validate product details.
    if (
        $name === '' ||
        strlen($name) > 150 ||
        !$category ||
        !is_numeric($price) ||
        !is_finite((float)$price) ||
        (float)$price < 0 ||
        $stock === false ||
        $stock === null ||
        $stock < 0
    ) {
        set_flash('Please enter valid product details.');
        header('Location: add_product.php');
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Check category.
        $check = $pdo->prepare(
            "SELECT category_id
             FROM categories
             WHERE category_id = ?"
        );

        $check->execute([$category]);

        if (!$check->fetch()) {
            throw new Exception('Invalid category.');
        }

        // Insert product.
        $stmt = $pdo->prepare(
            "INSERT INTO products
             (product_name, category_id, price, stock_quantity)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $category,
            number_format((float)$price, 2, '.', ''),
            $stock
        ]);

        $productId = $pdo->lastInsertId();

        // Record initial stock movement.
        if ($stock > 0) {

            $movement = $pdo->prepare(
                "INSERT INTO stock_movements
                 (product_id, user_id, movement_type, quantity, notes)
                 VALUES (?, ?, 'IN', ?, ?)"
            );

            $movement->execute([
                $productId,
                $_SESSION['user_id'],
                $stock,
                'Initial stock when product was created'
            ]);
        }

        $pdo->commit();

        set_flash('Product added successfully!');

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        set_flash('Unable to add product. Please check the details.');
    }

    header('Location: add_product.php');
    exit;
}

// Get available categories.
$categories = $pdo->query(
    "SELECT category_id, category_name
     FROM categories
     ORDER BY category_name"
)->fetchAll(PDO::FETCH_ASSOC);

$message = get_flash();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product | StockWise</title>

    <link rel="stylesheet" href="frontend/style.css">
</head>

<body>

<header>
    <h1>StockWise</h1>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="products.php">Products</a>

        <form method="POST" action="logout.php" style="display:inline;">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >
            <button type="submit">Logout</button>
        </form>
    </nav>
</header>

<main>
    <section>

        <h1>Add New Product</h1>

        <p>Enter the product details and initial stock quantity.</p>

        <?php if ($message): ?>
            <p role="alert"><?= e($message) ?></p>
        <?php endif; ?>

        <form method="POST" action="add_product.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <div class="form-group">
                <label for="name">Product Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="150"
                    required
                >
            </div>

            <div class="form-group">
                <label for="category">Category</label>

                <select id="category" name="category" required>

                    <option value="">Select a category</option>

                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c['category_id']) ?>">
                            <?= e($c['category_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="price">Price (€)</label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    step="0.01"
                    min="0"
                    required
                >
            </div>

            <div class="form-group">
                <label for="stock">Initial Stock Quantity</label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    step="1"
                    required
                >
            </div>

            <button type="submit">Add Product</button>

        </form>

        <p>
            <a href="index.php">Back to Dashboard</a>
        </p>

    </section>
</main>

<footer>
    <p>StockWise — Inventory Management System</p>
</footer>

</body>
</html>
