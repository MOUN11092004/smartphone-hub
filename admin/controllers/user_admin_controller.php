<?php
/**
 * admin/controllers/user_admin_controller.php
 * Xử lý: xóa user, đổi quyền (chỉ admin)
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/User.php';

requireAdmin();

$database = new Database();
$pdo = $database->connect();
$userModel = new User($pdo);

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);

        // Không cho phép admin tự xóa chính mình
        if ($id === $_SESSION['user_id']) {
            redirectWithMessage(BASE_URL . 'admin/users.php', 'Không thể xóa tài khoản đang đăng nhập.', 'error');
        }

        $userModel->delete($id);
        redirectWithMessage(BASE_URL . 'admin/users.php', 'Đã xóa người dùng.', 'success');
        break;

    case 'toggle_role':
        $id = (int)($_GET['id'] ?? 0);

        if ($id === $_SESSION['user_id']) {
            redirectWithMessage(BASE_URL . 'admin/users.php', 'Không thể thay đổi quyền của chính bạn.', 'error');
        }

        $user = $userModel->findById($id);
        $newRole = $user['role'] === 'admin' ? 'user' : 'admin';
        $userModel->updateRole($id, $newRole);

        redirectWithMessage(BASE_URL . 'admin/users.php', 'Đã cập nhật quyền người dùng.', 'success');
        break;

    default:
        header('Location: ' . BASE_URL . 'admin/users.php');
        exit;
}
