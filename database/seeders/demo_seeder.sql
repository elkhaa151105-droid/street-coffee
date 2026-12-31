-- Street Coffee POS Demo Seeder (Katalog Menu Warkop Suganda)
USE `street_coffee`;

-- Default Users: owner (owner123), kasir (kasir123)
INSERT INTO `users` (`id`, `username`, `password`, `name`, `role`, `is_active`) VALUES
(1, 'owner', '$2y$10$JLKr.FXEwhGH7Hhd.MPx/ODGcQwJu5nWu72OqahEcjjMQM9o/g/4K', 'Owner', 'owner', 1),
(2, 'kasir', '$2y$10$0Lz0EvLgJXC1kq2fGbMtp.WWyYC3H6e.369pZXav6SZbJkkzGK5eG', 'Kasir', 'kasir', 1);

-- Default Settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `description`) VALUES
('store_name', 'Warkop Suganda', 'Nama Kedai Kopi'),
('store_tagline', 'Street Coffee & Manual Brew', 'Slogan Usaha'),
('store_address', 'Jl. Raya Suganda, Majalengka', 'Alamat Gerai'),
('store_phone', '0812-3456-7890', 'Nomor Kontak Toko'),
('receipt_footer', 'Terima kasih atas kunjungan Anda! Ikuti Instagram kami @warkopsuganda', 'Pesan Penutup Struk'),
('qris_account_name', 'WARKOP SUGANDA KASIR 01', 'Nama Merchant QRIS'),
('qris_nmid', 'ID1020030040050', 'NMID QRIS'),
('default_tax_percent', '0', 'Pajak PB1 / PPN (%)'),
('paper_size', '58mm', 'Ukuran Kertas Printer Kasir (58mm / 80mm)');

