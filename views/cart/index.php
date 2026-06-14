<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Cart.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();
$cartModel = new Cart($pdo);

$items = $cartModel->getByUser($_SESSION['user_id']);
$total = $cartModel->getTotal($_SESSION['user_id']);

$pageTitle = 'Giỏ hàng';
include __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h1>🛒 Giỏ hàng của bạn</h1>
    <p><?= count($items) ?> sản phẩm trong giỏ hàng.</p>
</div>

<?php if (empty($items)): ?>
    <div class="empty-state">
        <div class="icon">🛒</div>
        <h3>Giỏ hàng của bạn đang trống</h3>
        <p>Hãy khám phá các sản phẩm và thêm vào giỏ hàng.</p>
        <br>
        <a href="<?= BASE_URL ?>views/products/list.php" class="btn btn-primary">Mua sắm ngay</a>
    </div>
<?php else: ?>
    <div class="cart-layout">
        <div class="table-wrap">
            <?php foreach ($items as $item): ?>
                <div class="cart-item">
                    <div class="cart-item-image">
                        <?php if (!empty($item['thumbnail'])): ?>
                            <img src="<?= BASE_URL ?>uploads/products/<?= e($item['thumbnail']) ?>" alt="<?= e($item['name']) ?>" onerror="this.parentElement.innerHTML='📱'">
                        <?php else: ?>
                            📱
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="cart-item-name"><?= e($item['name']) ?></div>
                        <div class="cart-item-price"><?= formatPrice($item['price']) ?></div>
                    </div>

                    <form action="<?= BASE_URL ?>controllers/cart_controller.php?action=update" method="POST">
                        <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                        <div class="qty-selector">
                            <button type="button" onclick="stepQty(this, -1)">-</button>
                            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" onchange="this.form.submit()">
                            <button type="button" onclick="stepQty(this, 1)">+</button>
                        </div>
                    </form>

                    <div style="font-weight:700;color:var(--color-primary);">
                        <?= formatPrice($item['price'] * $item['quantity']) ?>
                    </div>

                    <a href="<?= BASE_URL ?>controllers/cart_controller.php?action=remove&cart_id=<?= $item['cart_id'] ?>"
                       class="btn btn-danger btn-sm" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">Xóa</a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Tổng kết -->
        <div class="cart-summary">
            <h3 style="margin-bottom:16px;">Tổng cộng</h3>
            <div class="cart-summary-row">
                <span>Tạm tính</span>
                <span><?= formatPrice($total) ?></span>
            </div>
            <div class="cart-summary-row">
                <span>Phí vận chuyển</span>
                <span style="color:var(--color-success);">Miễn phí</span>
            </div>
            <div class="cart-summary-row total">
                <span>Tổng tiền</span>
                <span class="amount"><?= formatPrice($total) ?></span>
            </div>
            <a href="<?= BASE_URL ?>views/orders/checkout.php" class="btn btn-primary btn-block">Tiến hành đặt hàng</a>
        </div>
    </div>
<?php endif; ?>

<script>
function stepQty(button, delta) {
    const input = button.parentElement.querySelector('input[type=number]');
    let val = parseInt(input.value) + delta;
    const max = parseInt(input.max);
    if (val < 1) val = 1;
    if (val > max) val = max;
    if (val !== parseInt(input.value)) {
        input.value = val;
        input.form.submit();
    }
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
