<?php

require_once __DIR__ . '/connection.php';

$pdo->exec("PRAGMA foreign_keys = ON");

// Таблиця товарів
$pdo->exec("
    CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        category TEXT NOT NULL,
        price REAL NOT NULL,
        image TEXT NOT NULL,
        description TEXT
    )
");

// Таблиця замовлень
$pdo->exec("
    CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        customer_name TEXT NOT NULL,
        phone TEXT NOT NULL,
        delivery TEXT NOT NULL,
        address TEXT,
        comment TEXT,
        total REAL NOT NULL CHECK(total >= 0),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Таблиця складу замовлень
$pdo->exec("
    CREATE TABLE IF NOT EXISTS order_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id INTEGER NOT NULL,
        product_id INTEGER NOT NULL,
        quantity INTEGER NOT NULL CHECK(quantity > 0),
        price REAL NOT NULL CHECK(price >= 0),

        FOREIGN KEY (order_id)
            REFERENCES orders(id)
            ON DELETE CASCADE,

        FOREIGN KEY (product_id)
            REFERENCES products(id)
    )
");

echo "All database tables created successfully!";