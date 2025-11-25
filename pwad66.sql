-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 06:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pwad66`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `photo`, `created_at`) VALUES
(4, 'munmun', 'rayhan340997@gmail.com', '$2y$10$pnmI4qt/VIA/Wjyq9KwzLuOrGV3z/c1MA/0rcIWZ08aqr7VCDSTxG', '1754687959-t-shirt.jpg', '2025-08-08 21:17:02'),
(5, 'Morium', 'moriummun328@gmail.com', '$2y$10$a6h/i.0x3QO.z.sSrklvtuqj1HQ/gWcvGhOLsNrK93hoq5eLC6ZTK', '1757958968-images (5).jpg', '2025-08-08 21:22:37');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `sizes` varchar(200) DEFAULT NULL,
  `colors` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `product_id`, `sizes`, `colors`, `created_at`) VALUES
(9, 23, '', '', '2025-09-15 17:57:32'),
(10, 24, '', '', '2025-09-15 17:58:37'),
(11, 19, 'L,XL,XXL', '', '2025-09-15 17:58:59'),
(12, 25, '', '', '2025-09-16 05:23:24'),
(13, 26, '', '', '2025-09-16 05:24:21'),
(14, 28, '', '', '2025-09-16 05:32:37'),
(15, 29, '', '', '2025-09-16 05:33:51'),
(16, 30, 'L,XL,XXL', '#000000', '2025-09-16 05:34:42'),
(17, 31, '', '#000000,#2624a3', '2025-09-16 05:37:50'),
(18, 32, 'L,XL,XXL', '#000000', '2025-09-16 05:38:46'),
(19, 33, '', '#000000', '2025-09-16 05:39:53'),
(20, 34, 'L,XL,XXL', '#000000', '2025-09-16 05:40:47'),
(21, 35, '', '#000000', '2025-09-16 05:42:09'),
(22, 36, '', '', '2025-09-16 05:44:32'),
(24, 38, '', '', '2025-09-16 05:46:36'),
(25, 39, '', '#000000', '2025-09-16 05:58:58'),
(26, 40, '', '', '2025-09-16 05:59:56'),
(27, 41, '', '', '2025-09-16 06:00:49'),
(28, 42, '', '', '2025-09-16 06:01:39');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('open','ordered') DEFAULT 'open',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'ordered', '2025-08-22 20:21:02', '2025-08-22 22:33:46'),
(2, 1, 'open', '2025-08-22 22:34:56', '2025-08-22 22:34:56'),
(3, 2, 'ordered', '2025-08-25 11:42:39', '2025-08-26 08:56:41'),
(4, 2, 'ordered', '2025-08-26 09:11:39', '2025-08-26 09:46:29'),
(5, 2, 'ordered', '2025-08-26 09:51:04', '2025-08-26 09:52:56'),
(6, 2, 'ordered', '2025-08-26 09:54:31', '2025-08-26 09:57:49'),
(7, 2, 'ordered', '2025-09-03 10:10:28', '2025-09-03 10:25:50'),
(8, 2, 'open', '2025-09-03 11:08:30', '2025-09-03 11:08:30'),
(9, 3, 'ordered', '2025-09-17 23:07:47', '2025-09-17 23:59:39'),
(10, 3, 'ordered', '2025-09-18 00:04:46', '2025-09-19 22:36:04'),
(11, 3, 'ordered', '2025-09-19 22:46:48', '2025-09-21 23:29:13'),
(12, 3, 'ordered', '2025-09-24 00:18:32', '2025-09-24 00:19:24'),
(13, 3, 'ordered', '2025-09-24 00:35:29', '2025-09-24 00:35:58'),
(14, 3, 'ordered', '2025-09-24 00:37:50', '2025-09-24 00:38:11'),
(15, 3, 'ordered', '2025-09-24 00:40:30', '2025-09-24 00:40:53'),
(16, 3, 'ordered', '2025-09-24 00:44:06', '2025-09-24 00:44:33'),
(17, 3, 'ordered', '2025-09-24 00:45:44', '2025-09-24 00:46:10'),
(18, 3, 'ordered', '2025-09-24 00:46:51', '2025-09-24 00:47:18'),
(19, 3, 'ordered', '2025-09-24 00:50:09', '2025-09-24 00:50:37'),
(20, 3, 'ordered', '2025-09-27 00:33:28', '2025-09-27 00:34:12'),
(21, 3, 'ordered', '2025-09-27 00:36:05', '2025-09-27 00:36:22'),
(22, 3, 'ordered', '2025-09-27 00:42:06', '2025-09-27 00:43:33'),
(23, 3, 'ordered', '2025-09-27 00:48:35', '2025-09-27 00:49:03'),
(24, 3, 'ordered', '2025-09-27 00:54:30', '2025-09-27 00:54:46'),
(25, 3, 'ordered', '2025-09-27 23:58:15', '2025-09-27 23:58:44'),
(26, 3, 'ordered', '2025-09-30 01:00:19', '2025-09-30 01:00:33'),
(27, 3, 'ordered', '2025-09-30 01:48:11', '2025-09-30 01:48:23');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `qty`, `unit_price`, `created_at`) VALUES
(9, 2, 21, 2, 344.00, '2025-08-22 22:36:59');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `create_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `create_at`) VALUES
(1, 'food', '2025-07-31'),
(2, 'Cloth', '2025-08-04'),
(3, 'books', '2025-08-04'),
(4, 'shoes', '2025-08-04'),
(5, 'fashoin', '2025-08-06');

