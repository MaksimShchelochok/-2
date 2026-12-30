<?php
// Файл SQLite находится за пределами открытой папки public.
$folder = dirname(__DIR__) . '/.data';
if (!is_dir($folder)) {
    mkdir($folder, 0700, true);
}
$db = new PDO('sqlite:' . $folder . '/shop.sqlite');
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('PRAGMA foreign_keys = ON');
$db->exec('PRAGMA busy_timeout = 5000');

$db->exec('CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY, title TEXT, category TEXT, price INTEGER,
    stock INTEGER, brief TEXT, description TEXT, specs TEXT
)');
$db->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY, login TEXT UNIQUE NOT NULL, password_hash TEXT NOT NULL
)');
$db->exec('CREATE TABLE IF NOT EXISTS purchases (
    user_id INTEGER REFERENCES users(id), product_id INTEGER REFERENCES products(id),
    PRIMARY KEY (user_id, product_id)
)');
$db->exec('CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY, user_id INTEGER REFERENCES users(id),
    subject TEXT NOT NULL, body TEXT NOT NULL, created_at TEXT DEFAULT CURRENT_TIMESTAMP
)');

// При первом запуске заполняем каталог.
if ($db->query('SELECT COUNT(*) FROM products')->fetchColumn() == 0) {
    $rows = require __DIR__ . '/products.php';
    $db->beginTransaction();
    $insert = $db->prepare('INSERT OR IGNORE INTO products
        (id, title, category, price, stock, brief, description, specs) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($rows as $product) {
        $product[7] = json_encode($product[7], JSON_UNESCAPED_UNICODE);
        $insert->execute($product);
    }
    $db->commit();
}
