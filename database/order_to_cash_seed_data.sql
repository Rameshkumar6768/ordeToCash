-- =============================================================================
-- ORDER-TO-CASH (O2C) - SEED DATA SCRIPT (APPENDIX A)
-- Target Database: MySQL 8.0+
-- =============================================================================

USE `order_to_cash`;

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_SAFE_UPDATES = 0;

-- 1. COMPANIES
INSERT INTO `companies` (`id`, `code`, `name`, `state`, `gstin`, `invoice_prefix`, `created_at`, `updated_at`) VALUES
(1, 'NOVA-GJ', 'Nova Gujarat Pvt Ltd', 'Gujarat', '24AAACN1234N1Z8', 'NGJ', NOW(), NOW()),
(2, 'NOVA-DL', 'Nova Delhi Pvt Ltd', 'Delhi', '07AAACN1234N1Z2', 'NDL', NOW(), NOW())
AS new ON DUPLICATE KEY UPDATE 
    `name` = new.`name`, 
    `state` = new.`state`, 
    `gstin` = new.`gstin`, 
    `invoice_prefix` = new.`invoice_prefix`;

-- 2. ROLES
INSERT INTO `roles` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', NOW(), NOW()),
(2, 'Sales Executive', 'sales_executive', NOW(), NOW()),
(3, 'Sales Manager', 'sales_manager', NOW(), NOW()),
(4, 'Warehouse', 'warehouse', NOW(), NOW()),
(5, 'Accounts', 'accounts', NOW(), NOW())
AS new ON DUPLICATE KEY UPDATE 
    `name` = new.`name`, 
    `slug` = new.`slug`;

-- 3. USERS (password: 'password')
-- bcrypt hash for 'password': $2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 1, 'Admin Gujarat', 'admin.gj@nova.test', '$2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC', NOW(), NOW()),
(2, 1, 'Sales Exec 1 Gujarat', 'sales.gj@nova.test', '$2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC', NOW(), NOW()),
(3, 1, 'Sales Exec 2 Gujarat', 'sales2.gj@nova.test', '$2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC', NOW(), NOW()),
(4, 1, 'Sales Manager Gujarat', 'salesmgr.gj@nova.test', '$2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC', NOW(), NOW()),
(5, 1, 'Warehouse Gujarat', 'wh.gj@nova.test', '$2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC', NOW(), NOW()),
(6, 1, 'Accounts Gujarat', 'accounts.gj@nova.test', '$2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC', NOW(), NOW()),
(7, 2, 'Admin Delhi', 'admin.dl@nova.test', '$2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC', NOW(), NOW()),
(8, 2, 'Sales Exec Delhi', 'sales.dl@nova.test', '$2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC', NOW(), NOW()),
(9, 2, 'Warehouse Delhi', 'wh.dl@nova.test', '$2y$12$eWpe/FcEDGpY8deaf/wk.ujRAUm0Fn43G87AyhfbwZkljHEwA7eXC', NOW(), NOW())
AS new ON DUPLICATE KEY UPDATE 
    `company_id` = new.`company_id`, 
    `name` = new.`name`, 
    `password` = new.`password`;

-- USER ROLES MAPPING
DELETE FROM `user_roles` WHERE `id` > 0;
INSERT INTO `user_roles` (`user_id`, `role_id`, `created_at`) VALUES
(1, 1, NOW()), -- Admin GJ
(2, 2, NOW()), -- Sales Exec 1 GJ
(3, 2, NOW()), -- Sales Exec 2 GJ
(4, 3, NOW()), -- Sales Manager GJ
(5, 4, NOW()), -- Warehouse GJ
(6, 5, NOW()), -- Accounts GJ
(7, 1, NOW()), -- Admin DL
(8, 2, NOW()), -- Sales Exec DL
(9, 4, NOW()); -- Warehouse DL

-- 4. WAREHOUSES
INSERT INTO `warehouses` (`id`, `company_id`, `code`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'WH-AMD', 'Ahmedabad', 1, NOW(), NOW()),
(2, 1, 'WH-SRT', 'Surat', 1, NOW(), NOW()),
(3, 2, 'WH-DEL', 'Delhi', 1, NOW(), NOW())
AS new ON DUPLICATE KEY UPDATE 
    `company_id` = new.`company_id`, 
    `name` = new.`name`;

