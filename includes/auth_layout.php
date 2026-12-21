<?php
// Khung giao diện cho trang đăng nhập / đăng ký. Cần biến $pageTitle và $content (callable)
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="max-width: 420px; margin-top: 8vh;">
    <h2 class="text-center mb-4">📚 Quản lý sách</h2>
    <?php if ($f = flash()): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
    <?php endif; ?>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-danger"><?= e($err) ?></div>
    <?php endforeach; ?>
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="card-title mb-3"><?= e($pageTitle) ?></h4>
            <?php $content(); ?>
        </div>
    </div>
</div>
</body>
</html>
