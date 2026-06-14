-- ============================================================
-- SMARTPHONE HUB - DATABASE SCHEMA
-- Hệ thống tư vấn và bán điện thoại
-- ============================================================

CREATE DATABASE IF NOT EXISTS smartphone_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartphone_hub;

-- ============================================================
-- 1. BẢNG USERS - Người dùng (khách hàng + admin)
-- ============================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,           -- mã hóa bằng password_hash()
    phone VARCHAR(20) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- 2. BẢNG CATEGORIES - Danh mục / Hãng điện thoại
-- ============================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,         -- VD: Apple, Samsung, Xiaomi
    description VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- 3. BẢNG PRODUCTS - Sản phẩm điện thoại
-- ============================================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(12,2) NOT NULL,
    sale_price DECIMAL(12,2) DEFAULT NULL,    -- giá khuyến mãi (nếu có)
    stock INT NOT NULL DEFAULT 0,

    -- Thông số kỹ thuật (dùng cho so sánh & tư vấn)
    cpu VARCHAR(100) DEFAULT NULL,
    ram VARCHAR(20) DEFAULT NULL,
    storage VARCHAR(20) DEFAULT NULL,
    camera VARCHAR(150) DEFAULT NULL,
    battery VARCHAR(50) DEFAULT NULL,
    screen VARCHAR(100) DEFAULT NULL,
    os VARCHAR(50) DEFAULT NULL,

    -- Phân loại nhu cầu sử dụng (dùng cho chức năng tư vấn)
    -- gaming, camera, pin_trau, van_phong, cao_cap
    usage_tags VARCHAR(255) DEFAULT NULL,

    thumbnail VARCHAR(255) DEFAULT NULL,
    status ENUM('active','hidden') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_price (price),
    INDEX idx_category (category_id)
) ENGINE=InnoDB;

-- ============================================================
-- 4. BẢNG PRODUCT_IMAGES - Ảnh phụ của sản phẩm
-- ============================================================
CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,

    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 5. BẢNG CART - Giỏ hàng
-- ============================================================
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY uniq_user_product (user_id, product_id)
) ENGINE=InnoDB;