-- Categories (Sesuai Daftar Menu Warkop Suganda)
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`) VALUES
(1, 'ES Kopi Susu', 'es-kopi-susu', 'Kreasi es kopi susu dengan pilihan gula aren, krimi, dan sirup rasa', 1),
(2, 'Klasik', 'klasik', 'Menu espresso klasik dingin dan panas', 1),
(3, 'Seduh Manual', 'seduh-manual', 'Seduhan manual kopi filter, Japanese iced, dan tubruk arabika', 1),
(4, 'Bukan Kopi', 'bukan-kopi', 'Minuman non-kopi dan air mineral', 1),
(5, 'Es Kopi Hitam', 'es-kopi-hitam', 'Es kopi hitam segar dengan paduan rasa buah', 1),
(6, 'Mocktail', 'mocktail', 'Minuman mocktail segar racikan gerai', 1),
(7, 'Varian 1 Liter', 'varian-1-liter', 'Kemasan botol 1 liter untuk stok rumah atau acara', 1);

-- Suppliers
INSERT INTO `suppliers` (`id`, `code`, `name`, `contact_person`, `phone`, `email`, `address`, `is_active`) VALUES
(1, 'SUP-001', 'Koperasi Tani Kopi Java', 'Pak Slamet', '0813-1122-3344', 'sales@kopicantik.co.id', 'Wonosobo, Jawa Tengah', 1),
(2, 'SUP-002', 'PT Susu Segar Nusantara', 'Ibu Diana', '0815-5566-7788', 'order@sususegar.id', 'Boyolali, Jawa Tengah', 1),
(3, 'SUP-003', 'CV Kemasan Ramah Nusantara', 'Hendra Wijaya', '0819-9988-7766', 'cs@kemasankopi.com', 'Sleman, D.I. Yogyakarta', 1);

-- Master Ingredients
INSERT INTO `ingredients` (`id`, `code`, `name`, `category`, `unit`, `min_stock`, `stock_balance`, `unit_cost`, `is_active`) VALUES
(1, 'ING-001', 'Biji Kopi House Blend', 'Biji Kopi', 'gram', 1000.00, 10000.00, 220.00, 1),
(2, 'ING-002', 'Biji Kopi Arabika Single Origin', 'Biji Kopi', 'gram', 500.00, 4000.00, 300.00, 1),
(3, 'ING-003', 'Fresh Milk Pasteurisasi', 'Dairy', 'ml', 3000.00, 25000.00, 22.00, 1),
(4, 'ING-004', 'Krimer Kental Manis / Krimi', 'Dairy', 'ml', 1000.00, 10000.00, 28.00, 1),
(5, 'ING-005', 'Gula Aren Cair Murni', 'Pemanis', 'ml', 1000.00, 8000.00, 35.00, 1),
(6, 'ING-006', 'Sirup Caramel', 'Sirup', 'ml', 500.00, 4000.00, 110.00, 1),
(7, 'ING-007', 'Sirup Hazelnut', 'Sirup', 'ml', 500.00, 4000.00, 110.00, 1),
(8, 'ING-008', 'Sirup Blueberry', 'Sirup', 'ml', 500.00, 4000.00, 110.00, 1),
(9, 'ING-009', 'Sirup Peach', 'Sirup', 'ml', 500.00, 3000.00, 110.00, 1),
(10, 'ING-010', 'Sirup Mangga', 'Sirup', 'ml', 500.00, 3000.00, 110.00, 1),
(11, 'ING-011', 'Sirup Strawberry', 'Sirup', 'ml', 500.00, 3000.00, 110.00, 1),
(12, 'ING-012', 'Sirup Anggur', 'Sirup', 'ml', 500.00, 3000.00, 110.00, 1),
(13, 'ING-013', 'Sirup Kiwi', 'Sirup', 'ml', 500.00, 3000.00, 110.00, 1),
(14, 'ING-014', 'Sirup Lemon & Soda Base', 'Sirup', 'ml', 500.00, 4000.00, 75.00, 1),
(15, 'ING-015', 'Sirup Pink Berry (Sunpink)', 'Sirup', 'ml', 500.00, 3000.00, 100.00, 1),
(16, 'ING-016', 'Matcha Powder', 'Powder', 'gram', 300.00, 2500.00, 320.00, 1),
(17, 'ING-017', 'Coklat Powder', 'Powder', 'gram', 500.00, 4000.00, 180.00, 1),
(18, 'ING-018', 'Cup Paper Hot 8oz', 'Packaging', 'pcs', 100.00, 500.00, 450.00, 1),
(19, 'ING-019', 'Cup Cold Reguler 12oz + Tutup', 'Packaging', 'pcs', 150.00, 800.00, 600.00, 1),
(20, 'ING-020', 'Cup Cold Large 16oz + Tutup', 'Packaging', 'pcs', 150.00, 600.00, 750.00, 1),
(21, 'ING-021', 'Botol Kemasan 1 Liter', 'Packaging', 'pcs', 30.00, 150.00, 2500.00, 1),
(22, 'ING-022', 'Sedotan Higienis Steril', 'Packaging', 'pcs', 200.00, 1500.00, 100.00, 1),
(23, 'ING-023', 'Es Batu Kristal Tube', 'Es', 'gram', 5000.00, 50000.00, 5.00, 1);

-- Initial Stock Movements for Ingredients
INSERT INTO `stock_movements` (`item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`) VALUES
('ingredient', 1, NULL, 'initial', 'manual', NULL, 10000.00, 0.00, 10000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 2, NULL, 'initial', 'manual', NULL, 4000.00, 0.00, 4000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 3, NULL, 'initial', 'manual', NULL, 25000.00, 0.00, 25000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 4, NULL, 'initial', 'manual', NULL, 10000.00, 0.00, 10000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 5, NULL, 'initial', 'manual', NULL, 8000.00, 0.00, 8000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 6, NULL, 'initial', 'manual', NULL, 4000.00, 0.00, 4000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 7, NULL, 'initial', 'manual', NULL, 4000.00, 0.00, 4000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 8, NULL, 'initial', 'manual', NULL, 4000.00, 0.00, 4000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 9, NULL, 'initial', 'manual', NULL, 3000.00, 0.00, 3000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 10, NULL, 'initial', 'manual', NULL, 3000.00, 0.00, 3000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 11, NULL, 'initial', 'manual', NULL, 3000.00, 0.00, 3000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 12, NULL, 'initial', 'manual', NULL, 3000.00, 0.00, 3000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 13, NULL, 'initial', 'manual', NULL, 3000.00, 0.00, 3000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 14, NULL, 'initial', 'manual', NULL, 4000.00, 0.00, 4000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 15, NULL, 'initial', 'manual', NULL, 3000.00, 0.00, 3000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 16, NULL, 'initial', 'manual', NULL, 2500.00, 0.00, 2500.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 17, NULL, 'initial', 'manual', NULL, 4000.00, 0.00, 4000.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 18, NULL, 'initial', 'manual', NULL, 500.00, 0.00, 500.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 19, NULL, 'initial', 'manual', NULL, 800.00, 0.00, 800.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 20, NULL, 'initial', 'manual', NULL, 600.00, 0.00, 600.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 21, NULL, 'initial', 'manual', NULL, 150.00, 0.00, 150.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 22, NULL, 'initial', 'manual', NULL, 1500.00, 0.00, 1500.00, 1, 'Stok Awal Setup Toko'),
('ingredient', 23, NULL, 'initial', 'manual', NULL, 50000.00, 0.00, 50000.00, 1, 'Stok Awal Setup Toko');

-- ============================================================
-- PRODUCTS & VARIANTS
-- ============================================================

-- 1. ES Kopi Susu (Category 1)
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `is_available`, `is_active`) VALUES
(1, 1, 'PRD-KSA', 'Kopi Susu Gula Aren', 'recipe', 'Es kopi susu gula aren khas Warkop Suganda', NULL, 10000.00, 1, 1),
(2, 1, 'PRD-KSK', 'Kopi Susu Krimi', 'recipe', 'Es kopi susu dengan racikan krimer kental manis gurih', NULL, 10000.00, 1, 1),
(3, 1, 'PRD-KSB', 'Kopi Susu Beri Biru', 'recipe', 'Es kopi susu dengan sentuhan sirup blueberry', NULL, 13000.00, 1, 1),
(4, 1, 'PRD-KSC', 'Kopi Susu Caramel', 'recipe', 'Es kopi susu dengan sirup caramel', NULL, 13000.00, 1, 1),
(5, 1, 'PRD-KSH', 'Kopi Susu Hazelnut', 'recipe', 'Es kopi susu dengan sirup hazelnut', NULL, 13000.00, 1, 1);

INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`) VALUES
(1, 1, 'Reguler', 'REG', 10000.00, 1),
(2, 1, 'Large', 'LRG', 15000.00, 1),
(3, 2, 'Reguler', 'REG', 10000.00, 1),
(4, 2, 'Large', 'LRG', 15000.00, 1),
(5, 3, 'Reguler', 'REG', 13000.00, 1),
(6, 3, 'Large', 'LRG', 18000.00, 1),
(7, 4, 'Reguler', 'REG', 13000.00, 1),
(8, 4, 'Large', 'LRG', 18000.00, 1),
(9, 5, 'Reguler', 'REG', 13000.00, 1),
(10, 5, 'Large', 'LRG', 18000.00, 1);