-- --------------------------------------------------------

--
-- Table structure for table `contact_message`
--

CREATE TABLE `contact_message` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(200) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(4) NOT NULL DEFAULT 0,
  `is_replied` tinyint(1) DEFAULT 0,
  `reply_text` text DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contact_message`
--

INSERT INTO `contact_message` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `is_replied`, `reply_text`, `replied_at`, `created_at`) VALUES
(2, 'mun', 'moriummun328@gmail.com', 'test', 'testt', 1, 0, NULL, NULL, '2025-08-19 05:40:19'),
(4, 'testgdfytq', 'sajhdvusafde@gmail.com', 'wdquyfdue', 'agcysafd', 1, 0, NULL, NULL, '2025-08-19 05:45:55'),
(5, 'harun', 'rayhan340997@gmail.com', 'cyducgydc', 'kdjbcihdbc', 1, 1, 'tttt', '2025-09-18 00:44:40', '2025-08-21 04:45:45'),
(6, 'rttdrtd', 'moriummun328@gmail.com', 'yftydtrdrtsresryffy', 'detrtyt', 1, 1, 'trrr', '2025-09-18 00:44:13', '2025-09-17 18:31:46');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(64) NOT NULL,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `scope` enum('all','product') NOT NULL DEFAULT 'all',
  `usage_count` int(10) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `usage_limit` varchar(255) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `discount_percent`, `scope`, `usage_count`, `status`, `usage_limit`, `start_date`, `end_date`, `created_at`) VALUES
(12, 't100', 20.00, 'product', 0, 'active', '2', '2025-09-03', '2025-09-06', '2025-08-25 12:12:15'),
(457, 'all10', 15.00, 'all', 0, 'active', '2', '2025-09-17', '2025-09-27', '2025-09-17 23:58:13'),
(458, 't300', 12.00, 'product', 0, 'active', '5', '2025-09-18', '2025-10-04', '2025-09-18 00:06:35'),
(460, 'e20', 15.00, 'all', 0, 'active', '5', '2025-09-18', '2025-10-03', '2025-09-18 00:53:53'),
(461, 'all5', 20.00, 'all', 0, 'active', '5', '2025-09-18', '2025-09-30', '2025-09-18 00:59:09'),
(462, 'BOOK1', 12.00, 'product', 0, 'active', '8', '2025-09-18', '2025-10-11', '2025-09-19 22:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `coupon_products`
--

CREATE TABLE `coupon_products` (
  `id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `coupon_products`
--

INSERT INTO `coupon_products` (`id`, `coupon_id`, `product_id`) VALUES
(10, 12, 19),
(13, 458, 28),
(14, 462, 28);

-- --------------------------------------------------------

--
-- Table structure for table `delivery_men`
--

CREATE TABLE `delivery_men` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'default.jpg',
  `password` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `delivery_men`
--

