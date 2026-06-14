<?php
/**
 * controllers/auth_controller.php
 * Xử lý: đăng ký, đăng nhập, đăng xuất
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

$database = new Database();
$pdo = $database->connect();
$userModel = new User($pdo);

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $phone = trim($_POST['phone'] ?? '');

            // Validate dữ liệu đầu vào
            if (empty($fullName) || empty($email) || empty($password)) {
                redirectWithMessage(BASE_URL . 'views/user/register.php', 'Vui lòng điền đầy đủ thông tin bắt buộc.', 'error');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                redirectWithMessage(BASE_URL . 'views/user/register.php', 'Email không hợp lệ.', 'error');
            }

            if (strlen($password) < 6) {
                redirectWithMessage(BASE_URL . 'views/user/register.php', 'Mật khẩu phải có ít nhất 6 ký tự.', 'error');
            }

            if ($password !== $confirmPassword) {
                redirectWithMessage(BASE_URL . 'views/user/register.php', 'Mật khẩu nhập lại không khớp.', 'error');
            }

            // Đăng ký - mật khẩu sẽ được mã hóa bằng password_hash() trong model
            $result = $userModel->register($fullName, $email, $password, $phone);

            if ($result['success']) {
                redirectWithMessage(BASE_URL . 'views/user/login.php', $result['message'], 'success');
            } else {
                redirectWithMessage(BASE_URL . 'views/user/register.php', $result['message'], 'error');
            }
        }
        break;

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                redirectWithMessage(BASE_URL . 'views/user/login.php', 'Vui lòng nhập email và mật khẩu.', 'error');
            }

            // Kiểm tra đăng nhập - so sánh bằng password_verify() trong model
            $result = $userModel->login($email, $password);

            if ($result['success']) {
                $user = $result['user'];
                // Lưu thông tin vào session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    redirectWithMessage(BASE_URL . 'admin/index.php', 'Đăng nhập thành công! Chào quản trị viên.', 'success');
                } else {
                    redirectWithMessage(BASE_URL . 'index.php', 'Đăng nhập thành công! Chào ' . $user['full_name'], 'success');
                }
            } else {
                redirectWithMessage(BASE_URL . 'views/user/login.php', $result['message'], 'error');
            }
        }
        break;

    case 'logout':
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php');
        exit;

    default:
        header('Location: ' . BASE_URL . 'index.php');
        exit;
}