-- 2. Klasik (Category 2)
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `is_available`, `is_active`) VALUES
(6, 2, 'PRD-LAT', 'Cafe Latte', 'recipe', 'Espresso berpadu fresh milk lembut', NULL, 15000.00, 1, 1),
(7, 2, 'PRD-CAP', 'Cappucino', 'recipe', 'Espresso klasik panas dengan foam susu tebal', NULL, 15000.00, 1, 1),
(8, 2, 'PRD-AME', 'Americano', 'recipe', 'Espresso murni dengan air mineral', NULL, 13000.00, 1, 1),
(9, 2, 'PRD-MJN', 'Majalengkano', 'recipe', 'Racikan kopi klasik panas khas Majalengka', NULL, 15000.00, 1, 1);

INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`) VALUES
(11, 6, 'Dingin', 'ICE', 15000.00, 1),
(12, 6, 'Panas', 'HOT', 15000.00, 1),
(13, 7, 'Panas', 'HOT', 15000.00, 1),
(14, 8, 'Dingin', 'ICE', 13000.00, 1),
(15, 8, 'Panas', 'HOT', 13000.00, 1),
(16, 9, 'Panas', 'HOT', 15000.00, 1);

-- 3. Seduh Manual (Category 3)
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `is_available`, `is_active`) VALUES
(10, 3, 'PRD-FLT', 'Kopi Filter', 'recipe', 'Seduhan manual V60 panas biji arabika pilihan', NULL, 15000.00, 1, 1),
(11, 3, 'PRD-JPN', 'Japanese', 'recipe', 'Seduhan manual V60 dingin dengan es batu kristal', NULL, 15000.00, 1, 1),
(12, 3, 'PRD-TBR', 'Tubruk Arabika', 'recipe', 'Kopi tubruk panas biji arabika giling halus', NULL, 10000.00, 1, 1);

INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`) VALUES
(17, 10, 'Panas', 'HOT', 15000.00, 1),
(18, 11, 'Dingin', 'ICE', 15000.00, 1),
(19, 12, 'Panas', 'HOT', 10000.00, 1);

