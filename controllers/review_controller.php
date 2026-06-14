<?php
/**
 * controllers/review_controller.php
 * Xử lý: thêm đánh giá (rating + comment)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/Product.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();
$reviewModel = new Review($pdo);
$productModel = new Product($pdo);

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int)($_POST['product_id'] ?? 0);
            $rating = (int)($_POST['rating'] ?? 0);
            $comment = trim($_POST['comment'] ?? '');

            $product = $productModel->getById($productId);
            if (!$product) {
                redirectWithMessage(BASE_URL . 'views/products/list.php', 'Sản phẩm không tồn tại.', 'error');
            }

            if ($rating < 1 || $rating > 5 || empty($comment)) {
                redirectWithMessage(BASE_URL . 'views/products/detail.php?slug=' . $product['slug'], 'Vui lòng chọn số sao và nhập bình luận.', 'error');
            }

            $reviewModel->add($productId, $_SESSION['user_id'], $rating, $comment);
            redirectWithMessage(BASE_URL . 'views/products/detail.php?slug=' . $product['slug'], 'Cảm ơn bạn đã đánh giá sản phẩm!', 'success');
        }
        break;

    default:
        header('Location: ' . BASE_URL . 'index.php');
        exit;
}