-- ============================================================
-- 6. BẢNG ORDERS - Đơn hàng
-- ============================================================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    note VARCHAR(255) DEFAULT NULL,
    total_amount DECIMAL(12,2) NOT NULL,
    payment_method ENUM('cod','bank_transfer') NOT NULL DEFAULT 'cod',
    status ENUM('pending','confirmed','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 7. BẢNG ORDER_DETAILS - Chi tiết đơn hàng
-- ============================================================
CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,   -- lưu lại tên tại thời điểm mua
    price DECIMAL(12,2) NOT NULL,         -- lưu lại giá tại thời điểm mua
    quantity INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,

    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 8. BẢNG REVIEWS - Đánh giá sản phẩm
-- ============================================================
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ============================================================
-- DỮ LIỆU MẪU
-- ============================================================

-- Tài khoản admin (mật khẩu: admin123)
-- Tài khoản user demo (mật khẩu: user123)
-- Hash được tạo bằng thuật toán bcrypt - tương thích với password_hash()/password_verify() của PHP
INSERT INTO users (full_name, email, password, role) VALUES
('Quản Trị Viên', 'admin@smartphonehub.com', '$2y$12$6GoNEauCgXiXiCivcMcgkOkkCMIEq2SNva/ISssdEqUe5PbkWudAK', 'admin'),
('Nguyễn Văn A', 'user@example.com', '$2y$12$3eEWnQZI3QklgiTHbx9Kge.p4eKiOXhZp3a28DqrX.68frTmur8eK', 'user');

-- Danh mục / Hãng
INSERT INTO categories (name, description) VALUES
('Apple', 'Điện thoại iPhone'),
('Samsung', 'Điện thoại Samsung Galaxy'),
('Xiaomi', 'Điện thoại Xiaomi/Redmi'),
('Oppo', 'Điện thoại Oppo'),
('Vivo', 'Điện thoại Vivo');

-- Sản phẩm mẫu
INSERT INTO products
(category_id, name, slug, description, price, sale_price, stock, cpu, ram, storage, camera, battery, screen, os, usage_tags, thumbnail)
VALUES
(1, 'iPhone 15 Pro Max', 'iphone-15-pro-max', 'Flagship cao cấp của Apple với chip A17 Pro mạnh mẽ, camera chuyên nghiệp.', 29990000, 27990000, 15,
 'Apple A17 Pro', '8GB', '256GB', 'Camera chính 48MP, Tele 12MP, Ultrawide 12MP', '4422mAh', '6.7 inch OLED 120Hz', 'iOS 17',
 'cao_cap,camera,gaming', 'iphone15promax.jpg'),

(1, 'iPhone 14', 'iphone-14', 'iPhone 14 với hiệu năng ổn định, camera cải tiến, phù hợp đa số nhu cầu.', 18990000, 16990000, 25,
 'Apple A15 Bionic', '6GB', '128GB', 'Camera chính 12MP, Ultrawide 12MP', '3279mAh', '6.1 inch OLED', 'iOS 16',
 'van_phong,camera', 'iphone14.jpg'),

(2, 'Samsung Galaxy S24 Ultra', 'samsung-s24-ultra', 'Flagship Samsung với S Pen, camera zoom 100x, màn hình AMOLED tuyệt đẹp.', 27990000, 25990000, 10,
 'Snapdragon 8 Gen 3', '12GB', '256GB', 'Camera chính 200MP, Tele 50MP, Ultrawide 12MP', '5000mAh', '6.8 inch Dynamic AMOLED 2X', 'Android 14',
 'cao_cap,camera,gaming,pin_trau', 'galaxys24ultra.jpg'),

(2, 'Samsung Galaxy A55', 'samsung-a55', 'Tầm trung mạnh mẽ, pin trâu, thiết kế hiện đại, giá hợp lý.', 9990000, 8990000, 40,
 'Exynos 1480', '8GB', '128GB', 'Camera chính 50MP, Ultrawide 12MP, Macro 5MP', '5000mAh', '6.6 inch Super AMOLED', 'Android 14',
 'van_phong,pin_trau', 'galaxya55.jpg'),

(3, 'Xiaomi 14', 'xiaomi-14', 'Flagship Xiaomi hợp tác Leica, camera ấn tượng, hiệu năng đỉnh cao.', 19990000, 18490000, 20,
 'Snapdragon 8 Gen 3', '12GB', '256GB', 'Camera Leica 50MP, Tele 50MP, Ultrawide 50MP', '4610mAh', '6.36 inch AMOLED 120Hz', 'Android 14',
 'cao_cap,camera,gaming', 'xiaomi14.jpg'),

(3, 'Redmi Note 13 Pro', 'redmi-note-13-pro', 'Tầm trung giá tốt, camera 200MP, pin khỏe, phù hợp sinh viên.', 6990000, 5990000, 50,
 'Snapdragon 7s Gen 2', '8GB', '256GB', 'Camera chính 200MP, Ultrawide 8MP, Macro 2MP', '5100mAh', '6.67 inch AMOLED 120Hz', 'Android 13',
 'van_phong,pin_trau,camera', 'redminote13pro.jpg'),

(4, 'Oppo Reno 11', 'oppo-reno-11', 'Thiết kế thời trang, camera chân dung đẹp, hiệu năng ổn định.', 10990000, 9990000, 30,
 'Dimensity 7050', '8GB', '256GB', 'Camera chính 50MP, Tele 32MP, Ultrawide 8MP', '5000mAh', '6.7 inch AMOLED 120Hz', 'Android 14',
 'camera,van_phong,pin_trau', 'opporeno11.jpg'),

(5, 'Vivo V30', 'vivo-v30', 'Camera chân dung Aura Light độc đáo, thiết kế mỏng nhẹ sang trọng.', 10490000, 9490000, 28,
 'Snapdragon 7 Gen 3', '8GB', '256GB', 'Camera chính 50MP, Tele 50MP, Ultrawide 50MP', '5000mAh', '6.78 inch AMOLED 120Hz', 'Android 14',
 'camera,van_phong', 'vivov30.jpg'),

(3, 'Xiaomi Poco X6 Pro', 'poco-x6-pro', 'Hiệu năng mạnh nhất tầm giá, phù hợp game thủ ngân sách hạn chế.', 8490000, 7490000, 35,
 'Dimensity 8300 Ultra', '8GB', '256GB', 'Camera chính 64MP, Ultrawide 8MP, Macro 2MP', '5000mAh', '6.67 inch AMOLED 120Hz', 'Android 14',
 'gaming,pin_trau,van_phong', 'pocox6pro.jpg'),

(2, 'Samsung Galaxy Z Flip 5', 'samsung-z-flip5', 'Điện thoại gập màn hình linh hoạt, thiết kế thời trang, độc đáo.', 25990000, 23990000, 8,
 'Snapdragon 8 Gen 2', '8GB', '256GB', 'Camera chính 12MP, Ultrawide 12MP', '3700mAh', '6.7 inch Dynamic AMOLED (gập)', 'Android 14',
 'cao_cap,camera', 'zflip5.jpg');

-- Ảnh phụ mẫu (placeholder - thêm ảnh thật vào /uploads/products)
INSERT INTO product_images (product_id, image_path, sort_order) VALUES
(1, 'iphone15promax_2.jpg', 1),
(1, 'iphone15promax_3.jpg', 2),
(3, 'galaxys24ultra_2.jpg', 1);

-- Đánh giá mẫu
INSERT INTO reviews (product_id, user_id, rating, comment) VALUES
(1, 2, 5, 'Camera chụp đêm rất đẹp, hiệu năng mạnh, đáng tiền!'),
(1, 2, 4, 'Pin dùng ổn cả ngày, máy nóng nhẹ khi chơi game nặng.'),
(3, 2, 5, 'S Pen rất tiện cho công việc, màn hình đẹp xuất sắc.'),
(6, 2, 5, 'Giá rẻ mà camera 200MP chụp nét, pin trâu 2 ngày không cần sạc.');
