<?php

require_once __DIR__ . '/connection.php';

$columns = $pdo->query(
    "PRAGMA table_info(orders)"
)->fetchAll(PDO::FETCH_ASSOC);

$columnNames = array_column($columns, 'name');

if (!in_array('comment', $columnNames, true)) {
    $pdo->exec(
        "ALTER TABLE orders ADD COLUMN comment TEXT"
    );

    echo "Comment column added successfully!";
} else {
    echo "Comment column already exists!";
}