-- Database mẫu cho dự án Tree Green Coffee
-- Cách dùng:
-- 1. Mở phpMyAdmin
-- 2. Tạo database hoặc import trực tiếp file này
-- 3. Kiểm tra file config/db.php đang dùng $dbname = "coffee_db"
--
-- Tài khoản demo sau khi import:
-- Admin:    admin@treegreen.com    / password
-- Employee: employee@treegreen.com / password
-- Customer: customer@example.com   / password

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

CREATE DATABASE IF NOT EXISTS `coffee_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `coffee_db`;

DROP TABLE IF EXISTS `coupon_history`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `order_details`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `coupons`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(150) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','employee','customer') NOT NULL DEFAULT 'customer',
  `points` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email` (`email`),
  UNIQUE KEY `unique_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_products_category_id` (`category_id`),
  CONSTRAINT `fk_products_categories`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_value` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `expiry_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_coupon_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `fullname` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('cod','banking') NOT NULL DEFAULT 'cod',
  `status` varchar(50) NOT NULL DEFAULT 'Chờ xử lý',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_orders_user_id` (`user_id`),
  KEY `idx_orders_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng đang được process_checkout.php sử dụng để lưu chi tiết đơn hàng.
CREATE TABLE `order_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_details_order_id` (`order_id`),
  CONSTRAINT `fk_order_details_orders`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng bổ sung cho order_detail.php, vì file này đang đọc bảng order_items.
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order_id` (`order_id`),
  KEY `idx_order_items_product_id` (`product_id`),
  CONSTRAINT `fk_order_items_orders`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_products`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `coupon_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `phone` varchar(20) DEFAULT NULL,
  `coupon_code` varchar(50) NOT NULL,
  `used_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_coupon_history_user_id` (`user_id`),
  KEY `idx_coupon_history_phone` (`phone`),
  KEY `idx_coupon_history_coupon_code` (`coupon_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `phone`, `password`, `role`, `points`, `status`, `created_at`) VALUES
(1, 'Quản trị viên Tree Green', 'admin', 'admin@treegreen.com', '0900000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'admin', 0, 1, NOW()),
(2, 'Nhân viên Tree Green', 'employee', 'employee@treegreen.com', '0900000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'employee', 0, 1, NOW()),
(3, 'Khách hàng demo', 'customer', 'customer@example.com', '0900000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'customer', 25, 1, NOW());

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Cà phê', 'Các món cà phê đặc trưng của Tree Green Coffee'),
(2, 'Trà', 'Các món trà trái cây và trà thanh mát'),
(3, 'Matcha', 'Các món matcha và đồ uống vị trà xanh'),
(4, 'Bánh ngọt', 'Các món bánh ăn kèm cà phê');

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `image`, `status`) VALUES
(1, 1, 'Cà phê sữa đá', 'Cà phê rang xay đậm vị kết hợp sữa đặc truyền thống.', 45000, 'cafesuada.jpg', 1),
(2, 1, 'Bạc xỉu', 'Vị cà phê nhẹ nhàng, nhiều sữa, phù hợp cho người thích vị béo.', 45000, 'bac-xiu.jpg', 1),
(3, 1, 'Cà phê muối', 'Cà phê đậm đà kết hợp lớp kem muối béo mặn nhẹ.', 55000, 'cafe-muoi.jpg', 1),
(4, 1, 'Latte Macchiato', 'Sữa tươi, espresso và lớp foam mềm mịn.', 55000, 'latemachiato.jpg', 1),
(5, 3, 'Matcha Latte', 'Matcha thơm nhẹ kết hợp sữa tươi thanh mát.', 50000, 'matcha-latte.jpg', 1),
(6, 3, 'Matcha Truyền Thống', 'Vị trà xanh đậm, hậu vị thanh và ít ngọt.', 48000, 'matcha.jpg', 1),
(7, 2, 'Trà Đào', 'Trà đào thanh mát với hương trái cây dễ uống.', 45000, 'tra-dao.jpg', 1),
(8, 2, 'Trà Dâu', 'Trà trái cây vị dâu chua ngọt cân bằng.', 45000, 'tra-dau.jpg', 1),
(9, 2, 'Trà Vải', 'Trà vải thơm nhẹ, phù hợp cho ngày nóng.', 45000, 'tra-vai.jpg', 1),
(10, 2, 'Trà Nhãn Sen', 'Hương nhãn và sen nhẹ nhàng, thanh mát.', 50000, 'tra-nhan-sen.jpg', 1),
(11, 2, 'Cold Brew Tea', 'Trà ủ lạnh vị dịu, hậu vị sạch và tươi.', 60000, 'Cold Brew Tea.jpg', 1),
(12, 4, 'Croissant', 'Bánh sừng bò giòn xốp, dùng kèm cà phê rất hợp.', 35000, 'croissant.jpg', 1),
(13, 4, 'Cheesecake', 'Bánh phô mai mềm mịn, vị béo nhẹ.', 50000, 'cheesecake.jpg', 1),
(14, 4, 'Tiramisu', 'Bánh tiramisu vị cà phê cacao cổ điển.', 55000, 'tiramisu.jpg', 1);

INSERT INTO `coupons` (`id`, `code`, `discount_value`, `status`, `expiry_date`) VALUES
(1, 'WELCOME20', 20000, 1, '2030-12-31'),
(2, 'TREEGREEN50', 50000, 1, '2030-12-31'),
(3, 'FREESHIP', 15000, 1, '2030-12-31');

INSERT INTO `orders` (`id`, `user_id`, `fullname`, `phone`, `address`, `note`, `total_amount`, `payment_method`, `status`, `created_at`) VALUES
(1, 3, 'Khách hàng demo', '0900000003', '123 Đường Cà Phê, Quận 1, TP.HCM', 'Ít đá, ít ngọt', 95000, 'cod', 'Hoàn thành', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, 3, 'Khách hàng demo', '0900000003', '123 Đường Cà Phê, Quận 1, TP.HCM', 'Giao trong giờ hành chính', 105000, 'banking', 'Chờ xử lý', DATE_SUB(NOW(), INTERVAL 1 DAY));

INSERT INTO `order_details` (`order_id`, `product_name`, `price`, `quantity`, `image`) VALUES
(1, 'Cà phê sữa đá', 45000, 1, 'images/cafesuada.jpg'),
(1, 'Matcha Latte', 50000, 1, 'images/matcha-latte.jpg'),
(2, 'Cà phê muối', 55000, 1, 'images/cafe-muoi.jpg'),
(2, 'Cheesecake', 50000, 1, 'images/cheesecake.jpg');

INSERT INTO `order_items` (`order_id`, `product_id`, `price`, `quantity`) VALUES
(1, 1, 45000, 1),
(1, 5, 50000, 1),
(2, 3, 55000, 1),
(2, 13, 50000, 1);

INSERT INTO `coupon_history` (`user_id`, `phone`, `coupon_code`, `used_at`) VALUES
(3, '0900000003', 'WELCOME20', DATE_SUB(NOW(), INTERVAL 3 DAY));

COMMIT;
