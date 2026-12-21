<?php
// Cấu hình kết nối MySQL — sửa lại cho phù hợp với máy của bạn
const DB_HOST = 'localhost';
const DB_PORT = 3308; // XAMPP trên máy này chạy MySQL ở cổng 3308
const DB_NAME = 'book_store';
const DB_USER = 'root';
const DB_PASS = '';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Không kết nối được CSDL: ' . htmlspecialchars($e->getMessage()));
}

// Escape dữ liệu khi in ra HTML
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// Thông báo flash qua session
function flash(?string $msg = null, string $type = 'success')
{
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
