# 📱 SmartPhone Hub - Hệ thống tư vấn và bán điện thoại

Đồ án môn **Thiết kế và Xây dựng Ứng dụng Web**, xây dựng bằng PHP thuần (mô hình MVC đơn giản, không dùng framework), MySQL, HTML5, CSS3 và JavaScript.

## 🎯 Tính năng chính

- **Tài khoản người dùng**: đăng ký, đăng nhập, đăng xuất, chỉnh sửa hồ sơ, đổi mật khẩu (mã hóa bằng `password_hash()` / `password_verify()`)
- **Quản lý sản phẩm**: danh sách, chi tiết, tìm kiếm, lọc theo hãng/giá, sắp xếp theo giá
- **Tư vấn chọn điện thoại**: gợi ý sản phẩm theo ngân sách và nhu cầu sử dụng
- **So sánh điện thoại**: so sánh 2 sản phẩm theo CPU, RAM, bộ nhớ, camera, pin, giá
- **Giỏ hàng**: thêm, cập nhật số lượng, xóa, tính tổng tiền
- **Đặt hàng**: tạo đơn hàng, lưu lịch sử, theo dõi trạng thái
- **Đánh giá sản phẩm**: chấm sao 1-5, bình luận, hiển thị đánh giá trung bình
- **Trang quản trị (Admin)**: quản lý người dùng, sản phẩm (CRUD), đơn hàng, thống kê doanh thu

## 🗂 Cấu trúc thư mục

```
smartphone-hub/
├── admin/                  # Khu vực quản trị
│   ├── controllers/        # Controller xử lý CRUD admin
│   ├── views/              # Layout admin (_header.php, _footer.php)
│   ├── index.php           # Dashboard thống kê
│   ├── products.php        # Quản lý sản phẩm
│   ├── orders.php           # Quản lý đơn hàng
│   └── users.php            # Quản lý người dùng
├── assets/
│   ├── css/style.css       # Toàn bộ giao diện (tông trắng - xanh dương - xám)
│   ├── js/main.js
│   └── images/
├── config/
│   ├── config.php          # Hàm hỗ trợ, session, helper
│   └── database.php        # Kết nối PDO
├── controllers/             # Controller chính (auth, cart, order, review, user)
├── models/                   # User, Product, Cart, Order, Review
├── views/
│   ├── layouts/              # header.php, footer.php
│   ├── products/             # Danh sách, chi tiết sản phẩm
│   ├── cart/                 # Giỏ hàng
│   ├── orders/               # Checkout, lịch sử, chi tiết đơn hàng
│   ├── user/                 # Đăng ký, đăng nhập, hồ sơ
│   ├── consult/              # Tư vấn chọn máy
│   └── compare/              # So sánh sản phẩm
├── uploads/products/         # Ảnh sản phẩm upload từ admin
├── database/
│   └── smartphone_hub.sql    # Script tạo database + dữ liệu mẫu
└── index.php                  # Trang chủ
```

## ⚙️ Yêu cầu hệ thống

- XAMPP (Apache + MySQL + PHP 8.x) hoặc Laragon
- Trình duyệt web hiện đại (Chrome, Edge, Firefox)

## 🚀 Hướng dẫn cài đặt

### 1. Clone hoặc tải dự án

```bash
git clone <link-repo-github-cua-ban>
```

### 2. Đặt thư mục vào htdocs

- **XAMPP**: copy thư mục `smartphone-hub` vào `C:\xampp\htdocs\`
- **Laragon**: copy vào `C:\laragon\www\`

### 3. Tạo database

1. Khởi động **Apache** và **MySQL** trong XAMPP/Laragon Control Panel.
2. Mở **phpMyAdmin**: http://localhost/phpmyadmin
3. Vào tab **SQL**, copy toàn bộ nội dung file `database/smartphone_hub.sql` và chạy (Execute).
   - Script sẽ tự tạo database `smartphone_hub`, tất cả các bảng, và dữ liệu mẫu (sản phẩm, danh mục, tài khoản demo).

### 4. Cấu hình kết nối database

Mở file `config/database.php`, kiểm tra thông tin kết nối (mặc định XAMPP):

```php
private $host = "localhost";
private $db_name = "smartphone_hub";
private $username = "root";
private $password = ""; // để trống nếu MySQL không có mật khẩu
```

Nếu MySQL của bạn có mật khẩu, hãy điền vào `$password`.

### 5. Cấu hình BASE_URL

Mở file `config/config.php`, kiểm tra đường dẫn gốc:

```php
define('BASE_URL', '/smartphone-hub/');
```

Nếu bạn đặt tên thư mục khác (ví dụ `web-app`), sửa thành `/web-app/`.

### 6. Chạy dự án

Truy cập: **http://localhost/smartphone-hub/**

## 🔑 Tài khoản demo

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Admin | admin@smartphonehub.com | admin123 |
| User | user@example.com | user123 |

> Trang quản trị: http://localhost/smartphone-hub/admin/

## 🛢 Cơ sở dữ liệu

Database `smartphone_hub` gồm 8 bảng chính:

| Bảng | Mô tả |
|---|---|
| `users` | Người dùng (khách hàng + admin), mật khẩu mã hóa bcrypt |
| `categories` | Danh mục / hãng điện thoại |
| `products` | Sản phẩm điện thoại + thông số kỹ thuật |
| `product_images` | Ảnh phụ của sản phẩm |
| `cart` | Giỏ hàng |
| `orders` | Đơn hàng |
| `order_details` | Chi tiết đơn hàng |
| `reviews` | Đánh giá sản phẩm (rating + comment) |

### Quan hệ khóa ngoại chính

- `products.category_id` → `categories.id`
- `product_images.product_id` → `products.id`
- `cart.user_id` → `users.id`, `cart.product_id` → `products.id`
- `orders.user_id` → `users.id`
- `order_details.order_id` → `orders.id`, `order_details.product_id` → `products.id`
- `reviews.product_id` → `products.id`, `reviews.user_id` → `users.id`

## 🔐 Bảo mật đã áp dụng

- Mật khẩu được mã hóa bằng `password_hash()` (bcrypt) khi đăng ký / đổi mật khẩu
- Đăng nhập kiểm tra bằng `password_verify()`
- Toàn bộ truy vấn SQL dùng **PDO prepared statements** → chống SQL Injection
- Dữ liệu hiển thị ra HTML đều qua `htmlspecialchars()` (hàm `e()`) → chống XSS
- Kiểm tra quyền truy cập (`requireLogin()`, `requireAdmin()`) cho các trang yêu cầu đăng nhập / quyền quản trị

## 📌 Ghi chú

- Ảnh sản phẩm được lưu trong `uploads/products/`. Khi thêm sản phẩm mới qua trang admin mà không upload ảnh, hệ thống sẽ hiển thị icon 📱 thay thế.
- Để thêm sản phẩm có ảnh thật, vào **Admin → Sản phẩm → Thêm sản phẩm** và upload ảnh từ máy.

---

**Tác giả**: Sinh viên ngành Công nghệ thông tin
**Môn học**: Thiết kế và Xây dựng Ứng dụng Web