INSERT INTO `delivery_men` (`id`, `name`, `phone`, `email`, `photo`, `password`) VALUES
(14, 'udygy', '01768990060', 'noyon040597@gmail.com', 'default.jpg', ''),
(16, 'Munmune', '0172137641', 'morium345@gmail.com', 'default.jpg', ''),
(19, 'ratul', '01721376414', 'moriummun328@gmail.com', '1759172329_66.jpg', '$2y$10$5BY7JzNBGm/1GC1ETJNa8.gfNACbVSwNNCuacvUSzgmwr6NpGPlMu');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `change_type` enum('in','out') NOT NULL,
  `quantity` int(11) NOT NULL,
  `remarks` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `product_id`, `change_type`, `quantity`, `remarks`, `created_at`) VALUES
(2, 19, 'in', 10, 'rayhan', '2025-08-08 20:19:47'),
(3, 42, 'in', 5, 'rrtt', '2025-09-17 19:15:41'),
(4, 42, 'in', 5, 'rrtt', '2025-09-17 19:22:30'),
(5, 42, 'in', 5, 'rrtt', '2025-09-17 19:22:35'),
(6, 40, 'out', 4, 'rtrtr', '2025-09-17 19:24:20'),
(7, 24, 'in', 4, 'trr', '2025-09-17 19:24:40'),
(8, 24, 'in', 4, 'trr', '2025-09-17 19:26:33'),
(9, 29, 'out', 40, 'dscg', '2025-09-18 04:57:47'),
(10, 35, 'in', 50, 'yujj', '2025-09-18 05:00:00'),
(11, 27, 'in', 6, 'ddhhd', '2025-09-18 11:17:46'),
(12, 27, 'out', 3, 'dd', '2025-09-18 11:18:02'),
(13, 27, 'in', 50, 'trr', '2025-09-29 18:34:07'),
(14, 29, 'in', 70, 'ddd', '2025-09-29 18:35:18'),
(15, 39, 'out', 70, 'ddd', '2025-09-29 18:36:05'),
(16, 39, 'out', 70, 'ddd', '2025-09-29 19:00:48'),
(17, 39, 'out', 70, 'ddd', '2025-09-29 19:00:54');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `global_order_id` varchar(64) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `coupon_code` varchar(64) NOT NULL,
  `coupon_discount` decimal(10,2) NOT NULL,
  `payable_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','delivered','completed','canceled') NOT NULL DEFAULT 'pending',
  `area` varchar(255) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `delivery_man_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `global_order_id`, `user_id`, `user_name`, `phone`, `address`, `product_id`, `quantity`, `order_date`, `coupon_code`, `coupon_discount`, `payable_amount`, `status`, `area`, `total_amount`, `delivery_man_id`) VALUES
