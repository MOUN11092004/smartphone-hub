<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/User.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();
$userModel = new User($pdo);
$user = $userModel->findById($_SESSION['user_id']);

$pageTitle = 'Hồ sơ cá nhân';
include __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h1>Hồ sơ cá nhân</h1>
    <p>Quản lý thông tin tài khoản và mật khẩu của bạn.</p>
</div>

<div class="shop-layout" style="grid-template-columns: 1fr 1fr;">

    <!-- Form cập nhật thông tin -->
    <div class="form-card" style="margin: 0;">
        <h2>Thông tin cá nhân</h2>
        <p class="subtitle">Cập nhật họ tên, số điện thoại, địa chỉ và ảnh đại diện.</p>

        <?php if (!empty($user['avatar'])): ?>
            <img src="<?= BASE_URL ?>uploads/products/<?= e($user['avatar']) ?>"
                 alt="Avatar" style="width:80px;height:80px;border-radius:50%;object-fit:cover;margin-bottom:16px;">
        <?php endif; ?>

        <form action="<?= BASE_URL ?>controllers/user_controller.php?action=update_profile" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled>
            </div>

            <div class="form-group">
                <label for="full_name">Họ và tên</label>
                <input type="text" id="full_name" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Số điện thoại</label>
                <input type="text" id="phone" name="phone" class="form-control" value="<?= e($user['phone']) ?>">
            </div>

            <div class="form-group">
                <label for="address">Địa chỉ</label>
                <textarea id="address" name="address" class="form-control"><?= e($user['address']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="avatar">Ảnh đại diện</label>
                <input type="file" id="avatar" name="avatar" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary btn-block">Lưu thay đổi</button>
        </form>
    </div>

    <!-- Form đổi mật khẩu -->
    <div class="form-card" style="margin: 0;">
        <h2>Đổi mật khẩu</h2>
        <p class="subtitle">Mật khẩu mới sẽ được mã hóa bằng password_hash().</p>

        <form action="<?= BASE_URL ?>controllers/user_controller.php?action=change_password" method="POST">
            <div class="form-group">
                <label for="old_password">Mật khẩu hiện tại</label>
                <input type="password" id="old_password" name="old_password" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="new_password">Mật khẩu mới</label>
                <input type="password" id="new_password" name="new_password" class="form-control" minlength="6" required>
            </div>

            <div class="form-group">
                <label for="confirm_new_password">Nhập lại mật khẩu mới</label>
                <input type="password" id="confirm_new_password" name="confirm_new_password" class="form-control" minlength="6" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Đổi mật khẩu</button>
        </form>
    </div>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
