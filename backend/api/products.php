<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);

    echo json_encode([
        'error' => 'Method not allowed'
    ]);

    exit;
}

try {
    require_once __DIR__ . '/../database/connection.php';

    $stmt = $pdo->query("
        SELECT id, name, category, price, image, description
        FROM products
        ORDER BY id ASC
    ");

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(
        $products,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_PRETTY_PRINT
    );

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'error' => 'Database error'
    ]);
}