<?php

require_once __DIR__ . '/connection.php';

$products = [
    [1, 'Вітамін C 500 мг', 'Вітаміни', 189,
        '/images/vitamin-c.jpg',
        'Вітамін C для щоденного раціону'],

    [2, 'Магній B6', 'Вітаміни', 245,
        '/images/magnesium-b6.jpg',
        'Комплекс магнію та вітаміну B6'],

    [3, 'Вітамін D3', 'Вітаміни', 215,
        '/images/vitamin-d3.jpg',
        'Вітамін D3 у зручному форматі'],

    [4, 'Зволожувальний крем', 'Догляд', 329,
        '/images/face-cream.jpg',
        'Для щоденного зволоження шкіри'],

    [5, 'Сонцезахисний крем SPF 50', 'Догляд', 459,
        '/images/spf-50.jpg',
        'Засіб для захисту шкіри від сонця'],

    [6, 'Міцелярна вода', 'Догляд', 199,
        '/images/micellar-water.jpg',
        'Делікатне очищення шкіри'],

    [7, 'Термометр', 'Медтехніка', 179,
        '/images/thermometer.jpg',
        'Цифровий термометр для дому'],

    [8, 'Автоматичний тонометр', 'Медтехніка', 1299,
        '/images/tonometer.jpg',
        'Прилад для вимірювання артеріального тиску'],

    [9, 'Пульсоксиметр', 'Медтехніка', 549,
        '/images/oximeter.jpg',
        'Компактний прилад для вимірювання SpO2'],

    [10, 'Набір пластирів', 'Перша допомога', 89,
        '/images/plasters.jpg',
        'Пластирі різних розмірів'],

    [11, 'Бинт стерильний', 'Перша допомога', 39,
        '/images/bandage.jpg',
        'Стерильний медичний бинт'],

    [12, 'Антисептик для рук', 'Перша допомога', 119,
        '/images/antiseptic.jpg',
        'Засіб для гігієни рук']
];

$pdo->beginTransaction();

$stmt = $pdo->prepare("
    INSERT INTO products
    (id, name, category, price, image, description)
    VALUES (?, ?, ?, ?, ?, ?)
    ON CONFLICT(id) DO UPDATE SET
        name = excluded.name,
        category = excluded.category,
        price = excluded.price,
        image = excluded.image,
        description = excluded.description
");

foreach ($products as $product) {
    $stmt->execute($product);
}

$pdo->commit();

echo "Database seeded successfully!" . PHP_EOL;
echo "Products added: " . count($products) . PHP_EOL;