(1, 'ORD68AD2E1537332', 2, 'munmun', '01721376414', ' dfwefew', 19, 1, '2025-08-26 09:46:29', 't100', 60.00, 240.00, 'completed', 'wefew', 300.00, 1),
(2, 'ORD68AD2F9898E79', 2, 'rayhan', '01721376414', ' gdqyued', 19, 1, '2025-08-26 09:52:56', 't100', 60.00, 240.00, 'delivered', 'effh', 300.00, 1),
(3, 'ORD68AD30BD3187A', 2, 'rayhan', '01721376414', ' jhyuvf', 19, 1, '2025-08-26 09:57:49', 't100', 60.00, 240.00, 'delivered', 'jgtf', 300.00, 1),
(4, 'ORD68B7C34E18325', 2, 'rayhan', '01721376414', ' edfdef', 19, 4, '2025-09-03 10:25:50', 't100', 240.00, 960.00, 'completed', 'edef ', 1200.00, 3),
(5, 'ORD68CAF70BDD054', 3, 'morium', '768888', ' fh', 41, 1, '2025-09-17 23:59:39', 'all10', 10650.00, 675.00, 'completed', 'tyty', 6000.00, 3),
(6, 'ORD68CAF70BDD054', 3, 'morium', '768888', ' fh', 42, 13, '2025-09-17 23:59:39', 'all10', 10650.00, 59675.00, 'completed', 'tyty', 65000.00, 3),
(7, 'ORD68CD8674749A1', 3, 'morium', '01721376414 ', ' TESTT', 40, 1, '2025-09-19 22:36:04', 'all5', 570.00, 3430.00, 'completed', 'TRDDD', 4000.00, 3),
(8, 'ORD68CD8674749A1', 3, 'morium', '01721376414 ', ' TESTT', 41, 1, '2025-09-19 22:36:04', 'all5', 570.00, 5430.00, 'completed', 'TRDDD', 6000.00, 3),
(9, 'ORD68CD8674749A1', 3, 'morium', '01721376414 ', ' TESTT', 32, 1, '2025-09-19 22:36:04', 'all5', 570.00, 0.00, 'completed', 'TRDDD', 500.00, 3),
(10, 'ORD68CD8674749A1', 3, 'morium', '01721376414 ', ' TESTT', 30, 1, '2025-09-19 22:36:04', 'all5', 570.00, 330.00, 'completed', 'TRDDD', 900.00, 3),
(11, 'ORD68D035E95D3A4', 3, 'morium', '01721376414 ', ' dd', 28, 1, '2025-09-21 23:29:13', '', 0.00, 200.00, 'completed', 'ssss', 200.00, 12),
(12, 'ORD68D2E4AC30314', 3, 'mow', '01768990060', ' wdhuqwedq', 40, 1, '2025-09-24 00:19:24', '', 0.00, 4000.00, 'completed', 'hdwfweuwduh', 4000.00, 3),
(13, 'ORD68D2E88EBA167', 3, 'ratul', '01721376414 ', ' dhaka', 29, 1, '2025-09-24 00:35:58', '', 0.00, 500.00, 'delivered', 'sherpur', 500.00, 0),
(14, 'ORD68D2E913514AB', 3, 'mitu', '01768990060', ' dhaka', 25, 1, '2025-09-24 00:38:11', '', 0.00, 500.00, 'delivered', 'sherpur', 500.00, 12),
(15, 'ORD68D2E9B568DC2', 3, 'sikiii', '01721376414 ', ' dhhdh', 23, 1, '2025-09-24 00:40:53', '', 0.00, 600.00, 'completed', 'eyeyye', 600.00, 3),
(16, 'ORD68D2EA916534F', 3, 'max', '01721376414', ' sherpur', 33, 1, '2025-09-24 00:44:33', '', 0.00, 2000.00, 'delivered', 'hdwfweuwduh', 2000.00, 0),
(17, 'ORD68D2EAF2070A6', 3, 'mewoo', '01721376414 ', ' wwuhduywe', 41, 1, '2025-09-24 00:46:10', '', 0.00, 6000.00, 'canceled', 'sherpur', 6000.00, 0),
(18, 'ORD68D2EB36275AB', 3, 'mewoo', '01721376414 ', ' deuiwdeuw', 41, 1, '2025-09-24 00:47:18', '', 0.00, 6000.00, 'completed', 'fddf', 6000.00, 3),
(19, 'ORD68D2EBFD355D7', 3, 'mowww', '01721376414 ', ' ewfef', 41, 2, '2025-09-24 00:50:37', '', 0.00, 12000.00, 'pending', 'hdwfweuwduh', 12000.00, 13),
(20, 'ORD68D6DCA4A6B5A', 3, 'mor', '01721376414 ', ' drryt', 32, 1, '2025-09-27 00:34:12', '', 0.00, 500.00, 'completed', 'TRDDD', 500.00, 19),
(21, 'ORD68D6DD2670CAE', 3, 'mooo', '01721376414 ', 'trdry6 ', 24, 1, '2025-09-27 00:36:22', '', 0.00, 600.00, 'canceled', 'tft', 600.00, 19),
(22, 'ORD68D6DED5AE149', 3, 'morium', '01768990060', ' srtrr', 40, 1, '2025-09-27 00:43:33', '', 0.00, 4000.00, 'completed', 'fddf', 4000.00, 19),
(23, 'ORD68D6DED5AE149', 3, 'morium', '01768990060', ' srtrr', 39, 1, '2025-09-27 00:43:33', '', 0.00, 2500.00, 'completed', 'fddf', 2500.00, 19),
(24, 'ORD68D6DED5AE149', 3, 'morium', '01768990060', ' srtrr', 36, 1, '2025-09-27 00:43:33', '', 0.00, 2500.00, 'completed', 'fddf', 2500.00, 19),
(25, 'ORD68D6DED5AE149', 3, 'morium', '01768990060', ' srtrr', 35, 1, '2025-09-27 00:43:33', '', 0.00, 5000.00, 'completed', 'fddf', 5000.00, 19),
(26, 'ORD68D6E01F7BE58', 3, 'mor', '01721376414 ', ' drftr', 38, 1, '2025-09-27 00:49:03', '', 0.00, 900.00, 'completed', 'hdwfweuwduh', 900.00, 19),
(27, 'ORD68D6E01F7BE58', 3, 'mor', '01721376414 ', ' drftr', 28, 1, '2025-09-27 00:49:03', '', 0.00, 200.00, 'completed', 'hdwfweuwduh', 200.00, 19),
(28, 'ORD68D6E01F7BE58', 3, 'mor', '01721376414 ', ' drftr', 27, 1, '2025-09-27 00:49:03', '', 0.00, 500.00, 'completed', 'hdwfweuwduh', 500.00, 19),
(29, 'ORD68D6E176A87D0', 3, 'morium', '01721376414', ' rtrtr', 32, 1, '2025-09-27 00:54:46', '', 0.00, 500.00, 'completed', 'gdgd', 500.00, 3),
(30, 'ORD68D825D4A4814', 3, 'muu', '01768990060', ' ytst', 41, 1, '2025-09-27 23:58:44', '', 0.00, 6000.00, 'completed', 'strsfst', 6000.00, 3),
(31, 'ORD68DAD7516EE89', 3, 'morium', '01721376414 ', ' sertrtyfty', 38, 1, '2025-09-30 01:00:33', '', 0.00, 900.00, 'completed', 'TRDDD', 900.00, 19),
(32, 'ORD68DAE28742C64', 3, 'morium', '01721376414', ' esertr', 41, 1, '2025-09-30 01:48:23', '', 0.00, 6000.00, 'completed', 'gdgd', 6000.00, 19);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `description` varchar(200) DEFAULT NULL,
  `product_image` varchar(200) DEFAULT NULL,
  `unit_price` int(6) NOT NULL,
  `selling_price` int(6) NOT NULL,
  `stock_amount` int(11) DEFAULT NULL,
  `has_attributes` tinyint(1) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `book_type` varchar(50) DEFAULT NULL,
  `virtual_file` varchar(100) DEFAULT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `description`, `product_image`, `unit_price`, `selling_price`, `stock_amount`, `has_attributes`, `category_id`, `book_type`, `virtual_file`, `create_at`) VALUES
