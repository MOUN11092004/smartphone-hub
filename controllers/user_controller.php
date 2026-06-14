<?php
/**
 * controllers/user_controller.php
 * Xử lý: cập nhật hồ sơ, đổi mật khẩu
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();
$userModel = new User($pdo);

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'update_profile':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');

            if (empty($fullName)) {
                redirectWithMessage(BASE_URL . 'views/user/profile.php', 'Họ tên không được để trống.', 'error');
            }

            // Xử lý upload avatar (nếu có)
            $avatar = null;
            if (!empty($_FILES['avatar']['name'])) {
                $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
                $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));

                if (in_array($ext, $allowedExt)) {
                    $newName = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
                    $targetPath = __DIR__ . '/../uploads/products/' . $newName;
                    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
                        $avatar = $newName;
                    }
                } else {
                    redirectWithMessage(BASE_URL . 'views/user/profile.php', 'Định dạng ảnh không hợp lệ (chỉ chấp nhận jpg, png, gif).', 'error');
                }
            }

            $userModel->updateProfile($_SESSION['user_id'], $fullName, $phone, $address, $avatar);
            $_SESSION['full_name'] = $fullName;

            redirectWithMessage(BASE_URL . 'views/user/profile.php', 'Cập nhật hồ sơ thành công.', 'success');
        }
        break;

    case 'change_password':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $oldPassword = $_POST['old_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_new_password'] ?? '';

            if (strlen($newPassword) < 6) {
                redirectWithMessage(BASE_URL . 'views/user/profile.php', 'Mật khẩu mới phải có ít nhất 6 ký tự.', 'error');
            }

            if ($newPassword !== $confirmPassword) {
                redirectWithMessage(BASE_URL . 'views/user/profile.php', 'Mật khẩu nhập lại không khớp.', 'error');
            }

            // Đổi mật khẩu - kiểm tra password_verify() + hash mật khẩu mới
            $result = $userModel->changePassword($_SESSION['user_id'], $oldPassword, $newPassword);

            redirectWithMessage(BASE_URL . 'views/user/profile.php', $result['message'], $result['success'] ? 'success' : 'error');
        }
        break;

    default:
        header('Location: ' . BASE_URL . 'views/user/profile.php');
        exit;
}
