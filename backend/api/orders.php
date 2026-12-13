<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Попередній CORS-запит
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Дозволяємо тільки POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'error' => 'Метод не дозволено'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

require_once __DIR__ . '/../database/connection.php';

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

$pdo->exec("PRAGMA foreign_keys = ON");

// Отримання JSON від Vue
$data = json_decode(
    file_get_contents('php://input'),
    true
);

if (!is_array($data)) {
    http_response_code(400);

    echo json_encode([
        'error' => 'Некоректний формат даних'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// Дані покупця
$customerName = trim((string) ($data['customer_name'] ?? ''));
$phone = trim((string) ($data['phone'] ?? ''));
$delivery = trim((string) ($data['delivery'] ?? ''));
$address = trim((string) ($data['address'] ?? ''));
$items = $data['items'] ?? [];

// Перевірка обов'язкових полів
if (
    $customerName === '' ||
    $phone === '' ||
    $delivery === '' ||
    !is_array($items) ||
    count($items) === 0
) {
    http_response_code(400);

    echo json_encode([
        'error' => 'Заповніть обов’язкові поля'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

try {
    // Початок транзакції
    $pdo->beginTransaction();

    $total = 0;
    $orderItems = [];

    // Отримання актуальної ціни з бази
    $productStmt = $pdo->prepare(
        "SELECT id, price
         FROM products
         WHERE id = ?"
    );

    foreach ($items as $item) {

        $productId = $item['id'] ?? null;
        $quantity = $item['quantity'] ?? null;

        if (
            !is_int($productId) ||
            !is_int($quantity) ||
            $productId <= 0 ||
            $quantity <= 0
        ) {
            throw new InvalidArgumentException(
                'Некоректні дані товару'
            );
        }

        $productStmt->execute([$productId]);

        $product = $productStmt->fetch(
            PDO::FETCH_ASSOC
        );

        if (!$product) {
            throw new InvalidArgumentException(
                'Товар не знайдено'
            );
        }

        $price = (float) $product['price'];

        $total += $price * $quantity;

        $orderItems[] = [
            'product_id' => $productId,
            'quantity' => $quantity,
            'price' => $price
        ];
    }

    $total = round($total, 2);

    // Створення замовлення
    $orderStmt = $pdo->prepare(
        "INSERT INTO orders
        (
            customer_name,
            phone,
            delivery,
            address,
            total
        )
        VALUES (?, ?, ?, ?, ?)"
    );

    $orderStmt->execute([
        $customerName,
        $phone,
        $delivery,
        $address,
        $total
    ]);

    // ID створеного замовлення
    $orderId = (int) $pdo->lastInsertId();

    // Збереження товарів замовлення
    $itemStmt = $pdo->prepare(
        "INSERT INTO order_items
        (
            order_id,
            product_id,
            quantity,
            price
        )
        VALUES (?, ?, ?, ?)"
    );

    foreach ($orderItems as $item) {
        $itemStmt->execute([
            $orderId,
            $item['product_id'],
            $item['quantity'],
            $item['price']
        ]);
    }

    // Підтвердження транзакції
    $pdo->commit();

    http_response_code(201);

    echo json_encode([
        'success' => true,
        'message' => 'Замовлення успішно створено',
        'order_id' => $orderId,
        'order_number' => 'PC-' . str_pad(
            (string) $orderId,
            6,
            '0',
            STR_PAD_LEFT
        ),
        'total' => $total
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($error instanceof InvalidArgumentException) {
        http_response_code(400);
        $message = $error->getMessage();
    } else {
        http_response_code(500);
        $message = 'Помилка створення замовлення';
        error_log($error->getMessage());
    }

    echo json_encode([
        'success' => false,
        'error' => $message
    ], JSON_UNESCAPED_UNICODE);
}