<?php
require __DIR__ . '/includes/auth.php';

$action = $_GET['action'] ?? 'list';

// Ai cũng xem được danh sách; chỉ admin được thêm / sửa / xóa
if ($action !== 'list' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_admin('category.php');
}
$errors = [];
$item   = ['id' => '', 'name' => '', 'description' => ''];

// ===== Xử lý POST: thêm / sửa / xóa =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';

    if ($op === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM category WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        flash('Đã xóa thể loại.');
        redirect('category.php');
    }

    $item = [
        'id'          => (int)($_POST['id'] ?? 0),
        'name'        => trim($_POST['name'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
    ];
    if ($item['name'] === '') {
        $errors[] = 'Tên thể loại không được để trống.';
    }

    if (!$errors) {
        if ($item['id']) {
            $stmt = $pdo->prepare('UPDATE category SET name = ?, description = ? WHERE id = ?');
            $stmt->execute([$item['name'], $item['description'], $item['id']]);
            flash('Cập nhật thể loại thành công.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO category (name, description) VALUES (?, ?)');
            $stmt->execute([$item['name'], $item['description']]);
            flash('Thêm thể loại thành công.');
        }
        redirect('category.php');
    }
    $action = $item['id'] ? 'edit' : 'create';
}

// ===== Lấy dữ liệu để sửa =====
if ($action === 'edit' && !$errors) {
    $stmt = $pdo->prepare('SELECT * FROM category WHERE id = ?');
    $stmt->execute([(int)($_GET['id'] ?? 0)]);
    $item = $stmt->fetch();
    if (!$item) {
        flash('Không tìm thấy thể loại.', 'danger');
        redirect('category.php');
    }
}

$pageTitle = 'Thể loại';
require __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'create' || $action === 'edit'): ?>
    <h3><?= $action === 'edit' ? 'Sửa thể loại' : 'Thêm thể loại' ?></h3>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-danger"><?= e($err) ?></div>
    <?php endforeach; ?>
    <form method="post" class="card card-body">
        <input type="hidden" name="op" value="save">
        <input type="hidden" name="id" value="<?= e($item['id']) ?>">
        <div class="mb-3">
            <label class="form-label">Tên thể loại *</label>
            <input type="text" name="name" class="form-control" value="<?= e($item['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="3"><?= e($item['description']) ?></textarea>
        </div>
        <div>
            <button class="btn btn-primary">Lưu</button>
            <a href="category.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>

<?php else:
    $rows = $pdo->query(
        'SELECT c.*, COUNT(b.id) AS book_count
         FROM category c LEFT JOIN book b ON b.category_id = c.id
         GROUP BY c.id ORDER BY c.id'
    )->fetchAll();
?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Danh sách thể loại</h3>
        <?php if (is_admin()): ?><a href="category.php?action=create" class="btn btn-success">+ Thêm thể loại</a><?php endif; ?>
    </div>
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-primary">
        <tr><th>ID</th><th>Tên</th><th>Mô tả</th><th>Số sách</th><?php if (is_admin()): ?><th width="150">Thao tác</th><?php endif; ?></tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['id']) ?></td>
                <td><?= e($r['name']) ?></td>
                <td><?= e($r['description']) ?></td>
                <td><?= e($r['book_count']) ?></td>
                <?php if (is_admin()): ?><td>
                    <a href="category.php?action=edit&id=<?= e($r['id']) ?>" class="btn btn-sm btn-warning">Sửa</a>
                    <form method="post" class="d-inline" onsubmit="return confirm('Xóa thể loại này? Các sách thuộc thể loại sẽ không còn thể loại.')">
                        <input type="hidden" name="op" value="delete">
                        <input type="hidden" name="id" value="<?= e($r['id']) ?>">
                        <button class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td><?php endif; ?>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
            <tr><td colspan="<?= is_admin() ? 5 : 4 ?>" class="text-center text-muted">Chưa có thể loại nào.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
