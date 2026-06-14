<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Cart.php';
require_once __DIR__ . '/../../models/User.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();
$cartModel = new Cart($pdo);
$userModel = new User($pdo);

$items = $cartModel->getByUser($_SESSION['user_id']);
$total = $cartModel->getTotal($_SESSION['user_id']);
$user = $userModel->findById($_SESSION['user_id']);

if (empty($items)) {
    redirectWithMessage(BASE_URL . 'views/cart/index.php', 'Giỏ hàng của bạn đang trống.', 'error');
}

$pageTitle = 'Đặt hàng';
include __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h1>Thông tin đặt hàng</h1>
    <p>Vui lòng kiểm tra thông tin trước khi xác nhận đặt hàng.</p>
</div>

<div class="cart-layout">
    <!-- Form thông tin giao hàng -->
    <div class="form-card" style="margin:0;max-width:100%;">
        <h2>Thông tin giao hàng</h2>

        <form action="<?= BASE_URL ?>controllers/order_controller.php?action=place" method="POST">
            <div class="form-group">
                <label for="full_name">Họ và tên người nhận *</label>
                <input type="text" id="full_name" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Số điện thoại *</label>
                <input type="text" id="phone" name="phone" class="form-control" value="<?= e($user['phone']) ?>" required>
            </div>

            <div class="form-group">
                <label for="address">Địa chỉ giao hàng *</label>
                <textarea id="address" name="address" class="form-control" required><?= e($user['address']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="note">Ghi chú (tùy chọn)</label>
                <textarea id="note" name="note" class="form-control" placeholder="VD: Giao hàng ngoài giờ hành chính..."></textarea>
            </div>

            <div class="form-group">
                <label>Phương thức thanh toán *</label>
                <label style="display:flex;align-items:center;gap:8px;font-weight:400;margin-top:8px;">
                    <input type="radio" name="payment_method" value="cod" checked> Thanh toán khi nhận hàng (COD)
                </label>
                <label style="display:flex;align-items:center;gap:8px;font-weight:400;">
                    <input type="radio" name="payment_method" value="bank_transfer"> Chuyển khoản ngân hàng
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Xác nhận đặt hàng</button>
        </form>
    </div>

    <!-- Tóm tắt đơn hàng -->
    <div class="cart-summary">
        <h3 style="margin-bottom:16px;">Đơn hàng của bạn</h3>
        <?php foreach ($items as $item): ?>
            <div class="cart-summary-row">
                <span><?= e($item['name']) ?> x<?= $item['quantity'] ?></span>
                <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
            </div>
        <?php endforeach; ?>
        <div class="cart-summary-row total">
            <span>Tổng tiền</span>
            <span class="amount"><?= formatPrice($total) ?></span>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
