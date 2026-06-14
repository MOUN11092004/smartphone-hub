<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Product.php';

$database = new Database();
$pdo = $database->connect();
$productModel = new Product($pdo);

// Lấy các tham số filter từ URL (GET)
$filters = [
    'search' => $_GET['search'] ?? '',
    'category_id' => $_GET['category_id'] ?? '',
    'min_price' => $_GET['min_price'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
    'sort' => $_GET['sort'] ?? ''
];

$products = $productModel->getAll($filters);
$categories = $productModel->getAllCategories();

$pageTitle = 'Danh sách sản phẩm';
include __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h1>Danh sách điện thoại</h1>
    <p>Tìm thấy <?= count($products) ?> sản phẩm phù hợp.</p>
</div>

<div class="shop-layout">
    <!-- BỘ LỌC -->
    <aside class="filter-box" id="filterBox">
        <h3>Bộ lọc sản phẩm</h3>
        <form action="<?= BASE_URL ?>views/products/list.php" method="GET">
            <?php if (!empty($filters['search'])): ?>
                <input type="hidden" name="search" value="<?= e($filters['search']) ?>">
            <?php endif; ?>

            <div class="filter-group">
                <label style="font-weight:700;margin-bottom:8px;">Hãng sản xuất</label>
                <label>
                    <input type="radio" name="category_id" value="" <?= empty($filters['category_id']) ? 'checked' : '' ?> onchange="this.form.submit()">
                    Tất cả
                </label>
                <?php foreach ($categories as $cat): ?>
                    <label>
                        <input type="radio" name="category_id" value="<?= $cat['id'] ?>"
                            <?= $filters['category_id'] == $cat['id'] ? 'checked' : '' ?> onchange="this.form.submit()">
                        <?= e($cat['name']) ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="filter-group">
                <label style="font-weight:700;margin-bottom:8px;">Khoảng giá (đ)</label>
                <div class="filter-price-inputs">
                    <input type="number" name="min_price" class="form-control" placeholder="Từ" value="<?= e($filters['min_price']) ?>">
                    <span>-</span>
                    <input type="number" name="max_price" class="form-control" placeholder="Đến" value="<?= e($filters['max_price']) ?>">
                </div>
            </div>

            <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>">
            <button type="submit" class="btn btn-primary btn-block">Áp dụng</button>
            <a href="<?= BASE_URL ?>views/products/list.php" class="btn btn-secondary btn-block" style="margin-top:8px;">Xóa lọc</a>
        </form>
    </aside>

    <!-- DANH SÁCH SẢN PHẨM -->
    <div>
        <div class="toolbar">
            <button class="btn btn-outline btn-sm" onclick="document.getElementById('filterBox').classList.toggle('show')" style="display:none" id="toggleFilterBtn">🔍 Bộ lọc</button>
            <form action="<?= BASE_URL ?>views/products/list.php" method="GET" id="sortForm" style="margin-left:auto;">
                <?php foreach ($filters as $key => $value): if ($key !== 'sort' && $value !== ''): ?>
                    <input type="hidden" name="<?= $key ?>" value="<?= e($value) ?>">
                <?php endif; endforeach; ?>
                <select name="sort" class="form-control" onchange="this.form.submit()">
                    <option value="">Sắp xếp: Mới nhất</option>
                    <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Giá: Thấp đến cao</option>
                    <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Giá: Cao đến thấp</option>
                </select>
            </form>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <div class="icon">📱</div>
                <h3>Không tìm thấy sản phẩm nào</h3>
                <p>Hãy thử thay đổi bộ lọc hoặc từ khóa tìm kiếm.</p>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $p): include __DIR__ . '/_card.php'; endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
@media (max-width: 992px) {
    #toggleFilterBtn { display: inline-flex !important; }
}
</style>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
