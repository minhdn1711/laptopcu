-- ─────────────────────────────────────────────────────
-- WebLaptop – MySQL Init Script
-- Chạy tự động khi container khởi động lần đầu
-- ─────────────────────────────────────────────────────

-- Tạo database (đã tạo bởi MYSQL_DATABASE trong compose, nhưng để chắc)
CREATE DATABASE IF NOT EXISTS `weblaptop_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Cấp quyền đầy đủ cho wl_user
GRANT ALL PRIVILEGES ON `weblaptop_db`.* TO 'wl_user'@'%';
FLUSH PRIVILEGES;

USE `weblaptop_db`;

-- ─────────────────────────────────────────────────────
-- (Tùy chọn) Pre-insert WordPress options để skip wizard
-- Bỏ comment nếu muốn bypass màn hình cài đặt WP
-- ─────────────────────────────────────────────────────

-- SET @siteurl = 'http://localhost:8080';
-- INSERT IGNORE INTO wl_options (option_name, option_value, autoload) VALUES
--   ('siteurl', @siteurl, 'yes'),
--   ('blogname', 'WebLaptop', 'yes'),
--   ('blogdescription', 'Laptop cũ giá rẻ uy tín', 'yes'),
--   ('admin_email', 'admin@weblaptop.vn', 'yes');
