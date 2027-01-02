SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `audit_logs` VALUES('1','1','Login','Successful login','2026-12-27 11:51:23');
INSERT INTO `audit_logs` VALUES('2','2','Login','Successful login','2026-12-27 11:51:51');
INSERT INTO `audit_logs` VALUES('3','2','Sale completed','INV-261227-B0B52A','2026-12-27 11:55:55');
INSERT INTO `audit_logs` VALUES('4','1','Login','Successful login','2026-12-27 11:56:42');
INSERT INTO `audit_logs` VALUES('5','1','Stock restocked','Antiseptic Solution 100ml +60 units · PO-261227-667902','2026-12-27 11:57:35');
INSERT INTO `audit_logs` VALUES('6','1','Sale completed','INV-261227-CCCD11','2026-12-27 11:58:14');
INSERT INTO `audit_logs` VALUES('7','1','Sale completed','INV-261227-A2494B','2026-12-27 12:02:25');
INSERT INTO `audit_logs` VALUES('8','1','Sale completed','INV-261227-274A59','2026-12-27 12:07:43');
INSERT INTO `audit_logs` VALUES('9','1','Sale completed','INV-261227-109E29','2026-12-27 12:24:29');
INSERT INTO `audit_logs` VALUES('10','2','Login','Successful login','2026-12-27 12:24:39');
INSERT INTO `audit_logs` VALUES('11','2','Sale completed','INV-261227-21B113','2026-12-27 12:24:58');
INSERT INTO `audit_logs` VALUES('12','2','Expense recorded','Staff Salary','2026-12-27 14:18:20');
INSERT INTO `audit_logs` VALUES('13','2','Login','Successful login','2026-12-27 14:20:20');
INSERT INTO `audit_logs` VALUES('14','1','Login','Successful login','2027-01-01 21:07:58');
INSERT INTO `audit_logs` VALUES('15','1','Expired stock written off','Antiseptic Solution 100ml · 63 units · Expired 2026-12-27','2027-01-02 08:00:23');
INSERT INTO `audit_logs` VALUES('16','1','Sale completed','INV-270102-6DD787','2027-01-02 10:38:27');
INSERT INTO `audit_logs` VALUES('17','1','Sale completed','INV-270102-876683','2027-01-02 10:42:11');
INSERT INTO `audit_logs` VALUES('18','1','Sale completed','INV-270102-587BE0','2027-01-02 10:45:21');
INSERT INTO `audit_logs` VALUES('19','1','Stock restocked','Antiseptic Solution 100ml +100 units · PO-270102-A56357','2027-01-02 10:47:50');
INSERT INTO `audit_logs` VALUES('20','1','Stock restocked','Ear Drops +40 units · PO-270102-4A2B2F','2027-01-02 10:49:18');
INSERT INTO `audit_logs` VALUES('21','1','Sale completed','INV-270102-20E8E8','2027-01-02 11:42:09');
INSERT INTO `audit_logs` VALUES('22','1','Medicine updated','Digital Thermometer · qty 15 · price 380 · expiry 2027-08-20','2027-01-02 11:44:43');
INSERT INTO `audit_logs` VALUES('23','1','Expense recorded','Salary','2027-01-02 11:45:01');
DROP TABLE IF EXISTS `batches`;
CREATE TABLE `batches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `medicine_id` int(11) NOT NULL,
  `batch_no` varchar(60) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `buy_price` decimal(12,2) NOT NULL,
  `expiry_date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `medicine_id` (`medicine_id`),
  CONSTRAINT `batches_ibfk_1` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `batches` VALUES('1','1','OPENING','115','18.00','2027-10-31');
