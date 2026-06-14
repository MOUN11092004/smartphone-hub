<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Order.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();
$orderModel = new Order($pdo);

$orderId = (int)($_GET['id'] ?? 0);

// Admin có thể xem mọi đơn hàng, user chỉ xem đơn của mình
$order = isAdmin() ? $orderModel->getById($orderId) : $orderModel->getById($orderId, $_SESSION['user_id']);

if (!$order) {
    redirectWithMessage(BASE_URL . 'views/orders/history.php', 'Không tìm thấy đơn hàng.', 'error');
}

$details = $orderModel->getDetails($orderId);

$statusLabels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];

$pageTitle = 'Đơn hàng #' . $order['id'];
include __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h1>Đơn hàng #<?= $order['id'] ?></h1>
    <p>Đặt ngày <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?> -
       <span class="status status-<?= $order['status'] ?>"><?= $statusLabels[$order['status']] ?></span>
    </p>
</div>

<div class="cart-layout">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Giá</th>
                    <th>SL</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($details as $d): ?>
                    <tr>
                        <td><?= e($d['product_name']) ?></td>
                        <td><?= formatPrice($d['price']) ?></td>
                        <td><?= $d['quantity'] ?></td>
                        <td><strong><?= formatPrice($d['subtotal']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="cart-summary">
        <h3 style="margin-bottom:16px;">Thông tin giao hàng</h3>
        <div class="cart-summary-row"><span>Người nhận</span><span><?= e($order['full_name']) ?></span></div>
        <div class="cart-summary-row"><span>SĐT</span><span><?= e($order['phone']) ?></span></div>
        <div class="cart-summary-row"><span>Địa chỉ</span><span style="text-align:right;max-width:60%;"><?= e($order['address']) ?></span></div>
        <?php if (!empty($order['note'])): ?>
            <div class="cart-summary-row"><span>Ghi chú</span><span style="text-align:right;max-width:60%;"><?= e($order['note']) ?></span></div>
        <?php endif; ?>
        <div class="cart-summary-row"><span>Thanh toán</span><span><?= $order['payment_method'] === 'cod' ? 'COD' : 'Chuyển khoản' ?></span></div>
        <div class="cart-summary-row total">
            <span>Tổng tiền</span>
            <span class="amount"><?= formatPrice($order['total_amount']) ?></span>
        </div>

        <?php if (isAdmin()): ?>
            <form action="<?= BASE_URL ?>admin/controllers/order_admin_controller.php?action=update_status" method="POST" style="margin-top:16px;">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <div class="form-group">
                    <label>Cập nhật trạng thái</label>
                    <select name="status" class="form-control">
                        <?php foreach ($statusLabels as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $order['status'] === $key ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Cập nhật</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
