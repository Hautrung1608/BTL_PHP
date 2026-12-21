<?php
// Quản lý tài khoản & phân quyền — chỉ admin
require __DIR__ . '/includes/auth.php';
require_admin();

$myId = (int)$_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    // Không cho tự hạ quyền / tự xóa mình để hệ thống luôn còn ít nhất 1 admin
    if ($id === $myId) {
        flash('Bạn không thể thay đổi quyền hoặc xóa chính tài khoản của mình.', 'danger');
        redirect('users.php');
    }

    if ($op === 'role') {
        $role = $_POST['role'] ?? '';
        if (!in_array($role, ['admin', 'user'], true)) {
            flash('Quyền không hợp lệ.', 'danger');
        } else {
            $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
            $stmt->execute([$role, $id]);
            flash('Đã cập nhật quyền tài khoản.');
        }
    } elseif ($op === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        flash('Đã xóa tài khoản.');
    }
    redirect('users.php');
}

$rows = $pdo->query('SELECT id, username, role, created_at FROM users ORDER BY id')->fetchAll();

$pageTitle = 'Tài khoản';
require __DIR__ . '/includes/header.php';
?>

<h3 class="mb-3">Quản lý tài khoản</h3>
<table class="table table-bordered table-hover bg-white align-middle">
    <thead class="table-primary">
    <tr><th>ID</th><th>Tên đăng nhập</th><th>Ngày tạo</th><th width="260">Quyền</th><th width="100">Xóa</th></tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $u): $isMe = (int)$u['id'] === $myId; ?>
        <tr>
            <td><?= e($u['id']) ?></td>
            <td><?= e($u['username']) ?> <?= $isMe ? '<span class="badge bg-secondary">Bạn</span>' : '' ?></td>
            <td><?= e(date('d/m/Y H:i', strtotime($u['created_at']))) ?></td>
            <td>
                <?php if ($isMe): ?>
                    <span class="badge bg-danger">admin</span>
                <?php else: ?>
                    <form method="post" class="d-flex gap-2 m-0">
                        <input type="hidden" name="op" value="role">
                        <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                        <select name="role" class="form-select form-select-sm">
                            <option value="user"  <?= $u['role'] === 'user'  ? 'selected' : '' ?>>user — chỉ xem</option>
                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin — toàn quyền</option>
                        </select>
                        <button class="btn btn-sm btn-primary">Lưu</button>
                    </form>
                <?php endif; ?>
            </td>
            <td>
                <?php if (!$isMe): ?>
                    <form method="post" class="m-0" onsubmit="return confirm('Xóa tài khoản <?= e($u['username']) ?>?')">
                        <input type="hidden" name="op" value="delete">
                        <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                        <button class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/includes/footer.php'; ?>