-- 5. PRODUCTS & BASE PRICES
INSERT INTO `products` (`id`, `sku`, `name`, `hsn_code`, `gst_rate`, `unit`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'P001', 'Instant Noodles Carton', '1902', 18.00, 'BOX', 1, NOW(), NOW()),
(2, 'P002', 'Basmati Rice 5kg', '1006', 5.00, 'PCS', 1, NOW(), NOW()),
(3, 'P003', 'Detergent Powder 1kg', '3402', 18.00, 'PCS', 1, NOW(), NOW()),
(4, 'P004', 'Biscuits Family Pack', '1905', 18.00, 'PCS', 1, NOW(), NOW()),
(5, 'P005', 'Mustard Oil 1L', '1514', 5.00, 'PCS', 1, NOW(), NOW())
AS new ON DUPLICATE KEY UPDATE 
    `name` = new.`name`, 
    `hsn_code` = new.`hsn_code`, 
    `gst_rate` = new.`gst_rate`, 
    `unit` = new.`unit`;

-- 6. PRICE LISTS & ITEMS
INSERT INTO `price_lists` (`id`, `code`, `name`, `is_base`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'BASE', 'Base Price List', 1, 1, NOW(), NOW()),
(2, 'GOLD', 'Gold Customer Price List', 0, 1, NOW(), NOW())
AS new ON DUPLICATE KEY UPDATE 
    `name` = new.`name`, 
    `is_base` = new.`is_base`;

INSERT INTO `price_list_items` (`price_list_id`, `product_id`, `price`, `created_at`, `updated_at`) VALUES
-- BASE Price List
(1, 1, 100.0000, NOW(), NOW()),
(1, 2, 450.0000, NOW(), NOW()),
(1, 3, 120.0000, NOW(), NOW()),
(1, 4, 60.0000, NOW(), NOW()),
(1, 5, 180.0000, NOW(), NOW()),
-- GOLD Price List
(2, 1, 92.0000, NOW(), NOW()),
(2, 3, 110.0000, NOW(), NOW())
AS new ON DUPLICATE KEY UPDATE 
    `price` = new.`price`;

-- 7. QUANTITY SLABS
DELETE FROM `quantity_slabs` WHERE `id` > 0;
INSERT INTO `quantity_slabs` (`product_id`, `min_qty`, `discount_percentage`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 50, 3.00, 1, NOW(), NOW()),
(1, 100, 5.00, 1, NOW(), NOW()),
(2, 20, 2.00, 1, NOW(), NOW());

-- 8. PROMOTIONS
DELETE FROM `promotions` WHERE `id` > 0;
INSERT INTO `promotions` (`code`, `type`, `product_id`, `discount_percentage`, `buy_qty`, `get_free_qty`, `valid_from`, `valid_to`, `is_active`, `created_at`, `updated_at`) VALUES
('WINTER10', 'PERCENT', 2, 10.00, NULL, NULL, '2026-11-01', '2027-03-31', 1, NOW(), NOW()),
('MONSOON15', 'PERCENT', 2, 15.00, NULL, NULL, '2026-07-01', '2026-08-31', 1, NOW(), NOW()),
('B10G1', 'BUY_X_GET_Y', 3, NULL, 10, 1, '2026-11-01', '2027-03-31', 1, NOW(), NOW());

