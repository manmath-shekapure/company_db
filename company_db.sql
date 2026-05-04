-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 25, 2026 at 11:13 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `company_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'admin',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Super Admin', 'admin@gmail.com', '12345', 'admin', 'active', '2026-04-25 10:23:43');

-- --------------------------------------------------------

--
-- Table structure for table `bank`
--

DROP TABLE IF EXISTS `bank`;
CREATE TABLE IF NOT EXISTS `bank` (
  `bank_id` int NOT NULL AUTO_INCREMENT,
  `company_id` int DEFAULT NULL,
  `acc_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acc_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ifsc_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acc_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opening_balance` decimal(15,2) DEFAULT '0.00',
  `current_balance` decimal(15,2) DEFAULT '0.00',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  PRIMARY KEY (`bank_id`),
  KEY `fk_bank_company` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank`
--

INSERT INTO `bank` (`bank_id`, `company_id`, `acc_name`, `bank_name`, `acc_number`, `ifsc_code`, `acc_type`, `opening_balance`, `current_balance`, `status`, `created_at`, `created_by`) VALUES
(1, 1, 'manoj travler', 'icici', '445566773388', 'icici00543', 'current', 44556677.00, 88776655.00, 'active', '2020-12-09 18:30:00', 0),
(2, 1, 'manoj travler', 'SBI', '98846473388', 'SBI00543', 'current', 8487456677.00, 74156465.00, 'active', '2022-08-09 18:30:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `cat_id` int NOT NULL AUTO_INCREMENT,
  `company_id` int DEFAULT NULL,
  `cat_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cat_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  PRIMARY KEY (`cat_id`),
  KEY `fk_category_company` (`company_id`),
  KEY `fk_category_parent` (`parent_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cat_id`, `company_id`, `cat_name`, `cat_type`, `parent_id`, `description`, `is_active`, `created_at`, `created_by`, `status`) VALUES
(1, 1, 'Office Expense', 'expense', NULL, 'Expenses related to office', 1, '2026-04-21 05:40:58', 1, 'active'),
(2, 1, 'Stationery', 'expense', 1, 'Pen, paper, markers etc.', 1, '2026-04-21 05:43:39', 1, 'active'),
(3, 1, 'Product Sales', 'income', NULL, 'Income from product selling', 1, '2026-04-21 05:43:48', 1, 'active'),
(4, 1, 'Online Sales', 'income', 3, 'Sales from online store', 1, '2026-04-21 05:43:54', 1, 'active'),
(5, 1, 'Service Income', 'income', NULL, 'Income from services', 1, '2026-04-21 05:44:01', 2, 'active'),
(6, 1, 'Fixed Assets', 'expense', NULL, 'Furniture, computers etc', 1, '2026-04-21 05:44:07', 1, 'active'),
(7, 1, 'Loans', 'expense', NULL, 'Loan payments', 1, '2026-04-21 05:44:14', 1, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `common_setting`
--

DROP TABLE IF EXISTS `common_setting`;
CREATE TABLE IF NOT EXISTS `common_setting` (
  `setting_id` int NOT NULL AUTO_INCREMENT,
  `company_id` int DEFAULT NULL,
  `setting_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `setting_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  PRIMARY KEY (`setting_id`),
  UNIQUE KEY `unique_setting` (`company_id`,`setting_key`(50))
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `common_setting`
--

INSERT INTO `common_setting` (`setting_id`, `company_id`, `setting_key`, `setting_value`, `created_at`, `created_by`) VALUES
(1, 1, 'currency', 'INR', '2026-04-21 10:19:59', 1),
(2, 1, 'timezone', 'Asia/Kolkata', '2026-04-21 10:19:59', 1),
(3, 1, 'financial_year_start', '01-04', '2026-04-21 10:19:59', 1),
(4, 1, 'financial_year_end', '31-03', '2026-04-21 10:19:59', 1),
(5, 1, 'default_tax_rate', '18%', '2026-04-21 10:19:59', 1);

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

DROP TABLE IF EXISTS `company`;
CREATE TABLE IF NOT EXISTS `company` (
  `company_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('Pvt Ltd','LLP','Sole Proprietor') COLLATE utf8mb4_unicode_ci NOT NULL,
  `industry` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registration_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pincode` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  PRIMARY KEY (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`company_id`, `name`, `type`, `industry`, `registration_no`, `contact_person`, `email`, `phone`, `address_line1`, `address_line2`, `city`, `state`, `country`, `pincode`, `website`, `created_at`, `updated_at`, `status`) VALUES
(1, 'TechNova Solutions Pvt Ltd', 'Pvt Ltd', 'Information Technology', 'TNX2026MH12345', 'Manoj Patil', 'contact@technova.com', '+91 9876543210', 'Office No. 14, Smart Business Park', 'Near City Center Mall', 'Pune', 'Maharashtra', 'India', '411001', 'https://technova.com', '2026-04-21 10:30:34', '2026-04-21 10:30:34', 'active'),
(2, 'TechNova Solutions Pvt Ltd', 'Pvt Ltd', 'Information Technology', 'TNX2026MH12345', 'Manoj Patil', 'contact@technova.com', '+91 9876543210', 'Office No. 14, Business Park', 'Near City Mall', 'Pune', 'Maharashtra', 'India', '411001', 'https://technova.com', '2026-04-21 10:32:38', '2026-04-21 10:32:38', 'active'),
(3, 'GreenLeaf Agro LLP', 'LLP', 'Agriculture', 'GLA2025MH67890', 'Rohit Sharma', 'info@greenleaf.com', '+91 9123456780', 'Plot No. 22, Industrial Area', 'MIDC Phase 2', 'Nashik', 'Maharashtra', 'India', '422001', 'https://greenleaf.com', '2026-04-21 10:32:38', '2026-04-21 10:32:38', 'active'),
(4, 'UrbanStyle Retail', 'Sole Proprietor', 'Retail', 'USR2024MH54321', 'Sneha Joshi', 'support@urbanstyle.com', '+91 9988776655', 'Shop No. 5, Fashion Street', 'MG Road', 'Mumbai', 'Maharashtra', 'India', '400001', 'https://urbanstyle.com', '2026-04-21 10:32:38', '2026-04-21 10:32:38', 'active'),
(5, 'BuildMax Constructions Pvt Ltd', 'Pvt Ltd', 'Construction', 'BMC2023MH11223', 'Amit Deshmukh', 'contact@buildmax.com', '+91 9765432109', 'Plot No. 9, Builder Hub', 'Near Highway', 'Nagpur', 'Maharashtra', 'India', '440001', 'https://buildmax.com', '2026-04-21 10:32:38', '2026-04-21 10:32:38', 'active'),
(6, 'FinEdge Consultancy LLP', 'LLP', 'Finance', 'FEC2022MH99887', 'Priya Kulkarni', 'hello@finedge.com', '+91 9012345678', 'Office 302, Finance Tower', 'BKC', 'Mumbai', 'Maharashtra', 'India', '400051', 'https://finedge.com', '2026-04-21 10:32:38', '2026-04-21 10:32:38', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `goals`
--

DROP TABLE IF EXISTS `goals`;
CREATE TABLE IF NOT EXISTS `goals` (
  `goal_id` int NOT NULL AUTO_INCREMENT,
  `company_id` int DEFAULT NULL,
  `goal_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `goal_type` enum('sales','revenue','leads') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_value` decimal(15,2) DEFAULT NULL,
  `achieved_value` decimal(15,2) DEFAULT '0.00',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','completed','failed') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`goal_id`),
  KEY `fk_goals_company` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `goals`
--

INSERT INTO `goals` (`goal_id`, `company_id`, `goal_name`, `goal_type`, `target_value`, `achieved_value`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 2, 'save money', 'sales', 854454.00, 446846.00, '2022-10-10', '2023-10-11', 'active', '2022-12-09 18:30:00', '2023-10-11 18:30:00', 0, 0),
(2, 1, 'profit', 'sales', 787789.00, 454545.00, '2022-10-12', '2023-10-04', 'active', '2022-04-03 18:30:00', '2022-12-31 18:30:00', 0, 0),
(3, 1, 'profit', 'sales', 787789.00, 454545.00, '2022-10-12', '2023-10-04', 'active', '2022-04-03 18:30:00', '2022-12-31 18:30:00', 0, 0),
(4, 1, 'seles increment', 'sales', 787789.00, 454545.00, '2022-10-12', '2023-10-04', 'active', '2022-04-03 18:30:00', '2022-12-31 18:30:00', 0, 0),
(5, 1, 'increment', 'sales', 984654.00, 3654554.00, '2024-10-12', '2025-10-04', 'active', '2026-04-03 18:30:00', '2025-12-31 18:30:00', 0, 0),
(6, 1, 'profit', '', 656846.00, 365985.00, '2026-01-01', '2026-02-04', 'active', '2026-11-03 18:30:00', '2026-11-30 18:30:00', 0, 0),
(7, 1, 'profit', '', 746844.00, 364598.00, '2026-06-06', '2026-08-04', 'active', '2026-11-03 18:30:00', '2026-12-11 18:30:00', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE IF NOT EXISTS `transactions` (
  `transaction_id` int NOT NULL AUTO_INCREMENT,
  `company_id` int DEFAULT NULL,
  `transaction_type` enum('income','expense') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `debit_account_id` int DEFAULT NULL,
  `credit_account_id` int DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `reference_type` enum('invoice','expense','payment') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` int DEFAULT NULL,
  `payment_method` enum('cash','bank','upi','card') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','completed','failed') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`transaction_id`),
  KEY `fk_tx_company` (`company_id`),
  KEY `fk_tx_category` (`category_id`),
  KEY `fk_tx_debit` (`debit_account_id`),
  KEY `fk_tx_credit` (`credit_account_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `company_id`, `transaction_type`, `amount`, `debit_account_id`, `credit_account_id`, `category_id`, `reference_type`, `reference_id`, `payment_method`, `status`, `transaction_date`, `description`, `created_by`, `created_at`) VALUES
(1, 1, 'income', 50000.00, 1, 2, 3, 'invoice', 101, 'cash', 'completed', '2026-04-15', 'office statioery', 0, '0000-00-00 00:00:00'),
(7, NULL, 'expense', 2500.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-25', '', NULL, '2026-04-25 09:59:04'),
(8, NULL, 'expense', 20000.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-25', '', NULL, '2026-04-25 11:09:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `company_id` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  KEY `fk_users_company` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `company_id`, `name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 1, 'manoj', 'manoj@gmail.com', '78787', 'admin', 'active', '2022-10-11 18:30:00', '2023-10-11 18:30:00', 0, 0),
(2, 2, 'mahi', 'mahi@gmail.com', '1234', 'user', 'active', '2023-10-11 18:30:00', '2024-10-11 18:30:00', 0, 0),
(3, 2, 'rohit', 'rohit@gmail.com', '99999', 'user', 'active', '2023-04-11 18:30:00', '2024-10-11 18:30:00', 0, 0),
(4, 3, 'shiv', 'shiv@gmail.com', '8754874', 'user', 'active', '2025-04-11 18:30:00', '2026-10-11 18:30:00', 0, 0),
(5, 3, 'abhi', 'abhi@gmail.com', '8798764', 'user', 'active', '2026-04-11 18:30:00', '2026-10-11 18:30:00', 0, 0),
(6, 3, 'ravi', 'ravi@gmail.com', '5648654', 'user', 'active', '2021-04-11 18:30:00', '2022-10-11 18:30:00', 0, 0),
(7, 5, 'guru', 'guru@gmail.com', '65656565', 'user', 'active', '2021-04-11 18:30:00', '2022-10-11 18:30:00', 0, 0),
(8, 5, 'sandip', 'sandip@gmail.com', '7984646', 'user', 'active', '2021-04-11 18:30:00', '2022-10-11 18:30:00', 0, 0),
(9, 1, 'Admin', 'admin@company.com', 'admin123', 'admin', 'active', '2026-04-25 09:21:55', '2026-04-25 09:21:55', NULL, NULL),
(10, 1, 'Admin', 'admin@company.com', 'admin123', 'admin', 'active', '2026-04-25 10:23:19', '2026-04-25 10:23:19', NULL, NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- ========================================
-- Admin login user (admin@company.com / admin123)
-- ========================================
INSERT IGNORE INTO `users` (`company_id`,`name`,`email`,`password`,`role`,`status`)
VALUES (1,'Super Admin','admin@company.com','admin123','admin','active');
