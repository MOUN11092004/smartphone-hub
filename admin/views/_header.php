<?php
/**
 * admin/views/_header.php
 * Layout chung cho khu vực admin - sidebar + topbar
 */
$currentAdminPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' - Admin' : 'Admin - SmartPhone Hub' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="navbar-logo">📱 Smart<span>PhoneHub</span></div>
        <a href="<?= BASE_URL ?>admin/index.php" class="<?= $currentAdminPage === 'index.php' ? 'active' : '' ?>">📊 Tổng quan</a>
        <a href="<?= BASE_URL ?>admin/products.php" class="<?= $currentAdminPage === 'products.php' ? 'active' : '' ?>">📱 Sản phẩm</a>
        <a href="<?= BASE_URL ?>admin/orders.php" class="<?= $currentAdminPage === 'orders.php' ? 'active' : '' ?>">📦 Đơn hàng</a>
        <a href="<?= BASE_URL ?>admin/users.php" class="<?= $currentAdminPage === 'users.php' ? 'active' : '' ?>">👤 Người dùng</a>
        <a href="<?= BASE_URL ?>index.php">🏠 Về trang chủ</a>
        <a href="<?= BASE_URL ?>controllers/auth_controller.php?action=logout">🚪 Đăng xuất</a>
    </aside>
    <div class="admin-content">
        <?php showFlashMessage(); ?>
