<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product ID.']);
    exit;
}

try {
    $stmt = $pdo->prepare(
        "SELECT p.product_id, p.product_name, p.description,
                p.price, p.stock_quantity, p.image_path,
                c.category_name
         FROM products p
         INNER JOIN categories c
         ON p.category_id = c.category_id
         WHERE p.product_id = ?"
    );

    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found.']);
        exit;
    }

    echo json_encode([
        'id' => (int)$product['product_id'],
        'name' => $product['product_name'],
        'category' => $product['category_name'],
        'description' => $product['description'],
        'price' => (float)$product['price'],
        'stock' => (int)$product['stock_quantity'],
        'image' => $product['image_path']
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Unable to load product details.']);
}
