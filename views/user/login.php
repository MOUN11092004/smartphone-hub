<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$pdo = $database->connect();

$pageTitle = 'Đăng nhập';
include __DIR__ . '/../layouts/header.php';
?>

<div class="form-card">
    <h2>Đăng nhập</h2>
    <p class="subtitle">Chào mừng bạn trở lại SmartPhoneHub.</p>

    <form action="<?= BASE_URL ?>controllers/auth_controller.php?action=login" method="POST">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
    </form>

    <p class="form-footer-text">Chưa có tài khoản? <a href="<?= BASE_URL ?>views/user/register.php">Đăng ký ngay</a></p>

    <p class="form-footer-text" style="margin-top:8px;font-size:12px;">
        Tài khoản admin demo: admin@smartphonehub.com
    </p>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