-- 4. Bukan Kopi (Category 4)
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `packaged_stock`, `packaged_min_stock`, `packaged_unit_cost`, `is_available`, `is_active`) VALUES
(13, 4, 'PRD-CKL', 'Es Coklat', 'recipe', 'Minuman coklat dingin creamy dan manis seimbang', NULL, 10000.00, 0.00, 0.00, 0.00, 1, 1),
(14, 4, 'PRD-MTC', 'Es Matcha', 'recipe', 'Minuman matcha dingin dengan fresh milk', NULL, 15000.00, 0.00, 0.00, 0.00, 1, 1),
(15, 4, 'PRD-SNP', 'Sunpink', 'recipe', 'Minuman non-kopi rasa pink berry segar dengan susu', NULL, 15000.00, 0.00, 0.00, 0.00, 1, 1),
(16, 4, 'PRD-MIN', 'Air Mineral', 'packaged', 'Air mineral kemasan botol siap minum', NULL, 5000.00, 48.00, 10.00, 2500.00, 1, 1);

INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`) VALUES
(20, 13, 'Reguler', 'REG', 10000.00, 1),
(21, 13, 'Large', 'LRG', 15000.00, 1),
(22, 14, 'Reguler', 'REG', 15000.00, 1),
(23, 14, 'Large', 'LRG', 20000.00, 1),
(24, 15, 'Reguler', 'REG', 15000.00, 1),
(25, 15, 'Large', 'LRG', 20000.00, 1),
(26, 16, 'Botol', 'BTL', 5000.00, 1);

INSERT INTO `stock_movements` (`item_type`, `ingredient_id`, `product_id`, `movement_type`, `reference_type`, `reference_id`, `quantity`, `before_stock`, `after_stock`, `user_id`, `notes`) VALUES
('packaged', NULL, 16, 'initial', 'manual', NULL, 48.00, 0.00, 48.00, 1, 'Stok Awal Setup Toko');

-- 5. Es Kopi Hitam (Category 5)
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `is_available`, `is_active`) VALUES
(17, 5, 'PRD-KHP', 'Buah Peach', 'recipe', 'Es kopi hitam dengan sirup buah peach', NULL, 15000.00, 1, 1),
(18, 5, 'PRD-KHM', 'Buah Mangga', 'recipe', 'Es kopi hitam dengan sirup buah mangga', NULL, 15000.00, 1, 1),
(19, 5, 'PRD-KHS', 'Buah Strawberry', 'recipe', 'Es kopi hitam dengan sirup buah strawberry', NULL, 15000.00, 1, 1),
(20, 5, 'PRD-KHA', 'Buah Anggur', 'recipe', 'Es kopi hitam dengan sirup buah anggur', NULL, 15000.00, 1, 1),
(21, 5, 'PRD-KHB', 'Buah Blueberry', 'recipe', 'Es kopi hitam dengan sirup buah blueberry', NULL, 15000.00, 1, 1),
(22, 5, 'PRD-KHK', 'Buah Kiwi', 'recipe', 'Es kopi hitam dengan sirup buah kiwi', NULL, 15000.00, 1, 1);

INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`) VALUES
(27, 17, 'Reguler', 'REG', 15000.00, 1),
(28, 17, 'Large', 'LRG', 20000.00, 1),
(29, 18, 'Reguler', 'REG', 15000.00, 1),
(30, 18, 'Large', 'LRG', 20000.00, 1),
(31, 19, 'Reguler', 'REG', 15000.00, 1),
(32, 19, 'Large', 'LRG', 20000.00, 1),
(33, 20, 'Reguler', 'REG', 15000.00, 1),
(34, 20, 'Large', 'LRG', 20000.00, 1),
(35, 21, 'Reguler', 'REG', 15000.00, 1),
(36, 21, 'Large', 'LRG', 20000.00, 1),
(37, 22, 'Reguler', 'REG', 15000.00, 1),
(38, 22, 'Large', 'LRG', 20000.00, 1);

-- 6. Mocktail (Category 6)
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `is_available`, `is_active`) VALUES
(23, 6, 'PRD-SGS', 'Suganseger', 'recipe', 'Mocktail segar racikan lemon dan soda Warkop Suganda', NULL, 15000.00, 1, 1);

INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`) VALUES
(39, 23, 'Reguler', 'REG', 15000.00, 1),
(40, 23, 'Large', 'LRG', 20000.00, 1);

-- 7. Varian 1 Liter (Category 7)
INSERT INTO `products` (`id`, `category_id`, `sku`, `name`, `product_type`, `description`, `image`, `base_price`, `is_available`, `is_active`) VALUES
(24, 7, 'PRD-LKA', 'Kopi Susu Gula Aren Literan', 'recipe', 'Kopi susu gula aren ukuran botol 1 liter', NULL, 80000.00, 1, 1),
(25, 7, 'PRD-LKK', 'Kopi Susu Krimi Literan', 'recipe', 'Kopi susu krimi ukuran botol 1 liter', NULL, 80000.00, 1, 1),
(26, 7, 'PRD-LKB', 'Kopi Susu Beri Biru Literan', 'recipe', 'Kopi susu beri biru ukuran botol 1 liter', NULL, 90000.00, 1, 1),
(27, 7, 'PRD-LKC', 'Kopi Susu Caramel Literan', 'recipe', 'Kopi susu caramel ukuran botol 1 liter', NULL, 90000.00, 1, 1),
(28, 7, 'PRD-LKH', 'Kopi Susu Hazelnut Literan', 'recipe', 'Kopi susu hazelnut ukuran botol 1 liter', NULL, 90000.00, 1, 1),
(29, 7, 'PRD-LMT', 'Matcha Literan', 'recipe', 'Matcha susu ukuran botol 1 liter', NULL, 95000.00, 1, 1),
(30, 7, 'PRD-LCK', 'Coklat Literan', 'recipe', 'Coklat susu ukuran botol 1 liter', NULL, 80000.00, 1, 1);

INSERT INTO `product_variants` (`id`, `product_id`, `variant_name`, `sku_suffix`, `price`, `is_active`) VALUES
(41, 24, '1 Liter', '1L', 80000.00, 1),
(42, 25, '1 Liter', '1L', 80000.00, 1),
(43, 26, '1 Liter', '1L', 90000.00, 1),
(44, 27, '1 Liter', '1L', 90000.00, 1),
(45, 28, '1 Liter', '1L', 90000.00, 1),
(46, 29, '1 Liter', '1L', 95000.00, 1),
(47, 30, '1 Liter', '1L', 80000.00, 1);

-- ============================================================
-- RECIPES (Semua Varian Menu Racikan)
-- ============================================================

-- Kopi Susu Gula Aren (V1 Reguler, V2 Large)
INSERT INTO `recipes` (`variant_id`, `ingredient_id`, `quantity`, `unit`) VALUES
(1, 1, 14.000, 'gram'), (1, 3, 120.000, 'ml'), (1, 5, 20.000, 'ml'), (1, 19, 1.000, 'pcs'), (1, 22, 1.000, 'pcs'), (1, 23, 100.000, 'gram'),
(2, 1, 18.000, 'gram'), (2, 3, 160.000, 'ml'), (2, 5, 30.000, 'ml'), (2, 20, 1.000, 'pcs'), (2, 22, 1.000, 'pcs'), (2, 23, 130.000, 'gram'),

-- Kopi Susu Krimi (V3 Reguler, V4 Large)
(3, 1, 14.000, 'gram'), (3, 3, 110.000, 'ml'), (3, 4, 25.000, 'ml'), (3, 19, 1.000, 'pcs'), (3, 22, 1.000, 'pcs'), (3, 23, 100.000, 'gram'),
(4, 1, 18.000, 'gram'), (4, 3, 150.000, 'ml'), (4, 4, 35.000, 'ml'), (4, 20, 1.000, 'pcs'), (4, 22, 1.000, 'pcs'), (4, 23, 130.000, 'gram'),

-- Kopi Susu Beri Biru (V5 Reguler, V6 Large)
(5, 1, 14.000, 'gram'), (5, 3, 120.000, 'ml'), (5, 8, 20.000, 'ml'), (5, 19, 1.000, 'pcs'), (5, 22, 1.000, 'pcs'), (5, 23, 100.000, 'gram'),
(6, 1, 18.000, 'gram'), (6, 3, 160.000, 'ml'), (6, 8, 30.000, 'ml'), (6, 20, 1.000, 'pcs'), (6, 22, 1.000, 'pcs'), (6, 23, 130.000, 'gram'),

-- Kopi Susu Caramel (V7 Reguler, V8 Large)
(7, 1, 14.000, 'gram'), (7, 3, 120.000, 'ml'), (7, 6, 20.000, 'ml'), (7, 19, 1.000, 'pcs'), (7, 22, 1.000, 'pcs'), (7, 23, 100.000, 'gram'),
(8, 1, 18.000, 'gram'), (8, 3, 160.000, 'ml'), (8, 6, 30.000, 'ml'), (8, 20, 1.000, 'pcs'), (8, 22, 1.000, 'pcs'), (8, 23, 130.000, 'gram'),

-- Kopi Susu Hazelnut (V9 Reguler, V10 Large)
(9, 1, 14.000, 'gram'), (9, 3, 120.000, 'ml'), (9, 7, 20.000, 'ml'), (9, 19, 1.000, 'pcs'), (9, 22, 1.000, 'pcs'), (9, 23, 100.000, 'gram'),
(10, 1, 18.000, 'gram'), (10, 3, 160.000, 'ml'), (10, 7, 30.000, 'ml'), (10, 20, 1.000, 'pcs'), (10, 22, 1.000, 'pcs'), (10, 23, 130.000, 'gram'),

-- Cafe Latte (V11 Dingin, V12 Panas)
(11, 1, 18.000, 'gram'), (11, 3, 150.000, 'ml'), (11, 19, 1.000, 'pcs'), (11, 22, 1.000, 'pcs'), (11, 23, 100.000, 'gram'),
(12, 1, 18.000, 'gram'), (12, 3, 150.000, 'ml'), (12, 18, 1.000, 'pcs'),

-- Cappucino (V13 Panas)
(13, 1, 18.000, 'gram'), (13, 3, 130.000, 'ml'), (13, 18, 1.000, 'pcs'),

-- Americano (V14 Dingin, V15 Panas)
(14, 1, 18.000, 'gram'), (14, 19, 1.000, 'pcs'), (14, 22, 1.000, 'pcs'), (14, 23, 130.000, 'gram'),
(15, 1, 18.000, 'gram'), (15, 18, 1.000, 'pcs'),

-- Majalengkano (V16 Panas)
(16, 1, 18.000, 'gram'), (16, 5, 20.000, 'ml'), (16, 18, 1.000, 'pcs'),

-- Seduh Manual: Kopi Filter (V17 Panas), Japanese (V18 Dingin), Tubruk Arabika (V19 Panas)
(17, 2, 15.000, 'gram'), (17, 18, 1.000, 'pcs'),
(18, 2, 15.000, 'gram'), (18, 19, 1.000, 'pcs'), (18, 22, 1.000, 'pcs'), (18, 23, 130.000, 'gram'),
(19, 2, 14.000, 'gram'), (19, 18, 1.000, 'pcs'),

-- Bukan Kopi: Es Coklat (V20, V21), Es Matcha (V22, V23), Sunpink (V24, V25)
(20, 17, 20.000, 'gram'), (20, 3, 130.000, 'ml'), (20, 19, 1.000, 'pcs'), (20, 22, 1.000, 'pcs'), (20, 23, 100.000, 'gram'),
(21, 17, 28.000, 'gram'), (21, 3, 170.000, 'ml'), (21, 20, 1.000, 'pcs'), (21, 22, 1.000, 'pcs'), (21, 23, 130.000, 'gram'),

(22, 16, 15.000, 'gram'), (22, 3, 130.000, 'ml'), (22, 19, 1.000, 'pcs'), (22, 22, 1.000, 'pcs'), (22, 23, 100.000, 'gram'),
(23, 16, 20.000, 'gram'), (23, 3, 170.000, 'ml'), (23, 20, 1.000, 'pcs'), (23, 22, 1.000, 'pcs'), (23, 23, 130.000, 'gram'),

(24, 15, 25.000, 'ml'), (24, 3, 130.000, 'ml'), (24, 19, 1.000, 'pcs'), (24, 22, 1.000, 'pcs'), (24, 23, 100.000, 'gram'),
(25, 15, 35.000, 'ml'), (25, 3, 170.000, 'ml'), (25, 20, 1.000, 'pcs'), (25, 22, 1.000, 'pcs'), (25, 23, 130.000, 'gram'),

-- Es Kopi Hitam Buah (V27..V38)
(27, 1, 16.000, 'gram'), (27, 9, 25.000, 'ml'), (27, 19, 1.000, 'pcs'), (27, 22, 1.000, 'pcs'), (27, 23, 120.000, 'gram'),
(28, 1, 20.000, 'gram'), (28, 9, 35.000, 'ml'), (28, 20, 1.000, 'pcs'), (28, 22, 1.000, 'pcs'), (28, 23, 150.000, 'gram'),

(29, 1, 16.000, 'gram'), (29, 10, 25.000, 'ml'), (29, 19, 1.000, 'pcs'), (29, 22, 1.000, 'pcs'), (29, 23, 120.000, 'gram'),
(30, 1, 20.000, 'gram'), (30, 10, 35.000, 'ml'), (30, 20, 1.000, 'pcs'), (30, 22, 1.000, 'pcs'), (30, 23, 150.000, 'gram'),

(31, 1, 16.000, 'gram'), (31, 11, 25.000, 'ml'), (31, 19, 1.000, 'pcs'), (31, 22, 1.000, 'pcs'), (31, 23, 120.000, 'gram'),
(32, 1, 20.000, 'gram'), (32, 11, 35.000, 'ml'), (32, 20, 1.000, 'pcs'), (32, 22, 1.000, 'pcs'), (32, 23, 150.000, 'gram'),

(33, 1, 16.000, 'gram'), (33, 12, 25.000, 'ml'), (33, 19, 1.000, 'pcs'), (33, 22, 1.000, 'pcs'), (33, 23, 120.000, 'gram'),
(34, 1, 20.000, 'gram'), (34, 12, 35.000, 'ml'), (34, 20, 1.000, 'pcs'), (34, 22, 1.000, 'pcs'), (34, 23, 150.000, 'gram'),

(35, 1, 16.000, 'gram'), (35, 8, 25.000, 'ml'), (35, 19, 1.000, 'pcs'), (35, 22, 1.000, 'pcs'), (35, 23, 120.000, 'gram'),
(36, 1, 20.000, 'gram'), (36, 8, 35.000, 'ml'), (36, 20, 1.000, 'pcs'), (36, 22, 1.000, 'pcs'), (36, 23, 150.000, 'gram'),

(37, 1, 16.000, 'gram'), (37, 13, 25.000, 'ml'), (37, 19, 1.000, 'pcs'), (37, 22, 1.000, 'pcs'), (37, 23, 120.000, 'gram'),
(38, 1, 20.000, 'gram'), (38, 13, 35.000, 'ml'), (38, 20, 1.000, 'pcs'), (38, 22, 1.000, 'pcs'), (38, 23, 150.000, 'gram'),

-- Mocktail: Suganseger (V39 Reguler, V40 Large)
(39, 14, 40.000, 'ml'), (39, 19, 1.000, 'pcs'), (39, 22, 1.000, 'pcs'), (39, 23, 120.000, 'gram'),
(40, 14, 55.000, 'ml'), (40, 20, 1.000, 'pcs'), (40, 22, 1.000, 'pcs'), (40, 23, 150.000, 'gram'),

-- Varian 1 Liter (V41..V47)
(41, 1, 80.000, 'gram'), (41, 3, 700.000, 'ml'), (41, 5, 120.000, 'ml'), (41, 21, 1.000, 'pcs'),
(42, 1, 80.000, 'gram'), (42, 3, 650.000, 'ml'), (42, 4, 140.000, 'ml'), (42, 21, 1.000, 'pcs'),
(43, 1, 80.000, 'gram'), (43, 3, 700.000, 'ml'), (43, 8, 110.000, 'ml'), (43, 21, 1.000, 'pcs'),
(44, 1, 80.000, 'gram'), (44, 3, 700.000, 'ml'), (44, 6, 110.000, 'ml'), (44, 21, 1.000, 'pcs'),
(45, 1, 80.000, 'gram'), (45, 3, 700.000, 'ml'), (45, 7, 110.000, 'ml'), (45, 21, 1.000, 'pcs'),
(46, 16, 75.000, 'gram'), (46, 3, 850.000, 'ml'), (46, 21, 1.000, 'pcs'),
(47, 17, 100.000, 'gram'), (47, 3, 820.000, 'ml'), (47, 21, 1.000, 'pcs');
