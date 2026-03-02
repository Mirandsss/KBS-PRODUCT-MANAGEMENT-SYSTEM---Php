-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2025 at 11:38 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `back_order_list`
--

CREATE TABLE `back_order_list` (
  `id` int(30) NOT NULL,
  `receiving_id` int(30) NOT NULL,
  `po_id` int(30) NOT NULL,
  `bo_code` varchar(50) NOT NULL,
  `supplier_id` int(30) NOT NULL,
  `amount` float NOT NULL,
  `discount_perc` float NOT NULL DEFAULT 0,
  `discount` float NOT NULL DEFAULT 0,
  `tax_perc` float NOT NULL DEFAULT 0,
  `tax` float NOT NULL DEFAULT 0,
  `remarks` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = pending, 1 = partially received, 2 =received',
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `back_order_list`
--

INSERT INTO `back_order_list` (`id`, `receiving_id`, `po_id`, `bo_code`, `supplier_id`, `amount`, `discount_perc`, `discount`, `tax_perc`, `tax`, `remarks`, `status`, `date_created`, `date_updated`) VALUES
(8, 33, 31, 'BO-0001', 11, 64000, 0, 0, 0, 0, NULL, 2, '2025-04-05 00:47:02', '2025-04-05 00:47:38'),
(9, 38, 37, 'BO-0002', 11, 6860, 2, 140, 0, 0, NULL, 2, '2025-04-05 13:18:40', '2025-04-05 13:19:21'),
(10, 41, 39, 'BO-0003', 11, 60000, 0, 0, 0, 0, NULL, 2, '2025-04-05 14:53:46', '2025-04-05 14:54:37'),
(11, 44, 41, 'BO-0004', 11, 50000, 0, 0, 0, 0, NULL, 2, '2025-04-05 16:26:52', '2025-04-05 16:27:29'),
(13, 50, 46, 'BO-0006', 11, 3190, 0, 0, 0, 0, NULL, 2, '2025-07-17 01:39:04', '2025-07-27 14:32:26'),
(14, 53, 48, 'BO-0005', 11, 320, 0, 0, 0, 0, NULL, 2, '2025-07-27 14:35:47', '2025-07-27 14:36:39'),
(15, 55, 49, 'BO-0007', 11, 320, 0, 0, 0, 0, NULL, 2, '2025-07-27 15:46:45', '2025-07-27 15:47:01'),
(16, 58, 51, 'BO-0008', 11, 1500, 0, 0, 0, 0, NULL, 2, '2025-08-17 14:27:22', '2025-08-17 14:27:53'),
(17, 62, 54, 'BO-0009', 11, 290, 0, 0, 0, 0, NULL, 2, '2025-09-17 01:40:38', '2025-09-17 01:40:48');

-- --------------------------------------------------------

--
-- Table structure for table `bo_items`
--

CREATE TABLE `bo_items` (
  `bo_id` int(30) NOT NULL,
  `item_id` int(30) NOT NULL,
  `quantity` int(30) NOT NULL,
  `price` float NOT NULL DEFAULT 0,
  `unit` varchar(50) NOT NULL,
  `total` float NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bo_items`
--

INSERT INTO `bo_items` (`bo_id`, `item_id`, `quantity`, `price`, `unit`, `total`) VALUES
(9, 40, 50, 140, 'Medium Box', 7000),
(10, 42, 100, 600, 'Small Box', 60000),
(13, 36, 1, 190, 'Small Box', 190),
(16, 42, 5, 300, 'Large Box', 1500),
(17, 34, 1, 290, 'Small Box', 290);

-- --------------------------------------------------------

--
-- Table structure for table `history_detail`
--

CREATE TABLE `history_detail` (
  `detail_id` int(11) NOT NULL,
  `history_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history_detail`
--

INSERT INTO `history_detail` (`detail_id`, `history_id`, `item_id`, `quantity`, `price`) VALUES
(4, 1, 42, 50, 200.00);

-- --------------------------------------------------------

--
-- Table structure for table `history_logs`
--

CREATE TABLE `history_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `module` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL,
  `details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history_logs`
--

INSERT INTO `history_logs` (`id`, `user_id`, `datetime`, `module`, `action`, `details`) VALUES
(1, 1, '2025-07-15 22:27:28', 'all', 'test_action', 'test_Details');

-- --------------------------------------------------------

--
-- Table structure for table `item_list`
--

CREATE TABLE `item_list` (
  `id` int(30) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `supplier_id` int(30) NOT NULL,
  `cost` float NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `unit` varchar(50) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `min_stock` int(11) DEFAULT 0,
  `max_stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_list`
--

INSERT INTO `item_list` (`id`, `name`, `description`, `supplier_id`, `cost`, `status`, `date_created`, `date_updated`, `unit`, `stock`, `min_stock`, `max_stock`) VALUES
(34, 'Tuna Belly (NCO) 290/KG', '20 KLS.', 11, 290, 1, '2025-04-05 00:37:24', '2025-09-17 01:23:21', 'Small Box', 0, 0, 0),
(35, 'Tuna Panga (NCO) 180/KG', '300 - UP 15/KLS', 11, 180, 1, '2025-04-05 00:39:42', '2025-07-28 00:32:01', 'Medium Box', 0, 0, 0),
(36, 'TUNA TAIL (NCO) 180/KG', '2 kls', 11, 180, 1, '2025-04-05 00:40:26', '2025-07-28 00:40:01', 'Large Box', 0, 0, 0),
(38, 'SCALLOPS  320/KG', '1KL', 11, 320, 1, '2025-04-05 00:50:46', '2025-07-28 00:43:15', 'Medium Box', 0, 0, 0),
(40, 'YF RED MEAT 120/KG', '3/KLS', 11, 360, 1, '2025-04-05 13:15:06', '2025-07-28 00:37:38', 'Medium Box', 0, 0, 0),
(42, 'SPANNER CRAB 300/KG', '10KLS', 11, 300, 1, '2025-04-05 14:52:23', '2025-07-28 00:27:45', 'Small Box', 0, 0, 0),
(43, 'King crab/50kg', '', 11, 700, 1, '2025-04-05 16:21:11', '2025-07-30 18:54:04', 'Small Box', 0, 0, 0),
(46, 'King crab/55kg', 'asa', 11, 100, 1, '2025-09-17 01:34:40', '2025-09-17 01:34:40', 'Medium Box', 0, 0, 0),
(47, 'King crab/60kg', '', 11, 120, 1, '2025-09-17 01:35:48', '2025-09-17 01:35:48', 'Large Box', 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `po_items`
--

CREATE TABLE `po_items` (
  `po_id` int(30) NOT NULL,
  `item_id` int(30) NOT NULL,
  `quantity` int(30) NOT NULL,
  `price` float NOT NULL DEFAULT 0,
  `unit` varchar(50) NOT NULL,
  `total` float NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `po_items`
--

INSERT INTO `po_items` (`po_id`, `item_id`, `quantity`, `price`, `unit`, `total`) VALUES
(31, 36, 2000, 190, 'Medium Box', 380000),
(31, 34, 3000, 290, 'Medium Box', 870000),
(31, 35, 1500, 180, 'Medium Box', 270000),
(32, 38, 280, 190, 'Small Box', 53200),
(36, 38, 456, 190, 'Small Box', 86640),
(37, 40, 200, 140, 'Medium Box', 28000),
(39, 42, 600, 600, 'Small Box', 360000),
(40, 43, 450, 450, 'Large Box', 202500),
(44, 34, 2, 290, 'Medium Box', 580),
(45, 43, 22, 450, 'Small Box', 9900),
(45, 35, 11, 180, 'Small Box', 1980),
(46, 36, 10, 190, 'Small Box', 1900),
(47, 42, 1, 600, 'Small Box', 600),
(50, 38, 22, 320, 'Small Box', 7040),
(51, 42, 10, 300, 'Large Box', 3000),
(52, 34, 23, 200, 'Small Box', 4600),
(52, 36, 12, 180, 'Medium Box', 2160),
(52, 38, 10, 320, 'Small Box', 3200),
(53, 46, 200, 100, 'Medium Box', 20000),
(53, 47, 300, 120, 'Large Box', 36000),
(54, 34, 2, 290, 'Small Box', 580);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_list`
--

CREATE TABLE `purchase_order_list` (
  `id` int(30) NOT NULL,
  `po_code` varchar(50) NOT NULL,
  `supplier_id` int(30) NOT NULL,
  `amount` float NOT NULL,
  `discount_perc` float NOT NULL DEFAULT 0,
  `discount` float NOT NULL DEFAULT 0,
  `tax_perc` float NOT NULL DEFAULT 0,
  `tax` float NOT NULL DEFAULT 0,
  `remarks` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = pending, 1 = partially received, 2 =received',
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `po_date` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_order_list`
--

INSERT INTO `purchase_order_list` (`id`, `po_code`, `supplier_id`, `amount`, `discount_perc`, `discount`, `tax_perc`, `tax`, `remarks`, `status`, `date_created`, `date_updated`, `po_date`) VALUES
(31, 'PO-0001', 11, 2160000, 0, 0, 0, 0, 'For approval', 2, '2025-04-05 00:46:33', '2025-04-05 00:47:38', '2025-04-05'),
(32, 'PO-0002', 11, 53200, 0, 0, 0, 0, '', 2, '2025-04-05 00:51:29', '2025-04-05 00:51:40', '2025-04-05'),
(34, 'PO-0003', 11, 260000, 0, 0, 0, 0, '', 2, '2025-04-05 01:08:17', '2025-04-05 01:08:30', '2025-04-05'),
(36, 'PO-0004', 11, 86640, 0, 0, 0, 0, '', 2, '2025-04-05 13:07:27', '2025-04-05 13:07:36', '2025-04-05'),
(37, 'PO-0005', 11, 27440, 2, 560, 0, 0, '', 2, '2025-04-05 13:17:44', '2025-04-05 13:19:21', '2025-04-05'),
(38, 'PO-0006', 11, 64311, 3, 1950, 2, 1261, '', 2, '2025-04-05 14:50:27', '2025-04-05 14:51:06', '2025-04-05'),
(39, 'PO-0007', 11, 360000, 0, 0, 0, 0, '', 2, '2025-04-05 14:53:10', '2025-04-05 14:54:37', '2025-04-05'),
(40, 'PO-0008', 11, 202419, 2, 4050, 2, 3969, '', 2, '2025-04-05 16:23:27', '2025-04-05 16:24:19', '2025-04-05'),
(41, 'PO-0009', 11, 250000, 0, 0, 0, 0, '', 2, '2025-04-05 16:26:22', '2025-04-05 16:27:29', '2025-04-05'),
(42, 'PO-0010', 11, 50000, 0, 0, 0, 0, '', 2, '2025-07-12 00:12:19', '2025-07-12 00:14:18', '2025-07-12'),
(44, 'PO-0012', 11, 580, 0, 0, 0, 0, '', 2, '2025-07-17 01:32:38', '2025-07-17 01:32:51', '2025-07-17'),
(45, 'PO-0013', 11, 11880, 0, 0, 0, 0, '', 2, '2025-07-17 01:34:24', '2025-07-17 01:35:20', '2025-07-17'),
(46, 'PO-0014', 11, 9400, 0, 0, 0, 0, '', 2, '2025-07-17 01:38:32', '2025-07-27 14:32:26', '2025-07-17'),
(47, 'PO-0011', 11, 600, 0, 0, 0, 0, '', 2, '2025-07-24 23:55:38', '2025-07-24 23:55:57', '2025-07-24'),
(48, 'PO-0015', 11, 3520, 0, 0, 0, 0, '', 2, '2025-07-27 14:34:22', '2025-07-27 14:36:39', '2025-07-27'),
(49, 'PO-0016', 11, 3520, 0, 0, 0, 0, '', 2, '2025-07-27 15:46:26', '2025-07-27 15:47:01', '2025-07-27'),
(50, 'PO-0017', 11, 7040, 0, 0, 0, 0, '', 2, '2025-08-17 14:24:00', '2025-08-17 14:24:47', '2025-08-17'),
(51, 'PO-0018', 11, 3000, 0, 0, 0, 0, '', 2, '2025-08-17 14:26:51', '2025-08-17 14:27:53', '2025-08-17'),
(52, 'PO-0019', 11, 9960, 0, 0, 0, 0, '', 2, '2025-08-26 18:17:50', '2025-08-26 18:18:01', '2025-08-26'),
(53, 'PO-0020', 11, 56000, 0, 0, 0, 0, '', 2, '2025-09-17 01:37:22', '2025-09-17 01:37:32', '2025-09-17'),
(54, 'PO-0021', 11, 580, 0, 0, 0, 0, '', 2, '2025-09-17 01:40:03', '2025-09-17 01:40:48', '2025-09-17');

-- --------------------------------------------------------

--
-- Table structure for table `receiving_list`
--

CREATE TABLE `receiving_list` (
  `id` int(30) NOT NULL,
  `form_id` int(30) NOT NULL,
  `from_order` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=PO ,2 = BO',
  `amount` float NOT NULL DEFAULT 0,
  `discount_perc` float NOT NULL DEFAULT 0,
  `discount` float NOT NULL DEFAULT 0,
  `tax_perc` float NOT NULL DEFAULT 0,
  `tax` float NOT NULL DEFAULT 0,
  `stock_ids` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `receiving_list`
--

INSERT INTO `receiving_list` (`id`, `form_id`, `from_order`, `amount`, `discount_perc`, `discount`, `tax_perc`, `tax`, `stock_ids`, `remarks`, `date_created`, `date_updated`) VALUES
(33, 31, 1, 2096000, 0, 0, 0, 0, '63,64,65,66', 'For approval', '2025-04-05 00:47:02', '2025-04-05 00:47:02'),
(34, 8, 2, 64000, 0, 0, 0, 0, '67', '', '2025-04-05 00:47:37', '2025-04-05 00:47:37'),
(35, 32, 1, 53200, 0, 0, 0, 0, '69', '', '2025-04-05 00:51:40', '2025-04-05 00:51:40'),
(36, 34, 1, 260000, 0, 0, 0, 0, '70', '', '2025-04-05 01:08:30', '2025-04-05 01:08:30'),
(37, 36, 1, 86640, 0, 0, 0, 0, '73', '', '2025-04-05 13:07:36', '2025-04-05 13:07:36'),
(38, 37, 1, 20580, 2, 420, 0, 0, '74', '', '2025-04-05 13:18:40', '2025-04-05 13:18:40'),
(39, 9, 2, 6860, 2, 140, 0, 0, '75', '', '2025-04-05 13:19:21', '2025-04-05 13:19:21'),
(40, 38, 1, 64311, 3, 1950, 2, 1261, '78', '', '2025-04-05 14:51:06', '2025-04-05 14:51:06'),
(41, 39, 1, 300000, 0, 0, 0, 0, '79', '', '2025-04-05 14:53:46', '2025-04-05 14:53:46'),
(42, 10, 2, 60000, 0, 0, 0, 0, '80', '', '2025-04-05 14:54:37', '2025-04-05 14:54:37'),
(43, 40, 1, 202419, 2, 4050, 2, 3969, '83', '', '2025-04-05 16:24:19', '2025-04-05 16:24:19'),
(44, 41, 1, 200000, 0, 0, 0, 0, '84', '', '2025-04-05 16:26:52', '2025-04-05 16:26:52'),
(45, 11, 2, 50000, 0, 0, 0, 0, '85', '', '2025-04-05 16:27:29', '2025-04-05 16:27:29'),
(46, 42, 1, 50000, 0, 0, 0, 0, '88', '', '2025-07-12 00:14:18', '2025-07-12 00:14:18'),
(48, 44, 1, 580, 0, 0, 0, 0, '91', '', '2025-07-17 01:32:51', '2025-07-17 01:32:51'),
(49, 45, 1, 11880, 0, 0, 0, 0, '93,94', '', '2025-07-17 01:35:19', '2025-07-17 01:35:20'),
(50, 46, 1, 6210, 0, 0, 0, 0, '102,103', 'oks', '2025-07-17 01:39:04', '2025-07-24 23:22:57'),
(51, 47, 1, 600, 0, 0, 0, 0, '104', '', '2025-07-24 23:55:57', '2025-07-24 23:55:57'),
(52, 13, 2, 3190, 0, 0, 0, 0, '105,106', '', '2025-07-27 14:32:26', '2025-07-27 14:32:26'),
(53, 48, 1, 3200, 0, 0, 0, 0, '107', '', '2025-07-27 14:35:45', '2025-07-27 14:35:47'),
(54, 14, 2, 320, 0, 0, 0, 0, '108', '', '2025-07-27 14:36:39', '2025-07-27 14:36:39'),
(55, 49, 1, 3200, 0, 0, 0, 0, '109', '', '2025-07-27 15:46:45', '2025-07-27 15:46:45'),
(56, 15, 2, 320, 0, 0, 0, 0, '110', '', '2025-07-27 15:47:01', '2025-07-27 15:47:01'),
(57, 50, 1, 7040, 0, 0, 0, 0, '116', '', '2025-08-17 14:24:36', '2025-08-17 14:24:42'),
(58, 51, 1, 1500, 0, 0, 0, 0, '118', '', '2025-08-17 14:27:22', '2025-08-17 14:27:22'),
(59, 16, 2, 1500, 0, 0, 0, 0, '119', '', '2025-08-17 14:27:53', '2025-08-17 14:27:53'),
(60, 52, 1, 9960, 0, 0, 0, 0, '121,122,123', '', '2025-08-26 18:18:01', '2025-08-26 18:18:01'),
(61, 53, 1, 56000, 0, 0, 0, 0, '129,130', '', '2025-09-17 01:37:32', '2025-09-17 01:37:32'),
(62, 54, 1, 290, 0, 0, 0, 0, '133', '', '2025-09-17 01:40:38', '2025-09-17 01:40:38'),
(63, 17, 2, 290, 0, 0, 0, 0, '134', '', '2025-09-17 01:40:48', '2025-09-17 01:40:48');

-- --------------------------------------------------------

--
-- Table structure for table `return_list`
--

CREATE TABLE `return_list` (
  `id` int(30) NOT NULL,
  `return_code` varchar(50) NOT NULL,
  `supplier_id` int(30) NOT NULL,
  `amount` float NOT NULL DEFAULT 0,
  `remarks` text DEFAULT NULL,
  `stock_ids` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `return_list`
--

INSERT INTO `return_list` (`id`, `return_code`, `supplier_id`, `amount`, `remarks`, `stock_ids`, `date_created`, `date_updated`) VALUES
(5, 'R-0001', 11, 29000, '', '71', '2025-04-05 01:14:27', '2025-04-05 01:14:27'),
(6, 'R-0002', 11, 7000, '', '76', '2025-04-05 13:22:26', '2025-04-05 13:22:26'),
(7, 'R-0003', 11, 7000, '', '77', '2025-04-05 13:25:07', '2025-04-05 13:25:07'),
(8, 'R-0004', 11, 7000, '', '82', '2025-04-05 15:19:45', '2025-04-05 15:19:45'),
(9, 'R-0005', 11, 19000, '', '86', '2025-04-05 16:29:01', '2025-04-05 16:29:01'),
(10, 'R-0006', 11, 6380, '', '100', '2025-07-17 01:46:54', '2025-07-17 01:46:54'),
(11, 'R-0007', 11, 580, '', '135', '2025-09-17 01:41:10', '2025-09-17 01:41:10');

-- --------------------------------------------------------

--
-- Table structure for table `sales_list`
--

CREATE TABLE `sales_list` (
  `id` int(30) NOT NULL,
  `sales_code` varchar(50) NOT NULL,
  `client` text DEFAULT NULL,
  `amount` float NOT NULL DEFAULT 0,
  `remarks` text DEFAULT NULL,
  `stock_ids` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_list`
--

INSERT INTO `sales_list` (`id`, `sales_code`, `client`, `amount`, `remarks`, `stock_ids`, `date_created`, `date_updated`) VALUES
(6, 'SALE-0001', 'Mark Gudito', 3800, '', '68', '2025-04-05 00:48:49', '2025-04-05 00:48:49'),
(7, 'SALE-0002', 'Guest', 57000, '', '72', '2025-04-05 13:06:54', '2025-04-05 13:06:54'),
(8, 'SALE-0003', 'Guest alton', 240000, '', '81', '2025-04-05 14:55:55', '2025-04-05 14:55:55'),
(9, 'SALE-0004', 'Guest Kinche', 90000, '', '87', '2025-04-05 16:32:05', '2025-04-05 16:32:05'),
(10, 'SALE-0005', 'Guest alton', 900, '', '89', '2025-07-16 18:33:48', '2025-07-16 18:33:48'),
(11, 'SALE-0006', 'Gensan', 9000, '', '95', '2025-07-17 01:36:33', '2025-07-17 01:36:33'),
(12, 'SALE-0007', 'Guest', 6380, '', '101', '2025-07-24 23:11:21', '2025-07-24 23:11:22'),
(13, 'SALE-0008', 'laganson', 600, '', '112', '2025-07-27 21:14:11', '2025-07-27 21:15:20'),
(14, 'SALE-0009', 'ritche', 1430, '', '113', '2025-07-27 21:19:39', '2025-07-27 21:19:39'),
(15, 'SALE-0010', 'Guest', 21040, '', '114,115', '2025-07-28 00:02:47', '2025-07-28 00:02:47'),
(20, 'SALE-0011', 'silvosa', 4400, 'Final', '131,132', '2025-09-17 01:38:52', '2025-09-17 01:38:52');

-- --------------------------------------------------------

--
-- Table structure for table `stock_list`
--

CREATE TABLE `stock_list` (
  `id` int(30) NOT NULL,
  `item_id` int(30) NOT NULL,
  `quantity` int(30) NOT NULL,
  `unit` varchar(250) DEFAULT NULL,
  `price` float NOT NULL DEFAULT 0,
  `total` float NOT NULL DEFAULT current_timestamp(),
  `type` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=IN , 2=OUT',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_list`
--

INSERT INTO `stock_list` (`id`, `item_id`, `quantity`, `unit`, `price`, `total`, `type`, `date_created`) VALUES
(63, 36, 2000, 'Medium Box', 190, 380000, 1, '2025-04-05 00:47:02'),
(65, 34, 3000, 'Medium Box', 290, 870000, 1, '2025-04-05 00:47:02'),
(66, 35, 1500, 'Medium Box', 180, 270000, 1, '2025-04-05 00:47:02'),
(68, 36, 20, 'Medium Box', 190, 3800, 2, '2025-04-05 00:48:49'),
(69, 38, 280, 'Small Box', 190, 53200, 1, '2025-04-05 00:51:40'),
(71, 34, 100, 'Medium Box', 290, 29000, 2, '2025-04-05 01:14:27'),
(72, 38, 300, 'Small Box', 190, 57000, 2, '2025-04-05 13:06:54'),
(73, 38, 456, 'Small Box', 190, 86640, 1, '2025-04-05 13:07:36'),
(74, 40, 150, 'Medium Box', 140, 21000, 1, '2025-04-05 13:18:40'),
(75, 40, 50, 'Medium Box', 140, 7000, 1, '2025-04-05 13:19:21'),
(76, 40, 50, 'medium', 140, 7000, 2, '2025-04-05 13:22:26'),
(77, 40, 50, 'Medium Box', 140, 7000, 2, '2025-04-05 13:25:07'),
(79, 42, 500, 'Small Box', 600, 300000, 1, '2025-04-05 14:53:46'),
(80, 42, 100, 'Small Box', 600, 60000, 1, '2025-04-05 14:54:37'),
(81, 42, 400, 'Large Box', 600, 240000, 2, '2025-04-05 14:55:55'),
(82, 40, 50, 'Medium Box', 140, 7000, 2, '2025-04-05 15:19:45'),
(83, 43, 450, 'Large Box', 450, 202500, 1, '2025-04-05 16:24:19'),
(86, 38, 100, 'Small Box', 190, 19000, 2, '2025-04-05 16:29:01'),
(87, 43, 200, 'Large Box', 450, 90000, 2, '2025-04-05 16:32:05'),
(89, 43, 2, 'Small Box', 450, 900, 2, '2025-07-16 18:33:48'),
(91, 34, 2, 'Medium Box', 290, 580, 1, '2025-07-17 01:32:51'),
(93, 43, 22, 'Small Box', 450, 9900, 1, '2025-07-17 01:35:19'),
(94, 35, 11, 'Small Box', 180, 1980, 1, '2025-07-17 01:35:20'),
(95, 43, 20, 'Medium Box', 450, 9000, 2, '2025-07-17 01:36:33'),
(100, 34, 22, 'small box', 290, 6380, 2, '2025-07-17 01:46:54'),
(101, 34, 22, 'Medium Box', 290, 6380, 2, '2025-07-24 23:11:21'),
(103, 36, 9, 'Small Box', 190, 1710, 1, '2025-07-24 23:22:57'),
(104, 42, 1, 'Small Box', 600, 600, 1, '2025-07-24 23:55:57'),
(106, 36, 1, 'Small Box', 190, 190, 1, '2025-07-27 14:32:26'),
(112, 42, 1, 'Small Box', 600, 600, 2, '2025-07-27 21:15:20'),
(116, 38, 22, 'Small Box', 320, 7040, 1, '2025-08-17 14:24:42'),
(118, 42, 5, 'Large Box', 300, 1500, 1, '2025-08-17 14:27:22'),
(119, 42, 5, 'Large Box', 300, 1500, 1, '2025-08-17 14:27:53'),
(121, 34, 23, 'Small Box', 200, 4600, 1, '2025-08-26 18:18:01'),
(122, 36, 12, 'Medium Box', 180, 2160, 1, '2025-08-26 18:18:01'),
(123, 38, 10, 'Small Box', 320, 3200, 1, '2025-08-26 18:18:01'),
(129, 46, 200, 'Medium Box', 100, 20000, 1, '2025-09-17 01:37:32'),
(130, 47, 300, 'Large Box', 120, 36000, 1, '2025-09-17 01:37:32'),
(131, 46, 20, 'Medium Box', 100, 2000, 2, '2025-09-17 01:38:52'),
(132, 47, 20, 'Large Box', 120, 2400, 2, '2025-09-17 01:38:52'),
(133, 34, 1, 'Small Box', 290, 290, 1, '2025-09-17 01:40:38'),
(134, 34, 1, 'Small Box', 290, 290, 1, '2025-09-17 01:40:48'),
(135, 34, 2, 'Small Box', 290, 580, 2, '2025-09-17 01:41:10');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_list`
--

CREATE TABLE `supplier_list` (
  `id` int(30) NOT NULL,
  `name` text NOT NULL,
  `address` text NOT NULL,
  `cperson` text NOT NULL,
  `contact` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier_list`
--

INSERT INTO `supplier_list` (`id`, `name`, `address`, `cperson`, `contact`, `status`, `date_created`, `date_updated`) VALUES
(11, 'Panacan Fishport', 'Panacan Davao City ', 'Rolando Gerodias', '09093527811', 1, '2025-04-05 00:31:26', '2025-04-05 00:31:26');

-- --------------------------------------------------------

--
-- Table structure for table `system_info`
--

CREATE TABLE `system_info` (
  `id` int(30) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_info`
--

INSERT INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'King&apos;s Belly Seafoods'),
(6, 'short_name', 'King&apos;s Belly'),
(11, 'logo', 'uploads/logo-1635816671.png'),
(13, 'user_avatar', 'uploads/user_avatar.jpg'),
(14, 'cover', 'uploads/cover-1635816671.png'),
(15, 'content', 'Array');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_history`
--

CREATE TABLE `transaction_history` (
  `history_id` int(11) NOT NULL,
  `transaction_type` enum('purchase_order','receiving','back_order','return','sale') NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `reference_number` varchar(50) NOT NULL,
  `transaction_date` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_history`
--

INSERT INTO `transaction_history` (`history_id`, `transaction_type`, `transaction_id`, `reference_number`, `transaction_date`, `user_id`, `description`, `total_amount`, `status`) VALUES
(1, 'purchase_order', 1, '10001', '2025-07-15 16:31:29', 1, 'test_description', 0.00, '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(50) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `middlename` text DEFAULT NULL,
  `lastname` varchar(250) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `username`, `password`, `avatar`, `last_login`, `type`, `date_added`, `date_updated`) VALUES
(1, 'Adminstrator', NULL, 'Admin', 'admin', '0192023a7bbd73250516f069df18b500', 'uploads/avatar-1.png?v=1635556826', NULL, 1, '2021-01-20 14:02:37', '2021-10-30 09:20:26'),
(15, 'alton', NULL, 'sumalinog', 'staff', 'de9bf5643eabf80f4a56fda3bbb84483', NULL, NULL, 2, '2025-04-05 14:44:23', '2025-07-08 21:55:50');

-- --------------------------------------------------------

--
-- Table structure for table `user_meta`
--

CREATE TABLE `user_meta` (
  `user_id` int(30) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `back_order_list`
--
ALTER TABLE `back_order_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `po_id` (`po_id`),
  ADD KEY `receiving_id` (`receiving_id`);

--
-- Indexes for table `bo_items`
--
ALTER TABLE `bo_items`
  ADD KEY `item_id` (`item_id`),
  ADD KEY `bo_id` (`bo_id`);

--
-- Indexes for table `history_detail`
--
ALTER TABLE `history_detail`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `history_id` (`history_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `history_logs`
--
ALTER TABLE `history_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `item_list`
--
ALTER TABLE `item_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `po_items`
--
ALTER TABLE `po_items`
  ADD KEY `po_id` (`po_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `purchase_order_list`
--
ALTER TABLE `purchase_order_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `receiving_list`
--
ALTER TABLE `receiving_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `return_list`
--
ALTER TABLE `return_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `sales_list`
--
ALTER TABLE `sales_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_list`
--
ALTER TABLE `stock_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `supplier_list`
--
ALTER TABLE `supplier_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_info`
--
ALTER TABLE `system_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_history`
--
ALTER TABLE `transaction_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_meta`
--
ALTER TABLE `user_meta`
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `back_order_list`
--
ALTER TABLE `back_order_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `history_detail`
--
ALTER TABLE `history_detail`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `history_logs`
--
ALTER TABLE `history_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `item_list`
--
ALTER TABLE `item_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `purchase_order_list`
--
ALTER TABLE `purchase_order_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `receiving_list`
--
ALTER TABLE `receiving_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `return_list`
--
ALTER TABLE `return_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `sales_list`
--
ALTER TABLE `sales_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `stock_list`
--
ALTER TABLE `stock_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `supplier_list`
--
ALTER TABLE `supplier_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `system_info`
--
ALTER TABLE `system_info`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `transaction_history`
--
ALTER TABLE `transaction_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `back_order_list`
--
ALTER TABLE `back_order_list`
  ADD CONSTRAINT `back_order_list_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `supplier_list` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `back_order_list_ibfk_2` FOREIGN KEY (`po_id`) REFERENCES `purchase_order_list` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `back_order_list_ibfk_3` FOREIGN KEY (`receiving_id`) REFERENCES `receiving_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bo_items`
--
ALTER TABLE `bo_items`
  ADD CONSTRAINT `bo_items_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `item_list` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bo_items_ibfk_2` FOREIGN KEY (`bo_id`) REFERENCES `back_order_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `history_detail`
--
ALTER TABLE `history_detail`
  ADD CONSTRAINT `history_detail_ibfk_1` FOREIGN KEY (`history_id`) REFERENCES `transaction_history` (`history_id`),
  ADD CONSTRAINT `history_detail_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `item_list` (`id`);

--
-- Constraints for table `history_logs`
--
ALTER TABLE `history_logs`
  ADD CONSTRAINT `history_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `item_list`
--
ALTER TABLE `item_list`
  ADD CONSTRAINT `item_list_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `supplier_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `po_items`
--
ALTER TABLE `po_items`
  ADD CONSTRAINT `po_items_ibfk_1` FOREIGN KEY (`po_id`) REFERENCES `purchase_order_list` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `po_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `item_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_order_list`
--
ALTER TABLE `purchase_order_list`
  ADD CONSTRAINT `purchase_order_list_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `supplier_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `return_list`
--
ALTER TABLE `return_list`
  ADD CONSTRAINT `return_list_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `supplier_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_list`
--
ALTER TABLE `stock_list`
  ADD CONSTRAINT `stock_list_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `item_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaction_history`
--
ALTER TABLE `transaction_history`
  ADD CONSTRAINT `transaction_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
