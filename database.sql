CREATE DATABASE shopdienthoai;
USE shopdienthoai;

-- Bảng người dùng
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng danh mục
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

-- Bảng sản phẩm
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    price DECIMAL(15,0) NOT NULL,
    category_id INT,
    rating INT DEFAULT 5,
    image VARCHAR(255),
    description TEXT,
    stock INT DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Bảng bình luận
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Bảng giỏ hàng (sử dụng session, nhưng có thể lưu tạm nếu cần)
-- Ở đây ta dùng session, không cần bảng.

-- Bảng đơn hàng
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(15,0) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    coupon_code VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Bảng chi tiết đơn hàng
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(15,0) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Bảng mã giảm giá
CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_percent INT DEFAULT 0,
    discount_amount DECIMAL(15,0) DEFAULT 0,
    expiry_date DATE,
    usage_limit INT DEFAULT 100,
    used_count INT DEFAULT 0
);

-- Bảng yêu thích
CREATE TABLE favorites (
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Chèn dữ liệu mẫu
INSERT INTO categories (name) VALUES ('Điện thoại'), ('Laptop'), ('Phụ kiện');

INSERT INTO products (name, price, category_id, rating, image, description, stock) VALUES
('iPhone 15', 20000000, 1, 5, 'https://via.placeholder.com/150', 'Điện thoại Apple mới nhất', 10),
('Samsung S24', 18000000, 1, 4, 'https://via.placeholder.com/150', 'Điện thoại Samsung cao cấp', 15),
('Laptop Dell XPS', 25000000, 2, 5, 'https://via.placeholder.com/150', 'Laptop Dell cao cấp', 5),
('Tai nghe Sony', 1500000, 3, 3, 'https://via.placeholder.com/150', 'Tai nghe chống ồn', 20);

INSERT INTO users (fullname, email, password, role) VALUES
('Admin', 'admin@shop.com', '$2y$10$YourHashedPasswordHere', 'admin'),
('Nguyễn Văn A', 'a@mail.com', '$2y$10$...', 'user');

-- (Lưu ý: cần tạo mật khẩu thật bằng password_hash() khi đăng ký)