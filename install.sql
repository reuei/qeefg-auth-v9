-- QEEFG Auth Station V9 - Database Schema
-- MySQL 5.7+, PHP 8.1+

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `qf_users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `password` varchar(255) NOT NULL,
    `email` varchar(100) NOT NULL DEFAULT '',
    `nickname` varchar(50) NOT NULL DEFAULT '',
    `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
    `status` tinyint(1) NOT NULL DEFAULT 1,
    `reg_ip` varchar(45) NOT NULL DEFAULT '',
    `created_at` int(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`),
    KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qf_admins` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `password` varchar(255) NOT NULL,
    `email` varchar(100) NOT NULL DEFAULT '',
    `status` tinyint(1) NOT NULL DEFAULT 1,
    `created_at` int(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qf_products` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `description` text,
    `price` decimal(10,2) NOT NULL DEFAULT 0.00,
    `download_file` varchar(255) NOT NULL DEFAULT '',
    `status` tinyint(1) NOT NULL DEFAULT 1,
    `created_at` int(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qf_orders` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `order_no` varchar(30) NOT NULL,
    `user_id` int(11) NOT NULL,
    `product_id` int(11) NOT NULL,
    `price` decimal(10,2) NOT NULL DEFAULT 0.00,
    `status` tinyint(1) NOT NULL DEFAULT 1,
    `created_at` int(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_order_no` (`order_no`),
    KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qf_licenses` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL DEFAULT 0,
    `product_id` int(11) NOT NULL,
    `license_key` varchar(50) NOT NULL,
    `feature_code` varchar(64) NOT NULL DEFAULT '',
    `status` tinyint(1) NOT NULL DEFAULT 1,
    `created_at` int(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_license_key` (`license_key`),
    KEY `idx_user_id` (`user_id`),
    KEY `idx_product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qf_balance_logs` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `type` varchar(20) NOT NULL DEFAULT 'buy',
    `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
    `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
    `remark` varchar(255) NOT NULL DEFAULT '',
    `created_at` int(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qf_feedback` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `type` varchar(20) NOT NULL DEFAULT 'suggestion',
    `content` text NOT NULL,
    `status` tinyint(1) NOT NULL DEFAULT 0,
    `created_at` int(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qf_settings` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `setting_key` varchar(100) NOT NULL,
    `setting_value` text,
    `created_at` int(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 默认管理员 admin / admin123
INSERT INTO `qf_admins` (`username`, `password`, `email`, `status`, `created_at`) VALUES
('admin', '$2y$12$4LwUraRyCrflSJ0pfsyFpelCVKG5Kz5zINn70reeTzAXZzKHwi5.G', 'admin@qeefg.com', 1, UNIX_TIMESTAMP());

-- 默认用户（19558905708 / bjb201125）
INSERT INTO `qf_users` (`username`, `password`, `email`, `status`, `balance`, `created_at`) VALUES
('admin', '$2y$12$4LwUraRyCrflSJ0pfsyFpelCVKG5Kz5zINn70reeTzAXZzKHwi5.G', 'admin@qeefg.com', 1, 1000.00, UNIX_TIMESTAMP()),
('19558905708', '$2y$12$ZGRYOTT8bvCtjog1o310OuGdXFcB8jaCR2zryNqgcUtHbzX1cevt2', '19558905708@qq.com', 1, 1000.00, UNIX_TIMESTAMP());

-- 默认产品
INSERT INTO `qf_products` (`name`, `description`, `price`, `status`, `created_at`) VALUES
('QEEFG Core', '基础版本，适合个人开发者使用', 99.00, 1, UNIX_TIMESTAMP()),
('QEEFG Pro', '专业版本，提供完整功能支持', 299.00, 1, UNIX_TIMESTAMP()),
('QEEFG Enterprise', '企业版本，提供高级功能和技术支持', 999.00, 1, UNIX_TIMESTAMP());

-- 默认设置
INSERT INTO `qf_settings` (`setting_key`, `setting_value`, `created_at`) VALUES
('site_name', 'QEEFG授权站', UNIX_TIMESTAMP()),
('site_title', 'QEEFG授权站 - 便捷快速的授权管理系统', UNIX_TIMESTAMP()),
('site_description', 'QEEFG授权站 - 便捷快速的授权管理系统', UNIX_TIMESTAMP()),
('site_keywords', '授权,license,QEEFG,软件授权', UNIX_TIMESTAMP()),
('site_copyright', '2024-2026 QEEFG. All rights reserved.', UNIX_TIMESTAMP()),
('site_icp', '', UNIX_TIMESTAMP()),
('global_notice', '欢迎使用 QEEFG 授权站 V9！', UNIX_TIMESTAMP()),
('license_default_days', '365', UNIX_TIMESTAMP()),
('theme_color', '#667eea', UNIX_TIMESTAMP());
