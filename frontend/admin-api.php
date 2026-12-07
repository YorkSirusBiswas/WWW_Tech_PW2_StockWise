
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

header('Content-Type: application/json; charset=utf-8');

// Return a JSON response and stop execution.
function apiResponse($success, $message = '', $data = null, $statusCode = 200)
{
    http_response_code($statusCode);

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);

    exit;
}

// Read JSON or regular POST data.
function getRequestData()
{
    $input = json_decode(file_get_contents('php://input'), true);

    return is_array($input) ? $input : $_POST;
}

// Validate and upload a product image.
function validateImageUpload()
{
    if (
        !isset($_FILES['product_image']) ||
        $_FILES['product_image']['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    $file = $_FILES['product_image'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Image must be smaller than 2 MB.');
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($file['tmp_name']);

    if (!isset($allowedTypes[$mimeType])) {
        throw new RuntimeException('Only JPG, PNG and WEBP images are allowed.');
    }

    $uploadDirectory = __DIR__ . '/uploads/';

    if (
        !is_dir($uploadDirectory) &&
        !mkdir($uploadDirectory, 0755, true)
    ) {
        throw new RuntimeException('Could not create the uploads folder.');
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
    $destination = $uploadDirectory . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Could not save the uploaded image.');
    }

    return 'uploads/' . $fileName;
}

$action = $_GET['action'] ?? '';

try {

    switch ($action) {

        // Dashboard statistics
        case 'stats':

            $totalProducts = (int) $pdo
                ->query("SELECT COUNT(*) FROM products")
                ->fetchColumn();

            $totalOrders = (int) $pdo
                ->query("SELECT COUNT(*) FROM orders")
                ->fetchColumn();

            $totalStock = (int) $pdo
                ->query("SELECT COALESCE(SUM(stock_quantity), 0) FROM products")
                ->fetchColumn();

            $lowStock = (int) $pdo
                ->query("SELECT COUNT(*) FROM products WHERE stock_quantity <= 5")
                ->fetchColumn();

            apiResponse(true, 'Statistics loaded.', [
                'total_products' => $totalProducts,
                'total_orders' => $totalOrders,
                'total_stock' => $totalStock,
                'low_stock' => $lowStock
            ]);

        // Product list
        case 'products':

            $stmt = $pdo->query("
                SELECT
                    p.product_id,
                    p.category_id,
                    p.product_name,
                    p.description,
                    p.price,
                    p.stock_quantity,
                    p.image_path,
                    c.category_name
                FROM products p
                INNER JOIN categories c
                    ON p.category_id = c.category_id
                ORDER BY p.product_id DESC
            ");

            apiResponse(
                true,
                'Products loaded.',
                $stmt->fetchAll(PDO::FETCH_ASSOC)
            );

        // Order list
        case 'orders':

            $stmt = $pdo->query("
                SELECT
                    o.order_id,
                    o.order_date,
                    o.order_status,
                    o.total_amount,
                    o.payment_method,
                    u.full_name
                FROM orders o
                INNER JOIN users u
                    ON o.user_id = u.user_id
                ORDER BY o.order_date DESC
            ");

            apiResponse(
                true,
                'Orders loaded.',
                $stmt->fetchAll(PDO::FETCH_ASSOC)
            );

        // Inventory list
        case 'inventory':

            $stmt = $pdo->query("
                SELECT
                    p.product_id,
                    p.product_name,
                    p.stock_quantity,
                    p.price,
                    c.category_name
                FROM products p
                INNER JOIN categories c
                    ON p.category_id = c.category_id
                ORDER BY p.product_name ASC
            ");

            apiResponse(
                true,
                'Inventory loaded.',
                $stmt->fetchAll(PDO::FETCH_ASSOC)
            );

        // Add or update product
        case 'save_product':

            if (
                $_SERVER['REQUEST_METHOD'] !== 'POST' ||
                !verify_csrf()
            ) {
                apiResponse(
                    false,
                    'Invalid request. Please refresh the page.',
                    null,
                    403
                );
            }

            // Validate product ID when updating.
            $productId = filter_var(
                $_POST['product_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                isset($_POST['product_id']) &&
                $productId === false
            ) {
                apiResponse(false, 'Invalid product ID.', null, 422);
            }

            $categoryId = filter_var(
                $_POST['category_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $productName = trim($_POST['product_name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price = $_POST['price'] ?? '';

            $stock = filter_var(
                $_POST['stock_quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($productName === '' || strlen($productName) > 150) {
                apiResponse(
                    false,
                    'Enter a valid product name (maximum 150 characters).',
                    null,
                    422
                );
            }

            if (!$categoryId || $categoryId <= 0) {
                apiResponse(false, 'Please select a valid category.', null, 422);
            }

            if (!is_numeric($price) || (float)$price < 0) {
                apiResponse(false, 'Enter a valid non-negative price.', null, 422);
            }

            if ($stock === false || $stock < 0) {
                apiResponse(false, 'Stock quantity must be zero or greater.', null, 422);
            }

            if (strlen($description) > 5000) {
                apiResponse(false, 'Product description is too long.', null, 422);
            }

            // Check whether the selected category exists.
            $categoryCheck = $pdo->prepare("
                SELECT category_id
                FROM categories
                WHERE category_id = ?
            ");

            $categoryCheck->execute([$categoryId]);

            if (!$categoryCheck->fetch()) {
                apiResponse(false, 'Selected category does not exist.', null, 422);
            }

            $newImagePath = validateImageUpload();

            $pdo->beginTransaction();

            if ($productId) {

                // Lock the existing product while updating it.
                $existingStmt = $pdo->prepare("
                    SELECT stock_quantity, image_path
                    FROM products
                    WHERE product_id = ?
                    FOR UPDATE
                ");

                $existingStmt->execute([$productId]);

                $existingProduct = $existingStmt->fetch(PDO::FETCH_ASSOC);

                if (!$existingProduct) {
                    $pdo->rollBack();

                    apiResponse(false, 'Product not found.', null, 404);
                }

                $oldStock = (int)$existingProduct['stock_quantity'];

                $imagePath = $newImagePath ?? $existingProduct['image_path'];

                $updateStmt = $pdo->prepare("
                    UPDATE products
                    SET
                        category_id = ?,
                        product_name = ?,
                        description = ?,
                        price = ?,
                        stock_quantity = ?,
                        image_path = ?
                    WHERE product_id = ?
                ");

                $updateStmt->execute([
                    $categoryId,
                    $productName,
                    $description,
                    $price,
                    $stock,
                    $imagePath,
                    $productId
                ]);

                // Record any stock adjustment.
                $difference = $stock - $oldStock;

                if ($difference !== 0) {

                    $movementType = $difference > 0 ? 'IN' : 'OUT';

                    $movementStmt = $pdo->prepare("
                        INSERT INTO stock_movements
                            (product_id, user_id, movement_type, quantity, notes)
                        VALUES (?, ?, ?, ?, ?)
                    ");

                    $movementStmt->execute([
                        $productId,
                        $_SESSION['user_id'],
                        $movementType,
                        abs($difference),
                        'Admin updated product stock'
                    ]);
                }

                $message = 'Product updated successfully.';

            } else {

                // Create a new product.
                $insertStmt = $pdo->prepare("
                    INSERT INTO products
                        (category_id, product_name, description, price, stock_quantity, image_path)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $insertStmt->execute([
                    $categoryId,
                    $productName,
                    $description,
                    $price,
                    $stock,
                    $newImagePath
                ]);

                $newProductId = (int)$pdo->lastInsertId();

                // Record the initial stock.
                if ($stock > 0) {

                    $movementStmt = $pdo->prepare("
                        INSERT INTO stock_movements
                            (product_id, user_id, movement_type, quantity, notes)
                        VALUES (?, ?, 'IN', ?, ?)
                    ");

                    $movementStmt->execute([
                        $newProductId,
                        $_SESSION['user_id'],
                        $stock,
                        'Initial product stock'
                    ]);
                }

                $message = 'Product added successfully.';
            }

            $pdo->commit();

            apiResponse(true, $message);

        // Delete product
        case 'delete_product':

            if (
                $_SERVER['REQUEST_METHOD'] !== 'POST' ||
                !verify_csrf()
            ) {
                apiResponse(
                    false,
                    'Invalid request. Please refresh the page.',
                    null,
                    403
                );
            }

            $data = getRequestData();

            $productId = filter_var(
                $data['product_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$productId || $productId <= 0) {
                apiResponse(false, 'Invalid product ID.', null, 422);
            }

            $deleteStmt = $pdo->prepare("
                DELETE FROM products
                WHERE product_id = ?
            ");

            try {

                $deleteStmt->execute([$productId]);

            } catch (PDOException $error) {

                if ($error->getCode() === '23000') {
                    apiResponse(
                        false,
                        'This product is linked to existing orders or stock records and cannot be deleted.',
                        null,
                        409
                    );
                }

                throw $error;
            }

            if ($deleteStmt->rowCount() === 0) {
                apiResponse(false, 'Product not found.', null, 404);
            }

            apiResponse(true, 'Product deleted successfully.');

        // Update order status
        case 'update_order_status':

            if (
                $_SERVER['REQUEST_METHOD'] !== 'POST' ||
                !verify_csrf()
            ) {
                apiResponse(
                    false,
                    'Invalid request. Please refresh the page.',
                    null,
                    403
                );
            }

            $data = getRequestData();

            $orderId = filter_var(
                $data['order_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $newStatus = trim($data['order_status'] ?? '');

            $allowedStatuses = [
                'Pending',
                'Processing',
                'Shipped',
                'Completed',
                'Cancelled'
            ];

            if (!$orderId || $orderId <= 0) {
                apiResponse(false, 'Invalid order ID.', null, 422);
            }

            if (!in_array($newStatus, $allowedStatuses, true)) {
                apiResponse(false, 'Invalid order status.', null, 422);
            }

            $orderCheck = $pdo->prepare("
                SELECT order_id
                FROM orders
                WHERE order_id = ?
            ");

            $orderCheck->execute([$orderId]);

            if (!$orderCheck->fetch()) {
                apiResponse(false, 'Order not found.', null, 404);
            }

            $statusStmt = $pdo->prepare("
                UPDATE orders
                SET order_status = ?
                WHERE order_id = ?
            ");

            $statusStmt->execute([$newStatus, $orderId]);

            apiResponse(true, 'Order status updated successfully.');

        default:

            apiResponse(false, 'Unknown API action.', null, 404);
    }

} catch (PDOException $error) {

    // Handle database errors first because PDOException
    // extends RuntimeException.
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('StockWise admin API database error: ' . $error->getMessage());

    apiResponse(
        false,
        'A database error occurred. Please try again.',
        null,
        500
    );

} catch (RuntimeException $error) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    apiResponse(
        false,
        $error->getMessage(),
        null,
        422
    );

} catch (Throwable $error) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('StockWise admin API error: ' . $error->getMessage());

    apiResponse(
        false,
        'An unexpected server error occurred.',
        null,
        500
    );
}
