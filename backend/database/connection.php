<?php

$databasePath = __DIR__ . '/pharmacare.sqlite';

$pdo = new PDO('sqlite:' . $databasePath);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

$pdo->setAttribute(
    PDO::ATTR_DEFAULT_FETCH_MODE,
    PDO::FETCH_ASSOC
);