(19, 'T shirt', 'Simple Frebrisc ', '554847574.jpg', 210, 300, 60, 1, 2, NULL, NULL, '2025-08-07 10:18:13'),
(23, 'books', 'dfgdfg', '1757959052_hhh.avif', 500, 600, 50, 1, 3, NULL, NULL, '2025-09-15 17:57:32'),
(24, 'Food', 'good for health', '1757959117_8.jpg', 600, 600, 58, 1, 1, NULL, NULL, '2025-09-15 17:58:37'),
(25, 'books', 'fdfgdf', '1758000204_dd.webp', 400, 500, 50, 1, 3, 'paper', NULL, '2025-09-16 05:23:24'),
(26, 'Food', 'good for health', '787636032.jpg', 600, 500, 50, 1, 1, NULL, NULL, '2025-09-16 05:24:21'),
(27, 'books', 'drtrdtr', '1758000708_ssf.webp', 400, 500, 103, 0, 3, 'paper', NULL, '2025-09-16 05:31:48'),
(28, 'pdf book in amit sha', 'ftfyti', '1758000757_images.jpg', 300, 200, 50, 1, 3, 'paper', NULL, '2025-09-16 05:32:37'),
(29, 'chicken', 'rdtf', '905755845.jpg', 600, 500, 80, 1, 1, NULL, NULL, '2025-09-16 05:33:51'),
(30, 'T shirt', 'tyrfty', '1758000882_images (1).jpg', 1000, 900, 50, 1, 2, NULL, NULL, '2025-09-16 05:34:42'),
(31, 'shoes', 'truyt', '600927652.jpg', 2000, 1800, 50, 1, 4, NULL, NULL, '2025-09-16 05:37:50'),
(32, 'T shirt', 'sfsgr', '950625135.jpg', 600, 500, 50, 1, 2, NULL, NULL, '2025-09-16 05:38:46'),
(33, 'shoes', 'fdtrt', '1758001193_images (3).jpg', 3000, 2000, 40, 1, 4, NULL, NULL, '2025-09-16 05:39:53'),
(34, 'T shirt', 'dyth', '1758001247_c9a5bccb8dc27eb571b43358b5c48790.jpg', 300, 500, 50, 1, 2, NULL, NULL, '2025-09-16 05:40:47'),
(35, 'etu', 'rdytyyuujij  ghfguyfu', '1758001329_images (4).jpg', 6000, 5000, 100, 1, 4, NULL, NULL, '2025-09-16 05:42:09'),
(36, 'sneakers', 'gfhgj hgyugu yfty', '1758001472_download (2).jpg', 3000, 2500, 50, 1, 4, NULL, NULL, '2025-09-16 05:44:32'),
(38, 'Food', 'tftyy ftfuyu gyuyu', '478189455.jpg', 1000, 900, 60, 1, 1, NULL, NULL, '2025-09-16 05:46:36'),
(39, 'fashion', 'tfyyu gvtyfyu vufiy', '1758002338_images (7).jpg', 3000, 2500, -140, 1, 5, NULL, NULL, '2025-09-16 05:58:58'),
(40, 'pretty dress', 'ffty gyuyu gvuyyu', '1758002396_images (9).jpg', 4000, 4000, 76, 1, 5, NULL, NULL, '2025-09-16 05:59:56'),
(41, 'wedding dress', 'trtyj jhyyj', '1758002449_images (10).jpg', 6000, 6000, 80, 1, 5, NULL, NULL, '2025-09-16 06:00:49'),
(42, 'princess dresss', 'tyfty ghyuy', '1758002499_images (8).jpg', 5000, 5000, 65, 1, 5, NULL, NULL, '2025-09-16 06:01:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(6) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `password` varchar(255) NOT NULL,
  `token` varchar(150) NOT NULL,
  `verifed` tinyint(1) NOT NULL DEFAULT 0,
  `reset_token` varchar(150) NOT NULL,
  `reset_expires` datetime NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `phone`, `password`, `token`, `verifed`, `reset_token`, `reset_expires`, `create_at`) VALUES
