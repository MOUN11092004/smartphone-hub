<?php
/**
 * controllers/order_controller.php
 * Xử lý: tạo đơn hàng, cập nhật trạng thái (admin)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();
$cartModel = new Cart($pdo);
$orderModel = new Order($pdo);

$action = $_GET['action'] ?? '';
$userId = $_SESSION['user_id'];

switch ($action) {

    case 'place':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $note = trim($_POST['note'] ?? '');
            $paymentMethod = $_POST['payment_method'] ?? 'cod';

            if (empty($fullName) || empty($phone) || empty($address)) {
                redirectWithMessage(BASE_URL . 'views/orders/checkout.php', 'Vui lòng điền đầy đủ thông tin giao hàng.', 'error');
            }

            $cartItems = $cartModel->getByUser($userId);
            if (empty($cartItems)) {
                redirectWithMessage(BASE_URL . 'views/cart/index.php', 'Giỏ hàng của bạn đang trống.', 'error');
            }

            $result = $orderModel->create($userId, $fullName, $phone, $address, $note, $paymentMethod, $cartItems);

            if ($result['success']) {
                redirectWithMessage(BASE_URL . 'views/orders/detail.php?id=' . $result['order_id'], 'Đặt hàng thành công! Cảm ơn bạn đã mua sắm tại SmartPhoneHub.', 'success');
            } else {
                redirectWithMessage(BASE_URL . 'views/cart/index.php', $result['message'], 'error');
            }
        }
        break;

    default:
        header('Location: ' . BASE_URL . 'views/orders/history.php');
        exit;
}
