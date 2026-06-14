<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$pdo = $database->connect();

$pageTitle = 'Đăng ký';
include __DIR__ . '/../layouts/header.php';
?>

<div class="form-card">
    <h2>Tạo tài khoản mới</h2>
    <p class="subtitle">Đăng ký để mua sắm và nhận tư vấn điện thoại phù hợp.</p>

    <form action="<?= BASE_URL ?>controllers/auth_controller.php?action=register" method="POST">
        <div class="form-group">
            <label for="full_name">Họ và tên *</label>
            <input type="text" id="full_name" name="full_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="phone">Số điện thoại</label>
            <input type="text" id="phone" name="phone" class="form-control">
        </div>

        <div class="form-group">
            <label for="password">Mật khẩu *</label>
            <input type="password" id="password" name="password" class="form-control" minlength="6" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Nhập lại mật khẩu *</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Đăng ký</button>
    </form>

    <p class="form-footer-text">Đã có tài khoản? <a href="<?= BASE_URL ?>views/user/login.php">Đăng nhập ngay</a></p>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
