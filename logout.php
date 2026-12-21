<?php
require __DIR__ . '/config/db.php';

// Chỉ đăng xuất qua POST để tránh bị đăng xuất bởi link/ảnh từ trang khác
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
    session_start();
    flash('Bạn đã đăng xuất.');
}
redirect('login.php');
