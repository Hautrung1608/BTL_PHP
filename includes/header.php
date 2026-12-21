<?php $current = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Quản lý sách') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">📚 Quản lý sách</a>
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link <?= $current === 'index.php' || $current === 'book.php' ? 'active' : '' ?>" href="index.php">Sách</a></li>
            <li class="nav-item"><a class="nav-link <?= $current === 'category.php' ? 'active' : '' ?>" href="category.php">Thể loại</a></li>
            <li class="nav-item"><a class="nav-link <?= $current === 'publisher.php' ? 'active' : '' ?>" href="publisher.php">Nhà xuất bản</a></li>
            <?php if (is_admin()): ?>
                <li class="nav-item"><a class="nav-link <?= $current === 'users.php' ? 'active' : '' ?>" href="users.php">Tài khoản</a></li>
            <?php endif; ?>
        </ul>
        <div class="ms-auto d-flex align-items-center text-white">
            <span class="me-3">👤 <?= e($_SESSION['user']['username']) ?>
                <span class="badge <?= is_admin() ? 'bg-danger' : 'bg-light text-dark' ?>"><?= e($_SESSION['user']['role']) ?></span>
            </span>
            <form method="post" action="logout.php" class="m-0">
                <button class="btn btn-sm btn-outline-light">Đăng xuất</button>
            </form>
        </div>
    </div>
</nav>
<div class="container">
<?php if ($f = flash()): ?>
    <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show">
        <?= e($f['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
