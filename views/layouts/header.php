<?php
/**
 * views/layouts/header.php
 * Phần đầu trang (navbar) - dùng chung cho toàn bộ website
 * Yêu cầu: $pdo, các biến config đã được load trước khi include file này
 */

require_once __DIR__ . '/../../models/Cart.php';
$cartCount = 0;
if (isLoggedIn()) {
    $cartModel = new Cart($pdo);
    $cartCount = $cartModel->countItems($_SESSION['user_id']);
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' - SmartPhone Hub' : 'SmartPhone Hub - Tư vấn & Bán điện thoại' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="<?= BASE_URL ?>index.php" class="navbar-logo">📱 Smart<span>PhoneHub</span></a>

        <button class="navbar-toggle" onclick="document.querySelector('.navbar-links').classList.toggle('show')">☰</button>

        <ul class="navbar-links">
            <li><a href="<?= BASE_URL ?>index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Trang chủ</a></li>
            <li><a href="<?= BASE_URL ?>views/products/list.php" class="<?= $currentPage === 'list.php' ? 'active' : '' ?>">Sản phẩm</a></li>
            <li><a href="<?= BASE_URL ?>views/consult/index.php" class="<?= $currentPage === 'index.php' && strpos($_SERVER['REQUEST_URI'],'consult') ? 'active' : '' ?>">Tư vấn chọn máy</a></li>
            <li><a href="<?= BASE_URL ?>views/compare/index.php">So sánh</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="<?= BASE_URL ?>views/orders/history.php">Đơn hàng</a></li>
            <?php endif; ?>
        </ul>

        <div class="navbar-actions">
            <form class="navbar-search" action="<?= BASE_URL ?>views/products/list.php" method="GET">
                <input type="text" name="search" placeholder="Tìm điện thoại..." value="<?= e($_GET['search'] ?? '') ?>">
            </form>

            <a href="<?= BASE_URL ?>views/cart/index.php" class="cart-icon-wrap" title="Giỏ hàng">
                🛒
                <?php if ($cartCount > 0): ?>
                    <span class="cart-badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>

            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>views/user/profile.php" class="btn btn-secondary btn-sm">👤 <?= e($_SESSION['full_name']) ?></a>
                <?php if (isAdmin()): ?>
                    <a href="<?= BASE_URL ?>admin/index.php" class="btn btn-outline btn-sm">Quản trị</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>controllers/auth_controller.php?action=logout" class="btn btn-danger btn-sm">Đăng xuất</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>views/user/login.php" class="btn btn-outline btn-sm">Đăng nhập</a>
                <a href="<?= BASE_URL ?>views/user/register.php" class="btn btn-primary btn-sm">Đăng ký</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container">
    <?php showFlashMessage(); ?>
