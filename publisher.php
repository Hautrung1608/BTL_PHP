<?php
require __DIR__ . '/includes/auth.php';

$action = $_GET['action'] ?? 'list';

// Ai cũng xem được danh sách; chỉ admin được thêm / sửa / xóa
if ($action !== 'list' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_admin('publisher.php');
}
$errors = [];
$item   = ['id' => '', 'name' => '', 'email' => ''];

// ===== Xử lý POST: thêm / sửa / xóa =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';

    if ($op === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM publisher WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        flash('Đã xóa nhà xuất bản.');
        redirect('publisher.php');
    }

    $item = [
        'id'    => (int)($_POST['id'] ?? 0),
        'name'  => trim($_POST['name'] ?? ''),
        'email' => strtolower(trim($_POST['email'] ?? '')),
    ];
    if ($item['name'] === '') {
        $errors[] = 'Tên nhà xuất bản không được để trống.';
    }
    // Email bắt buộc dạng nxb + tên (chữ thường không dấu/số) + @gmail.com, vd: nxbtre@gmail.com
    if ($item['email'] !== '' && !preg_match('/^nxb[a-z0-9]+@gmail\.com$/', $item['email'])) {
        $errors[] = 'Email phải có dạng nxb + tên + @gmail.com (vd: nxbtre@gmail.com), viết liền, không dấu.';
    }

    if (!$errors) {
        if ($item['id']) {
            $stmt = $pdo->prepare('UPDATE publisher SET name = ?, email = ? WHERE id = ?');
            $stmt->execute([$item['name'], $item['email'], $item['id']]);
            flash('Cập nhật nhà xuất bản thành công.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO publisher (name, email) VALUES (?, ?)');
            $stmt->execute([$item['name'], $item['email']]);
            flash('Thêm nhà xuất bản thành công.');
        }
        redirect('publisher.php');
    }
    $action = $item['id'] ? 'edit' : 'create';
}

// ===== Lấy dữ liệu để sửa =====
if ($action === 'edit' && !$errors) {
    $stmt = $pdo->prepare('SELECT * FROM publisher WHERE id = ?');
    $stmt->execute([(int)($_GET['id'] ?? 0)]);
    $item = $stmt->fetch();
    if (!$item) {
        flash('Không tìm thấy nhà xuất bản.', 'danger');
        redirect('publisher.php');
    }
}

$pageTitle = 'Nhà xuất bản';
require __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'create' || $action === 'edit'): ?>
    <h3><?= $action === 'edit' ? 'Sửa nhà xuất bản' : 'Thêm nhà xuất bản' ?></h3>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-danger"><?= e($err) ?></div>
    <?php endforeach; ?>
    <form method="post" class="card card-body">
        <input type="hidden" name="op" value="save">
        <input type="hidden" name="id" value="<?= e($item['id']) ?>">
        <div class="mb-3">
            <label class="form-label">Tên nhà xuất bản *</label>
            <input type="text" name="name" class="form-control" value="<?= e($item['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="text" name="email" class="form-control" value="<?= e($item['email']) ?>"
                   placeholder="nxbtre@gmail.com" pattern="[Nn][Xx][Bb][A-Za-z0-9]+@[Gg][Mm][Aa][Ii][Ll]\.[Cc][Oo][Mm]"
                   title="Dạng nxb + tên + @gmail.com, vd: nxbtre@gmail.com">
            <div class="form-text">Dạng: <code>nxb</code> + tên (không dấu, viết liền) + <code>@gmail.com</code></div>
        </div>
        <div>
            <button class="btn btn-primary">Lưu</button>
            <a href="publisher.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>

<?php else:
    $rows = $pdo->query(
        'SELECT p.*, COUNT(b.id) AS book_count
         FROM publisher p LEFT JOIN book b ON b.author_id = p.id
         GROUP BY p.id ORDER BY p.id'
    )->fetchAll();
?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Danh sách nhà xuất bản</h3>
        <?php if (is_admin()): ?><a href="publisher.php?action=create" class="btn btn-success">+ Thêm nhà xuất bản</a><?php endif; ?>
    </div>
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-primary">
        <tr><th>ID</th><th>Tên</th><th>Email</th><th>Số sách</th><?php if (is_admin()): ?><th width="150">Thao tác</th><?php endif; ?></tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['id']) ?></td>
                <td><?= e($r['name']) ?></td>
                <td><?= e($r['email']) ?></td>
                <td><?= e($r['book_count']) ?></td>
                <?php if (is_admin()): ?><td>
                    <a href="publisher.php?action=edit&id=<?= e($r['id']) ?>" class="btn btn-sm btn-warning">Sửa</a>
                    <form method="post" class="d-inline" onsubmit="return confirm('Xóa nhà xuất bản này?')">
                        <input type="hidden" name="op" value="delete">
                        <input type="hidden" name="id" value="<?= e($r['id']) ?>">
                        <button class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td><?php endif; ?>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
            <tr><td colspan="<?= is_admin() ? 5 : 4 ?>" class="text-center text-muted">Chưa có nhà xuất bản nào.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
