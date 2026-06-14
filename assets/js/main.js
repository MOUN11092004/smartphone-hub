/**
 * assets/js/main.js
 * Các hiệu ứng/tương tác JavaScript phía client cho SmartPhone Hub
 */

document.addEventListener('DOMContentLoaded', function () {

    // Tự động ẩn alert sau 4 giây
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // Đóng menu mobile khi click vào 1 link
    const navLinks = document.querySelectorAll('.navbar-links a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            document.querySelector('.navbar-links').classList.remove('show');
        });
    });

});

/**
 * Validate form đăng ký phía client (kiểm tra mật khẩu khớp)
 * Có thể gọi từ onsubmit của form
 */
function validateRegisterForm() {
    const password = document.getElementById('password');
    const confirm = document.getElementById('confirm_password');

    if (password && confirm && password.value !== confirm.value) {
        alert('Mật khẩu nhập lại không khớp!');
        return false;
    }
    return true;
}
