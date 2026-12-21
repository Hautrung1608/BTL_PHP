<?php
require __DIR__ . '/config/db.php';

if (!empty($_SESSION['user'])) {
    redirect('index.php');
}

$errors   = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $errors[] = 'Tên đăng nhập gồm 3–50 ký tự: chữ không dấu, số hoặc dấu gạch dưới.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Mật khẩu nhập lại không khớp.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT 1 FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = 'Tên đăng nhập đã tồn tại.';
        }
    }

    if (!$errors) {
        // Tài khoản đầu tiên của hệ thống tự động là admin, các tài khoản sau là user
        $isFirst = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0;
        $role    = $isFirst ? 'admin' : 'user';

        $stmt = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);
        flash($isFirst
            ? 'Đăng ký thành công! Đây là tài khoản đầu tiên nên được cấp quyền quản trị (admin).'
            : 'Đăng ký thành công, hãy đăng nhập.');
        redirect('login.php');
    }
}

$pageTitle = 'Đăng ký';
$content = function () use ($username) { ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" value="<?= e($username) ?>" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nhập lại mật khẩu</label>
            <input type="password" name="confirm" class="form-control" minlength="6" required>
        </div>
        <button class="btn btn-success w-100">Đăng ký</button>
    </form>
    <p class="text-center mt-3 mb-0">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
<?php };
require __DIR__ . '/includes/auth_layout.php';
