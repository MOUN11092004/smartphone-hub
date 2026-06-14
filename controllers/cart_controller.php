<?php
/**
 * controllers/cart_controller.php
 * Xử lý: thêm, cập nhật, xóa sản phẩm trong giỏ hàng
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();
$cartModel = new Cart($pdo);
$productModel = new Product($pdo);

$action = $_GET['action'] ?? '';
$userId = $_SESSION['user_id'];

// URL để quay lại sau khi xử lý (mặc định: trang trước đó hoặc giỏ hàng)
$referer = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . 'views/cart/index.php');

switch ($action) {

    case 'add':
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));

        $product = $productModel->getById($productId);
        if (!$product) {
            redirectWithMessage($referer, 'Sản phẩm không tồn tại.', 'error');
        }
        if ($product['stock'] < $quantity) {
            redirectWithMessage($referer, 'Sản phẩm không đủ hàng trong kho.', 'error');
        }

        $cartModel->add($userId, $productId, $quantity);
        redirectWithMessage($referer, 'Đã thêm "' . $product['name'] . '" vào giỏ hàng.', 'success');
        break;

    case 'update':
        $cartId = (int)($_POST['cart_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        $cartModel->updateQuantity($cartId, $userId, $quantity);
        redirectWithMessage(BASE_URL . 'views/cart/index.php', 'Đã cập nhật giỏ hàng.', 'success');
        break;

    case 'remove':
        $cartId = (int)($_GET['cart_id'] ?? 0);
        $cartModel->remove($cartId, $userId);
        redirectWithMessage(BASE_URL . 'views/cart/index.php', 'Đã xóa sản phẩm khỏi giỏ hàng.', 'success');
        break;

    default:
        header('Location: ' . BASE_URL . 'views/cart/index.php');
        exit;
}
