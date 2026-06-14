<?php
/**
 * admin/index.php
 * Dashboard - Thống kê tổng quan & doanh thu
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Product.php';

requireAdmin();

$database = new Database();
$pdo = $database->connect();
$orderModel = new Order($pdo);
$userModel = new User($pdo);
$productModel = new Product($pdo);

$summary = $orderModel->getSummary();
$revenueStats = $orderModel->getRevenueStats();
$totalUsers = count($userModel->getAll());
$totalProducts = count($productModel->getAll());

$pageTitle = 'Tổng quan';
include __DIR__ . '/views/_header.php';
?>

<div class="page-header">
    <h1>📊 Tổng quan hệ thống</h1>
    <p>Thống kê doanh thu và hoạt động của SmartPhoneHub.</p>
</div>

<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-label">Tổng doanh thu</div>
        <div class="stat-value"><?= formatPrice($summary['total_revenue'] ?? 0) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Tổng đơn hàng</div>
        <div class="stat-value"><?= $summary['total_orders'] ?? 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Đơn chờ xác nhận</div>
        <div class="stat-value"><?= $summary['pending_orders'] ?? 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Tổng sản phẩm</div>
        <div class="stat-value"><?= $totalProducts ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Tổng người dùng</div>
        <div class="stat-value"><?= $totalUsers ?></div>
    </div>
</div>

<div class="section-header">
    <div>
        <h2>Doanh thu theo tháng</h2>
        <p>12 tháng gần nhất (không tính đơn đã hủy)</p>
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Tháng</th>
                <th>Số đơn hàng</th>
                <th>Doanh thu</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($revenueStats)): ?>
                <tr><td colspan="3" style="text-align:center;color:var(--color-gray);">Chưa có dữ liệu doanh thu.</td></tr>
            <?php else: ?>
                <?php foreach ($revenueStats as $row): ?>
                    <tr>
                        <td><?= e($row['month']) ?></td>
                        <td><?= $row['total_orders'] ?></td>
                        <td><strong><?= formatPrice($row['revenue']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/views/_footer.php'; ?>
