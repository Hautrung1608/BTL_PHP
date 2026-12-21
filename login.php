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

    if ($username === '' || $password === '') {
        $errors[] = 'Vui lòng nhập tên đăng nhập và mật khẩu.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password, role FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // chống session fixation
            $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']];
            flash('Xin chào ' . $user['username'] . '!');
            redirect('index.php');
        }
        $errors[] = 'Tên đăng nhập hoặc mật khẩu không đúng.';
    }
}

$pageTitle = 'Đăng nhập';
$content = function () use ($username) { ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" value="<?= e($username) ?>" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Đăng nhập</button>
    </form>
    <p class="text-center mt-3 mb-0">Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
<?php };
require __DIR__ . '/includes/auth_layout.php';
