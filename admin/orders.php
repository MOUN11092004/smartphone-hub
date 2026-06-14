<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Order.php';

requireAdmin();

$database = new Database();
$pdo = $database->connect();
$orderModel = new Order($pdo);

$orders = $orderModel->getAll();

$statusLabels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];

$pageTitle = 'Quản lý đơn hàng';
include __DIR__ . '/views/_header.php';
?>

<div class="page-header">
    <h1>📦 Quản lý đơn hàng</h1>
    <p>Tổng số: <?= count($orders) ?> đơn hàng</p>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="6" style="text-align:center;color:var(--color-gray);">Chưa có đơn hàng nào.</td></tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= e($o['full_name']) ?><br><span style="font-size:12px;color:var(--color-gray);"><?= e($o['email']) ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                        <td><strong><?= formatPrice($o['total_amount']) ?></strong></td>
                        <td><span class="status status-<?= $o['status'] ?>"><?= $statusLabels[$o['status']] ?></span></td>
                        <td><a href="<?= BASE_URL ?>views/orders/detail.php?id=<?= $o['id'] ?>" class="btn btn-outline btn-sm">Xem / Cập nhật</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/views/_footer.php'; ?>
