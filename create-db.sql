-- WebLaptop Database Setup
-- Chạy file này trong phpMyAdmin → SQL tab
-- HOẶC: mysql -u root -p < create-db.sql

CREATE DATABASE IF NOT EXISTS `weblaptop_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Tạo user riêng (tùy chọn, an toàn hơn dùng root)
-- CREATE USER IF NOT EXISTS 'wl_user'@'localhost' IDENTIFIED BY 'wl_password_strong';
-- GRANT ALL PRIVILEGES ON `weblaptop_db`.* TO 'wl_user'@'localhost';
-- FLUSH PRIVILEGES;

SELECT 'Database weblaptop_db created successfully!' AS message;
