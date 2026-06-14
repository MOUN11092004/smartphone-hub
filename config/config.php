<?php
/**
 * config/config.php
 * Cấu hình chung của hệ thống + các hàm hỗ trợ (helper functions)
 */

// Bắt đầu session ở 1 nơi duy nhất
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đường dẫn gốc của website (sửa nếu đặt thư mục khác "smartphone-hub")
define('BASE_URL', '/smartphone-hub/');

// Hiển thị lỗi khi đang phát triển (tắt khi deploy thật)
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Định dạng giá tiền theo VNĐ
 */
function formatPrice($price)
{
    return number_format($price, 0, ',', '.') . ' đ';
}

/**
 * Chống XSS - escape dữ liệu trước khi in ra HTML
 */
function e($string)
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Kiểm tra người dùng đã đăng nhập chưa
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

/**
 * Kiểm tra người dùng có phải admin không
 */
function isAdmin()
{
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

/**
 * Bắt buộc đăng nhập, nếu chưa thì chuyển về trang login
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'controllers/auth_controller.php?action=login');
        exit;
    }
}

/**
 * Bắt buộc quyền admin
 */
function requireAdmin()
{
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . 'views/user/login.php');
        exit;
    }
}

/**
 * Redirect kèm thông báo (flash message)
 */
function redirectWithMessage($url, $message, $type = 'success')
{
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    header('Location: ' . $url);
    exit;
}

/**
 * Hiển thị flash message (nếu có) và xóa sau khi hiển thị
 */
function showFlashMessage()
{
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'success';
        $msg = e($_SESSION['flash_message']);
        echo "<div class='alert alert-{$type}'>{$msg}</div>";
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }
}
