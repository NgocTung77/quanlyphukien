-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2025 at 06:57 AM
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
-- Database: `quan_ly_kho`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `created_at`) VALUES
(1, 1, '2025-04-14 08:32:21'),
(2, 4, '2025-04-14 08:35:26'),
(3, 5, '2025-04-18 11:02:46');

-- --------------------------------------------------------

--
-- Table structure for table `cart_details`
--

CREATE TABLE `cart_details` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `san_pham_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chi_tiet_phieu_nhap`
--

CREATE TABLE `chi_tiet_phieu_nhap` (
  `id` int(11) NOT NULL,
  `phieu_nhap_id` int(11) NOT NULL,
  `san_pham_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL CHECK (`so_luong` > 0),
  `gia_nhap` bigint(20) NOT NULL,
  `thanh_tien` decimal(15,2) GENERATED ALWAYS AS (`so_luong` * `gia_nhap`) STORED,
  `do_lech` bigint(20) NOT NULL,
  `don_vi_tinh` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chi_tiet_phieu_nhap`
--

INSERT INTO `chi_tiet_phieu_nhap` (`id`, `phieu_nhap_id`, `san_pham_id`, `so_luong`, `gia_nhap`, `do_lech`, `don_vi_tinh`) VALUES
(1, 1, 1, 1, 15700, 300, 'Cái'),
(2, 2, 1, 50, 45000, 0, 'Cái'),
(3, 3, 4, 1, 100123, -123, ''),
(4, 4, 4, 10, 100000, 0, ''),
(5, 5, 2, 1, 360000, 0, 'cái'),
(6, 6, 2, 1, 300000, 0, 'cái'),
(7, 7, 1, 10, 600000, 0, 'cái'),
(8, 8, 6, 1, 100000, 0, 'cái'),
(9, 9, 6, 10, 100000, 0, 'cái');

-- --------------------------------------------------------

--
-- Table structure for table `chi_tiet_phieu_xuat`
--

CREATE TABLE `chi_tiet_phieu_xuat` (
  `id` int(11) NOT NULL,
  `phieu_xuat_id` int(11) NOT NULL,
  `san_pham_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL CHECK (`so_luong` > 0),
  `gia_ban` decimal(15,2) NOT NULL,
  `don_vi_tinh` varchar(50) NOT NULL,
  `thanh_tien` decimal(15,2) GENERATED ALWAYS AS (`so_luong` * `gia_ban`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chi_tiet_phieu_xuat`
--

INSERT INTO `chi_tiet_phieu_xuat` (`id`, `phieu_xuat_id`, `san_pham_id`, `so_luong`, `gia_ban`, `don_vi_tinh`) VALUES
(1, 1, 1, 5, 780000.00, 'Cái');

-- --------------------------------------------------------

--
-- Table structure for table `kho`
--

CREATE TABLE `kho` (
  `id` int(11) NOT NULL,
  `ten_kho` varchar(255) NOT NULL,
  `dia_chi` text DEFAULT NULL,
  `vung_id` int(11) NOT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `id_xa` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kho`
--

INSERT INTO `kho` (`id`, `ten_kho`, `dia_chi`, `vung_id`, `ngay_tao`, `id_xa`) VALUES
(1, 'Kho Hà Nội', 'Số 1, Đường A, Hà Nội', 1, '2025-04-14 15:29:48', 0),
(2, 'Kho Đà Nẵng', 'Số 2, Đường B, Đà Nẵng', 2, '2025-04-14 15:29:48', 0),
(3, 'Kho TP.HCM', 'Số 3, Đường C, TP.HCM', 3, '2025-04-14 15:29:48', 0),
(4, 'Kho Hà Nội', 'Số 1, Đường A, Hà Nội', 1, '2025-04-14 15:30:04', 0),
(5, 'Kho Hải Phòng', 'Số 5, Đường B, Hải Phòng', 1, '2025-04-14 15:30:04', 0),
(6, 'Kho Đà Nẵng', 'Số 3, Đường C, Đà Nẵng', 2, '2025-04-14 15:30:04', 0),
(7, 'Kho Quy Nhơn', 'Số 8, Đường D, Quy Nhơn', 2, '2025-04-14 15:30:04', 0),
(8, 'Kho TP.HCM', 'Số 10, Đường E, TP.HCM', 3, '2025-04-14 15:30:04', 0),
(9, 'Kho Cần Thơ', 'Số 7, Đường F, Cần Thơ', 3, '2025-04-14 15:30:04', 0);

-- --------------------------------------------------------

--
-- Table structure for table `loai_san_pham`
--

CREATE TABLE `loai_san_pham` (
  `id` int(11) NOT NULL,
  `ten_loai` varchar(255) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loai_san_pham`
--

INSERT INTO `loai_san_pham` (`id`, `ten_loai`, `mo_ta`, `ngay_tao`) VALUES
(1, 'Điện thoại', NULL, '2025-04-11 09:53:45'),
(2, 'Tai nghe có dây', NULL, '2025-04-11 09:53:59'),
(3, 'Bàn phím', NULL, '2025-04-11 09:54:14'),
(4, 'Tai nghe chụp tai', NULL, '2025-04-15 14:05:47'),
(5, 'Tai nghe Bluetooth', NULL, '2025-04-15 14:05:47'),
(6, 'Camera', NULL, '2025-04-15 14:06:14'),
(7, 'Dây đồng hồ', NULL, '2025-04-15 14:08:10'),
(8, 'Phụ Kiện', NULL, '2025-04-17 17:07:42');

-- --------------------------------------------------------

--
-- Table structure for table `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `id` int(11) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `vai_tro` enum('admin','quan_ly_vung','quan_ly_kho') NOT NULL,
  `vung_id` int(11) DEFAULT NULL,
  `kho_id` int(11) DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`id`, `ten_dang_nhap`, `mat_khau`, `ho_ten`, `email`, `vai_tro`, `vung_id`, `kho_id`, `trang_thai`, `ngay_tao`) VALUES
(1, 'admin01', '123456', 'Nguyễn Văn Admin', 'admin01@example.com', 'admin', NULL, NULL, 1, '2025-04-08 14:05:04'),
(2, 'vung01', '123456', 'Trần Thị Vùng 1', 'vung01@example.com', 'quan_ly_vung', 1, NULL, 1, '2025-04-08 14:05:04'),
(3, 'vung02', '123456', 'Lê Văn Vùng 2', 'vung02@example.com', 'quan_ly_vung', 2, NULL, 1, '2025-04-08 14:05:04'),
(4, 'kho01', '123456', 'Phạm Văn Kho 1', 'kho01@example.com', 'quan_ly_kho', NULL, 1, 1, '2025-04-08 14:05:04'),
(5, 'kho02', '123456', 'Hoàng Thị Kho 2', 'kho02@example.com', 'quan_ly_kho', NULL, 2, 1, '2025-04-08 14:05:04'),
(6, 'kho03', '123456', 'Đỗ Văn Kho 3', 'kho03@example.com', 'quan_ly_kho', 3, 9, 1, '2025-04-08 14:05:04');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_code` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text NOT NULL,
  `payment_method` enum('cod','bank','momo') NOT NULL,
  `kho_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `shipping_fee` decimal(12,2) DEFAULT 0.00,
  `discount` decimal(12,2) DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_code`, `fullname`, `phone`, `email`, `address`, `payment_method`, `kho_id`, `notes`, `shipping_fee`, `discount`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'DH67FCC8201DAA5', 'tùng', '0123456789', '', 'rrrrf', 'cod', NULL, 'trvrvvr', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-14 08:32:32', '2025-04-14 09:09:21'),
(2, 4, 'DH67FCC8D8D4047', 'tùng', '0949504222', '', 'dcssd', 'cod', NULL, 'sdf', 0.00, 0.00, 780000.00, 'delivered', '2025-04-14 08:35:36', '2025-04-14 09:04:57'),
(3, 4, 'DH67FCCCC28A667', 'tùng', '0123456789', '', 'feefe', 'cod', NULL, 'efeffd', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-14 08:52:18', '2025-04-18 07:04:19'),
(4, 4, 'DH67FCCDC14C7E5', 'tùng', '0949504222', '', 'ddsf', 'cod', NULL, 'fdsfs', 0.00, 0.00, 780000.00, 'delivered', '2025-04-14 08:56:33', '2025-04-18 10:33:37'),
(5, 4, 'DH67FCD025927C3', 'ef', '0949504222', '', 'refe', 'cod', NULL, 'refththt', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-14 09:06:45', '2025-04-18 06:59:33'),
(6, 4, 'DH67FCD0AE84C03', 'tùng', '0123456789', '', 'ddsfsd', 'cod', NULL, 'sdsdss', 0.00, 0.00, 780000.00, 'delivered', '2025-04-14 09:09:02', '2025-04-14 09:09:18'),
(7, 4, 'DH67FCD990A1836', 'ngocufwf', '0949504222', '', 'sfsd', 'cod', NULL, 'fdfs', 0.00, 0.00, 780000.00, 'delivered', '2025-04-14 09:46:56', '2025-04-14 09:47:18'),
(8, 4, 'DH6801EA842F73C', 'nguyenminhthien', '0336448863', '', 'aaa', 'cod', NULL, 'aaa', 0.00, 0.00, 2340000.00, 'delivered', '2025-04-18 06:00:36', '2025-04-18 06:01:23'),
(9, 4, 'DH6801ED6981C4D', 'nguyenminhthien', '0336448863', 'tn362377655@gmail.com', 'aaa', 'cod', NULL, 'aaa', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 06:12:57', '2025-04-18 06:58:00'),
(10, 4, 'DH6801FAEFB20AE', 'thien', '0336448863', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, 'aaa', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 07:10:39', '2025-04-18 07:11:00'),
(11, 4, 'DH6801FB316208B', 't', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 07:11:45', '2025-04-18 07:12:01'),
(12, 4, 'DH6801FC90E5313', 'Thiên', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 07:17:36', '2025-04-18 07:19:11'),
(13, 4, 'DH68020292F3BAE', 'Thien', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 07:43:14', '2025-04-18 07:51:13'),
(14, 4, 'DH6802048836638', 't', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 07:51:36', '2025-04-18 07:51:46'),
(15, 4, 'DH6802058219CA4', 'aaaaa', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 1560000.00, 'cancelled', '2025-04-18 07:55:46', '2025-04-18 07:56:09'),
(16, 4, 'DH6802081102318', 'thhhh', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 08:06:41', '2025-04-18 08:06:47'),
(17, 4, 'DH68020B40C0396', 'thiennn', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 08:20:16', '2025-04-18 08:20:54'),
(18, 4, 'DH68020B8516348', 'th', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 08:21:25', '2025-04-18 08:21:39'),
(19, 4, 'DH68020EDA25CBE', 'thaa', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 08:35:38', '2025-04-18 08:35:50'),
(20, 4, 'DH68020F0721F36', 'aaaa', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 3120000.00, 'cancelled', '2025-04-18 08:36:23', '2025-04-18 08:36:36'),
(21, 4, 'DH680210F61635D', 'a', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'delivered', '2025-04-18 08:44:38', '2025-04-18 09:31:08'),
(22, 4, 'DH680213ADBC5F3', 'thiene', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'delivered', '2025-04-18 08:56:13', '2025-04-18 10:33:21'),
(23, 4, 'DH68021CC73E4E0', 'thien', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 09:35:03', '2025-04-18 10:33:14'),
(24, 4, 'DH680222F8BF1AE', 'thien', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'delivered', '2025-04-18 10:01:28', '2025-04-18 10:02:15'),
(25, 4, 'DH680227140B558', 'aaaa', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'delivered', '2025-04-18 10:19:00', '2025-04-18 10:19:58'),
(26, 4, 'DH68022AE97B349', 'thinnnn', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'delivered', '2025-04-18 10:35:21', '2025-04-18 10:39:53'),
(27, 4, 'DH68022D70C01C4', 'thien', '0123456888', 'b1@gmail.com', 'Đường Lý Thường Kiệt', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-18 10:46:08', '2025-04-19 06:17:38'),
(28, 5, 'DH6802315FDFE95', 'Thiên', '0336448863', 'tn362377655@gmail.com', 'Cần Thơ', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'delivered', '2025-04-18 11:02:55', '2025-04-18 11:04:00'),
(29, 5, 'DH68033A24A24FB', 'Thiên', '0336448863', 'tn362377655@gmail.com', 'Cần Thơ', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-19 05:52:36', '2025-04-19 05:53:01'),
(30, 5, 'DH68033A54E9334', 'Thiên', '0336448863', 'tn362377655@gmail.com', 'Cần Thơ', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-19 05:53:24', '2025-04-19 05:53:38'),
(31, 5, 'DH68033C84A2AF9', 'Thiên', '0336448863', 'tn362377655@gmail.com', 'Cần Thơ', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-19 06:02:44', '2025-04-19 06:02:50'),
(32, 5, 'DH68033C983758C', 'Thiên', '0336448863', 'tn362377655@gmail.com', 'Cần Thơ', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-19 06:03:04', '2025-04-19 06:03:13'),
(33, 5, 'DH68033F0B3768C', 'Thiên', '0336448863', 'tn362377655@gmail.com', 'Cần Thơ', 'cod', NULL, '', 0.00, 0.00, 780000.00, 'cancelled', '2025-04-19 06:13:31', '2025-04-19 06:13:39');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `kho_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `product_name`, `product_image`, `quantity`, `price`, `subtotal`, `created_at`, `kho_id`) VALUES
(1, 1, 1, 'Bàn phím cơ', 'img_67fcc7ac56a2a0.57646778.jpg', 1, 780000.00, 780000.00, '2025-04-14 08:32:32', 9),
(2, 2, 1, 'Bàn phím cơ', 'img_67fcc7ac56a2a0.57646778.jpg', 1, 780000.00, 780000.00, '2025-04-14 08:35:36', 9),
(3, 3, 1, 'Bàn phím cơ', 'img_67fcc7ac56a2a0.57646778.jpg', 1, 780000.00, 780000.00, '2025-04-14 08:52:18', 0),
(4, 4, 1, 'Bàn phím cơ', 'img_67fcc7ac56a2a0.57646778.jpg', 1, 780000.00, 780000.00, '2025-04-14 08:56:33', 9),
(5, 5, 1, 'Bàn phím cơ', 'img_67fcc7ac56a2a0.57646778.jpg', 1, 780000.00, 780000.00, '2025-04-14 09:06:45', 0),
(6, 6, 1, 'Bàn phím cơ', 'img_67fcc7ac56a2a0.57646778.jpg', 1, 780000.00, 780000.00, '2025-04-14 09:09:02', 9),
(7, 7, 1, 'Bàn phím cơ', 'img_67fcc7ac56a2a0.57646778.jpg', 1, 780000.00, 780000.00, '2025-04-14 09:46:56', 9),
(8, 8, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 3, 780000.00, 2340000.00, '2025-04-18 06:00:36', 9),
(9, 9, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 06:12:57', 9),
(10, 10, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 07:10:39', 9),
(11, 11, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 07:11:45', 9),
(12, 12, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 07:17:36', 9),
(13, 13, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 07:43:14', 9),
(14, 14, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 07:51:36', 9),
(15, 15, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 2, 780000.00, 1560000.00, '2025-04-18 07:55:46', 9),
(16, 16, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 08:06:41', 9),
(17, 17, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 08:20:16', 9),
(18, 18, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 08:21:25', 9),
(19, 19, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 08:35:38', 9),
(20, 20, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 4, 780000.00, 3120000.00, '2025-04-18 08:36:23', 9),
(21, 21, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 08:44:38', 9),
(22, 22, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 08:56:13', 9),
(23, 23, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 09:35:03', 9),
(24, 24, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 10:01:28', 9),
(25, 25, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 10:19:00', 9),
(26, 26, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 10:35:21', 9),
(27, 27, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 10:46:08', 9),
(28, 28, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-18 11:02:55', 9),
(29, 29, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-19 05:52:36', 9),
(30, 30, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-19 05:53:24', 9),
(31, 31, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-19 06:02:44', 9),
(32, 32, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-19 06:03:04', 9),
(33, 33, 1, 'Bàn phím cơ', 'img_6800aca68f5ba1.40871808.jpg', 1, 780000.00, 780000.00, '2025-04-19 06:13:31', 9);

-- --------------------------------------------------------

--
-- Table structure for table `order_status_history`
--

CREATE TABLE `order_status_history` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_status_history`
--

INSERT INTO `order_status_history` (`id`, `order_id`, `status`, `notes`, `created_by`, `created_at`) VALUES
(1, 1, 'pending', 'Đơn hàng được tạo', 1, '2025-04-14 08:32:32'),
(2, 2, 'pending', 'Đơn hàng được tạo', 4, '2025-04-14 08:35:36'),
(3, 2, '', 'Đơn hàng đã được xác nhận và đang giao', 0, '2025-04-14 08:35:53'),
(4, 1, '', 'Đơn hàng đã được xác nhận và đang giao', 0, '2025-04-14 08:36:02'),
(5, 3, 'pending', 'Đơn hàng được tạo', 4, '2025-04-14 08:52:18'),
(8, 4, 'pending', 'Đơn hàng được tạo', 4, '2025-04-14 08:56:33'),
(12, 2, 'delivered', 'Đơn hàng đã giao thành công', 0, '2025-04-14 09:04:57'),
(14, 5, 'pending', 'Đơn hàng được tạo', 4, '2025-04-14 09:06:45'),
(17, 6, 'pending', 'Đơn hàng được tạo', 4, '2025-04-14 09:09:02'),
(18, 6, '', 'Đơn hàng đã được xác nhận và đang giao', 4, '2025-04-14 09:09:09'),
(19, 6, 'delivered', 'Đơn hàng đã giao thành công', 4, '2025-04-14 09:09:18'),
(20, 1, 'cancelled', 'Đơn hàng đã bị hủy', 4, '2025-04-14 09:09:21'),
(22, 7, 'pending', 'Đơn hàng được tạo', 4, '2025-04-14 09:46:56'),
(23, 7, '', 'Đơn hàng đã được xác nhận và đang giao', 4, '2025-04-14 09:47:09'),
(24, 7, 'delivered', 'Đơn hàng đã giao thành công', 4, '2025-04-14 09:47:18'),
(25, 4, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-15 01:49:56'),
(26, 8, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 06:00:36'),
(27, 8, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-18 06:01:17'),
(28, 8, 'delivered', 'Đơn hàng chuyển từ Đang giao sang Đã hoàn thành', 0, '2025-04-18 06:01:23'),
(29, 9, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 06:12:57'),
(30, 10, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 07:10:39'),
(31, 11, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 07:11:45'),
(32, 12, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 07:17:36'),
(33, 13, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 07:43:15'),
(34, 14, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 07:51:36'),
(35, 15, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 07:55:46'),
(36, 16, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 08:06:41'),
(37, 17, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 08:20:16'),
(38, 18, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 08:21:25'),
(39, 19, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 08:35:38'),
(40, 20, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 08:36:23'),
(41, 21, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 08:44:38'),
(42, 21, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-18 08:44:50'),
(43, 22, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 08:56:13'),
(44, 22, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-18 08:56:29'),
(45, 22, 'delivered', 'Đơn hàng chuyển từ Đang giao sang Đã hoàn thành', 0, '2025-04-18 09:05:58'),
(46, 23, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 09:35:03'),
(47, 23, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-18 09:35:14'),
(48, 24, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 10:01:28'),
(49, 24, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-18 10:01:43'),
(50, 24, 'delivered', 'Đơn hàng chuyển từ Đang giao sang Hoàn thành', 0, '2025-04-18 10:02:15'),
(51, 25, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 10:19:00'),
(52, 25, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-18 10:19:15'),
(53, 25, 'delivered', 'Đơn hàng chuyển từ Đang giao sang Hoàn thành', 0, '2025-04-18 10:19:58'),
(54, 23, 'cancelled', 'Đơn hàng chuyển từ Đang giao sang Đã hủy', 0, '2025-04-18 10:33:14'),
(55, 22, 'delivered', 'Đơn hàng chuyển từ Đang giao sang Hoàn thành', 0, '2025-04-18 10:33:21'),
(56, 4, 'delivered', 'Đơn hàng chuyển từ Đang giao sang Hoàn thành', 0, '2025-04-18 10:33:37'),
(57, 26, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 10:35:21'),
(58, 26, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-18 10:39:46'),
(59, 26, 'delivered', 'Đơn hàng chuyển từ Đang giao sang Hoàn thành', 0, '2025-04-18 10:39:53'),
(60, 27, 'pending', 'Đơn hàng được tạo', 4, '2025-04-18 10:46:08'),
(61, 27, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-18 10:46:19'),
(62, 28, 'pending', 'Đơn hàng được tạo', 5, '2025-04-18 11:02:55'),
(63, 28, 'shipped', 'Đơn hàng chuyển từ Chờ duyệt sang Đang giao', 0, '2025-04-18 11:03:30'),
(64, 28, 'delivered', 'Đơn hàng chuyển từ Đang giao sang Hoàn thành', 0, '2025-04-18 11:04:00'),
(65, 29, 'pending', 'Đơn hàng được tạo', 5, '2025-04-19 05:52:36'),
(66, 29, 'cancelled', 'Đơn hàng chuyển từ Chờ duyệt sang Đã hủy', 0, '2025-04-19 05:53:01'),
(67, 30, 'pending', 'Đơn hàng được tạo', 5, '2025-04-19 05:53:24'),
(68, 31, 'pending', 'Đơn hàng được tạo', 5, '2025-04-19 06:02:44'),
(69, 32, 'pending', 'Đơn hàng được tạo', 5, '2025-04-19 06:03:04'),
(70, 32, 'cancelled', 'Đơn hàng chuyển từ Chờ duyệt sang Đã hủy', 0, '2025-04-19 06:03:13'),
(71, 33, 'pending', 'Đơn hàng được tạo', 5, '2025-04-19 06:13:31'),
(72, 33, 'cancelled', 'Đơn hàng chuyển từ Chờ duyệt sang Đã hủy', 0, '2025-04-19 06:13:39'),
(73, 27, 'cancelled', 'Đơn hàng chuyển từ Đang giao sang Đã hủy', 0, '2025-04-19 06:17:38');

-- --------------------------------------------------------

--
-- Table structure for table `phieu_nhap`
--

CREATE TABLE `phieu_nhap` (
  `id` int(11) NOT NULL,
  `kho_id` int(11) NOT NULL,
  `nguoi_nhap` int(11) NOT NULL,
  `ngay_nhap` datetime DEFAULT current_timestamp(),
  `ma_phieu` varchar(50) NOT NULL,
  `trang_thai` enum('draft','pending','approved','completed','rejected') DEFAULT 'draft',
  `tong_tien` decimal(15,2) DEFAULT 0.00,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `nguoi_duyet` int(11) DEFAULT NULL,
  `ngay_duyet` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieu_nhap`
--

INSERT INTO `phieu_nhap` (`id`, `kho_id`, `nguoi_nhap`, `ngay_nhap`, `ma_phieu`, `trang_thai`, `tong_tien`, `ngay_tao`, `nguoi_duyet`, `ngay_duyet`) VALUES
(1, 2, 1, '2025-04-14 15:31:04', 'PN-1744619464', 'approved', 16000.00, '2025-04-14 08:31:28', NULL, NULL),
(2, 9, 1, '2025-04-14 15:31:55', 'PN-1744619515', 'approved', 2250000.00, '2025-04-14 08:31:58', NULL, NULL),
(3, 9, 1, '2025-04-19 14:07:54', 'PN-1745046474', '', 100.00, '2025-04-19 07:10:39', NULL, NULL),
(4, 9, 1, '2025-04-19 14:13:01', 'PN-1745046781', 'approved', 1000000.00, '2025-04-19 07:13:14', NULL, NULL),
(5, 4, 1, '2025-04-19 14:27:20', 'PN-1745047640', '', 360000.00, '2025-04-19 07:27:38', NULL, NULL),
(6, 1, 1, '2025-04-19 14:48:57', 'PN-1745048937', 'approved', 300000.00, '2025-04-19 08:00:53', 1, '2025-04-19 15:00:53'),
(7, 9, 1, '2025-04-19 15:02:29', 'PN-1745049749', '', 6000000.00, '2025-04-19 08:02:45', 1, '2025-04-19 15:02:45'),
(8, 1, 1, '2025-04-19 15:09:03', 'PN-1745050143', 'rejected', 100000.00, '2025-04-19 08:09:11', 1, '2025-04-19 15:09:11'),
(9, 1, 1, '2025-04-19 15:10:18', 'PN-1745050218', 'approved', 1000000.00, '2025-04-19 08:10:22', 1, '2025-04-19 15:10:22');

-- --------------------------------------------------------

--
-- Table structure for table `phieu_xuat`
--

CREATE TABLE `phieu_xuat` (
  `id` int(11) NOT NULL,
  `kho_id` int(11) NOT NULL,
  `kho_dich_id` int(11) DEFAULT NULL,
  `nguoi_xuat` int(11) NOT NULL,
  `ngay_xuat` datetime DEFAULT current_timestamp(),
  `ma_phieu` varchar(50) NOT NULL,
  `trang_thai` enum('draft','pending','approved','completed','cancelled') DEFAULT 'draft',
  `tong_tien` decimal(15,2) DEFAULT 0.00,
  `ly_do` text NOT NULL,
  `ghi_chu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieu_xuat`
--

INSERT INTO `phieu_xuat` (`id`, `kho_id`, `kho_dich_id`, `nguoi_xuat`, `ngay_xuat`, `ma_phieu`, `trang_thai`, `tong_tien`, `ly_do`, `ghi_chu`) VALUES
(1, 9, 1, 1, '2025-04-19 15:12:37', 'PX20250419101237', 'completed', 3900000.00, '', 'cần hàng');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `Review_id` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_sp` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `san_pham`
--

CREATE TABLE `san_pham` (
  `id` int(11) NOT NULL,
  `ma_san_pham` varchar(50) NOT NULL,
  `ten_san_pham` varchar(255) NOT NULL,
  `loai_id` int(11) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `gia_ban` int(11) NOT NULL,
  `hieusp` varchar(255) NOT NULL,
  `thongsosp` text NOT NULL,
  `vung_id` int(11) DEFAULT NULL,
  `kho_id` int(11) DEFAULT NULL,
  `don_vi_tinh` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `san_pham`
--

INSERT INTO `san_pham` (`id`, `ma_san_pham`, `ten_san_pham`, `loai_id`, `mo_ta`, `hinh_anh`, `ngay_tao`, `gia_ban`, `hieusp`, `thongsosp`, `vung_id`, `kho_id`, `don_vi_tinh`) VALUES
(1, 'SP-1744619436', 'Bàn phím cơ', 3, 'cadc', 'img_6800aca68f5ba1.40871808.jpg', '2025-04-14 15:30:36', 780000, 'Logitech', 'sdcdsc', NULL, NULL, ''),
(2, 'SP-1744700418', 'Camera IP 360 Độ 2MP Ezviz C6N ', 6, 'Hệ thống cảm biến thông minh giúp quan sát đầy đủ và kịp thời phát hiện ra các chuyển động lọt vào khung hình. Khi đó, trục xoay sẽ tự động điều chỉnh ống kính camera theo hướng vật di chuyển, ghi lại toàn bộ các hoạt động của chủ thể trong khung hình để bạn có thể truy xuất lại thông tin khi cần.\r\n\r\n', 'img_6800ac8674c0c9.58295634.jpg', '2025-04-15 14:00:18', 360000, 'EZVIZ', 'Hệ thống cảm biến thông minh giúp quan sát đầy đủ và kịp thời phát hiện ra các chuyển động lọt vào khung hình. Khi đó, trục xoay sẽ tự động điều chỉnh ống kính camera theo hướng vật di chuyển, ghi lại toàn bộ các hoạt động của chủ thể trong khung hình để bạn có thể truy xuất lại thông tin khi cần.\r\n\r\n', NULL, NULL, ''),
(3, 'SP-1744701187', 'Tai nghe Bluetooth Chụp Tai Havit H661BT', 4, 'Diện mạo tai nghe sang trọng, gam màu phù hợp với mọi phong cách và mọi lứa tuổi sử dụng.\r\n\r\n• Trang bị công nghệ kết nối Bluetooth 5.3 hiện đại cho phép kết nối nhanh chóng giữa tai nghe với thiết bị, cho bạn trải nghiệm âm nhạc liền mạch mà không lo bị ngắt quãng.\r\n\r\n• Tai nghe HAVIT hỗ trợ mic thoại với chất lượng thu âm tốt giúp chất lượng cuộc gọi rõ ràng và chi tiết.\r\n\r\n• Tương thích với nhiều hệ điều hành: macOS, iOS, Android và Windows cho phép bạn có thể kết nối được với đa dạng các loại thiết bị điện tử hiện nay.\r\n\r\n• Âm thanh sôi động, phong phú và mạnh mẽ mang đến những buổi tiệc âm nhạc tuyệt vời.\r\n\r\n• Trang bị sẵn dây cáp 3.5 mm với chiều dài 1.2 m để người dùng linh hoạt chuyển thành tai nghe có dây, tiện lợi sử dụng khi tai nghe hết pin hoặc thiết bị gặp vấn đề về kết nối.', 'img_6800ac6d447084.69139848.jpg', '2025-04-15 14:13:07', 0, 'HAVIT', 'Diện mạo tai nghe sang trọng, gam màu phù hợp với mọi phong cách và mọi lứa tuổi sử dụng.\r\n\r\n• Trang bị công nghệ kết nối Bluetooth 5.3 hiện đại cho phép kết nối nhanh chóng giữa tai nghe với thiết bị, cho bạn trải nghiệm âm nhạc liền mạch mà không lo bị ngắt quãng.\r\n\r\n• Tai nghe HAVIT hỗ trợ mic thoại với chất lượng thu âm tốt giúp chất lượng cuộc gọi rõ ràng và chi tiết.\r\n\r\n• Tương thích với nhiều hệ điều hành: macOS, iOS, Android và Windows cho phép bạn có thể kết nối được với đa dạng các loại thiết bị điện tử hiện nay.\r\n\r\n• Âm thanh sôi động, phong phú và mạnh mẽ mang đến những buổi tiệc âm nhạc tuyệt vời.\r\n\r\n• Trang bị sẵn dây cáp 3.5 mm với chiều dài 1.2 m để người dùng linh hoạt chuyển thành tai nghe có dây, tiện lợi sử dụng khi tai nghe hết pin hoặc thiết bị gặp vấn đề về kết nối.', NULL, NULL, ''),
(4, 'SP-1744701187', 'Dây da đồng hồ 14mm SL100-01 Đen ', 7, 'Mẫu dây đồng hồ này phù hợp với đồng hồ có bề rộng dây 14 mm.\r\nLàm từ chất liệu da tổng hợp nên dây đồng hồ có khả năng giữ màu tốt.\r\nDây đồng hồ có thiết kế mỏng nhẹ tạo sử thoải mái khi dùng.\r\nSản phẩm có khóa cài chắc chắn, dễ sử dụng. \r\n​Tháo lắp dễ dàng, nhanh chóng. Xem thêm cách lắp dây da.', 'img_6800ac45b9dc89.87019489.jpg', '2025-04-15 14:13:07', 120000, 'MVW', 'Mẫu dây đồng hồ này phù hợp với đồng hồ có bề rộng dây 14 mm.\r\nLàm từ chất liệu da tổng hợp nên dây đồng hồ có khả năng giữ màu tốt.\r\nDây đồng hồ có thiết kế mỏng nhẹ tạo sử thoải mái khi dùng.\r\nSản phẩm có khóa cài chắc chắn, dễ sử dụng. \r\n​Tháo lắp dễ dàng, nhanh chóng. Xem thêm cách lắp dây da.', NULL, NULL, ''),
(5, 'SP-1744701808', 'Tai nghe Bluetooth Chụp Tai Havit H667BT', 4, 'Tai nghe Bluetooth Chụp tai Havit H667BT mang kiểu dáng năng động, gam màu thanh lịch, khả năng kết nối linh hoạt có dây và không dây, tích hợp mic thoại,... sẽ đáp ứng tốt nhu cầu sử dụng cơ bản của người dùng phổ thông.\r\n• Được thiết kế dạng over-ear với đệm tai êm ái, tổng khối lượng chỉ 211 g, tai nghe sẽ đồng hành cùng bạn trong mọi không gian làm việc, giải trí mà không gây cảm giác nặng nề, bí bách.\r\n\r\n• Âm thanh sống động, rõ ràng mang đến cho bạn không gian giải trí tuyệt vời khi nghe nhạc, xem phim, chơi game,...\r\n\r\n• Tai nghe cũng tích hợp mic thoại với chất lượng thu âm tốt, cung cấp cho bạn chất lượng cuộc gọi rõ ràng và chi tiết trong các buổi làm việc trực tuyến hay gọi điện thoại cùng người thân.\r\n\r\n• Bạn cũng có thể kết nối tai nghe HAVIT với các thiết bị khác một cách ổn định và nhanh chóng nhờ công nghệ Bluetooth 5.3. Ngoài ra, tai nghe còn trang bị thêm dây nối 3.5 mm cho phép bạn có thể tháo rời hoặc gắn vào, linh hoạt chuyển đổi thành tai nghe có dây khi cần.\r\n\r\n• Tai nghe chụp tai tương thích với nhiều thiết bị điện tử chạy trên các hệ điều hành như: Android, Windows, iOS, macOS.', 'img_6800ac210065c5.90605000.jpg', '2025-04-15 14:23:28', 0, 'HAVIT', '- Có mic thoại: Tương thích trợ lý ảo\r\n- Thời lượng pin tai nghe: Dùng 20 giờ - Sạc 1.5 giờ\r\n- Kết nối cùng lúc: 1 thiết bị\r\n\r\n\r\n\r\n', NULL, NULL, ''),
(6, 'SP-1744702051', 'Adapter Sạc Type C PD 25W Samsung EP-TA800N ', 5, 'Đặc điểm nổi bật\r\n\r\nKiểu dáng nhỏ gọn, mang theo tiện lợi. \r\nSạc thường với đầu ra Type-C 5V/3A, sạc nhanh PDO: 9V/2.77A, PPS: 3.3 - 5.9V/3A hoặc 3.3 - 11V/2.25A.\r\nTích hợp công nghệ Power Delivery sạc nhanh đến 25 W.\r\nTương thích tốt với nhiều thiết bị, cáp sạc.', 'img_6800abe67a8be5.73448280.jpg', '2025-04-15 14:27:31', 120000, 'SamSung', 'Model:EP-TA800N\r\nChức năng:Sạc\r\nĐầu vào:100-240V~50/60Hz, 0.7A\r\nĐầu ra:Type C: 5V - 3A, 9V - 2.77A, 3.3-5.9V - 3A, 3.3-11V - 2.25A\r\nDòng sạc tối đa:25 W\r\nKích thước:Dài 7.8 cm - Ngang 4.1 cm - Cao 2.6 cm\r\nCông nghệ/Tiện ích:Power Delivery\r\nSản xuất tại:Việt Nam\r\nThương hiệu của:Hàn Quốc\r\n\r\n', NULL, NULL, ''),
(7, 'SP-1744703460', 'Chuột Không dây Silent Logitech M331 ', 3, 'Nhỏ gọn, đẹp mắt, vừa vặn tay cầm, sử dụng cho người thuận tay phải.\r\nTrang bị công nghệ Silent Mice giảm hơn 90% tiếng ồn trong mọi thao tác chuột.\r\nĐộ phân giải quang học 1000 DPI di chuyển mượt mà, chính xác.\r\nKết nối bằng đầu thu USB nhanh nhạy, tiện lợi.', 'img_6800abf4698348.63015208.jpg', '2025-04-15 14:51:00', 0, 'Logitech', 'Tương thích:WindowsmacOS (MacBook, iMac)\r\nĐộ phân giải tối đa:1000 DPI\r\nCách kết nối:Đầu thu USB Receiver\r\nĐộ dài dây/Khoảng cách kết nối:10 m\r\nỨng dụng điều khiển:Logitech Options+\r\nLoại pin:1 viên pin AA\r\nKhối lượng:90 g\r\nThương hiệu của:Thụy Sĩ\r\nSản xuất tại:Trung Quốc\r\nHãng:Logitech. Xem thông tin hãng\r\n\r\n', NULL, NULL, ''),
(8, 'SP-1744704128', 'Dây silicone Apple Watch mặt 40mm MTP62FE/A ', 7, 'Màu sắc sang trọng, chất liệu có độ bền cao.\r\nPhù hợp với mặt Apple Watch 40 mm.\r\nMềm mại, không hại da tay.\r\nKhóa cài dễ dàng điều chỉnh kích thước.\r\nTháo lắp dây dễ dàng.\r\nLưu ý: Sản phẩm chỉ bao gồm dây đồng hồ.', 'img_6800ab0535a7e5.05693452.jpg', '2025-04-15 15:02:08', 0, 'Dây silicone Apple Watch', 'Loại dây:Dây đồng hồ thông minhDây Apple Watch\r\nĐộ rộng dây:Hãng không công bố\r\nChất liệu dây:Dây silicone\r\nMàu dây:Đen\r\n', NULL, NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `ton_kho`
--

CREATE TABLE `ton_kho` (
  `id` int(11) NOT NULL,
  `kho_id` int(11) NOT NULL,
  `san_pham_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL DEFAULT 0,
  `ngay_cap_nhat` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ton_kho`
--

INSERT INTO `ton_kho` (`id`, `kho_id`, `san_pham_id`, `so_luong`, `ngay_cap_nhat`) VALUES
(1, 2, 1, 1, '2025-04-14 15:31:28'),
(2, 9, 1, 10, '2025-04-14 15:31:58'),
(3, 9, 4, 10, '2025-04-19 14:13:14'),
(4, 1, 2, 1, '2025-04-19 15:00:53'),
(5, 1, 6, 10, '2025-04-19 15:10:22'),
(6, 1, 1, 5, '2025-04-19 15:12:53');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `ten_user` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `cap_nhat_tai` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `dia_chi` text DEFAULT NULL,
  `sodienthoai` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `ten_user`, `email`, `password`, `ngay_tao`, `cap_nhat_tai`, `dia_chi`, `sodienthoai`) VALUES
(1, 'Nguyễn Văn A', 'a@example.com', '123456', '2025-04-08 00:09:54', '2025-04-08 00:09:54', '123 Lê Lợi, Q1, TP.HCM', '0912345678'),
(2, 'Trần Thị B', 'b@example.com', '123456', '2025-04-08 00:09:54', '2025-04-08 00:09:54', '456 Nguyễn Trãi, Q5, TP.HCM', '0987654321'),
(3, 'Lê Văn C', 'c@example.com', '123456', '2025-04-08 00:09:54', '2025-04-08 00:09:54', '789 Cách Mạng Tháng 8, Q10, TP.HCM', '0933334444'),
(4, 'A1', 'b1@gmail.com', '$2y$10$ifL0cT1UQbaPrFhYIFbx3u0VsLdUeZnh3inulP0sFt7E9FgDmXRnu', '2025-04-08 01:02:16', '2025-04-08 01:02:16', 'Đường Lý Thường Kiệt', '0123456888'),
(5, 'Thiên', 'tn362377655@gmail.com', '$2y$10$udyyN74yVBzJY8IoAOmBwuxegN7D7MmVtxBry7c3/devl.rx8WFIm', '2025-04-18 11:02:30', '2025-04-18 11:02:30', 'Cần Thơ', '0336448863');

-- --------------------------------------------------------

--
-- Table structure for table `vung_mien`
--

CREATE TABLE `vung_mien` (
  `id` int(11) NOT NULL,
  `ten_vung` varchar(255) NOT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vung_mien`
--

INSERT INTO `vung_mien` (`id`, `ten_vung`, `ngay_tao`) VALUES
(1, 'Miền Bắc', '2025-04-14 15:29:36'),
(2, 'Miền Trung', '2025-04-14 15:29:36'),
(3, 'Miền Nam', '2025-04-14 15:29:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart_details`
--
ALTER TABLE `cart_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chi_tiet_phieu_nhap`
--
ALTER TABLE `chi_tiet_phieu_nhap`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chi_tiet_phieu_xuat`
--
ALTER TABLE `chi_tiet_phieu_xuat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kho`
--
ALTER TABLE `kho`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loai_san_pham`
--
ALTER TABLE `loai_san_pham`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phieu_nhap`
--
ALTER TABLE `phieu_nhap`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `phieu_xuat`
--
ALTER TABLE `phieu_xuat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`Review_id`);

--
-- Indexes for table `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ton_kho`
--
ALTER TABLE `ton_kho`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `vung_mien`
--
ALTER TABLE `vung_mien`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart_details`
--
ALTER TABLE `cart_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `chi_tiet_phieu_nhap`
--
ALTER TABLE `chi_tiet_phieu_nhap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `chi_tiet_phieu_xuat`
--
ALTER TABLE `chi_tiet_phieu_xuat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kho`
--
ALTER TABLE `kho`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `loai_san_pham`
--
ALTER TABLE `loai_san_pham`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `phieu_nhap`
--
ALTER TABLE `phieu_nhap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `phieu_xuat`
--
ALTER TABLE `phieu_xuat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `Review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ton_kho`
--
ALTER TABLE `ton_kho`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vung_mien`
--
ALTER TABLE `vung_mien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
