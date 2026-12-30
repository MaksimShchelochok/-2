<?php
ini_set('display_errors', '0');
session_name('coffeediaryrk2');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");

require __DIR__ . '/db.php';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function price($amount) {
    return number_format($amount, 0, ',', ' ') . ' ₽';
}

function redirectTo($url) {
    header('Location: ' . $url, true, 303);
    exit;
}

function requireUser() {
    if (empty($_SESSION['user_id'])) redirectTo('login.php');
}

function field($name) {
    return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
}

// Скрытое поле подтверждает, что запрос отправлен из формы магазина.
$_SESSION['csrf'] ??= bin2hex(random_bytes(24));
function token() {
    echo '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}

$userId = $_SESSION['user_id'] ?? null;
$page = basename($_SERVER['SCRIPT_NAME']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], field('csrf'))) {
        http_response_code(403);
        exit('<meta charset="utf-8">Обновите страницу и повторите действие.');
    }
    if (field('action') === 'logout') {
        $_SESSION = [];
        session_destroy();
        redirectTo('index.php');
    }
}
