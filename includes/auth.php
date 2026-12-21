<?php
// Nhúng file này ở đầu các trang cần đăng nhập
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['user'])) {
    flash('Vui lòng đăng nhập để tiếp tục.', 'warning');
    redirect('login.php');
}

// Đọc lại tài khoản từ CSDL mỗi request để quyền thay đổi có hiệu lực ngay
// (và tài khoản bị xóa sẽ bị đăng xuất)
$stmt = $pdo->prepare('SELECT id, username, role FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user']['id']]);
$currentUser = $stmt->fetch();
if (!$currentUser) {
    $_SESSION = [];
    flash('Tài khoản không còn tồn tại.', 'danger');
    redirect('login.php');
}
$_SESSION['user'] = $currentUser;

function is_admin(): bool
{
    return ($_SESSION['user']['role'] ?? '') === 'admin';
}

// Chặn người không phải admin
function require_admin(string $back = 'index.php'): void
{
    if (!is_admin()) {
        flash('Bạn không có quyền thực hiện thao tác này.', 'danger');
        redirect($back);
    }
}