(2, 'riya', 'rayhan340997@gmail.com', '01721376414', '$2y$10$ukMsuf7McU1m8C2w0Wf0j.JifR6gkDlg/uldm4F1wrYodhnJKHam6', '0031db0e73b22b349cf6408818ff655a', 1, '', '0000-00-00 00:00:00', '2025-08-23 07:17:54'),
(3, 'morium', 'moriummun328@gmail.com', '', '$2y$10$n8bak9FBa8x9uB1T5hKWm.vgg0OmK5/z7FSqVII0xB5q4nhlfyXgq', '', 1, '', '0000-00-00 00:00:00', '2025-09-17 04:50:23'),
(4, 'morium', 'noyon040597@gmail.com', '', '$2y$10$HE0NCjk.wBzvlps7lqvTQuoaiA2QJkyC0G00HJ4L..SAz5k5Ir.VS', 'ddad35adaf124550bcbcfbcbd41c1eab', 0, '', '0000-00-00 00:00:00', '2025-09-17 05:17:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_cart_product` (`cart_id`,`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_message`
--
ALTER TABLE `contact_message`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_email` (`email`),
  ADD KEY `idx_contact_is_replied` (`is_replied`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_code` (`code`);

--
-- Indexes for table `coupon_products`
--
ALTER TABLE `coupon_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_coupon_product` (`coupon_id`,`product_id`);

--
-- Indexes for table `delivery_men`
--
ALTER TABLE `delivery_men`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_message`
--
ALTER TABLE `contact_message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=463;

--
-- AUTO_INCREMENT for table `coupon_products`
--
ALTER TABLE `coupon_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `delivery_men`
--
ALTER TABLE `delivery_men`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attributes`
--
ALTER TABLE `attributes`
  ADD CONSTRAINT `attributes_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coupon_products`
--
ALTER TABLE `coupon_products`
  ADD CONSTRAINT `coupon_products_ibfk_1` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
