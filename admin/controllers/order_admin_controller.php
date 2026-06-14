<?php
/**
 * admin/controllers/order_admin_controller.php
 * Xử lý: cập nhật trạng thái đơn hàng (chỉ admin)
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Order.php';

requireAdmin();

$database = new Database();
$pdo = $database->connect();
$orderModel = new Order($pdo);

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'update_status':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderId = (int)$_POST['order_id'];
            $status = $_POST['status'];

            $validStatuses = ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'];
            if (!in_array($status, $validStatuses)) {
                redirectWithMessage(BASE_URL . 'views/orders/detail.php?id=' . $orderId, 'Trạng thái không hợp lệ.', 'error');
            }

            $orderModel->updateStatus($orderId, $status);
            redirectWithMessage(BASE_URL . 'views/orders/detail.php?id=' . $orderId, 'Đã cập nhật trạng thái đơn hàng.', 'success');
        }
        break;

    default:
        header('Location: ' . BASE_URL . 'admin/orders.php');
        exit;
}
