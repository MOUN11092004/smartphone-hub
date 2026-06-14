<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Order.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();
$orderModel = new Order($pdo);

$orders = $orderModel->getByUser($_SESSION['user_id']);

$statusLabels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];

$pageTitle = 'Lịch sử đơn hàng';
include __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h1>📦 Lịch sử đơn hàng</h1>
    <p>Theo dõi trạng thái các đơn hàng của bạn.</p>
</div>

<?php if (empty($orders)): ?>
    <div class="empty-state">
        <div class="icon">📦</div>
        <h3>Bạn chưa có đơn hàng nào</h3>
        <a href="<?= BASE_URL ?>views/products/list.php" class="btn btn-primary" style="margin-top:16px;">Mua sắm ngay</a>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                        <td><strong><?= formatPrice($o['total_amount']) ?></strong></td>
                        <td><?= $o['payment_method'] === 'cod' ? 'COD' : 'Chuyển khoản' ?></td>
                        <td><span class="status status-<?= $o['status'] ?>"><?= $statusLabels[$o['status']] ?></span></td>
                        <td><a href="<?= BASE_URL ?>views/orders/detail.php?id=<?= $o['id'] ?>" class="btn btn-outline btn-sm">Chi tiết</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