INSERT INTO `batches` VALUES('2','2','OPENING','52','65.00','2027-06-30');
INSERT INTO `batches` VALUES('3','3','OPENING','29','180.00','2028-02-28');
INSERT INTO `batches` VALUES('4','4','OPENING','100','90.00','2027-05-07');
INSERT INTO `batches` VALUES('5','5','OPENING','45','75.00','2027-12-31');
INSERT INTO `batches` VALUES('6','6','OPENING','75','22.00','2027-11-30');
INSERT INTO `batches` VALUES('7','7','OPENING','60','35.00','2027-09-30');
INSERT INTO `batches` VALUES('8','8','OPENING','100','12.00','2028-01-31');
INSERT INTO `batches` VALUES('9','9','OPENING','80','20.00','2027-08-31');
INSERT INTO `batches` VALUES('10','10','OPENING','50','25.00','2027-12-31');
INSERT INTO `batches` VALUES('11','11','OPENING','35','95.00','2027-07-31');
INSERT INTO `batches` VALUES('12','12','OPENING','40','80.00','2028-03-31');
INSERT INTO `batches` VALUES('13','13','OPENING','28','210.00','2028-04-30');
INSERT INTO `batches` VALUES('14','14','OPENING','30','140.00','2028-02-28');
INSERT INTO `batches` VALUES('15','15','OPENING','65','45.00','2027-10-31');
INSERT INTO `batches` VALUES('16','16','OPENING','25','110.00','2027-06-30');
INSERT INTO `batches` VALUES('17','17','OPENING','45','18.00','2027-09-30');
INSERT INTO `batches` VALUES('18','18','OPENING','22','85.00','2027-12-31');
INSERT INTO `batches` VALUES('19','19','OPENING','29','70.00','2027-11-30');
INSERT INTO `batches` VALUES('20','20','OPENING','18','90.00','2028-01-31');
INSERT INTO `batches` VALUES('21','21','OPENING','24','100.00','2027-08-31');
INSERT INTO `batches` VALUES('22','22','OPENING','50','55.00','2029-01-31');
INSERT INTO `batches` VALUES('23','23','OPENING','70','45.00','2029-01-31');
INSERT INTO `batches` VALUES('24','24','OPENING','90','35.00','2029-01-31');
INSERT INTO `batches` VALUES('25','25','OPENING','15','250.00','2027-08-20');
INSERT INTO `batches` VALUES('26','26','OPENING','20','180.00','2029-01-31');
INSERT INTO `batches` VALUES('27','27','OPENING','16','160.00','2027-07-31');
INSERT INTO `batches` VALUES('28','28','OPENING','54','130.00','2027-09-30');
INSERT INTO `batches` VALUES('29','29','OPENING','11','320.00','2027-10-31');
INSERT INTO `batches` VALUES('30','30','OPENING','38','90.00','2027-12-31');
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=246 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `categories` VALUES('6','Allergy & Cold');
INSERT INTO `categories` VALUES('2','Antibiotics');
INSERT INTO `categories` VALUES('5','Chronic Care');
INSERT INTO `categories` VALUES('7','Digestive Health');
INSERT INTO `categories` VALUES('10','Eye & Ear Care');
INSERT INTO `categories` VALUES('4','First Aid');
INSERT INTO `categories` VALUES('9','Medical Supplies');
INSERT INTO `categories` VALUES('1','Pain Relief');
INSERT INTO `categories` VALUES('8','Skin Care');
INSERT INTO `categories` VALUES('3','Vitamins');
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `customers` VALUES('1','John','0717702407','parent.guardian36@gmail.com','2026-12-27 12:02:13');
INSERT INTO `customers` VALUES('2','Amina','0701000001','amina.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('3','Brian','0701000002','brian.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('4','Carol','0701000003','carol.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('5','David','0701000004','david.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('6','Esther','0701000005','esther.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('7','Faith','0701000006','faith.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('8','George','0701000007','george.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('9','Hannah','0701000008','hannah.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('10','Ian','0701000009','ian.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('11','Joy','0701000010','joy.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('12','Kevin','0701000011','kevin.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('13','Lydia','0701000012','lydia.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('14','Martin','0701000013','martin.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('15','Naomi','0701000014','naomi.demo@example.test','2027-01-02 10:45:10');
INSERT INTO `customers` VALUES('16','Peter','0701000015','peter.demo@example.test','2027-01-02 10:45:10');
DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(180) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `expenses` VALUES('1','Staff Salary','5000.00','2026-12-27','','2026-12-27 14:18:20');
INSERT INTO `expenses` VALUES('2','Salary','5000.00','2027-01-02','','2027-01-02 11:45:01');
DROP TABLE IF EXISTS `expired_stock_removals`;
CREATE TABLE `expired_stock_removals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `medicine_id` int(11) NOT NULL,
  `medicine_name` varchar(180) NOT NULL,
  `sku` varchar(60) NOT NULL,
  `quantity_removed` int(11) NOT NULL,
  `buy_price` decimal(12,2) NOT NULL,
  `expiry_date` date NOT NULL,
  `reason` varchar(255) NOT NULL DEFAULT 'Expired stock write-off',
  `removed_by` int(11) DEFAULT NULL,
  `removed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `medicine_id` (`medicine_id`),
  KEY `removed_by` (`removed_by`),
  CONSTRAINT `expired_stock_removals_ibfk_1` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`),
  CONSTRAINT `expired_stock_removals_ibfk_2` FOREIGN KEY (`removed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `expired_stock_removals` VALUES('1','4','Antiseptic Solution 100ml','MED-004','63','90.00','2026-12-27','Expired stock write-off','1','2027-01-02 08:00:23');
DROP TABLE IF EXISTS `medicines`;
CREATE TABLE `medicines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sku` varchar(60) NOT NULL,
  `name` varchar(180) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `unit` varchar(40) DEFAULT 'Pack',
  `buy_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sell_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `reorder_level` int(11) NOT NULL DEFAULT 10,
  `expiry_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rx` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `category_id` (`category_id`),
  KEY `supplier_id` (`supplier_id`),
  CONSTRAINT `medicines_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `medicines_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=606 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `medicines` VALUES('1','MED-001','Paracetamol 500mg','1','1','Strip','18.00','30.00','115','20','2027-10-31','2026-12-27 11:49:40','0');
INSERT INTO `medicines` VALUES('2','MED-002','Amoxicillin 500mg','2','1','Capsule','65.00','95.00','52','15','2027-06-30','2026-12-27 11:49:40','0');
INSERT INTO `medicines` VALUES('3','MED-003','Vitamin C 1000mg','3','2','Bottle','180.00','260.00','29','10','2028-02-28','2026-12-27 11:49:40','0');
INSERT INTO `medicines` VALUES('4','MED-004','Antiseptic Solution 100ml','4','2','Bottle','90.00','140.00','100','10','2027-05-07','2026-12-27 11:49:40','0');
INSERT INTO `medicines` VALUES('5','MED-005','Amlodipine 5mg','5','1','Pack','75.00','120.00','45','12','2027-12-31','2026-12-27 11:49:40','0');
INSERT INTO `medicines` VALUES('6','MED-006','Ibuprofen 200mg','1','3','Tablet','22.00','40.00','75','15','2027-11-30','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('7','MED-007','Diclofenac 50mg','1','4','Tablet','35.00','60.00','60','12','2027-09-30','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('8','MED-008','ORS Sachets','7','5','Sachet','12.00','25.00','100','20','2028-01-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('9','MED-009','Cetirizine 10mg','6','3','Tablet','20.00','35.00','80','15','2027-08-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('10','MED-010','Loratadine 10mg','6','4','Tablet','25.00','45.00','50','10','2027-12-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('11','MED-011','Cough Syrup 100ml','6','5','Bottle','95.00','150.00','35','8','2027-07-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('12','MED-012','Zinc Tablets 20mg','3','3','Pack','80.00','130.00','40','10','2028-03-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('13','MED-013','Multivitamin Tablets','3','4','Bottle','210.00','300.00','28','8','2028-04-30','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('14','MED-014','Vitamin B Complex','3','5','Bottle','140.00','220.00','30','8','2028-02-28','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('15','MED-015','Omeprazole 20mg','7','3','Capsule','45.00','75.00','65','12','2027-10-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('16','MED-016','Antacid Suspension 200ml','7','4','Bottle','110.00','170.00','25','6','2027-06-30','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('17','MED-017','Loperamide 2mg','7','5','Capsule','18.00','35.00','45','10','2027-09-30','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('18','MED-018','Hydrocortisone Cream 1%','8','3','Tube','85.00','140.00','22','6','2027-12-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('19','MED-019','Clotrimazole Cream 1%','8','4','Tube','70.00','120.00','29','8','2027-11-30','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('20','MED-020','Calamine Lotion 100ml','8','5','Bottle','90.00','145.00','18','5','2028-01-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('21','MED-021','Povidone Iodine 100ml','4','3','Bottle','100.00','160.00','24','6','2027-08-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('22','MED-022','Cotton Wool 100g','9','4','Pack','55.00','90.00','50','10','2029-01-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('23','MED-023','Gauze Swabs','9','5','Pack','45.00','80.00','70','15','2029-01-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('24','MED-024','Adhesive Bandages','4','3','Pack','35.00','60.00','90','20','2029-01-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('25','MED-025','Digital Thermometer','9','4','Piece','250.00','380.00','15','4','2027-08-20','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('26','MED-026','Surgical Face Masks','9','5','Box','180.00','280.00','20','5','2029-01-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('27','MED-027','Eye Lubricant Drops','10','3','Bottle','160.00','240.00','16','4','2027-07-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('28','MED-028','Ear Drops','10','50','Bottle','130.00','200.00','54','4','2027-09-30','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('29','MED-029','Salbutamol Inhaler','5','5','Piece','320.00','450.00','11','3','2027-10-31','2027-01-02 10:45:10','0');
INSERT INTO `medicines` VALUES('30','MED-030','Losartan 50mg','5','3','Tablet','90.00','140.00','38','8','2027-12-31','2027-01-02 10:45:10','0');
DROP TABLE IF EXISTS `mpesa_requests`;
CREATE TABLE `mpesa_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `checkout_id` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `sale_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
DROP TABLE IF EXISTS `prescriptions`;
CREATE TABLE `prescriptions` (
  `sale_id` int(11) NOT NULL,
  `patient` varchar(150) DEFAULT NULL,
  `prescriber` varchar(150) DEFAULT NULL,
  `reg_no` varchar(60) DEFAULT NULL,
  `rx_date` date DEFAULT NULL,
  PRIMARY KEY (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
DROP TABLE IF EXISTS `purchases`;
CREATE TABLE `purchases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(60) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `medicine_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `buy_price` decimal(12,2) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `purchased_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `medicine_id` (`medicine_id`),
  CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `purchases` VALUES('1','PO-261227-667902','2','4','60','90.00','5400.00','2026-12-27','2026-12-27 11:57:35');
INSERT INTO `purchases` VALUES('2','PO-270102-A56357','2','4','100','90.00','9000.00','2027-05-07','2027-01-02 10:47:50');
INSERT INTO `purchases` VALUES('3','PO-270102-4A2B2F','50','28','40','130.00','5200.00',NULL,'2027-01-02 10:49:18');
DROP TABLE IF EXISTS `sale_batches`;
CREATE TABLE `sale_batches` (
  `sale_id` int(11) DEFAULT NULL,
  `medicine_id` int(11) DEFAULT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
DROP TABLE IF EXISTS `sale_items`;
CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `buy_price` decimal(12,2) NOT NULL,
  `line_total` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_id` (`sale_id`),
  KEY `medicine_id` (`medicine_id`),
  CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sale_items_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `sale_items` VALUES('1','6','2','1','95.00','65.00','95.00');
INSERT INTO `sale_items` VALUES('2','7','4','5','140.00','90.00','700.00');
INSERT INTO `sale_items` VALUES('3','8','3','1','260.00','180.00','260.00');
INSERT INTO `sale_items` VALUES('4','9','3','1','260.00','180.00','260.00');
INSERT INTO `sale_items` VALUES('5','10','2','1','95.00','65.00','95.00');
INSERT INTO `sale_items` VALUES('6','11','2','1','95.00','65.00','95.00');
INSERT INTO `sale_items` VALUES('7','12','1','5','30.00','18.00','150.00');
INSERT INTO `sale_items` VALUES('8','13','3','1','260.00','180.00','260.00');
INSERT INTO `sale_items` VALUES('9','14','29','1','450.00','320.00','450.00');
INSERT INTO `sale_items` VALUES('10','15','19','1','120.00','70.00','120.00');
DROP TABLE IF EXISTS `sales`;
CREATE TABLE `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_no` varchar(40) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `payment_method` enum('Cash','M-Pesa','Card','Insurance') DEFAULT 'Cash',
  `amount_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_ref` varchar(20) DEFAULT NULL,
  `void_reason` varchar(255) DEFAULT NULL,
  `voided_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_no` (`invoice_no`),
  KEY `customer_id` (`customer_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `sales` VALUES('6','INV-261227-B0B52A',NULL,'2','95.00','0.00','95.00','Cash','95.00','2026-12-27 11:55:55',NULL,NULL,NULL);
INSERT INTO `sales` VALUES('7','INV-261227-CCCD11',NULL,'1','700.00','0.00','700.00','Cash','700.00','2026-12-27 11:58:14',NULL,NULL,NULL);
INSERT INTO `sales` VALUES('8','INV-261227-A2494B','1','1','260.00','0.00','260.00','Cash','260.00','2026-12-27 12:02:25',NULL,NULL,NULL);
INSERT INTO `sales` VALUES('9','INV-261227-274A59','1','1','260.00','0.00','260.00','Cash','260.00','2026-12-27 12:07:43',NULL,NULL,NULL);
INSERT INTO `sales` VALUES('10','INV-261227-109E29',NULL,'1','95.00','0.00','95.00','Cash','95.00','2026-12-27 12:24:29',NULL,NULL,NULL);
INSERT INTO `sales` VALUES('11','INV-261227-21B113','1','2','95.00','0.00','95.00','Cash','95.00','2026-12-27 12:24:58',NULL,NULL,NULL);
INSERT INTO `sales` VALUES('12','INV-270102-6DD787','1','1','150.00','0.00','150.00','Cash','150.00','2027-01-02 10:38:27',NULL,NULL,NULL);
INSERT INTO `sales` VALUES('13','INV-270102-876683','1','1','260.00','0.00','260.00','Cash','260.00','2027-01-02 10:42:11',NULL,NULL,NULL);
INSERT INTO `sales` VALUES('14','INV-270102-587BE0','10','1','450.00','0.00','450.00','Cash','450.00','2027-01-02 10:45:20',NULL,NULL,NULL);
INSERT INTO `sales` VALUES('15','INV-270102-20E8E8',NULL,'1','120.00','0.00','120.00','Cash','120.00','2027-01-02 11:42:09',NULL,NULL,NULL);
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `name` varchar(40) NOT NULL,
  `value` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `settings` VALUES('seeded','1');
INSERT INTO `settings` VALUES('v3','1');
DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `suppliers` VALUES('1','Kenya Medical Supplies','0712345678','orders@example.test',NULL,'2026-12-27 11:49:40');
INSERT INTO `suppliers` VALUES('2','Afya Wholesale','0722334455','sales@example.test',NULL,'2026-12-27 11:49:40');
INSERT INTO `suppliers` VALUES('3','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:45:10');
INSERT INTO `suppliers` VALUES('4','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:45:10');
INSERT INTO `suppliers` VALUES('5','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:45:10');
INSERT INTO `suppliers` VALUES('6','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:45:20');
INSERT INTO `suppliers` VALUES('7','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:45:20');
INSERT INTO `suppliers` VALUES('8','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:45:20');
INSERT INTO `suppliers` VALUES('9','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:45:21');
INSERT INTO `suppliers` VALUES('10','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:45:21');
INSERT INTO `suppliers` VALUES('11','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:45:21');
INSERT INTO `suppliers` VALUES('12','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:47:19');
INSERT INTO `suppliers` VALUES('13','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:47:19');
INSERT INTO `suppliers` VALUES('14','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:47:19');
INSERT INTO `suppliers` VALUES('15','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:47:24');
INSERT INTO `suppliers` VALUES('16','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:47:24');
INSERT INTO `suppliers` VALUES('17','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:47:24');
INSERT INTO `suppliers` VALUES('18','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:47:50');
INSERT INTO `suppliers` VALUES('19','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:47:50');
INSERT INTO `suppliers` VALUES('20','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:47:50');
INSERT INTO `suppliers` VALUES('21','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:47:51');
INSERT INTO `suppliers` VALUES('22','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:47:51');
INSERT INTO `suppliers` VALUES('23','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:47:51');
INSERT INTO `suppliers` VALUES('24','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:47:53');
INSERT INTO `suppliers` VALUES('25','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:47:53');
INSERT INTO `suppliers` VALUES('26','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:47:53');
INSERT INTO `suppliers` VALUES('27','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:47:56');
INSERT INTO `suppliers` VALUES('28','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:47:56');
INSERT INTO `suppliers` VALUES('29','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:47:56');
INSERT INTO `suppliers` VALUES('30','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:47:57');
INSERT INTO `suppliers` VALUES('31','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:47:57');
INSERT INTO `suppliers` VALUES('32','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:47:57');
INSERT INTO `suppliers` VALUES('33','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:48:00');
INSERT INTO `suppliers` VALUES('34','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:48:00');
INSERT INTO `suppliers` VALUES('35','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:48:00');
INSERT INTO `suppliers` VALUES('36','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:48:03');
INSERT INTO `suppliers` VALUES('37','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:48:03');
INSERT INTO `suppliers` VALUES('38','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:48:03');
INSERT INTO `suppliers` VALUES('39','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:48:12');
INSERT INTO `suppliers` VALUES('40','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:48:12');
INSERT INTO `suppliers` VALUES('41','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:48:12');
INSERT INTO `suppliers` VALUES('42','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:48:32');
INSERT INTO `suppliers` VALUES('43','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:48:32');
INSERT INTO `suppliers` VALUES('44','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:48:32');
INSERT INTO `suppliers` VALUES('45','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:48:35');
INSERT INTO `suppliers` VALUES('46','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:48:35');
INSERT INTO `suppliers` VALUES('47','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:48:35');
INSERT INTO `suppliers` VALUES('48','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:48:38');
INSERT INTO `suppliers` VALUES('49','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:48:38');
INSERT INTO `suppliers` VALUES('50','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:48:38');
INSERT INTO `suppliers` VALUES('51','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:48:43');
INSERT INTO `suppliers` VALUES('52','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:48:43');
INSERT INTO `suppliers` VALUES('53','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:48:43');
INSERT INTO `suppliers` VALUES('54','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:48:49');
INSERT INTO `suppliers` VALUES('55','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:48:49');
INSERT INTO `suppliers` VALUES('56','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:48:49');
INSERT INTO `suppliers` VALUES('57','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:49:18');
INSERT INTO `suppliers` VALUES('58','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:49:18');
INSERT INTO `suppliers` VALUES('59','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:49:18');
INSERT INTO `suppliers` VALUES('60','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 10:49:18');
INSERT INTO `suppliers` VALUES('61','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 10:49:18');
INSERT INTO `suppliers` VALUES('62','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 10:49:18');
INSERT INTO `suppliers` VALUES('63','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 11:31:46');
INSERT INTO `suppliers` VALUES('64','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 11:31:46');
INSERT INTO `suppliers` VALUES('65','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 11:31:46');
INSERT INTO `suppliers` VALUES('66','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 11:31:47');
INSERT INTO `suppliers` VALUES('67','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 11:31:47');
INSERT INTO `suppliers` VALUES('68','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 11:31:47');
INSERT INTO `suppliers` VALUES('69','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 11:31:49');
INSERT INTO `suppliers` VALUES('70','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 11:31:49');
INSERT INTO `suppliers` VALUES('71','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 11:31:49');
INSERT INTO `suppliers` VALUES('72','Afya Distributors','0700000101','afya.demo@example.test','Eldoret, Kenya','2027-01-02 11:41:53');
INSERT INTO `suppliers` VALUES('73','MedSource Kenya','0700000102','medsource.demo@example.test','Nairobi, Kenya','2027-01-02 11:41:53');
INSERT INTO `suppliers` VALUES('74','CarePlus Wholesale','0700000103','careplus.demo@example.test','Nakuru, Kenya','2027-01-02 11:41:53');
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Pharmacist','Cashier') NOT NULL DEFAULT 'Pharmacist',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `failed_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `users` VALUES('1','System Administrator','admin@medistock.test','$2y$10$qfqEG47he29YA65NsQNId.PbU23QuwD87RWYn6lXjSZhM9Na1hKSm','Admin','2026-12-27 11:49:40','1','0',NULL);
INSERT INTO `users` VALUES('2','Pharmacist','pharmacist@medistock.test','$2y$10$QqW7M3GwANqsQML92DYaruh5jnUZy59KU3Fsy46KsBFmxqGRS2vXm','Pharmacist','2026-12-27 11:49:40','1','0',NULL);
SET FOREIGN_KEY_CHECKS=1;