-- 9. CUSTOMERS
INSERT INTO `customers` (`id`, `company_id`, `code`, `name`, `gstin`, `state`, `credit_limit`, `payment_terms_days`, `price_list_id`, `preferred_warehouse_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'C001', 'Patel Kirana Stores', NULL, 'Gujarat', 500000.00, 30, 2, 1, 1, NOW(), NOW()),
(2, 1, 'C002', 'Shah Supermart', NULL, 'Gujarat', 100000.00, 15, NULL, 2, 1, NOW(), NOW()),
(3, 1, 'C003', 'Mumbai Fresh Mart', NULL, 'Maharashtra', 300000.00, 30, 2, 2, 1, NOW(), NOW()),
(4, 2, 'C004', 'Delhi Daily Needs', NULL, 'Delhi', 200000.00, 30, NULL, 3, 1, NOW(), NOW())
AS new ON DUPLICATE KEY UPDATE 
    `name` = new.`name`, 
    `credit_limit` = new.`credit_limit`, 
    `payment_terms_days` = new.`payment_terms_days`, 
    `price_list_id` = new.`price_list_id`, 
    `preferred_warehouse_id` = new.`preferred_warehouse_id`;

-- 10. OPENING INVOICES (UNPAID OPENING BALANCES)
INSERT INTO `invoices` (`id`, `company_id`, `customer_id`, `sales_order_id`, `shipment_id`, `invoice_number`, `invoice_date`, `due_date`, `taxable_amount`, `cgst_amount`, `sgst_amount`, `igst_amount`, `total_amount`, `paid_amount`, `outstanding_amount`, `status`, `is_opening`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL, 'OPEN-C001-1', '2026-08-01', '2026-08-31', 45000.00, 0.00, 0.00, 0.00, 45000.00, 0.00, 45000.00, 'UNPAID', 1, NOW(), NOW()),
(2, 1, 2, NULL, NULL, 'OPEN-C002-1', '2026-11-01', '2026-11-16', 70000.00, 0.00, 0.00, 0.00, 70000.00, 0.00, 70000.00, 'UNPAID', 1, NOW(), NOW())
AS new ON DUPLICATE KEY UPDATE 
    `outstanding_amount` = new.`outstanding_amount`, 
    `status` = new.`status`;

-- 11. OPENING STOCK & FIFO COST LAYERS
DELETE FROM `fifo_cost_layers` WHERE `id` > 0;
INSERT INTO `fifo_cost_layers` (`warehouse_id`, `product_id`, `inward_date`, `initial_qty`, `remaining_qty`, `unit_cost`, `reference_type`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-10-01', 100.0000, 100.0000, 50.0000, 'opening_stock', NOW(), NOW()),
(1, 1, '2026-10-15', 100.0000, 100.0000, 55.0000, 'opening_stock', NOW(), NOW()),
(1, 2, '2026-10-01', 200.0000, 200.0000, 380.0000, 'opening_stock', NOW(), NOW()),
(1, 3, '2026-10-01', 500.0000, 500.0000, 80.0000, 'opening_stock', NOW(), NOW()),
(2, 1, '2026-10-10', 50.0000, 50.0000, 52.0000, 'opening_stock', NOW(), NOW()),
(2, 3, '2026-10-05', 100.0000, 100.0000, 82.0000, 'opening_stock', NOW(), NOW()),
(2, 5, '2026-10-05', 10.0000, 10.0000, 150.0000, 'opening_stock', NOW(), NOW()),
(3, 1, '2026-10-01', 300.0000, 300.0000, 51.0000, 'opening_stock', NOW(), NOW());

-- 12. INITIAL STOCK MOVEMENTS LEDGER ENTRIES
DELETE FROM `stock_movements` WHERE `id` > 0;
INSERT INTO `stock_movements` (`warehouse_id`, `product_id`, `movement_type`, `qty`, `unit_cost`, `reference_type`, `notes`, `created_at`) VALUES
(1, 1, 'INWARD', 100.0000, 50.0000, 'opening_stock', 'Opening stock layer 1', '2026-10-01 10:00:00'),
(1, 1, 'INWARD', 100.0000, 55.0000, 'opening_stock', 'Opening stock layer 2', '2026-10-15 10:00:00'),
(1, 2, 'INWARD', 200.0000, 380.0000, 'opening_stock', 'Opening stock', '2026-10-01 10:00:00'),
(1, 3, 'INWARD', 500.0000, 80.0000, 'opening_stock', 'Opening stock', '2026-10-01 10:00:00'),
(2, 1, 'INWARD', 50.0000, 52.0000, 'opening_stock', 'Opening stock', '2026-10-10 10:00:00'),
(2, 3, 'INWARD', 100.0000, 82.0000, 'opening_stock', 'Opening stock', '2026-10-05 10:00:00'),
(2, 5, 'INWARD', 10.0000, 150.0000, 'opening_stock', 'Opening stock', '2026-10-05 10:00:00'),
(3, 1, 'INWARD', 300.0000, 51.0000, 'opening_stock', 'Opening stock', '2026-10-01 10:00:00');

-- 13. STOCK SUMMARY (MATCHING INITIAL LEDGER)
DELETE FROM `stock_summaries` WHERE `id` > 0;
INSERT INTO `stock_summaries` (`warehouse_id`, `product_id`, `on_hand_qty`, `reserved_qty`, `created_at`, `updated_at`) VALUES
(1, 1, 200.0000, 0.0000, NOW(), NOW()),
(1, 2, 200.0000, 0.0000, NOW(), NOW()),
(1, 3, 500.0000, 0.0000, NOW(), NOW()),
(2, 1, 50.0000, 0.0000, NOW(), NOW()),
(2, 3, 100.0000, 0.0000, NOW(), NOW()),
(2, 5, 10.0000, 0.0000, NOW(), NOW()),
(3, 1, 300.0000, 0.0000, NOW(), NOW());

SET SQL_SAFE_UPDATES = 1;
SET FOREIGN_KEY_CHECKS = 1;
