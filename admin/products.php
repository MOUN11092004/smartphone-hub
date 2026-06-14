<?php
/**
 * admin/products.php
 * Quản lý sản phẩm: danh sách, thêm, sửa, xóa
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';

requireAdmin();

$database = new Database();
$pdo = $database->connect();
$productModel = new Product($pdo);

$action = $_GET['action'] ?? 'list';
$categories = $productModel->getAllCategories();

$editProduct = null;
if ($action === 'edit') {
    $editProduct = $productModel->getById((int)($_GET['id'] ?? 0));
    if (!$editProduct) {
        redirectWithMessage(BASE_URL . 'admin/products.php', 'Sản phẩm không tồn tại.', 'error');
    }
}

$products = $productModel->getAll();

$pageTitle = 'Quản lý sản phẩm';
include __DIR__ . '/views/_header.php';
?>

<div class="admin-toolbar">
    <div>
        <h1>📱 Quản lý sản phẩm</h1>
        <p style="color:var(--color-gray);font-size:14px;">Tổng số: <?= count($products) ?> sản phẩm</p>
    </div>
    <?php if ($action === 'list'): ?>
        <a href="<?= BASE_URL ?>admin/products.php?action=add" class="btn btn-primary">+ Thêm sản phẩm</a>
    <?php else: ?>
        <a href="<?= BASE_URL ?>admin/products.php" class="btn btn-secondary">&larr; Quay lại danh sách</a>
    <?php endif; ?>
</div>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <!-- FORM THÊM / SỬA SẢN PHẨM -->
    <div class="form-card" style="max-width:100%;">
        <h2><?= $action === 'edit' ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h2>

        <form action="<?= BASE_URL ?>admin/controllers/product_admin_controller.php?action=<?= $action === 'edit' ? 'update' : 'create' ?>"
              method="POST" enctype="multipart/form-data">

            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?= $editProduct['id'] ?>">
            <?php endif; ?>

            <div class="spec-list" style="border:none;padding:0;">
                <div class="form-group">
                    <label>Tên sản phẩm *</label>
                    <input type="text" name="name" class="form-control" value="<?= e($editProduct['name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Hãng (danh mục) *</label>
                    <select name="category_id" class="form-control" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($editProduct['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Giá gốc (đ) *</label>
                    <input type="number" name="price" class="form-control" value="<?= e($editProduct['price'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Giá khuyến mãi (đ)</label>
                    <input type="number" name="sale_price" class="form-control" value="<?= e($editProduct['sale_price'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Số lượng trong kho *</label>
                    <input type="number" name="stock" class="form-control" value="<?= e($editProduct['stock'] ?? 0) ?>" required>
                </div>

                <div class="form-group">
                    <label>Ảnh đại diện <?= $action === 'edit' ? '(để trống nếu giữ ảnh cũ)' : '' ?></label>
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    <?php if (!empty($editProduct['thumbnail'])): ?>
                        <img src="<?= BASE_URL ?>uploads/products/<?= e($editProduct['thumbnail']) ?>" style="width:60px;margin-top:8px;border-radius:8px;" onerror="this.style.display='none'">
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>CPU</label>
                    <input type="text" name="cpu" class="form-control" value="<?= e($editProduct['cpu'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>RAM</label>
                    <input type="text" name="ram" class="form-control" value="<?= e($editProduct['ram'] ?? '') ?>" placeholder="VD: 8GB">
                </div>

                <div class="form-group">
                    <label>Bộ nhớ</label>
                    <input type="text" name="storage" class="form-control" value="<?= e($editProduct['storage'] ?? '') ?>" placeholder="VD: 256GB">
                </div>

                <div class="form-group">
                    <label>Camera</label>
                    <input type="text" name="camera" class="form-control" value="<?= e($editProduct['camera'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Pin</label>
                    <input type="text" name="battery" class="form-control" value="<?= e($editProduct['battery'] ?? '') ?>" placeholder="VD: 5000mAh">
                </div>

                <div class="form-group">
                    <label>Màn hình</label>
                    <input type="text" name="screen" class="form-control" value="<?= e($editProduct['screen'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Hệ điều hành</label>
                    <input type="text" name="os" class="form-control" value="<?= e($editProduct['os'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Nhu cầu sử dụng (phục vụ tư vấn)</label>
                    <input type="text" name="usage_tags" class="form-control" value="<?= e($editProduct['usage_tags'] ?? '') ?>"
                           placeholder="gaming,camera,pin_trau,van_phong,cao_cap (cách nhau bởi dấu phẩy)">
                </div>
            </div>

            <div class="form-group">
                <label>Mô tả sản phẩm</label>
                <textarea name="description" class="form-control" rows="4"><?= e($editProduct['description'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary"><?= $action === 'edit' ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm' ?></button>
        </form>
    </div>

<?php else: ?>
    <!-- DANH SÁCH SẢN PHẨM -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Hãng</th>
                    <th>Giá</th>
                    <th>Kho</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td class="thumb-cell">
                            <?php if (!empty($p['thumbnail'])): ?>
                                <img src="<?= BASE_URL ?>uploads/products/<?= e($p['thumbnail']) ?>" alt="" onerror="this.style.display='none'">
                            <?php else: ?>
                                📱
                            <?php endif; ?>
                        </td>
                        <td><?= e($p['name']) ?></td>
                        <td><?= e($p['category_name']) ?></td>
                        <td>
                            <?= formatPrice($p['sale_price'] ?: $p['price']) ?>
                            <?php if ($p['sale_price']): ?>
                                <br><span class="price-original"><?= formatPrice($p['price']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= $p['stock'] ?></td>
                        <td style="display:flex;gap:8px;">
                            <a href="<?= BASE_URL ?>admin/products.php?action=edit&id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Sửa</a>
                            <a href="<?= BASE_URL ?>admin/controllers/product_admin_controller.php?action=delete&id=<?= $p['id'] ?>"
                               class="btn btn-danger btn-sm" onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/views/_footer.php'; ?>
