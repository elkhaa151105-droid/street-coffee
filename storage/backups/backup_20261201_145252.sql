-- STREET COFFEE POS BACKUP
-- Date: 2026-12-01 14:52:52

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `details` text DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_al_action` (`action`),
  KEY `idx_al_entity` (`entity_type`,`entity_id`),
  KEY `idx_al_created` (`created_at`),
  KEY `fk_al_user` (`user_id`),
  CONSTRAINT `fk_al_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('1', '1', 'LOGIN', 'users', '1', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 16:40:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('2', '2', 'LOGIN', 'users', '2', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 16:41:06');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('3', '2', 'OPEN_SHIFT', 'cash_shifts', '4', NULL, '{\"opening_cash\":200000}', 'Membuka shift kasir #4 dengan modal Rp 200,000', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 16:42:07');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('4', '2', 'LOGOUT', 'users', '2', NULL, NULL, 'User logout dari sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 16:43:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('5', '1', 'LOGIN', 'users', '1', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 16:43:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('6', '1', 'UPDATE_SETTINGS', 'settings', NULL, NULL, NULL, 'Memperbarui konfigurasi toko', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 17:51:54');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('7', '1', 'OPEN_SHIFT', 'cash_shifts', '5', NULL, '{\"opening_cash\":200000}', 'Membuka shift kasir #5 dengan modal Rp 200,000', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 17:52:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('8', '1', 'LOGOUT', 'users', '1', NULL, NULL, 'User logout dari sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-29 14:49:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('9', '2', 'LOGIN', 'users', '2', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-29 14:49:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('10', '2', 'LOGOUT', 'users', '2', NULL, NULL, 'User logout dari sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-29 14:49:59');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('11', '1', 'LOGIN', 'users', '1', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-29 20:30:39');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('12', '1', 'LOGIN', 'users', '1', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Antigravity/2.28.2 Chrome/152.0.7977.130 Electron/44.5.1 Safari/537.36', '2026-11-28 22:15:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('13', '1', 'LOGIN', 'users', '1', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 22:15:48');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('14', '1', 'LOGIN', 'users', '1', NULL, NULL, 'User berhasil login ke sistem.', '127.0.0.1', '', '2026-11-28 22:29:14');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('15', '1', 'LOGIN', 'users', '1', NULL, NULL, 'User berhasil login ke sistem.', '127.0.0.1', '', '2026-11-28 22:37:26');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('16', '1', 'UPDATE', 'recipes', '3', NULL, '{\"ingredients_count\":2}', 'Memperbarui formula resep varian ID 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 22:43:28');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('17', '1', 'UPDATE', 'products', '2', '{\"id\":2,\"category_id\":1,\"sku\":\"PRD-AME\",\"name\":\"Americano\",\"product_type\":\"recipe\",\"description\":\"Espresso dipadukan dengan air mineral murni\",\"image\":null,\"base_price\":\"15000.00\",\"packaged_stock\":\"0.00\",\"packaged_min_stock\":\"0.00\",\"packaged_unit_cost\":\"0.00\",\"is_available\":1,\"is_active\":1,\"created_at\":\"2026-10-27 00:28:23\",\"updated_at\":\"2026-10-27 00:28:23\",\"category_name\":\"Espresso Based\",\"variants\":[{\"id\":3,\"product_id\":2,\"variant_name\":\"Hot (8oz)\",\"sku_suffix\":\"HOT\",\"price\":\"15000.00\",\"is_active\":1,\"created_at\":\"2026-10-27 00:28:23\",\"updated_at\":\"2026-10-27 00:28:23\",\"hpp_estimate\":\"4950.00000\"},{\"id\":4,\"product_id\":2,\"variant_name\":\"Iced (12oz)\",\"sku_suffix\":\"ICE\",\"price\":\"17000.00\",\"is_active\":1,\"created_at\":\"2026-10-27 00:28:23\",\"updated_at\":\"2026-10-27 00:28:23\",\"hpp_estimate\":\"6000.00000\"}]}', '{\"name\":\"Americano\"}', 'Memperbarui produk Americano', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 09:56:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('18', '1', 'UPDATE', 'products', '5', '{\"id\":5,\"category_id\":2,\"sku\":\"PRD-KPS\",\"name\":\"Es Kopi Susu Gula Aren\",\"product_type\":\"recipe\",\"description\":\"Menu andalan Street Coffee: espresso, fresh milk, gula aren asli\",\"image\":null,\"base_price\":\"18000.00\",\"packaged_stock\":\"0.00\",\"packaged_min_stock\":\"0.00\",\"packaged_unit_cost\":\"0.00\",\"is_available\":1,\"is_active\":1,\"created_at\":\"2026-10-27 00:28:23\",\"updated_at\":\"2026-10-27 00:28:23\",\"category_name\":\"Coffee Milk\",\"variants\":[{\"id\":9,\"product_id\":5,\"variant_name\":\"Regular (12oz)\",\"sku_suffix\":\"REG\",\"price\":\"18000.00\",\"is_active\":1,\"created_at\":\"2026-10-27 00:28:23\",\"updated_at\":\"2026-10-27 00:28:23\",\"hpp_estimate\":\"9265.00000\"},{\"id\":10,\"product_id\":5,\"variant_name\":\"Large (14oz)\",\"sku_suffix\":\"LRG\",\"price\":\"22000.00\",\"is_active\":1,\"created_at\":\"2026-10-27 00:28:23\",\"updated_at\":\"2026-10-27 00:28:23\",\"hpp_estimate\":\"12145.00000\"}]}', '{\"name\":\"Es Kopi Susu Gula Aren\"}', 'Memperbarui produk Es Kopi Susu Gula Aren', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 09:58:21');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('19', '1', 'OPEN_SHIFT', 'cash_shifts', '7', NULL, '{\"opening_cash\":100000}', 'Membuka shift kasir #7 dengan modal Rp 100,000', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 09:58:37');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('20', '1', 'LOGOUT', 'users', '1', NULL, NULL, 'User logout dari sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 09:59:15');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('21', '2', 'LOGIN', 'users', '2', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 09:59:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('22', '2', 'SALE', 'sales', '47', NULL, '{\"sale_number\":\"TRX-20261130-0001\",\"total\":\"33000.00\"}', 'Transaksi kasir TRX-20261130-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 10:00:20');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('23', '1', 'LOGIN', 'users', '1', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.36.0', '2026-12-01 20:37:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('24', '2', 'LOGIN', 'users', '2', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 20:38:47');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('25', '2', 'LOGOUT', 'users', '2', NULL, NULL, 'User logout dari sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 20:39:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('26', '1', 'LOGIN', 'users', '1', NULL, NULL, 'User berhasil login ke sistem.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 20:39:16');

DROP TABLE IF EXISTS `cash_shifts`;
CREATE TABLE `cash_shifts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `shift_date` date NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime DEFAULT NULL,
  `opening_cash` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_sales` decimal(12,2) NOT NULL DEFAULT 0.00,
  `qris_sales` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_in` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_out` decimal(12,2) NOT NULL DEFAULT 0.00,
  `expected_cash` decimal(12,2) NOT NULL DEFAULT 0.00,
  `actual_cash` decimal(12,2) DEFAULT NULL,
  `difference` decimal(12,2) DEFAULT NULL,
  `status` enum('open','closed') NOT NULL DEFAULT 'open',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_shifts_user` (`user_id`),
  KEY `idx_shifts_date` (`shift_date`),
  KEY `idx_shifts_status` (`status`),
  CONSTRAINT `fk_shifts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cash_shifts` (`id`, `user_id`, `shift_date`, `start_time`, `end_time`, `opening_cash`, `cash_sales`, `qris_sales`, `cash_in`, `cash_out`, `expected_cash`, `actual_cash`, `difference`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('1', '1', '2026-10-27', '2026-10-27 01:03:34', '2026-10-27 01:06:45', '200000.00', '255000.00', '30000.00', '0.00', '0.00', '455000.00', '460000.00', '5000.00', 'closed', 'Shift Test | Penutupan: Shift malam pas', '2026-10-27 01:03:34', '2026-10-27 01:06:45');
INSERT INTO `cash_shifts` (`id`, `user_id`, `shift_date`, `start_time`, `end_time`, `opening_cash`, `cash_sales`, `qris_sales`, `cash_in`, `cash_out`, `expected_cash`, `actual_cash`, `difference`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('2', '1', '2026-10-28', '2026-10-28 16:38:49', '2026-10-28 16:38:49', '200000.00', '95000.00', '10000.00', '0.00', '0.00', '295000.00', '300000.00', '5000.00', 'closed', 'Shift Test | Penutupan: Shift malam pas', '2026-10-28 16:38:49', '2026-10-28 16:38:49');
INSERT INTO `cash_shifts` (`id`, `user_id`, `shift_date`, `start_time`, `end_time`, `opening_cash`, `cash_sales`, `qris_sales`, `cash_in`, `cash_out`, `expected_cash`, `actual_cash`, `difference`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('3', '1', '2026-10-28', '2026-10-28 16:39:43', '2026-10-28 16:39:43', '200000.00', '95000.00', '10000.00', '0.00', '0.00', '295000.00', '300000.00', '5000.00', 'closed', 'Shift Test | Penutupan: Shift malam pas', '2026-10-28 16:39:43', '2026-10-28 16:39:43');
INSERT INTO `cash_shifts` (`id`, `user_id`, `shift_date`, `start_time`, `end_time`, `opening_cash`, `cash_sales`, `qris_sales`, `cash_in`, `cash_out`, `expected_cash`, `actual_cash`, `difference`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('4', '2', '2026-10-28', '2026-10-28 16:42:07', '2026-10-28 16:46:13', '200000.00', '95000.00', '10000.00', '0.00', '0.00', '295000.00', '300000.00', '5000.00', 'closed', 'Shift malam pas', '2026-10-28 16:42:07', '2026-10-28 16:46:13');
INSERT INTO `cash_shifts` (`id`, `user_id`, `shift_date`, `start_time`, `end_time`, `opening_cash`, `cash_sales`, `qris_sales`, `cash_in`, `cash_out`, `expected_cash`, `actual_cash`, `difference`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('5', '1', '2026-10-28', '2026-10-28 17:52:27', '2026-11-28 22:28:55', '200000.00', '95000.00', '10000.00', '0.00', '0.00', '295000.00', '300000.00', '5000.00', 'closed', 'Shift malam pas', '2026-10-28 17:52:27', '2026-11-28 22:28:55');
INSERT INTO `cash_shifts` (`id`, `user_id`, `shift_date`, `start_time`, `end_time`, `opening_cash`, `cash_sales`, `qris_sales`, `cash_in`, `cash_out`, `expected_cash`, `actual_cash`, `difference`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('6', '1', '2026-11-28', '2026-11-28 22:36:32', '2026-11-28 22:36:32', '200000.00', '95000.00', '10000.00', '0.00', '0.00', '295000.00', '300000.00', '5000.00', 'closed', 'Shift Test | Penutupan: Shift malam pas', '2026-11-28 22:36:32', '2026-11-28 22:36:32');
INSERT INTO `cash_shifts` (`id`, `user_id`, `shift_date`, `start_time`, `end_time`, `opening_cash`, `cash_sales`, `qris_sales`, `cash_in`, `cash_out`, `expected_cash`, `actual_cash`, `difference`, `status`, `notes`, `created_at`, `updated_at`) VALUES ('7', '1', '2026-11-30', '2026-11-30 09:58:37', '2026-12-01 20:52:52', '100000.00', '128000.00', '10000.00', '0.00', '0.00', '228000.00', '233000.00', '5000.00', 'closed', 'Shift malam pas', '2026-11-30 09:58:37', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_cat_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'Espresso Based', 'espresso-based', 'Kopi murni berbasis espresso ekstraksi mesin', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'Coffee Milk', 'coffee-milk', 'Kreasi kopi susu khas Street Coffee dengan gula aren', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'Manual Brew', 'manual-brew', 'Seduhan manual filter V60, Aeropress, Japanese Ice', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'Non Coffee', 'non-coffee', 'Minuman segar berbasis susu, matcha, dan cokelat murni', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'Tea', 'tea', 'Artisan tea dan ice flavored tea', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'Add-ons', 'add-ons', 'Ekstra shot espresso, sirup, topping', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('7', 'Bottled Drinks', 'bottled-drinks', 'Minuman kemasan siap minum', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `expense_number` varchar(50) NOT NULL,
  `category` varchar(100) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `payment_source` enum('cash_drawer','bank') NOT NULL DEFAULT 'cash_drawer',
  `shift_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `expense_number` (`expense_number`),
  KEY `idx_exp_date` (`expense_date`),
  KEY `idx_exp_category` (`category`),
  KEY `idx_exp_shift` (`shift_id`),
  KEY `fk_exp_user` (`user_id`),
  CONSTRAINT `fk_exp_shift` FOREIGN KEY (`shift_id`) REFERENCES `cash_shifts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_exp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `expenses` (`id`, `expense_number`, `category`, `amount`, `expense_date`, `payment_source`, `shift_id`, `user_id`, `notes`, `created_at`) VALUES ('1', 'EXP-TEST-1793037912', 'Listrik & Air', '75000.00', '2026-10-27', 'bank', NULL, '1', 'Test Biaya', '2026-10-27 01:05:12');
INSERT INTO `expenses` (`id`, `expense_number`, `category`, `amount`, `expense_date`, `payment_source`, `shift_id`, `user_id`, `notes`, `created_at`) VALUES ('2', 'EXP-TEST-1793038005', 'Listrik & Air', '75000.00', '2026-10-27', 'bank', NULL, '1', 'Test Biaya', '2026-10-27 01:06:45');
INSERT INTO `expenses` (`id`, `expense_number`, `category`, `amount`, `expense_date`, `payment_source`, `shift_id`, `user_id`, `notes`, `created_at`) VALUES ('3', 'EXP-TEST-1793180329', 'Listrik & Air', '75000.00', '2026-10-28', 'bank', NULL, '1', 'Test Biaya', '2026-10-28 16:38:49');
INSERT INTO `expenses` (`id`, `expense_number`, `category`, `amount`, `expense_date`, `payment_source`, `shift_id`, `user_id`, `notes`, `created_at`) VALUES ('4', 'EXP-TEST-1793180383', 'Listrik & Air', '75000.00', '2026-10-28', 'bank', NULL, '1', 'Test Biaya', '2026-10-28 16:39:43');
INSERT INTO `expenses` (`id`, `expense_number`, `category`, `amount`, `expense_date`, `payment_source`, `shift_id`, `user_id`, `notes`, `created_at`) VALUES ('5', 'EXP-TEST-1793180773', 'Listrik & Air', '75000.00', '2026-10-28', 'bank', NULL, '1', 'Test Biaya', '2026-10-28 16:46:13');
INSERT INTO `expenses` (`id`, `expense_number`, `category`, `amount`, `expense_date`, `payment_source`, `shift_id`, `user_id`, `notes`, `created_at`) VALUES ('6', 'EXP-TEST-1795879735', 'Listrik & Air', '75000.00', '2026-11-28', 'bank', NULL, '1', 'Test Biaya', '2026-11-28 22:28:55');
INSERT INTO `expenses` (`id`, `expense_number`, `category`, `amount`, `expense_date`, `payment_source`, `shift_id`, `user_id`, `notes`, `created_at`) VALUES ('7', 'EXP-TEST-1795880192', 'Listrik & Air', '75000.00', '2026-11-28', 'bank', NULL, '1', 'Test Biaya', '2026-11-28 22:36:32');
INSERT INTO `expenses` (`id`, `expense_number`, `category`, `amount`, `expense_date`, `payment_source`, `shift_id`, `user_id`, `notes`, `created_at`) VALUES ('8', 'EXP-TEST-1796133172', 'Listrik & Air', '75000.00', '2026-12-01', 'bank', NULL, '1', 'Test Biaya', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `ingredients`;
CREATE TABLE `ingredients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `unit` varchar(20) NOT NULL,
  `min_stock` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_ingr_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'ING-001', 'Biji Kopi House Blend (Arabica 70% Robusta 30%)', 'Biji Kopi', 'gram', '1000.00', '7964.00', '250.00', '1', '2026-10-27 00:28:23', '2026-11-30 10:00:20');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'ING-002', 'Fresh Milk Pasteurisasi', 'Dairy', 'ml', '3000.00', '14880.00', '22.00', '1', '2026-10-27 00:28:23', '2026-11-30 10:00:20');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'ING-003', 'Gula Aren Cair Murni', 'Pemanis', 'ml', '1000.00', '3975.00', '35.00', '1', '2026-10-27 00:28:23', '2026-11-30 10:00:20');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'ING-004', 'Sirup Karamel Gourmet', 'Sirup', 'ml', '500.00', '1500.00', '120.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'ING-005', 'Matcha Powder Pure Uji', 'Powder', 'gram', '300.00', '1500.00', '350.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'ING-006', 'Dark Chocolate Powder 70%', 'Powder', 'gram', '500.00', '2500.00', '200.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('7', 'ING-007', 'Teh Hitam Premium', 'Teh', 'gram', '200.00', '1000.00', '100.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('8', 'ING-008', 'Sirup Lemon Fresh', 'Sirup', 'ml', '500.00', '2000.00', '80.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('9', 'ING-009', 'Cup Paper Hot 8oz', 'Packaging', 'pcs', '100.00', '299.00', '450.00', '1', '2026-10-27 00:28:23', '2026-11-30 10:00:20');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('10', 'ING-010', 'Cup Cold 12oz + Tutup Dome', 'Packaging', 'pcs', '150.00', '499.00', '650.00', '1', '2026-10-27 00:28:23', '2026-11-30 10:00:20');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('11', 'ING-011', 'Cup Cold 14oz + Tutup Flat', 'Packaging', 'pcs', '150.00', '500.00', '700.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('12', 'ING-012', 'Sedotan Higienis Steril', 'Packaging', 'pcs', '200.00', '999.00', '100.00', '1', '2026-10-27 00:28:23', '2026-11-30 10:00:20');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('13', 'ING-013', 'Es Batu Kristal Tube', 'Es', 'gram', '5000.00', '29900.00', '5.00', '1', '2026-10-27 00:28:23', '2026-11-30 10:00:20');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('14', 'TEST-ING-1793037814', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '300.00', '50.00', '1', '2026-10-27 01:03:34', '2026-10-27 01:03:34');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('15', 'TEST-ING-1793037856', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '300.00', '50.00', '1', '2026-10-27 01:04:16', '2026-10-27 01:04:17');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('16', 'TEST-ING-1793037912', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '280.00', '50.00', '1', '2026-10-27 01:05:12', '2026-10-27 01:05:12');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('17', 'TEST-ING-1793037979', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '280.00', '50.00', '1', '2026-10-27 01:06:19', '2026-10-27 01:06:19');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('18', 'TEST-ING-1793038005', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '270.00', '50.00', '1', '2026-10-27 01:06:45', '2026-10-27 01:06:45');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('19', 'TEST-ING-1793180329', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '270.00', '50.00', '1', '2026-10-28 16:38:49', '2026-10-28 16:38:49');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('20', 'TEST-ING-1793180383', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '270.00', '50.00', '1', '2026-10-28 16:39:43', '2026-10-28 16:39:43');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('21', 'TEST-ING-1793180773', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '270.00', '50.00', '1', '2026-10-28 16:46:13', '2026-10-28 16:46:13');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('22', 'TEST-ING-1795879735', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '270.00', '50.00', '1', '2026-11-28 22:28:55', '2026-11-28 22:28:55');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('23', 'TEST-ING-1795880192', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '270.00', '50.00', '1', '2026-11-28 22:36:32', '2026-11-28 22:36:32');
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`, `created_at`, `updated_at`) VALUES ('24', 'TEST-ING-1796133172', 'Bahan Uji Test', 'Uji', 'gram', '50.00', '270.00', '50.00', '1', '2026-12-01 20:52:52', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_id` int(11) NOT NULL,
  `payment_method` enum('cash','qris') NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL,
  `change_due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reference_no` varchar(100) DEFAULT NULL,
  `verified_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pay_sale` (`sale_id`),
  KEY `idx_pay_method` (`payment_method`),
  KEY `fk_pay_user` (`verified_by`),
  CONSTRAINT `fk_pay_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pay_user` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('2', '2', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-27 01:05:12');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('3', '3', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-27 01:05:12');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('4', '4', 'cash', '50000.00', '30000.00', NULL, '1', '2026-10-27 01:05:12');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('5', '5', 'qris', '10000.00', '0.00', 'QRIS-REF-998877', '1', '2026-10-27 01:05:12');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('6', '6', 'cash', '50000.00', '35000.00', NULL, '1', '2026-10-27 01:05:12');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('7', '7', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-27 01:06:19');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('8', '8', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-27 01:06:19');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('9', '9', 'cash', '50000.00', '30000.00', NULL, '1', '2026-10-27 01:06:19');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('10', '10', 'qris', '10000.00', '0.00', 'QRIS-REF-998877', '1', '2026-10-27 01:06:19');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('11', '11', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-27 01:06:45');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('12', '12', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-27 01:06:45');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('13', '13', 'cash', '50000.00', '30000.00', NULL, '1', '2026-10-27 01:06:45');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('14', '14', 'qris', '10000.00', '0.00', 'QRIS-REF-998877', '1', '2026-10-27 01:06:45');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('15', '15', 'cash', '50000.00', '35000.00', NULL, '1', '2026-10-27 01:06:45');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('16', '16', 'cash', '50000.00', '35000.00', NULL, '1', '2026-10-27 01:06:45');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('17', '17', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-28 16:38:49');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('18', '18', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-28 16:38:49');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('19', '19', 'cash', '50000.00', '30000.00', NULL, '1', '2026-10-28 16:38:49');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('20', '20', 'qris', '10000.00', '0.00', 'QRIS-REF-998877', '1', '2026-10-28 16:38:49');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('21', '21', 'cash', '50000.00', '35000.00', NULL, '1', '2026-10-28 16:38:49');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('22', '22', 'cash', '50000.00', '35000.00', NULL, '1', '2026-10-28 16:38:49');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('23', '23', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-28 16:39:43');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('24', '24', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-28 16:39:43');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('25', '25', 'cash', '50000.00', '30000.00', NULL, '1', '2026-10-28 16:39:43');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('26', '26', 'qris', '10000.00', '0.00', 'QRIS-REF-998877', '1', '2026-10-28 16:39:43');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('27', '27', 'cash', '50000.00', '35000.00', NULL, '1', '2026-10-28 16:39:43');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('28', '28', 'cash', '50000.00', '35000.00', NULL, '1', '2026-10-28 16:39:43');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('29', '29', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-28 16:46:13');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('30', '30', 'cash', '30000.00', '0.00', NULL, '1', '2026-10-28 16:46:13');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('31', '31', 'cash', '50000.00', '30000.00', NULL, '1', '2026-10-28 16:46:13');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('32', '32', 'qris', '10000.00', '0.00', 'QRIS-REF-998877', '1', '2026-10-28 16:46:13');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('33', '33', 'cash', '50000.00', '35000.00', NULL, '1', '2026-10-28 16:46:13');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('34', '34', 'cash', '50000.00', '35000.00', NULL, '1', '2026-10-28 16:46:13');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('35', '35', 'cash', '30000.00', '0.00', NULL, '1', '2026-11-28 22:28:55');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('36', '36', 'cash', '30000.00', '0.00', NULL, '1', '2026-11-28 22:28:55');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('37', '37', 'cash', '50000.00', '30000.00', NULL, '1', '2026-11-28 22:28:55');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('38', '38', 'qris', '10000.00', '0.00', 'QRIS-REF-998877', '1', '2026-11-28 22:28:55');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('39', '39', 'cash', '50000.00', '35000.00', NULL, '1', '2026-11-28 22:28:55');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('40', '40', 'cash', '50000.00', '35000.00', NULL, '1', '2026-11-28 22:28:55');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('41', '41', 'cash', '30000.00', '0.00', NULL, '1', '2026-11-28 22:36:32');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('42', '42', 'cash', '30000.00', '0.00', NULL, '1', '2026-11-28 22:36:32');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('43', '43', 'cash', '50000.00', '30000.00', NULL, '1', '2026-11-28 22:36:32');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('44', '44', 'qris', '10000.00', '0.00', 'QRIS-REF-998877', '1', '2026-11-28 22:36:32');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('45', '45', 'cash', '50000.00', '35000.00', NULL, '1', '2026-11-28 22:36:32');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('46', '46', 'cash', '50000.00', '35000.00', NULL, '1', '2026-11-28 22:36:32');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('47', '47', 'cash', '33000.00', '0.00', NULL, '2', '2026-11-30 10:00:20');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('48', '48', 'cash', '30000.00', '0.00', NULL, '1', '2026-12-01 20:52:52');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('49', '49', 'cash', '30000.00', '0.00', NULL, '1', '2026-12-01 20:52:52');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('50', '50', 'cash', '50000.00', '30000.00', NULL, '1', '2026-12-01 20:52:52');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('51', '51', 'qris', '10000.00', '0.00', 'QRIS-REF-998877', '1', '2026-12-01 20:52:52');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('52', '52', 'cash', '50000.00', '35000.00', NULL, '1', '2026-12-01 20:52:52');
INSERT INTO `payments` (`id`, `sale_id`, `payment_method`, `amount_paid`, `change_due`, `reference_no`, `verified_by`, `created_at`) VALUES ('53', '53', 'cash', '50000.00', '35000.00', NULL, '1', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `product_variants`;
CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `variant_name` varchar(100) NOT NULL,
  `sku_suffix` varchar(30) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_variants_product` (`product_id`),
  KEY `idx_variants_active` (`is_active`),
  CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', 'Hot Single', 'HOT', '12000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '1', 'Hot Double', 'DBL', '16000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('3', '2', 'Hot (8oz)', 'HOT', '15000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('4', '2', 'Iced (12oz)', 'ICE', '17000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('5', '3', 'Hot (8oz)', 'HOT', '18000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('6', '3', 'Iced (12oz)', 'ICE', '20000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('7', '4', 'Hot (8oz)', 'HOT', '18000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('8', '4', 'Iced (12oz)', 'ICE', '20000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('9', '5', 'Regular (12oz)', 'REG', '18000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('10', '5', 'Large (14oz)', 'LRG', '22000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('11', '6', 'Hot (8oz)', 'HOT', '22000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('12', '6', 'Iced (12oz)', 'ICE', '24000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('13', '7', 'Hot (8oz)', 'HOT', '20000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('14', '7', 'Iced (12oz)', 'ICE', '22000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('15', '8', 'Hot (8oz)', 'HOT', '19000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('16', '8', 'Iced (12oz)', 'ICE', '21000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('17', '9', 'Iced (14oz)', 'ICE', '14000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('18', '10', 'Botol 600ml', 'BTL', '5000.00', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('19', '11', 'Reguler Uji', 'REG', '15000.00', '1', '2026-10-27 01:03:34', '2026-10-27 01:03:34');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('20', '12', 'Reguler Uji', 'REG', '15000.00', '1', '2026-10-27 01:04:16', '2026-10-27 01:04:16');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('21', '13', 'Reguler Uji', 'REG', '15000.00', '1', '2026-10-27 01:05:12', '2026-10-27 01:05:12');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('22', '15', 'Reguler Uji', 'REG', '15000.00', '1', '2026-10-27 01:06:19', '2026-10-27 01:06:19');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('23', '17', 'Reguler Uji', 'REG', '15000.00', '1', '2026-10-27 01:06:45', '2026-10-27 01:06:45');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('24', '19', 'Reguler Uji', 'REG', '15000.00', '1', '2026-10-28 16:38:49', '2026-10-28 16:38:49');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('25', '21', 'Reguler Uji', 'REG', '15000.00', '1', '2026-10-28 16:39:43', '2026-10-28 16:39:43');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('26', '23', 'Reguler Uji', 'REG', '15000.00', '1', '2026-10-28 16:46:13', '2026-10-28 16:46:13');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('27', '25', 'Reguler Uji', 'REG', '15000.00', '1', '2026-11-28 22:28:55', '2026-11-28 22:28:55');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('28', '27', 'Reguler Uji', 'REG', '15000.00', '1', '2026-11-28 22:36:32', '2026-11-28 22:36:32');
INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`, `created_at`, `updated_at`) VALUES ('29', '29', 'Reguler Uji', 'REG', '15000.00', '1', '2026-12-01 20:52:52', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `sku` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `product_type` enum('recipe','packaged') NOT NULL DEFAULT 'recipe',
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `base_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `packaged_stock` decimal(12,2) NOT NULL DEFAULT 0.00,
  `packaged_min_stock` decimal(12,2) NOT NULL DEFAULT 0.00,
  `packaged_unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `idx_prod_category` (`category_id`),
  KEY `idx_prod_type` (`product_type`),
  KEY `idx_prod_status` (`is_active`,`is_available`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', 'PRD-ESP', 'Espresso Single', 'recipe', 'Ekstraksi 18 gram kopi house blend murni 30ml', NULL, '12000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '1', 'PRD-AME', 'Americano', 'recipe', 'Espresso dipadukan dengan air mineral murni', '/uploads/products/prod_a49856aaa8d5b2ae.jpg', '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 00:28:23', '2026-11-30 09:56:27');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('3', '1', 'PRD-LAT', 'Cafe Latte', 'recipe', 'Espresso seimbang dengan steamed fresh milk creamy', NULL, '18000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('4', '1', 'PRD-CAP', 'Cappuccino', 'recipe', 'Espresso klasik dengan busa susu tebal dan taburan kakao', NULL, '18000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('5', '2', 'PRD-KPS', 'Es Kopi Susu Gula Aren', 'recipe', 'Menu andalan Street Coffee: espresso, fresh milk, gula aren asli', '/uploads/products/prod_2e9a6874865f65c2.webp', '18000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 00:28:23', '2026-11-30 09:58:21');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('6', '2', 'PRD-CRM', 'Caramel Latte', 'recipe', 'Espresso lembut dengan perpaduan sirup karamel gurih manis', NULL, '22000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('7', '4', 'PRD-MTC', 'Matcha Latte', 'recipe', 'Matcha murni Uji Jepang dipadukan dengan fresh milk', NULL, '20000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('8', '4', 'PRD-CHO', 'Signature Chocolate', 'recipe', 'Cokelat hitam pekat 70% kaya antioksidan dan creamy', NULL, '19000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('9', '5', 'PRD-LMT', 'Fresh Lemon Tea', 'recipe', 'Seduhan teh hitam beraroma dipadukan sari lemon segar', NULL, '14000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('10', '7', 'PRD-MIN', 'Air Mineral 600ml', 'packaged', 'Air mineral pegunungan dalam kemasan botol higienis', NULL, '5000.00', '48.00', '10.00', '2500.00', '1', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('11', '1', 'TEST-PRD-1793037813', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 01:03:33', '2026-10-27 01:03:34');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('12', '1', 'TEST-PRD-1793037856', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 01:04:16', '2026-10-27 01:04:16');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('13', '1', 'TEST-PRD-1793037912', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 01:05:12', '2026-10-27 01:05:12');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('14', '7', 'PKG-TEST-1793037912', 'Minuman Kaleng Test', 'packaged', NULL, NULL, '10000.00', '4.00', '2.00', '6000.00', '1', '1', '2026-10-27 01:05:12', '2026-10-27 01:05:12');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('15', '1', 'TEST-PRD-1793037979', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 01:06:19', '2026-10-27 01:06:19');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('16', '7', 'PKG-TEST-1793037979', 'Minuman Kaleng Test', 'packaged', NULL, NULL, '10000.00', '4.00', '2.00', '6000.00', '1', '1', '2026-10-27 01:06:19', '2026-10-27 01:06:19');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('17', '1', 'TEST-PRD-1793038005', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-27 01:06:45', '2026-10-27 01:06:45');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('18', '7', 'PKG-TEST-1793038005', 'Minuman Kaleng Test', 'packaged', NULL, NULL, '10000.00', '4.00', '2.00', '6000.00', '1', '1', '2026-10-27 01:06:45', '2026-10-27 01:06:45');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('19', '1', 'TEST-PRD-1793180329', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-28 16:38:49', '2026-10-28 16:38:49');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('20', '7', 'PKG-TEST-1793180329', 'Minuman Kaleng Test', 'packaged', NULL, NULL, '10000.00', '4.00', '2.00', '6000.00', '1', '1', '2026-10-28 16:38:49', '2026-10-28 16:38:49');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('21', '1', 'TEST-PRD-1793180383', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-28 16:39:43', '2026-10-28 16:39:43');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('22', '7', 'PKG-TEST-1793180383', 'Minuman Kaleng Test', 'packaged', NULL, NULL, '10000.00', '4.00', '2.00', '6000.00', '1', '1', '2026-10-28 16:39:43', '2026-10-28 16:39:43');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('23', '1', 'TEST-PRD-1793180773', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-10-28 16:46:13', '2026-10-28 16:46:13');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('24', '7', 'PKG-TEST-1793180773', 'Minuman Kaleng Test', 'packaged', NULL, NULL, '10000.00', '4.00', '2.00', '6000.00', '1', '1', '2026-10-28 16:46:13', '2026-10-28 16:46:13');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('25', '1', 'TEST-PRD-1795879735', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-11-28 22:28:55', '2026-11-28 22:28:55');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('26', '7', 'PKG-TEST-1795879735', 'Minuman Kaleng Test', 'packaged', NULL, NULL, '10000.00', '4.00', '2.00', '6000.00', '1', '1', '2026-11-28 22:28:55', '2026-11-28 22:28:55');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('27', '1', 'TEST-PRD-1795880192', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-11-28 22:36:32', '2026-11-28 22:36:32');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('28', '7', 'PKG-TEST-1795880192', 'Minuman Kaleng Test', 'packaged', NULL, NULL, '10000.00', '4.00', '2.00', '6000.00', '1', '1', '2026-11-28 22:36:32', '2026-11-28 22:36:32');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('29', '1', 'TEST-PRD-1796133172', 'Kopi Uji Test Updated', 'recipe', NULL, NULL, '15000.00', '0.00', '0.00', '0.00', '1', '1', '2026-12-01 20:52:52', '2026-12-01 20:52:52');
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`, `created_at`, `updated_at`) VALUES ('30', '7', 'PKG-TEST-1796133172', 'Minuman Kaleng Test', 'packaged', NULL, NULL, '10000.00', '4.00', '2.00', '6000.00', '1', '1', '2026-12-01 20:52:52', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `purchase_items`;
CREATE TABLE `purchase_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_id` int(11) NOT NULL,
  `item_type` enum('ingredient','packaged') NOT NULL DEFAULT 'ingredient',
  `ingredient_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` decimal(12,3) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pi_purchase` (`purchase_id`),
  KEY `idx_pi_ingredient` (`ingredient_id`),
  KEY `idx_pi_product` (`product_id`),
  CONSTRAINT `fk_pi_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`),
  CONSTRAINT `fk_pi_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `fk_pi_purchase` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('1', '1', 'ingredient', '14', NULL, '100.000', '50.00', '5000.00', '2026-10-27 01:03:34');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('2', '2', 'ingredient', '15', NULL, '100.000', '50.00', '5000.00', '2026-10-27 01:04:17');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('3', '3', 'ingredient', '16', NULL, '100.000', '50.00', '5000.00', '2026-10-27 01:05:12');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('4', '4', 'ingredient', '17', NULL, '100.000', '50.00', '5000.00', '2026-10-27 01:06:19');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('5', '5', 'ingredient', '18', NULL, '100.000', '50.00', '5000.00', '2026-10-27 01:06:45');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('6', '6', 'ingredient', '19', NULL, '100.000', '50.00', '5000.00', '2026-10-28 16:38:49');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('7', '7', 'ingredient', '20', NULL, '100.000', '50.00', '5000.00', '2026-10-28 16:39:43');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('8', '8', 'ingredient', '21', NULL, '100.000', '50.00', '5000.00', '2026-10-28 16:46:13');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('9', '9', 'ingredient', '22', NULL, '100.000', '50.00', '5000.00', '2026-11-28 22:28:55');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('10', '10', 'ingredient', '23', NULL, '100.000', '50.00', '5000.00', '2026-11-28 22:36:32');
INSERT INTO `purchase_items` (`id`, `purchase_id`, `item_type`, `ingredient_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `created_at`) VALUES ('11', '11', 'ingredient', '24', NULL, '100.000', '50.00', '5000.00', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `purchases`;
CREATE TABLE `purchases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_number` varchar(50) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `purchase_date` date NOT NULL,
  `status` enum('draft','received','cancelled') NOT NULL DEFAULT 'draft',
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `received_date` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_number` (`purchase_number`),
  KEY `idx_purchases_date` (`purchase_date`),
  KEY `idx_purchases_status` (`status`),
  KEY `idx_purchases_supplier` (`supplier_id`),
  KEY `fk_purchases_user` (`user_id`),
  CONSTRAINT `fk_purchases_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`),
  CONSTRAINT `fk_purchases_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('1', 'PO-TEST-1793037814', '1', '2026-10-27', 'received', '5000.00', 'PO Test', '2026-10-27 01:03:34', '1', '2026-10-27 01:03:34', '2026-10-27 01:03:34');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('2', 'PO-TEST-1793037857', '1', '2026-10-27', 'received', '5000.00', 'PO Test', '2026-10-27 01:04:17', '1', '2026-10-27 01:04:17', '2026-10-27 01:04:17');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('3', 'PO-TEST-1793037912', '1', '2026-10-27', 'received', '5000.00', 'PO Test', '2026-10-27 01:05:12', '1', '2026-10-27 01:05:12', '2026-10-27 01:05:12');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('4', 'PO-TEST-1793037979', '1', '2026-10-27', 'received', '5000.00', 'PO Test', '2026-10-27 01:06:19', '1', '2026-10-27 01:06:19', '2026-10-27 01:06:19');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('5', 'PO-TEST-1793038005', '1', '2026-10-27', 'received', '5000.00', 'PO Test', '2026-10-27 01:06:45', '1', '2026-10-27 01:06:45', '2026-10-27 01:06:45');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('6', 'PO-TEST-1793180329', '1', '2026-10-28', 'received', '5000.00', 'PO Test', '2026-10-28 16:38:49', '1', '2026-10-28 16:38:49', '2026-10-28 16:38:49');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('7', 'PO-TEST-1793180383', '1', '2026-10-28', 'received', '5000.00', 'PO Test', '2026-10-28 16:39:43', '1', '2026-10-28 16:39:43', '2026-10-28 16:39:43');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('8', 'PO-TEST-1793180773', '1', '2026-10-28', 'received', '5000.00', 'PO Test', '2026-10-28 16:46:13', '1', '2026-10-28 16:46:13', '2026-10-28 16:46:13');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('9', 'PO-TEST-1795879735', '1', '2026-11-28', 'received', '5000.00', 'PO Test', '2026-11-28 22:28:55', '1', '2026-11-28 22:28:55', '2026-11-28 22:28:55');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('10', 'PO-TEST-1795880192', '1', '2026-11-28', 'received', '5000.00', 'PO Test', '2026-11-28 22:36:32', '1', '2026-11-28 22:36:32', '2026-11-28 22:36:32');
INSERT INTO `purchases` (`id`, `purchase_number`, `supplier_id`, `purchase_date`, `status`, `total_amount`, `notes`, `received_date`, `user_id`, `created_at`, `updated_at`) VALUES ('11', 'PO-TEST-1796133172', '1', '2026-12-01', 'received', '5000.00', 'PO Test', '2026-12-01 20:52:52', '1', '2026-12-01 20:52:52', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `recipes`;
CREATE TABLE `recipes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `variant_id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL,
  `quantity` decimal(12,3) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_recipe_variant_ingredient` (`variant_id`,`ingredient_id`),
  KEY `idx_recipe_variant` (`variant_id`),
  KEY `idx_recipe_ingredient` (`ingredient_id`),
  CONSTRAINT `fk_recipes_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`),
  CONSTRAINT `fk_recipes_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('1', '1', '1', '18.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('2', '1', '9', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('3', '2', '1', '36.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('4', '2', '9', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('7', '4', '1', '18.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('8', '4', '10', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('9', '4', '12', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('10', '4', '13', '150.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('11', '5', '1', '18.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('12', '5', '2', '150.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('13', '5', '9', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('14', '6', '1', '18.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('15', '6', '2', '150.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('16', '6', '10', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('17', '6', '12', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('18', '6', '13', '100.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('19', '7', '1', '18.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('20', '7', '2', '120.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('21', '7', '9', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('22', '8', '1', '18.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('23', '8', '2', '120.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('24', '8', '10', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('25', '8', '12', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('26', '8', '13', '100.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('27', '9', '1', '18.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('28', '9', '2', '120.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('29', '9', '3', '25.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('30', '9', '10', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('31', '9', '12', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('32', '9', '13', '100.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('33', '10', '1', '24.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('34', '10', '2', '160.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('35', '10', '3', '35.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('36', '10', '11', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('37', '10', '12', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('38', '10', '13', '120.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('39', '11', '1', '18.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('40', '11', '2', '150.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('41', '11', '4', '20.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('42', '11', '9', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('43', '12', '1', '18.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('44', '12', '2', '150.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('45', '12', '4', '20.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('46', '12', '10', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('47', '12', '12', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('48', '12', '13', '100.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('49', '13', '5', '20.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('50', '13', '2', '150.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('51', '13', '9', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('52', '14', '5', '20.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('53', '14', '2', '150.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('54', '14', '10', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('55', '14', '12', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('56', '14', '13', '100.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('57', '15', '6', '25.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('58', '15', '2', '150.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('59', '15', '9', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('60', '16', '6', '25.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('61', '16', '2', '150.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('62', '16', '10', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('63', '16', '12', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('64', '16', '13', '100.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('65', '17', '7', '5.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('66', '17', '8', '25.000', 'ml', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('67', '17', '11', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('68', '17', '12', '1.000', 'pcs', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('69', '17', '13', '120.000', 'gram', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('70', '19', '14', '10.000', 'gram', '2026-10-27 01:03:34', '2026-10-27 01:03:34');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('71', '20', '15', '10.000', 'gram', '2026-10-27 01:04:16', '2026-10-27 01:04:16');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('72', '21', '16', '10.000', 'gram', '2026-10-27 01:05:12', '2026-10-27 01:05:12');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('73', '22', '17', '10.000', 'gram', '2026-10-27 01:06:19', '2026-10-27 01:06:19');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('74', '23', '18', '10.000', 'gram', '2026-10-27 01:06:45', '2026-10-27 01:06:45');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('75', '24', '19', '10.000', 'gram', '2026-10-28 16:38:49', '2026-10-28 16:38:49');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('76', '25', '20', '10.000', 'gram', '2026-10-28 16:39:43', '2026-10-28 16:39:43');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('77', '26', '21', '10.000', 'gram', '2026-10-28 16:46:13', '2026-10-28 16:46:13');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('78', '27', '22', '10.000', 'gram', '2026-11-28 22:28:55', '2026-11-28 22:28:55');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('79', '28', '23', '10.000', 'gram', '2026-11-28 22:36:32', '2026-11-28 22:36:32');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('80', '3', '1', '18.000', 'gram', '2026-11-28 22:43:28', '2026-11-28 22:43:28');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('81', '3', '9', '1.000', 'pcs', '2026-11-28 22:43:28', '2026-11-28 22:43:28');
INSERT INTO `recipes` (`id`, `variant_id`, `ingredient_id`, `quantity`, `unit`, `created_at`, `updated_at`) VALUES ('82', '29', '24', '10.000', 'gram', '2026-12-01 20:52:52', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `sale_corrections`;
CREATE TABLE `sale_corrections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_id` int(11) NOT NULL,
  `reason` text NOT NULL,
  `requested_by` int(11) NOT NULL,
  `approved_by` int(11) NOT NULL,
  `refund_amount` decimal(12,2) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_sc_sale` (`sale_id`),
  KEY `fk_sc_requester` (`requested_by`),
  KEY `fk_sc_approver` (`approved_by`),
  CONSTRAINT `fk_sc_approver` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_sc_requester` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_sc_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sale_corrections` (`id`, `sale_id`, `reason`, `requested_by`, `approved_by`, `refund_amount`, `status`, `created_at`) VALUES ('1', '6', 'Salah pesan varian', '1', '1', '15000.00', 'approved', '2026-10-27 01:05:12');
INSERT INTO `sale_corrections` (`id`, `sale_id`, `reason`, `requested_by`, `approved_by`, `refund_amount`, `status`, `created_at`) VALUES ('2', '16', 'Salah pesan varian', '1', '1', '15000.00', 'approved', '2026-10-27 01:06:45');
INSERT INTO `sale_corrections` (`id`, `sale_id`, `reason`, `requested_by`, `approved_by`, `refund_amount`, `status`, `created_at`) VALUES ('3', '22', 'Salah pesan varian', '1', '1', '15000.00', 'approved', '2026-10-28 16:38:49');
INSERT INTO `sale_corrections` (`id`, `sale_id`, `reason`, `requested_by`, `approved_by`, `refund_amount`, `status`, `created_at`) VALUES ('4', '28', 'Salah pesan varian', '1', '1', '15000.00', 'approved', '2026-10-28 16:39:43');
INSERT INTO `sale_corrections` (`id`, `sale_id`, `reason`, `requested_by`, `approved_by`, `refund_amount`, `status`, `created_at`) VALUES ('5', '34', 'Salah pesan varian', '1', '1', '15000.00', 'approved', '2026-10-28 16:46:13');
INSERT INTO `sale_corrections` (`id`, `sale_id`, `reason`, `requested_by`, `approved_by`, `refund_amount`, `status`, `created_at`) VALUES ('6', '40', 'Salah pesan varian', '1', '1', '15000.00', 'approved', '2026-11-28 22:28:55');
INSERT INTO `sale_corrections` (`id`, `sale_id`, `reason`, `requested_by`, `approved_by`, `refund_amount`, `status`, `created_at`) VALUES ('7', '46', 'Salah pesan varian', '1', '1', '15000.00', 'approved', '2026-11-28 22:36:32');
INSERT INTO `sale_corrections` (`id`, `sale_id`, `reason`, `requested_by`, `approved_by`, `refund_amount`, `status`, `created_at`) VALUES ('8', '53', 'Salah pesan varian', '1', '1', '15000.00', 'approved', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `sale_item_options`;
CREATE TABLE `sale_item_options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_item_id` int(11) NOT NULL,
  `option_name` varchar(100) NOT NULL,
  `extra_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `extra_cost_hpp` decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_sio_item` (`sale_item_id`),
  CONSTRAINT `fk_sio_item` FOREIGN KEY (`sale_item_id`) REFERENCES `sale_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sale_items`;
CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_id` int(11) DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `variant_name` varchar(100) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `unit_cost_hpp` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_cost_hpp` decimal(12,2) NOT NULL DEFAULT 0.00,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_si_sale` (`sale_id`),
  KEY `idx_si_product` (`product_id`),
  KEY `idx_si_variant` (`variant_id`),
  CONSTRAINT `fk_si_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `fk_si_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_si_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('2', '2', '13', '21', 'Kopi Uji Test Updated', 'Reguler Uji', '2', '15000.00', '30000.00', '500.00', '1000.00', NULL, '2026-10-27 01:05:12');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('3', '3', '14', NULL, 'Minuman Kaleng Test', NULL, '3', '10000.00', '30000.00', '6000.00', '18000.00', NULL, '2026-10-27 01:05:12');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('4', '4', '14', NULL, 'Minuman Kaleng Test', NULL, '2', '10000.00', '20000.00', '6000.00', '12000.00', NULL, '2026-10-27 01:05:12');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('5', '5', '14', NULL, 'Minuman Kaleng Test', NULL, '1', '10000.00', '10000.00', '6000.00', '6000.00', NULL, '2026-10-27 01:05:12');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('6', '6', '13', '21', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-10-27 01:05:12');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('7', '7', '15', '22', 'Kopi Uji Test Updated', 'Reguler Uji', '2', '15000.00', '30000.00', '500.00', '1000.00', NULL, '2026-10-27 01:06:19');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('8', '8', '16', NULL, 'Minuman Kaleng Test', NULL, '3', '10000.00', '30000.00', '6000.00', '18000.00', NULL, '2026-10-27 01:06:19');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('9', '9', '16', NULL, 'Minuman Kaleng Test', NULL, '2', '10000.00', '20000.00', '6000.00', '12000.00', NULL, '2026-10-27 01:06:19');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('10', '10', '16', NULL, 'Minuman Kaleng Test', NULL, '1', '10000.00', '10000.00', '6000.00', '6000.00', NULL, '2026-10-27 01:06:19');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('11', '11', '17', '23', 'Kopi Uji Test Updated', 'Reguler Uji', '2', '15000.00', '30000.00', '500.00', '1000.00', NULL, '2026-10-27 01:06:45');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('12', '12', '18', NULL, 'Minuman Kaleng Test', NULL, '3', '10000.00', '30000.00', '6000.00', '18000.00', NULL, '2026-10-27 01:06:45');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('13', '13', '18', NULL, 'Minuman Kaleng Test', NULL, '2', '10000.00', '20000.00', '6000.00', '12000.00', NULL, '2026-10-27 01:06:45');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('14', '14', '18', NULL, 'Minuman Kaleng Test', NULL, '1', '10000.00', '10000.00', '6000.00', '6000.00', NULL, '2026-10-27 01:06:45');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('15', '15', '17', '23', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-10-27 01:06:45');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('16', '16', '17', '23', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-10-27 01:06:45');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('17', '17', '19', '24', 'Kopi Uji Test Updated', 'Reguler Uji', '2', '15000.00', '30000.00', '500.00', '1000.00', NULL, '2026-10-28 16:38:49');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('18', '18', '20', NULL, 'Minuman Kaleng Test', NULL, '3', '10000.00', '30000.00', '6000.00', '18000.00', NULL, '2026-10-28 16:38:49');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('19', '19', '20', NULL, 'Minuman Kaleng Test', NULL, '2', '10000.00', '20000.00', '6000.00', '12000.00', NULL, '2026-10-28 16:38:49');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('20', '20', '20', NULL, 'Minuman Kaleng Test', NULL, '1', '10000.00', '10000.00', '6000.00', '6000.00', NULL, '2026-10-28 16:38:49');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('21', '21', '19', '24', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-10-28 16:38:49');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('22', '22', '19', '24', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-10-28 16:38:49');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('23', '23', '21', '25', 'Kopi Uji Test Updated', 'Reguler Uji', '2', '15000.00', '30000.00', '500.00', '1000.00', NULL, '2026-10-28 16:39:43');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('24', '24', '22', NULL, 'Minuman Kaleng Test', NULL, '3', '10000.00', '30000.00', '6000.00', '18000.00', NULL, '2026-10-28 16:39:43');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('25', '25', '22', NULL, 'Minuman Kaleng Test', NULL, '2', '10000.00', '20000.00', '6000.00', '12000.00', NULL, '2026-10-28 16:39:43');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('26', '26', '22', NULL, 'Minuman Kaleng Test', NULL, '1', '10000.00', '10000.00', '6000.00', '6000.00', NULL, '2026-10-28 16:39:43');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('27', '27', '21', '25', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-10-28 16:39:43');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('28', '28', '21', '25', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-10-28 16:39:43');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('29', '29', '23', '26', 'Kopi Uji Test Updated', 'Reguler Uji', '2', '15000.00', '30000.00', '500.00', '1000.00', NULL, '2026-10-28 16:46:13');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('30', '30', '24', NULL, 'Minuman Kaleng Test', NULL, '3', '10000.00', '30000.00', '6000.00', '18000.00', NULL, '2026-10-28 16:46:13');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('31', '31', '24', NULL, 'Minuman Kaleng Test', NULL, '2', '10000.00', '20000.00', '6000.00', '12000.00', NULL, '2026-10-28 16:46:13');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('32', '32', '24', NULL, 'Minuman Kaleng Test', NULL, '1', '10000.00', '10000.00', '6000.00', '6000.00', NULL, '2026-10-28 16:46:13');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('33', '33', '23', '26', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-10-28 16:46:13');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('34', '34', '23', '26', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-10-28 16:46:13');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('35', '35', '25', '27', 'Kopi Uji Test Updated', 'Reguler Uji', '2', '15000.00', '30000.00', '500.00', '1000.00', NULL, '2026-11-28 22:28:55');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('36', '36', '26', NULL, 'Minuman Kaleng Test', NULL, '3', '10000.00', '30000.00', '6000.00', '18000.00', NULL, '2026-11-28 22:28:55');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('37', '37', '26', NULL, 'Minuman Kaleng Test', NULL, '2', '10000.00', '20000.00', '6000.00', '12000.00', NULL, '2026-11-28 22:28:55');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('38', '38', '26', NULL, 'Minuman Kaleng Test', NULL, '1', '10000.00', '10000.00', '6000.00', '6000.00', NULL, '2026-11-28 22:28:55');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('39', '39', '25', '27', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-11-28 22:28:55');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('40', '40', '25', '27', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-11-28 22:28:55');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('41', '41', '27', '28', 'Kopi Uji Test Updated', 'Reguler Uji', '2', '15000.00', '30000.00', '500.00', '1000.00', NULL, '2026-11-28 22:36:32');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('42', '42', '28', NULL, 'Minuman Kaleng Test', NULL, '3', '10000.00', '30000.00', '6000.00', '18000.00', NULL, '2026-11-28 22:36:32');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('43', '43', '28', NULL, 'Minuman Kaleng Test', NULL, '2', '10000.00', '20000.00', '6000.00', '12000.00', NULL, '2026-11-28 22:36:32');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('44', '44', '28', NULL, 'Minuman Kaleng Test', NULL, '1', '10000.00', '10000.00', '6000.00', '6000.00', NULL, '2026-11-28 22:36:32');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('45', '45', '27', '28', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-11-28 22:36:32');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('46', '46', '27', '28', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-11-28 22:36:32');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('47', '47', '5', '9', 'Es Kopi Susu Gula Aren', 'Regular (12oz)', '1', '18000.00', '18000.00', '9265.00', '9265.00', '', '2026-11-30 10:00:20');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('48', '47', '2', '3', 'Americano', 'Hot (8oz)', '1', '15000.00', '15000.00', '4950.00', '4950.00', '', '2026-11-30 10:00:20');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('49', '48', '29', '29', 'Kopi Uji Test Updated', 'Reguler Uji', '2', '15000.00', '30000.00', '500.00', '1000.00', NULL, '2026-12-01 20:52:52');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('50', '49', '30', NULL, 'Minuman Kaleng Test', NULL, '3', '10000.00', '30000.00', '6000.00', '18000.00', NULL, '2026-12-01 20:52:52');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('51', '50', '30', NULL, 'Minuman Kaleng Test', NULL, '2', '10000.00', '20000.00', '6000.00', '12000.00', NULL, '2026-12-01 20:52:52');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('52', '51', '30', NULL, 'Minuman Kaleng Test', NULL, '1', '10000.00', '10000.00', '6000.00', '6000.00', NULL, '2026-12-01 20:52:52');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('53', '52', '29', '29', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-12-01 20:52:52');
INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `variant_id`, `product_name`, `variant_name`, `quantity`, `unit_price`, `subtotal`, `unit_cost_hpp`, `total_cost_hpp`, `notes`, `created_at`) VALUES ('54', '53', '29', '29', 'Kopi Uji Test Updated', 'Reguler Uji', '1', '15000.00', '15000.00', '500.00', '500.00', NULL, '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `sales`;
CREATE TABLE `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_number` varchar(50) NOT NULL,
  `shift_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL DEFAULT 'Pelanggan Umum',
  `subtotal` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `total_cost_hpp` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('cash','qris') NOT NULL,
  `payment_status` enum('paid','refunded','cancelled') NOT NULL DEFAULT 'paid',
  `notes` text DEFAULT NULL,
  `idempotency_key` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sale_number` (`sale_number`),
  UNIQUE KEY `idempotency_key` (`idempotency_key`),
  KEY `idx_sales_shift` (`shift_id`),
  KEY `idx_sales_user` (`user_id`),
  KEY `idx_sales_created` (`created_at`),
  KEY `idx_sales_status` (`payment_status`),
  KEY `idx_sales_method` (`payment_method`),
  CONSTRAINT `fk_sales_shift` FOREIGN KEY (`shift_id`) REFERENCES `cash_shifts` (`id`),
  CONSTRAINT `fk_sales_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('2', 'TRX-20261027-0001', '1', '1', 'Pelanggan Test', '30000.00', '0.00', '0.00', '30000.00', '1000.00', 'cash', 'paid', NULL, 'idemp_test_sale_1793037912', '2026-10-27 01:05:12');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('3', 'TRX-20261027-0002', '1', '1', 'Pelanggan Packaged', '30000.00', '0.00', '0.00', '30000.00', '18000.00', 'cash', 'paid', NULL, 'idemp_pkg_sale_1793037912', '2026-10-27 01:05:12');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('4', 'TRX-20261027-0003', '1', '1', 'Uang Besar', '20000.00', '0.00', '0.00', '20000.00', '12000.00', 'cash', 'paid', NULL, 'idemp_change_1793037912', '2026-10-27 01:05:12');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('5', 'TRX-20261027-0004', '1', '1', 'Pelanggan QRIS', '10000.00', '0.00', '0.00', '10000.00', '6000.00', 'qris', 'paid', NULL, 'idemp_qris_1793037912', '2026-10-27 01:05:12');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('6', 'TRX-20261027-0005', '1', '1', 'Double Clicker', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'cancelled', NULL, 'idemp_exact_key_test_123', '2026-10-27 01:05:12');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('7', 'TRX-20261027-0006', '1', '1', 'Pelanggan Test', '30000.00', '0.00', '0.00', '30000.00', '1000.00', 'cash', 'paid', NULL, 'idemp_test_sale_1793037979', '2026-10-27 01:06:19');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('8', 'TRX-20261027-0007', '1', '1', 'Pelanggan Packaged', '30000.00', '0.00', '0.00', '30000.00', '18000.00', 'cash', 'paid', NULL, 'idemp_pkg_sale_1793037979', '2026-10-27 01:06:19');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('9', 'TRX-20261027-0008', '1', '1', 'Uang Besar', '20000.00', '0.00', '0.00', '20000.00', '12000.00', 'cash', 'paid', NULL, 'idemp_change_1793037979', '2026-10-27 01:06:19');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('10', 'TRX-20261027-0009', '1', '1', 'Pelanggan QRIS', '10000.00', '0.00', '0.00', '10000.00', '6000.00', 'qris', 'paid', NULL, 'idemp_qris_1793037979', '2026-10-27 01:06:19');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('11', 'TRX-20261027-0010', '1', '1', 'Pelanggan Test', '30000.00', '0.00', '0.00', '30000.00', '1000.00', 'cash', 'paid', NULL, 'idemp_test_sale_1793038005', '2026-10-27 01:06:45');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('12', 'TRX-20261027-0011', '1', '1', 'Pelanggan Packaged', '30000.00', '0.00', '0.00', '30000.00', '18000.00', 'cash', 'paid', NULL, 'idemp_pkg_sale_1793038005', '2026-10-27 01:06:45');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('13', 'TRX-20261027-0012', '1', '1', 'Uang Besar', '20000.00', '0.00', '0.00', '20000.00', '12000.00', 'cash', 'paid', NULL, 'idemp_change_1793038005', '2026-10-27 01:06:45');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('14', 'TRX-20261027-0013', '1', '1', 'Pelanggan QRIS', '10000.00', '0.00', '0.00', '10000.00', '6000.00', 'qris', 'paid', NULL, 'idemp_qris_1793038005', '2026-10-27 01:06:45');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('15', 'TRX-20261027-0014', '1', '1', 'Double Clicker', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'paid', NULL, 'idemp_exact_key_test_1793038005.8941', '2026-10-27 01:06:45');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('16', 'TRX-20261027-0015', '1', '1', 'Pelanggan Void', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'cancelled', NULL, 'idemp_void_test_1793038005.9091', '2026-10-27 01:06:45');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('17', 'TRX-20261028-0001', '2', '1', 'Pelanggan Test', '30000.00', '0.00', '0.00', '30000.00', '1000.00', 'cash', 'paid', NULL, 'idemp_test_sale_1793180329', '2026-10-28 16:38:49');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('18', 'TRX-20261028-0002', '2', '1', 'Pelanggan Packaged', '30000.00', '0.00', '0.00', '30000.00', '18000.00', 'cash', 'paid', NULL, 'idemp_pkg_sale_1793180329', '2026-10-28 16:38:49');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('19', 'TRX-20261028-0003', '2', '1', 'Uang Besar', '20000.00', '0.00', '0.00', '20000.00', '12000.00', 'cash', 'paid', NULL, 'idemp_change_1793180329', '2026-10-28 16:38:49');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('20', 'TRX-20261028-0004', '2', '1', 'Pelanggan QRIS', '10000.00', '0.00', '0.00', '10000.00', '6000.00', 'qris', 'paid', NULL, 'idemp_qris_1793180329', '2026-10-28 16:38:49');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('21', 'TRX-20261028-0005', '2', '1', 'Double Clicker', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'paid', NULL, 'idemp_exact_key_test_1793180329.8899', '2026-10-28 16:38:49');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('22', 'TRX-20261028-0006', '2', '1', 'Pelanggan Void', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'cancelled', NULL, 'idemp_void_test_1793180329.91', '2026-10-28 16:38:49');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('23', 'TRX-20261028-0007', '3', '1', 'Pelanggan Test', '30000.00', '0.00', '0.00', '30000.00', '1000.00', 'cash', 'paid', NULL, 'idemp_test_sale_1793180383', '2026-10-28 16:39:43');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('24', 'TRX-20261028-0008', '3', '1', 'Pelanggan Packaged', '30000.00', '0.00', '0.00', '30000.00', '18000.00', 'cash', 'paid', NULL, 'idemp_pkg_sale_1793180383', '2026-10-28 16:39:43');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('25', 'TRX-20261028-0009', '3', '1', 'Uang Besar', '20000.00', '0.00', '0.00', '20000.00', '12000.00', 'cash', 'paid', NULL, 'idemp_change_1793180383', '2026-10-28 16:39:43');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('26', 'TRX-20261028-0010', '3', '1', 'Pelanggan QRIS', '10000.00', '0.00', '0.00', '10000.00', '6000.00', 'qris', 'paid', NULL, 'idemp_qris_1793180383', '2026-10-28 16:39:43');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('27', 'TRX-20261028-0011', '3', '1', 'Double Clicker', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'paid', NULL, 'idemp_exact_key_test_1793180383.4032', '2026-10-28 16:39:43');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('28', 'TRX-20261028-0012', '3', '1', 'Pelanggan Void', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'cancelled', NULL, 'idemp_void_test_1793180383.4334', '2026-10-28 16:39:43');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('29', 'TRX-20261028-0013', '4', '1', 'Pelanggan Test', '30000.00', '0.00', '0.00', '30000.00', '1000.00', 'cash', 'paid', NULL, 'idemp_test_sale_1793180773', '2026-10-28 16:46:13');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('30', 'TRX-20261028-0014', '4', '1', 'Pelanggan Packaged', '30000.00', '0.00', '0.00', '30000.00', '18000.00', 'cash', 'paid', NULL, 'idemp_pkg_sale_1793180773', '2026-10-28 16:46:13');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('31', 'TRX-20261028-0015', '4', '1', 'Uang Besar', '20000.00', '0.00', '0.00', '20000.00', '12000.00', 'cash', 'paid', NULL, 'idemp_change_1793180773', '2026-10-28 16:46:13');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('32', 'TRX-20261028-0016', '4', '1', 'Pelanggan QRIS', '10000.00', '0.00', '0.00', '10000.00', '6000.00', 'qris', 'paid', NULL, 'idemp_qris_1793180773', '2026-10-28 16:46:13');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('33', 'TRX-20261028-0017', '4', '1', 'Double Clicker', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'paid', NULL, 'idemp_exact_key_test_1793180773.2683', '2026-10-28 16:46:13');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('34', 'TRX-20261028-0018', '4', '1', 'Pelanggan Void', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'cancelled', NULL, 'idemp_void_test_1793180773.299', '2026-10-28 16:46:13');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('35', 'TRX-20261128-0001', '5', '1', 'Pelanggan Test', '30000.00', '0.00', '0.00', '30000.00', '1000.00', 'cash', 'paid', NULL, 'idemp_test_sale_1795879735', '2026-11-28 22:28:55');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('36', 'TRX-20261128-0002', '5', '1', 'Pelanggan Packaged', '30000.00', '0.00', '0.00', '30000.00', '18000.00', 'cash', 'paid', NULL, 'idemp_pkg_sale_1795879735', '2026-11-28 22:28:55');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('37', 'TRX-20261128-0003', '5', '1', 'Uang Besar', '20000.00', '0.00', '0.00', '20000.00', '12000.00', 'cash', 'paid', NULL, 'idemp_change_1795879735', '2026-11-28 22:28:55');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('38', 'TRX-20261128-0004', '5', '1', 'Pelanggan QRIS', '10000.00', '0.00', '0.00', '10000.00', '6000.00', 'qris', 'paid', NULL, 'idemp_qris_1795879735', '2026-11-28 22:28:55');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('39', 'TRX-20261128-0005', '5', '1', 'Double Clicker', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'paid', NULL, 'idemp_exact_key_test_1795879735.4378', '2026-11-28 22:28:55');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('40', 'TRX-20261128-0006', '5', '1', 'Pelanggan Void', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'cancelled', NULL, 'idemp_void_test_1795879735.4644', '2026-11-28 22:28:55');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('41', 'TRX-20261128-0007', '6', '1', 'Pelanggan Test', '30000.00', '0.00', '0.00', '30000.00', '1000.00', 'cash', 'paid', NULL, 'idemp_test_sale_1795880192', '2026-11-28 22:36:32');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('42', 'TRX-20261128-0008', '6', '1', 'Pelanggan Packaged', '30000.00', '0.00', '0.00', '30000.00', '18000.00', 'cash', 'paid', NULL, 'idemp_pkg_sale_1795880192', '2026-11-28 22:36:32');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('43', 'TRX-20261128-0009', '6', '1', 'Uang Besar', '20000.00', '0.00', '0.00', '20000.00', '12000.00', 'cash', 'paid', NULL, 'idemp_change_1795880192', '2026-11-28 22:36:32');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('44', 'TRX-20261128-0010', '6', '1', 'Pelanggan QRIS', '10000.00', '0.00', '0.00', '10000.00', '6000.00', 'qris', 'paid', NULL, 'idemp_qris_1795880192', '2026-11-28 22:36:32');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('45', 'TRX-20261128-0011', '6', '1', 'Double Clicker', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'paid', NULL, 'idemp_exact_key_test_1795880192.3733', '2026-11-28 22:36:32');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('46', 'TRX-20261128-0012', '6', '1', 'Pelanggan Void', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'cancelled', NULL, 'idemp_void_test_1795880192.3915', '2026-11-28 22:36:32');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('47', 'TRX-20261130-0001', '7', '2', 'Pelanggan Umum', '33000.00', '0.00', '0.00', '33000.00', '14215.00', 'cash', 'paid', NULL, 'idemp_1796007597989_r45sxk8v7', '2026-11-30 10:00:20');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('48', 'TRX-20261201-0001', '7', '1', 'Pelanggan Test', '30000.00', '0.00', '0.00', '30000.00', '1000.00', 'cash', 'paid', NULL, 'idemp_test_sale_1796133172', '2026-12-01 20:52:52');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('49', 'TRX-20261201-0002', '7', '1', 'Pelanggan Packaged', '30000.00', '0.00', '0.00', '30000.00', '18000.00', 'cash', 'paid', NULL, 'idemp_pkg_sale_1796133172', '2026-12-01 20:52:52');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('50', 'TRX-20261201-0003', '7', '1', 'Uang Besar', '20000.00', '0.00', '0.00', '20000.00', '12000.00', 'cash', 'paid', NULL, 'idemp_change_1796133172', '2026-12-01 20:52:52');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('51', 'TRX-20261201-0004', '7', '1', 'Pelanggan QRIS', '10000.00', '0.00', '0.00', '10000.00', '6000.00', 'qris', 'paid', NULL, 'idemp_qris_1796133172', '2026-12-01 20:52:52');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('52', 'TRX-20261201-0005', '7', '1', 'Double Clicker', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'paid', NULL, 'idemp_exact_key_test_1796133172.3697', '2026-12-01 20:52:52');
INSERT INTO `sales` (`id`, `sale_number`, `shift_id`, `user_id`, `customer_name`, `subtotal`, `discount_amount`, `discount_percent`, `total_amount`, `total_cost_hpp`, `payment_method`, `payment_status`, `notes`, `idempotency_key`, `created_at`) VALUES ('53', 'TRX-20261201-0006', '7', '1', 'Pelanggan Void', '15000.00', '0.00', '0.00', '15000.00', '500.00', 'cash', 'cancelled', NULL, 'idemp_void_test_1796133172.3857', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES ('1', 'store_name', 'Warkop Suganda', 'Nama Kedai Kopi', '2026-10-28 17:51:54');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES ('2', 'store_tagline', 'Artisanal Coffee On The Go', 'Slogan Usaha', '2026-10-27 00:28:23');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES ('3', 'store_address', 'Jl. Imam Bonjol, Majalengka', 'Alamat Gerai', '2026-10-28 17:51:54');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES ('4', 'store_phone', '0812-3456-7890', 'Nomor Kontak Toko', '2026-10-27 00:28:23');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES ('5', 'receipt_footer', 'Terima kasih atas kunjungan Anda! Ikuti Instagram kami @streetcoffee.id', 'Pesan Penutup Struk', '2026-10-27 00:28:23');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES ('6', 'qris_account_name', 'STREET COFFEE KASIR 01', 'Nama Merchant QRIS', '2026-10-27 00:28:23');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES ('7', 'qris_nmid', 'ID1020030040050', 'NMID QRIS', '2026-10-27 00:28:23');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES ('8', 'default_tax_percent', '0', 'Pajak PB1 / PPN (%)', '2026-10-27 00:28:23');
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES ('9', 'paper_size', '58mm', 'Ukuran Kertas Printer Kasir (58mm / 80mm)', '2026-10-27 00:28:23');

DROP TABLE IF EXISTS `stock_movements`;
CREATE TABLE `stock_movements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_type` enum('ingredient','packaged') NOT NULL DEFAULT 'ingredient',
  `ingredient_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `movement_type` enum('initial','purchase','sale','adjustment','waste','void_return') NOT NULL,
  `reference_type` varchar(50) NOT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `quantity` decimal(12,3) NOT NULL,
  `before_stock` decimal(12,3) NOT NULL,
  `after_stock` decimal(12,3) NOT NULL,
  `user_id` int(11) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_sm_created` (`created_at`),
  KEY `idx_sm_ingr` (`ingredient_id`),
  KEY `idx_sm_prod` (`product_id`),
  KEY `idx_sm_type` (`movement_type`),
  KEY `fk_sm_user` (`user_id`),
  CONSTRAINT `fk_sm_ingredient` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`),
  CONSTRAINT `fk_sm_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `fk_sm_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=93 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('1', 'ingredient', '1', NULL, 'initial', 'manual', NULL, '8000.000', '0.000', '8000.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('2', 'ingredient', '2', NULL, 'initial', 'manual', NULL, '15000.000', '0.000', '15000.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('3', 'ingredient', '3', NULL, 'initial', 'manual', NULL, '4000.000', '0.000', '4000.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('4', 'ingredient', '4', NULL, 'initial', 'manual', NULL, '1500.000', '0.000', '1500.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('5', 'ingredient', '5', NULL, 'initial', 'manual', NULL, '1500.000', '0.000', '1500.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('6', 'ingredient', '6', NULL, 'initial', 'manual', NULL, '2500.000', '0.000', '2500.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('7', 'ingredient', '7', NULL, 'initial', 'manual', NULL, '1000.000', '0.000', '1000.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('8', 'ingredient', '8', NULL, 'initial', 'manual', NULL, '2000.000', '0.000', '2000.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('9', 'ingredient', '9', NULL, 'initial', 'manual', NULL, '300.000', '0.000', '300.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('10', 'ingredient', '10', NULL, 'initial', 'manual', NULL, '500.000', '0.000', '500.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('11', 'ingredient', '11', NULL, 'initial', 'manual', NULL, '500.000', '0.000', '500.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('12', 'ingredient', '12', NULL, 'initial', 'manual', NULL, '1000.000', '0.000', '1000.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('13', 'ingredient', '13', NULL, 'initial', 'manual', NULL, '30000.000', '0.000', '30000.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('14', 'packaged', NULL, '10', 'initial', 'manual', NULL, '48.000', '0.000', '48.000', '1', 'Stok Awal Setup Toko', '2026-10-27 00:28:23');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('15', 'ingredient', '14', NULL, 'purchase', 'purchase', '1', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1793037814', '2026-10-27 01:03:34');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('16', 'ingredient', '15', NULL, 'purchase', 'purchase', '2', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1793037857', '2026-10-27 01:04:17');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('18', 'ingredient', '16', NULL, 'purchase', 'purchase', '3', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1793037912', '2026-10-27 01:05:12');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('19', 'ingredient', '16', NULL, 'sale', 'sale', '2', '-20.000', '300.000', '280.000', '1', 'Penjualan TRX-20261027-0001', '2026-10-27 01:05:12');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('20', 'packaged', NULL, '14', 'sale', 'sale', '3', '-3.000', '10.000', '7.000', '1', 'Penjualan TRX-20261027-0002', '2026-10-27 01:05:12');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('21', 'packaged', NULL, '14', 'sale', 'sale', '4', '-2.000', '7.000', '5.000', '1', 'Penjualan TRX-20261027-0003', '2026-10-27 01:05:12');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('22', 'packaged', NULL, '14', 'sale', 'sale', '5', '-1.000', '5.000', '4.000', '1', 'Penjualan TRX-20261027-0004', '2026-10-27 01:05:12');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('23', 'ingredient', '16', NULL, 'sale', 'sale', '6', '-10.000', '280.000', '270.000', '1', 'Penjualan TRX-20261027-0005', '2026-10-27 01:05:12');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('24', 'ingredient', '16', NULL, 'void_return', 'void', '6', '10.000', '270.000', '280.000', '1', 'Pembatalan Transaksi TRX-20261027-0005', '2026-10-27 01:05:12');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('25', 'ingredient', '17', NULL, 'purchase', 'purchase', '4', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1793037979', '2026-10-27 01:06:19');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('26', 'ingredient', '17', NULL, 'sale', 'sale', '7', '-20.000', '300.000', '280.000', '1', 'Penjualan TRX-20261027-0006', '2026-10-27 01:06:19');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('27', 'packaged', NULL, '16', 'sale', 'sale', '8', '-3.000', '10.000', '7.000', '1', 'Penjualan TRX-20261027-0007', '2026-10-27 01:06:19');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('28', 'packaged', NULL, '16', 'sale', 'sale', '9', '-2.000', '7.000', '5.000', '1', 'Penjualan TRX-20261027-0008', '2026-10-27 01:06:19');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('29', 'packaged', NULL, '16', 'sale', 'sale', '10', '-1.000', '5.000', '4.000', '1', 'Penjualan TRX-20261027-0009', '2026-10-27 01:06:19');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('30', 'ingredient', '18', NULL, 'purchase', 'purchase', '5', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1793038005', '2026-10-27 01:06:45');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('31', 'ingredient', '18', NULL, 'sale', 'sale', '11', '-20.000', '300.000', '280.000', '1', 'Penjualan TRX-20261027-0010', '2026-10-27 01:06:45');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('32', 'packaged', NULL, '18', 'sale', 'sale', '12', '-3.000', '10.000', '7.000', '1', 'Penjualan TRX-20261027-0011', '2026-10-27 01:06:45');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('33', 'packaged', NULL, '18', 'sale', 'sale', '13', '-2.000', '7.000', '5.000', '1', 'Penjualan TRX-20261027-0012', '2026-10-27 01:06:45');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('34', 'packaged', NULL, '18', 'sale', 'sale', '14', '-1.000', '5.000', '4.000', '1', 'Penjualan TRX-20261027-0013', '2026-10-27 01:06:45');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('35', 'ingredient', '18', NULL, 'sale', 'sale', '15', '-10.000', '280.000', '270.000', '1', 'Penjualan TRX-20261027-0014', '2026-10-27 01:06:45');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('36', 'ingredient', '18', NULL, 'sale', 'sale', '16', '-10.000', '270.000', '260.000', '1', 'Penjualan TRX-20261027-0015', '2026-10-27 01:06:45');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('37', 'ingredient', '18', NULL, 'void_return', 'void', '16', '10.000', '260.000', '270.000', '1', 'Pembatalan Transaksi TRX-20261027-0015', '2026-10-27 01:06:45');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('38', 'ingredient', '19', NULL, 'purchase', 'purchase', '6', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1793180329', '2026-10-28 16:38:49');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('39', 'ingredient', '19', NULL, 'sale', 'sale', '17', '-20.000', '300.000', '280.000', '1', 'Penjualan TRX-20261028-0001', '2026-10-28 16:38:49');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('40', 'packaged', NULL, '20', 'sale', 'sale', '18', '-3.000', '10.000', '7.000', '1', 'Penjualan TRX-20261028-0002', '2026-10-28 16:38:49');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('41', 'packaged', NULL, '20', 'sale', 'sale', '19', '-2.000', '7.000', '5.000', '1', 'Penjualan TRX-20261028-0003', '2026-10-28 16:38:49');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('42', 'packaged', NULL, '20', 'sale', 'sale', '20', '-1.000', '5.000', '4.000', '1', 'Penjualan TRX-20261028-0004', '2026-10-28 16:38:49');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('43', 'ingredient', '19', NULL, 'sale', 'sale', '21', '-10.000', '280.000', '270.000', '1', 'Penjualan TRX-20261028-0005', '2026-10-28 16:38:49');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('44', 'ingredient', '19', NULL, 'sale', 'sale', '22', '-10.000', '270.000', '260.000', '1', 'Penjualan TRX-20261028-0006', '2026-10-28 16:38:49');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('45', 'ingredient', '19', NULL, 'void_return', 'void', '22', '10.000', '260.000', '270.000', '1', 'Pembatalan Transaksi TRX-20261028-0006', '2026-10-28 16:38:49');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('46', 'ingredient', '20', NULL, 'purchase', 'purchase', '7', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1793180383', '2026-10-28 16:39:43');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('47', 'ingredient', '20', NULL, 'sale', 'sale', '23', '-20.000', '300.000', '280.000', '1', 'Penjualan TRX-20261028-0007', '2026-10-28 16:39:43');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('48', 'packaged', NULL, '22', 'sale', 'sale', '24', '-3.000', '10.000', '7.000', '1', 'Penjualan TRX-20261028-0008', '2026-10-28 16:39:43');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('49', 'packaged', NULL, '22', 'sale', 'sale', '25', '-2.000', '7.000', '5.000', '1', 'Penjualan TRX-20261028-0009', '2026-10-28 16:39:43');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('50', 'packaged', NULL, '22', 'sale', 'sale', '26', '-1.000', '5.000', '4.000', '1', 'Penjualan TRX-20261028-0010', '2026-10-28 16:39:43');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('51', 'ingredient', '20', NULL, 'sale', 'sale', '27', '-10.000', '280.000', '270.000', '1', 'Penjualan TRX-20261028-0011', '2026-10-28 16:39:43');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('52', 'ingredient', '20', NULL, 'sale', 'sale', '28', '-10.000', '270.000', '260.000', '1', 'Penjualan TRX-20261028-0012', '2026-10-28 16:39:43');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('53', 'ingredient', '20', NULL, 'void_return', 'void', '28', '10.000', '260.000', '270.000', '1', 'Pembatalan Transaksi TRX-20261028-0012', '2026-10-28 16:39:43');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('54', 'ingredient', '21', NULL, 'purchase', 'purchase', '8', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1793180773', '2026-10-28 16:46:13');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('55', 'ingredient', '21', NULL, 'sale', 'sale', '29', '-20.000', '300.000', '280.000', '1', 'Penjualan TRX-20261028-0013', '2026-10-28 16:46:13');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('56', 'packaged', NULL, '24', 'sale', 'sale', '30', '-3.000', '10.000', '7.000', '1', 'Penjualan TRX-20261028-0014', '2026-10-28 16:46:13');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('57', 'packaged', NULL, '24', 'sale', 'sale', '31', '-2.000', '7.000', '5.000', '1', 'Penjualan TRX-20261028-0015', '2026-10-28 16:46:13');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('58', 'packaged', NULL, '24', 'sale', 'sale', '32', '-1.000', '5.000', '4.000', '1', 'Penjualan TRX-20261028-0016', '2026-10-28 16:46:13');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('59', 'ingredient', '21', NULL, 'sale', 'sale', '33', '-10.000', '280.000', '270.000', '1', 'Penjualan TRX-20261028-0017', '2026-10-28 16:46:13');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('60', 'ingredient', '21', NULL, 'sale', 'sale', '34', '-10.000', '270.000', '260.000', '1', 'Penjualan TRX-20261028-0018', '2026-10-28 16:46:13');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('61', 'ingredient', '21', NULL, 'void_return', 'void', '34', '10.000', '260.000', '270.000', '1', 'Pembatalan Transaksi TRX-20261028-0018', '2026-10-28 16:46:13');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('62', 'ingredient', '22', NULL, 'purchase', 'purchase', '9', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1795879735', '2026-11-28 22:28:55');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('63', 'ingredient', '22', NULL, 'sale', 'sale', '35', '-20.000', '300.000', '280.000', '1', 'Penjualan TRX-20261128-0001', '2026-11-28 22:28:55');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('64', 'packaged', NULL, '26', 'sale', 'sale', '36', '-3.000', '10.000', '7.000', '1', 'Penjualan TRX-20261128-0002', '2026-11-28 22:28:55');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('65', 'packaged', NULL, '26', 'sale', 'sale', '37', '-2.000', '7.000', '5.000', '1', 'Penjualan TRX-20261128-0003', '2026-11-28 22:28:55');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('66', 'packaged', NULL, '26', 'sale', 'sale', '38', '-1.000', '5.000', '4.000', '1', 'Penjualan TRX-20261128-0004', '2026-11-28 22:28:55');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('67', 'ingredient', '22', NULL, 'sale', 'sale', '39', '-10.000', '280.000', '270.000', '1', 'Penjualan TRX-20261128-0005', '2026-11-28 22:28:55');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('68', 'ingredient', '22', NULL, 'sale', 'sale', '40', '-10.000', '270.000', '260.000', '1', 'Penjualan TRX-20261128-0006', '2026-11-28 22:28:55');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('69', 'ingredient', '22', NULL, 'void_return', 'void', '40', '10.000', '260.000', '270.000', '1', 'Pembatalan Transaksi TRX-20261128-0006', '2026-11-28 22:28:55');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('70', 'ingredient', '23', NULL, 'purchase', 'purchase', '10', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1795880192', '2026-11-28 22:36:32');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('71', 'ingredient', '23', NULL, 'sale', 'sale', '41', '-20.000', '300.000', '280.000', '1', 'Penjualan TRX-20261128-0007', '2026-11-28 22:36:32');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('72', 'packaged', NULL, '28', 'sale', 'sale', '42', '-3.000', '10.000', '7.000', '1', 'Penjualan TRX-20261128-0008', '2026-11-28 22:36:32');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('73', 'packaged', NULL, '28', 'sale', 'sale', '43', '-2.000', '7.000', '5.000', '1', 'Penjualan TRX-20261128-0009', '2026-11-28 22:36:32');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('74', 'packaged', NULL, '28', 'sale', 'sale', '44', '-1.000', '5.000', '4.000', '1', 'Penjualan TRX-20261128-0010', '2026-11-28 22:36:32');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('75', 'ingredient', '23', NULL, 'sale', 'sale', '45', '-10.000', '280.000', '270.000', '1', 'Penjualan TRX-20261128-0011', '2026-11-28 22:36:32');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('76', 'ingredient', '23', NULL, 'sale', 'sale', '46', '-10.000', '270.000', '260.000', '1', 'Penjualan TRX-20261128-0012', '2026-11-28 22:36:32');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('77', 'ingredient', '23', NULL, 'void_return', 'void', '46', '10.000', '260.000', '270.000', '1', 'Pembatalan Transaksi TRX-20261128-0012', '2026-11-28 22:36:32');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('78', 'ingredient', '1', NULL, 'sale', 'sale', '47', '-36.000', '8000.000', '7964.000', '2', 'Penjualan TRX-20261130-0001', '2026-11-30 10:00:20');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('79', 'ingredient', '2', NULL, 'sale', 'sale', '47', '-120.000', '15000.000', '14880.000', '2', 'Penjualan TRX-20261130-0001', '2026-11-30 10:00:20');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('80', 'ingredient', '3', NULL, 'sale', 'sale', '47', '-25.000', '4000.000', '3975.000', '2', 'Penjualan TRX-20261130-0001', '2026-11-30 10:00:20');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('81', 'ingredient', '10', NULL, 'sale', 'sale', '47', '-1.000', '500.000', '499.000', '2', 'Penjualan TRX-20261130-0001', '2026-11-30 10:00:20');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('82', 'ingredient', '12', NULL, 'sale', 'sale', '47', '-1.000', '1000.000', '999.000', '2', 'Penjualan TRX-20261130-0001', '2026-11-30 10:00:20');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('83', 'ingredient', '13', NULL, 'sale', 'sale', '47', '-100.000', '30000.000', '29900.000', '2', 'Penjualan TRX-20261130-0001', '2026-11-30 10:00:20');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('84', 'ingredient', '9', NULL, 'sale', 'sale', '47', '-1.000', '300.000', '299.000', '2', 'Penjualan TRX-20261130-0001', '2026-11-30 10:00:20');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('85', 'ingredient', '24', NULL, 'purchase', 'purchase', '11', '100.000', '200.000', '300.000', '1', 'Penerimaan Pembelian PO-TEST-1796133172', '2026-12-01 20:52:52');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('86', 'ingredient', '24', NULL, 'sale', 'sale', '48', '-20.000', '300.000', '280.000', '1', 'Penjualan TRX-20261201-0001', '2026-12-01 20:52:52');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('87', 'packaged', NULL, '30', 'sale', 'sale', '49', '-3.000', '10.000', '7.000', '1', 'Penjualan TRX-20261201-0002', '2026-12-01 20:52:52');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('88', 'packaged', NULL, '30', 'sale', 'sale', '50', '-2.000', '7.000', '5.000', '1', 'Penjualan TRX-20261201-0003', '2026-12-01 20:52:52');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('89', 'packaged', NULL, '30', 'sale', 'sale', '51', '-1.000', '5.000', '4.000', '1', 'Penjualan TRX-20261201-0004', '2026-12-01 20:52:52');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('90', 'ingredient', '24', NULL, 'sale', 'sale', '52', '-10.000', '280.000', '270.000', '1', 'Penjualan TRX-20261201-0005', '2026-12-01 20:52:52');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('91', 'ingredient', '24', NULL, 'sale', 'sale', '53', '-10.000', '270.000', '260.000', '1', 'Penjualan TRX-20261201-0006', '2026-12-01 20:52:52');
INSERT INTO `stock_movements` (`id`, `item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`, `created_at`) VALUES ('92', 'ingredient', '24', NULL, 'void_return', 'void', '53', '10.000', '260.000', '270.000', '1', 'Pembatalan Transaksi TRX-20261201-0006', '2026-12-01 20:52:52');

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_sup_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `suppliers` (`id`, `code`, `name`, `contact_person`, `phone`, `email`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'SUP-001', 'Koperasi Tani Kopi Java', 'Pak Slamet', '0813-1122-3344', 'sales@kopicantik.co.id', 'Wonosobo, Jawa Tengah', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `suppliers` (`id`, `code`, `name`, `contact_person`, `phone`, `email`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'SUP-002', 'PT Susu Segar Nusantara', 'Ibu Diana', '0815-5566-7788', 'order@sususegar.id', 'Boyolali, Jawa Tengah', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `suppliers` (`id`, `code`, `name`, `contact_person`, `phone`, `email`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'SUP-003', 'CV Kemasan Ramah Nusantara', 'Hendra Wijaya', '0819-9988-7766', 'cs@kemasankopi.com', 'Sleman, D.I. Yogyakarta', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` enum('owner','kasir') NOT NULL DEFAULT 'kasir',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `username`, `password`, `name`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'owner', '$2y$10$JLKr.FXEwhGH7Hhd.MPx/ODGcQwJu5nWu72OqahEcjjMQM9o/g/4K', 'Budi Santoso (Owner)', 'owner', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');
INSERT INTO `users` (`id`, `username`, `password`, `name`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'kasir', '$2y$10$0Lz0EvLgJXC1kq2fGbMtp.WWyYC3H6e.369pZXav6SZbJkkzGK5eG', 'Siti Rahma (Kasir 1)', 'kasir', '1', '2026-10-27 00:28:23', '2026-10-27 00:28:23');

SET FOREIGN_KEY_CHECKS=1;
