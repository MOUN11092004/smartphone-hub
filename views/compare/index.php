<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Product.php';

$database = new Database();
$pdo = $database->connect();
$productModel = new Product($pdo);

$allProducts = $productModel->getAll();

$id1 = $_GET['id1'] ?? '';
$id2 = $_GET['id2'] ?? '';

$compareProducts = [];
if (!empty($id1) && !empty($id2)) {
    $compareProducts = $productModel->getForCompare($id1, $id2);
}

$pageTitle = 'So sánh điện thoại';
include __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h1>⚖️ So sánh điện thoại</h1>
    <p>Chọn 2 chiếc điện thoại để so sánh thông số kỹ thuật và giá cả.</p>
</div>

<form action="<?= BASE_URL ?>views/compare/index.php" method="GET">
    <div class="compare-select-bar">
        <select name="id1" class="form-control" required>
            <option value="">-- Chọn điện thoại thứ 1 --</option>
            <?php foreach ($allProducts as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $id1 == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <select name="id2" class="form-control" required>
            <option value="">-- Chọn điện thoại thứ 2 --</option>
            <?php foreach ($allProducts as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $id2 == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary">So sánh</button>
    </div>
</form>

<?php if (count($compareProducts) === 2):
    // Đảm bảo thứ tự đúng theo id1, id2 đã chọn
    if ($compareProducts[0]['id'] != $id1) {
        $compareProducts = array_reverse($compareProducts);
    }
    [$p1, $p2] = $compareProducts;
    $hasSale1 = !empty($p1['sale_price']) && $p1['sale_price'] < $p1['price'];
    $hasSale2 = !empty($p2['sale_price']) && $p2['sale_price'] < $p2['price'];
?>
    <div class="table-wrap">
        <table class="compare-table">
            <thead>
                <tr>
                    <th>Thông số</th>
                    <th class="compare-product-header">
                        <div class="compare-thumb">
                            <?php if (!empty($p1['thumbnail'])): ?>
                                <img src="<?= BASE_URL ?>uploads/products/<?= e($p1['thumbnail']) ?>" alt="" onerror="this.parentElement.innerHTML='📱'">
                            <?php else: ?>📱<?php endif; ?>
                        </div>
                        <?= e($p1['name']) ?>
                    </th>
                    <th class="compare-product-header">
                        <div class="compare-thumb">
                            <?php if (!empty($p2['thumbnail'])): ?>
                                <img src="<?= BASE_URL ?>uploads/products/<?= e($p2['thumbnail']) ?>" alt="" onerror="this.parentElement.innerHTML='📱'">
                            <?php else: ?>📱<?php endif; ?>
                        </div>
                        <?= e($p2['name']) ?>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Giá</td>
                    <td><strong style="color:var(--color-primary);"><?= formatPrice($hasSale1 ? $p1['sale_price'] : $p1['price']) ?></strong></td>
                    <td><strong style="color:var(--color-primary);"><?= formatPrice($hasSale2 ? $p2['sale_price'] : $p2['price']) ?></strong></td>
                </tr>
                <tr><td>CPU</td><td><?= e($p1['cpu']) ?></td><td><?= e($p2['cpu']) ?></td></tr>
                <tr><td>RAM</td><td><?= e($p1['ram']) ?></td><td><?= e($p2['ram']) ?></td></tr>
                <tr><td>Bộ nhớ</td><td><?= e($p1['storage']) ?></td><td><?= e($p2['storage']) ?></td></tr>
                <tr><td>Camera</td><td><?= e($p1['camera']) ?></td><td><?= e($p2['camera']) ?></td></tr>
                <tr><td>Pin</td><td><?= e($p1['battery']) ?></td><td><?= e($p2['battery']) ?></td></tr>
                <tr><td>Màn hình</td><td><?= e($p1['screen']) ?></td><td><?= e($p2['screen']) ?></td></tr>
                <tr><td>Hệ điều hành</td><td><?= e($p1['os']) ?></td><td><?= e($p2['os']) ?></td></tr>
                <tr>
                    <td></td>
                    <td><a href="<?= BASE_URL ?>views/products/detail.php?slug=<?= e($p1['slug']) ?>" class="btn btn-outline btn-sm">Xem chi tiết</a></td>
                    <td><a href="<?= BASE_URL ?>views/products/detail.php?slug=<?= e($p2['slug']) ?>" class="btn btn-outline btn-sm">Xem chi tiết</a></td>
                </tr>
            </tbody>
        </table>
    </div>
<?php elseif (!empty($id1) || !empty($id2)): ?>
    <div class="alert alert-info">Vui lòng chọn đủ 2 sản phẩm để so sánh.</div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
