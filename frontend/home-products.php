
<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {

    // Retrieve the latest three products with their categories.
    $stmt = $pdo->query("
        SELECT
            p.product_id,
            p.product_name,
            p.price,
            p.stock_quantity,
            p.description,
            p.image_path,
            c.category_name
        FROM products p
        INNER JOIN categories c
            ON p.category_id = c.category_id
        ORDER BY p.product_id DESC
        LIMIT 3
    ");

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $featuredProducts = [];

    foreach ($products as $product) {

        $featuredProducts[] = [
            'id' => (int)$product['product_id'],
            'name' => $product['product_name'],
            'category' => $product['category_name'],
            'price' => (float)$product['price'],
            'stock' => (int)$product['stock_quantity'],
            'description' => $product['description'] ?? '',
            'image' => $product['image_path'] ?? ''
        ];
    }

    echo json_encode(
        $featuredProducts,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

} catch (PDOException $e) {

    // Keep technical database errors out of the public response.
    error_log('StockWise home products error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to load featured products.'
    ]);
}
