<?php
// Thêm / sửa / xóa sách. Danh sách + tìm kiếm nằm ở index.php
require __DIR__ . '/includes/auth.php';
require_admin(); // chỉ admin được thêm / sửa / xóa sách

$action = $_GET['action'] ?? 'create';
$errors = [];
$item   = ['id' => '', 'title' => '', 'author_id' => '', 'category_id' => '', 'quantity' => 0, 'price' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';

    if ($op === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM book WHERE id = ?');
        $stmt->execute([(int)$_POST['id']]);
        flash('Đã xóa sách.');
        redirect('index.php');
    }

    $item = [
        'id'          => (int)($_POST['id'] ?? 0),
        'title'       => trim($_POST['title'] ?? ''),
        'author_id'   => ($_POST['author_id'] ?? '') !== '' ? (int)$_POST['author_id'] : null,
        'category_id' => ($_POST['category_id'] ?? '') !== '' ? (int)$_POST['category_id'] : null,
        'quantity'    => $_POST['quantity'] ?? '',
        'price'       => $_POST['price'] ?? '',
    ];
    if ($item['title'] === '') {
        $errors[] = 'Tiêu đề không được để trống.';
    }
    if (filter_var($item['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $errors[] = 'Số lượng phải là số nguyên >= 0.';
    }
    if (!is_numeric($item['price']) || $item['price'] < 0) {
        $errors[] = 'Giá phải là số >= 0.';
    }

    if (!$errors) {
        $params = [$item['title'], $item['author_id'], $item['category_id'], (int)$item['quantity'], $item['price']];
        if ($item['id']) {
            $params[] = $item['id'];
            $stmt = $pdo->prepare('UPDATE book SET title = ?, author_id = ?, category_id = ?, quantity = ?, price = ? WHERE id = ?');
            $stmt->execute($params);
            flash('Cập nhật sách thành công.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO book (title, author_id, category_id, quantity, price) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute($params);
            flash('Thêm sách thành công.');
        }
        redirect('index.php');
    }
    $action = $item['id'] ? 'edit' : 'create';
}

if ($action === 'edit' && !$errors) {
    $stmt = $pdo->prepare('SELECT * FROM book WHERE id = ?');
    $stmt->execute([(int)($_GET['id'] ?? 0)]);
    $item = $stmt->fetch();
    if (!$item) {
        flash('Không tìm thấy sách.', 'danger');
        redirect('index.php');
    }
}

$categories = $pdo->query('SELECT id, name FROM category ORDER BY name')->fetchAll();
$publishers = $pdo->query('SELECT id, name FROM publisher ORDER BY name')->fetchAll();

$pageTitle = $action === 'edit' ? 'Sửa sách' : 'Thêm sách';
require __DIR__ . '/includes/header.php';
?>

<h3><?= e($pageTitle) ?></h3>
<?php foreach ($errors as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="card card-body">
    <input type="hidden" name="op" value="save">
    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
    <div class="mb-3">
        <label class="form-label">Tiêu đề *</label>
        <input type="text" name="title" class="form-control" value="<?= e($item['title']) ?>" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nhà xuất bản</label>
            <select name="author_id" class="form-select">
                <option value="">-- Chọn --</option>
                <?php foreach ($publishers as $p): ?>
                    <option value="<?= e($p['id']) ?>" <?= (string)$p['id'] === (string)$item['author_id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Thể loại</label>
            <select name="category_id" class="form-select">
                <option value="">-- Chọn --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e($c['id']) ?>" <?= (string)$c['id'] === (string)$item['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Số lượng</label>
            <input type="number" name="quantity" min="0" class="form-control" value="<?= e($item['quantity']) ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Giá (VNĐ)</label>
            <input type="number" name="price" min="0" step="1000" class="form-control" value="<?= e($item['price']) ?>">
        </div>
    </div>
    <div>
        <button class="btn btn-primary">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
