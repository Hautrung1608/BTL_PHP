<?php
// Hiển thị toàn bộ sách + tìm kiếm theo tiêu đề và khoảng giá
require __DIR__ . '/includes/auth.php';

$keyword  = trim($_GET['keyword'] ?? '');
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';

$sql = 'SELECT b.*, c.name AS category_name, p.name AS publisher_name
        FROM book b
        LEFT JOIN category  c ON c.id = b.category_id
        LEFT JOIN publisher p ON p.id = b.author_id
        WHERE 1 = 1';
$params = [];

if ($keyword !== '') {
    $sql .= ' AND b.title LIKE ?';
    $params[] = '%' . $keyword . '%';
}
if ($minPrice !== '' && is_numeric($minPrice)) {
    $sql .= ' AND b.price >= ?';
    $params[] = $minPrice;
}
if ($maxPrice !== '' && is_numeric($maxPrice)) {
    $sql .= ' AND b.price <= ?';
    $params[] = $maxPrice;
}
$sql .= ' ORDER BY b.id';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$isSearching = $keyword !== '' || $minPrice !== '' || $maxPrice !== '';

$pageTitle = 'Danh sách sách';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Danh sách sách</h3>
    <?php if (is_admin()): ?><a href="book.php?action=create" class="btn btn-success">+ Thêm sách</a><?php endif; ?>
</div>

<form method="get" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Tiêu đề</label>
            <input type="text" name="keyword" class="form-control" placeholder="Nhập tiêu đề sách..." value="<?= e($keyword) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Giá từ</label>
            <input type="number" name="min_price" min="0" class="form-control" value="<?= e($minPrice) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Giá đến</label>
            <input type="number" name="max_price" min="0" class="form-control" value="<?= e($maxPrice) ?>">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary">🔍 Tìm kiếm</button>
            <a href="index.php" class="btn btn-outline-secondary">Hiện tất cả</a>
        </div>
    </div>
</form>

<?php if ($isSearching): ?>
    <p class="text-muted">Tìm thấy <strong><?= count($books) ?></strong> sách.</p>
<?php endif; ?>

<table class="table table-bordered table-hover bg-white">
    <thead class="table-primary">
    <tr>
        <th>ID</th><th>Tiêu đề</th><th>Nhà xuất bản</th><th>Thể loại</th>
        <th class="text-end">Số lượng</th><th class="text-end">Giá (VNĐ)</th><?php if (is_admin()): ?><th width="150">Thao tác</th><?php endif; ?>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($books as $b): ?>
        <tr>
            <td><?= e($b['id']) ?></td>
            <td><?= e($b['title']) ?></td>
            <td><?= e($b['publisher_name'] ?? '—') ?></td>
            <td><?= e($b['category_name'] ?? '—') ?></td>
            <td class="text-end"><?= e($b['quantity']) ?></td>
            <td class="text-end"><?= number_format((float)$b['price'], 0, ',', '.') ?></td>
            <?php if (is_admin()): ?><td>
                <a href="book.php?action=edit&id=<?= e($b['id']) ?>" class="btn btn-sm btn-warning">Sửa</a>
                <form method="post" action="book.php" class="d-inline" onsubmit="return confirm('Xóa sách này?')">
                    <input type="hidden" name="op" value="delete">
                    <input type="hidden" name="id" value="<?= e($b['id']) ?>">
                    <button class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td><?php endif; ?>
        </tr>
    <?php endforeach; ?>
    <?php if (!$books): ?>
        <tr><td colspan="<?= is_admin() ? 7 : 6 ?>" class="text-center text-muted">Không có sách nào.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/includes/footer.php'; ?>
