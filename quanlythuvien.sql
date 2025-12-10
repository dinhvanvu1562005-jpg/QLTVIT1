-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 04:50 PM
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
-- Database: `quanlythuvien`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `user_id`, `action`, `detail`, `created_at`) VALUES
(1, 5, 'delete_book - Deleted book id=6', NULL, '2025-11-26 13:18:12'),
(2, 5, 'add_book - Added book: reg (code=rg, id=7)', NULL, '2025-11-26 13:18:25'),
(3, 5, 'delete_book - Deleted book id=7', NULL, '2025-11-26 13:18:35'),
(4, 5, 'add_reader - Added reader: vu dinh (id=1)', NULL, '2025-11-26 17:14:24'),
(5, 5, 'borrow_book - Book id=2 borrowed by reader_id=1', NULL, '2025-11-26 17:14:43'),
(6, 5, 'delete_book - Deleted book id=2', NULL, '2025-11-26 17:21:46'),
(7, 5, 'add_book - Added book: Dế Mèn phiêu lưu ký (Tô Hoài) (code=DM1, id=8)', NULL, '2025-11-26 17:22:50'),
(8, 5, 'borrow_book - Book id=8 borrowed by reader_id=1', NULL, '2025-11-26 17:23:24'),
(9, 5, 'add_book - Added book: Lược Sử Loài Người Bằng Tranh - Tập 1: Khởi Đầu Của Loài Người [AlphaBooks] (', NULL, '2025-11-26 17:33:49'),
(10, 5, 'delete_book - Deleted book id=9', NULL, '2025-11-26 17:34:24'),
(11, 5, 'delete_book - Deleted book id=9', NULL, '2025-11-26 17:41:00'),
(12, 5, 'delete_book - Deleted book id=8', NULL, '2025-11-26 17:41:43'),
(13, 5, 'borrow_book - Book id=5 borrowed by reader_id=1', NULL, '2025-11-26 17:42:11'),
(14, 5, 'logout - User logged out', NULL, '2025-11-26 17:44:12'),
(15, 5, 'login - User logged in: thuthu', NULL, '2025-11-26 17:44:45'),
(16, 5, 'delete_book - Deleted book id=4', NULL, '2025-11-27 01:02:33'),
(17, 5, 'add_book - Added book: Dế Mèn Phiêu Lưu Ký (tái bản 2023) (code=DM1, id=10)', NULL, '2025-11-27 01:07:19'),
(18, 5, 'delete_reader - Delete reader id=1', NULL, '2025-11-27 01:22:09'),
(19, 5, 'add_book - Added book: Đất Rừng Phương Nam (code=DRPN, id=11)', NULL, '2025-11-27 01:37:42'),
(20, 5, 'edit_book - Edit book id=10 title=Dế Mèn Phiêu Lưu Ký (tái bản 2023)', NULL, '2025-11-27 01:38:50'),
(21, 5, 'edit_book - Edit book id=10 title=Dế Mèn Phiêu Lưu Ký (tái bản 2023)', NULL, '2025-11-27 01:38:57'),
(22, 5, 'delete_book - Deleted book id=10', NULL, '2025-11-27 01:39:05'),
(23, 5, 'delete_book - Deleted book id=5', NULL, '2025-11-27 01:39:39'),
(24, 5, 'delete_book - Deleted book id=11', NULL, '2025-11-27 01:49:36'),
(25, 5, 'add_book - Added book: Đất Rừng Phương Nam (code=DRPN, id=12)', NULL, '2025-11-27 01:50:13'),
(26, 5, 'add_book - Added book: Dế Mèn Phiêu Lưu Ký (tái bản 2023) (code=DM1, id=13)', NULL, '2025-11-27 01:54:35'),
(27, 5, 'add_book - Added book: Công nghệ 10- Thiết kế và công nghệ Cánh diều (code=CN, id=14)', NULL, '2025-11-27 01:56:25'),
(28, 5, 'delete_book - Deleted book id=12', NULL, '2025-11-27 01:57:03'),
(29, 5, 'add_book - Added book: Đất Rừng Phương Nam (code=DRPN, id=15)', NULL, '2025-11-27 01:59:43'),
(30, 5, 'add_reader - Added reader: vu dinh (id=2)', NULL, '2025-11-27 02:00:00'),
(31, 5, 'delete_book - Deleted book id=14', NULL, '2025-11-27 02:04:03'),
(32, 5, 'delete_book - Deleted book id=15', NULL, '2025-11-27 02:11:58'),
(33, 5, 'add_book - Added book: Sách - Đất Rừng Phương Nam  4.8  5 đánh giá (code=DRPN, id=16)', NULL, '2025-11-27 02:12:55'),
(34, 5, 'add_book - Added book: Sách - Dế Mèn Phiêu Lưu Ký (tái bản 2023) (code=DM1, id=17)', NULL, '2025-11-27 02:13:30'),
(35, 5, 'logout - User logged out', NULL, '2025-11-27 03:04:07'),
(36, 5, 'login - User logged in: thuthu', NULL, '2025-11-27 03:14:09'),
(37, 5, 'logout - User logged out', NULL, '2025-11-27 03:24:28'),
(38, 5, 'login - User logged in: thuthu', NULL, '2025-11-27 03:34:48'),
(39, 5, 'logout - User logged out', NULL, '2025-11-27 03:35:07'),
(40, 5, 'login - User logged in: thuthu', NULL, '2025-11-27 03:36:01'),
(41, 5, 'logout - User logged out', NULL, '2025-11-27 03:37:35'),
(42, NULL, 'login - User logged in: capthe1', NULL, '2025-11-27 04:02:15'),
(43, NULL, 'logout - User logged out', NULL, '2025-11-27 04:25:31'),
(44, 5, 'login - User logged in: thuthu', NULL, '2025-11-27 04:25:48'),
(45, 5, 'logout - User logged out', NULL, '2025-11-27 04:25:53'),
(46, NULL, 'login - User logged in: capthe1', NULL, '2025-11-27 04:26:00'),
(47, NULL, 'logout - User logged out', NULL, '2025-11-27 04:26:26'),
(48, NULL, 'login - User logged in: capthe1', NULL, '2025-11-27 04:26:43'),
(49, NULL, 'logout - User logged out', NULL, '2025-11-27 04:27:00'),
(50, NULL, 'login - User logged in: capthe1', NULL, '2025-11-27 04:28:35'),
(51, NULL, 'logout - User logged out', NULL, '2025-11-27 04:29:22'),
(52, NULL, 'login - User logged in: capthe1', NULL, '2025-11-27 04:31:05'),
(53, NULL, 'logout - User logged out', NULL, '2025-11-27 04:31:57'),
(54, 5, 'login - User logged in: thuthu', NULL, '2025-11-27 04:32:02'),
(55, 5, 'logout - User logged out', NULL, '2025-11-27 04:32:14'),
(56, NULL, 'login - User logged in: capthe1', NULL, '2025-11-27 04:33:19'),
(61, 5, 'login - User logged in: thuthu', NULL, '2025-11-27 04:59:15'),
(62, 5, 'logout - User logged out', NULL, '2025-11-27 04:59:29'),
(63, 8, 'login - User logged in: capthe1', NULL, '2025-11-27 05:05:55'),
(64, 8, 'logout - User logged out', NULL, '2025-11-27 05:12:11'),
(65, 5, 'login - User logged in: thuthu', NULL, '2025-11-27 05:12:14'),
(66, 5, 'logout - User logged out', NULL, '2025-11-27 05:12:22'),
(67, 8, 'login - User logged in: capthe1', NULL, '2025-11-27 05:12:29'),
(68, 8, 'logout - User logged out', NULL, '2025-11-27 05:17:32'),
(69, 5, 'login - User logged in: thuthu', NULL, '2025-11-27 05:17:35'),
(70, 5, 'logout - User logged out', NULL, '2025-11-27 05:19:14'),
(71, 8, 'login - User logged in: capthe1', NULL, '2025-11-27 05:19:22'),
(72, 8, 'logout - User logged out', NULL, '2025-11-27 05:39:26'),
(73, 5, 'login - User logged in: thuthu', NULL, '2025-11-27 05:41:35'),
(74, 5, 'logout - User logged out', NULL, '2025-11-27 05:41:49'),
(75, 8, 'login - User logged in: capthe1', NULL, '2025-11-27 05:47:09'),
(76, 8, 'logout - User logged out', NULL, '2025-11-27 05:47:25'),
(77, NULL, 'login - User logged in: tta@gmail.com', NULL, '2025-11-27 17:36:09'),
(78, NULL, 'logout - User logged out', NULL, '2025-11-27 17:37:07'),
(79, NULL, 'login - User logged in: tta@gmail.com', NULL, '2025-11-27 17:38:00'),
(80, NULL, 'logout - User logged out', NULL, '2025-11-27 17:38:14'),
(81, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-11-29 15:54:53'),
(82, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-11-29 15:56:12'),
(83, 10, 'logout - User logged out', NULL, '2025-11-29 15:57:20'),
(84, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-11-29 15:57:44'),
(85, 10, 'logout - User logged out', NULL, '2025-11-29 15:57:51'),
(86, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-11-29 15:58:13'),
(87, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-11-29 16:04:04'),
(88, 10, 'logout - User logged out', NULL, '2025-11-29 16:20:57'),
(89, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-11-29 16:21:02'),
(90, 10, 'logout - User logged out', NULL, '2025-11-29 16:21:26'),
(91, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-11-29 16:21:45'),
(92, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-11-30 06:51:20'),
(93, 10, 'logout - User logged out', NULL, '2025-11-30 06:53:21'),
(94, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 13:24:04'),
(95, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 13:40:33'),
(96, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 13:42:25'),
(97, 10, 'add_fee_receipt - Created fee receipt id=1 for reader_id=2, amount=5555555', NULL, '2025-12-01 14:09:43'),
(98, 10, 'add_fee_receipt - Created fee receipt id=2 for reader_id=2, amount=5555555', NULL, '2025-12-01 14:14:01'),
(99, 10, 'edit_fee_receipt - Updated fee receipt id=2 by user_id=10', NULL, '2025-12-01 14:17:47'),
(100, 10, 'delete_fee_receipt - Deleted fee receipt id=1 by user_id=10', NULL, '2025-12-01 14:19:22'),
(101, 10, 'delete_fee_receipt - Deleted fee receipt id=2 by user_id=10', NULL, '2025-12-01 14:22:49'),
(102, 10, 'add_fee_receipt - Created fee receipt id=3 for reader_id=2, amount=5555555', NULL, '2025-12-01 14:24:26'),
(103, 10, 'delete_fee_receipt - Deleted fee receipt id=3 by user_id=10', NULL, '2025-12-01 14:24:32'),
(104, 10, 'add_fee_receipt - Created fee receipt id=4 for reader_id=2, amount=5555555', NULL, '2025-12-01 14:29:09'),
(105, 10, 'delete_fee_receipt - Deleted fee receipt id=4 by user_id=10', NULL, '2025-12-01 14:29:18'),
(106, 10, 'logout - User logged out', NULL, '2025-12-01 14:29:28'),
(107, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 14:30:42'),
(108, 10, 'add_fee_receipt - Created fee receipt id=5 for reader_id=2, amount=11111111111', NULL, '2025-12-01 14:31:15'),
(109, 10, 'add_fee_receipt - Created fee receipt id=6 for reader_id=2, amount=11111111111', NULL, '2025-12-01 14:31:39'),
(110, 10, 'add_fee_receipt - Created fee receipt id=7 for reader_id=2, amount=11111111111', NULL, '2025-12-01 14:33:44'),
(111, 10, 'add_fee_receipt - Created fee receipt id=8 for reader_id=2, amount=11111111111', NULL, '2025-12-01 14:35:48'),
(112, 10, 'add_fee_receipt - Created fee receipt id=9 for reader_id=2, amount=123455', NULL, '2025-12-01 14:36:15'),
(113, 10, 'add_fee_receipt - Created fee receipt id=10 for reader_id=2, amount=1234556', NULL, '2025-12-01 14:36:46'),
(114, 10, 'edit_fee_receipt - Updated fee receipt id=10 by user_id=10', NULL, '2025-12-01 14:37:00'),
(115, 10, 'delete_fee_receipt - Deleted fee receipt id=10 by user_id=10', NULL, '2025-12-01 14:37:12'),
(116, 10, 'logout - User logged out', NULL, '2025-12-01 14:55:30'),
(117, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 14:55:43'),
(118, 10, 'add_reader - Added new reader id=3 (Tuan Anh) by user_id=10', NULL, '2025-12-01 15:13:06'),
(119, 10, 'edit_reader - Updated reader id=3 (Tuanh) by user_id=10', NULL, '2025-12-01 15:14:51'),
(120, 10, 'delete_reader - Deleted reader id=3 (Tuanh) by user_id=10', NULL, '2025-12-01 15:15:00'),
(121, 10, 'logout - User logged out', NULL, '2025-12-01 15:25:09'),
(122, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 15:25:15'),
(123, 10, 'logout - User logged out', NULL, '2025-12-01 15:25:24'),
(124, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 15:25:47'),
(125, 10, 'add_reader - Added new reader id=4 (Tuan Anh) by user_id=10', NULL, '2025-12-01 15:32:17'),
(126, 10, 'issue_card - Issued new card id=2 for reader_id=4 (Tuan Anh) by user_id=10', NULL, '2025-12-01 15:32:25'),
(127, 10, 'add_reader - Added new reader id=5 (huyen) by user_id=10', NULL, '2025-12-01 15:34:48'),
(128, 10, 'issue_card - Issued new card id=3 for reader_id=5 (huyen) by user_id=10', NULL, '2025-12-01 15:35:22'),
(129, 10, 'logout - User logged out', NULL, '2025-12-01 15:39:54'),
(130, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 15:40:00'),
(131, 10, 'logout - User logged out', NULL, '2025-12-01 15:40:50'),
(132, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 15:40:59'),
(133, 10, 'add_reader - Added new reader id=6 (Lê Đức Hậu) by user_id=10', NULL, '2025-12-01 15:42:09'),
(134, 10, 'issue_card - Issued new card id=4 for reader_id=6 (Lê Đức Hậu) by user_id=10', NULL, '2025-12-01 15:42:25'),
(135, 10, 'logout - User logged out', NULL, '2025-12-01 15:43:00'),
(136, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 15:43:07'),
(137, 10, 'logout - User logged out', NULL, '2025-12-01 15:43:39'),
(138, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 15:43:45'),
(139, 10, 'logout - User logged out', NULL, '2025-12-01 15:44:08'),
(140, 10, 'login - User logged in: tta@gmail.com', NULL, '2025-12-01 15:44:30'),
(141, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:06:27'),
(142, 5, 'logout - User logged out', NULL, '2025-12-03 02:20:13'),
(143, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:20:21'),
(144, 5, 'logout - User logged out', NULL, '2025-12-03 02:20:21'),
(145, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:20:24'),
(146, 5, 'logout - User logged out', NULL, '2025-12-03 02:20:24'),
(147, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:20:29'),
(148, 5, 'logout - User logged out', NULL, '2025-12-03 02:20:29'),
(149, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:20:35'),
(150, 5, 'logout - User logged out', NULL, '2025-12-03 02:27:49'),
(151, 8, 'login - User logged in: capthe1', NULL, '2025-12-03 02:27:58'),
(152, 8, 'logout - User logged out', NULL, '2025-12-03 02:28:34'),
(153, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:28:37'),
(154, 5, 'logout - User logged out', NULL, '2025-12-03 02:36:52'),
(155, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:36:55'),
(156, 5, 'logout - User logged out', NULL, '2025-12-03 02:42:42'),
(157, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:42:44'),
(158, 5, 'logout - User logged out', NULL, '2025-12-03 02:49:21'),
(159, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:49:23'),
(160, 5, 'logout - User logged out', NULL, '2025-12-03 02:50:46'),
(161, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:50:49'),
(162, 5, 'logout - User logged out', NULL, '2025-12-03 02:59:44'),
(163, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 02:59:48'),
(164, 5, 'logout - User logged out', NULL, '2025-12-03 03:35:38'),
(165, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 03:35:41'),
(166, 5, 'logout - User logged out', NULL, '2025-12-03 03:55:47'),
(167, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 03:55:52'),
(168, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 04:01:15'),
(169, 5, 'logout - User logged out', NULL, '2025-12-03 04:16:07'),
(170, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 04:16:09'),
(171, 5, 'logout - User logged out', NULL, '2025-12-03 04:21:37'),
(172, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 04:21:39'),
(173, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 13:03:16'),
(174, 5, 'logout - User logged out', NULL, '2025-12-03 13:13:06'),
(175, 8, 'login - User logged in: capthe1', NULL, '2025-12-03 13:13:14'),
(176, 8, 'delete_reader - Deleted reader id=4 (Tuan Anh) by user_id=8', NULL, '2025-12-03 13:13:51'),
(177, 8, 'logout - User logged out', NULL, '2025-12-03 13:14:05'),
(178, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 13:14:08'),
(179, 5, 'add_borrow - Borrow book_id=17 reader_id=2', NULL, '2025-12-03 13:20:32'),
(180, 5, 'logout - User logged out', NULL, '2025-12-03 13:23:18'),
(181, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 13:23:29'),
(182, 5, 'logout - User logged out', NULL, '2025-12-03 13:35:07'),
(183, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 13:35:09'),
(184, 5, 'logout - User logged out', NULL, '2025-12-03 14:29:44'),
(185, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 14:29:46'),
(186, 5, 'logout - User logged out', NULL, '2025-12-03 14:36:59'),
(187, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 14:37:01'),
(188, 5, 'logout - User logged out', NULL, '2025-12-03 14:52:38'),
(189, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 14:52:43'),
(190, 5, 'logout - User logged out', NULL, '2025-12-03 16:50:07'),
(191, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 16:50:20'),
(192, 5, 'logout - User logged out', NULL, '2025-12-03 16:50:28'),
(193, 8, 'login - User logged in: capthe1', NULL, '2025-12-03 16:50:37'),
(194, 8, 'logout - User logged out', NULL, '2025-12-03 17:52:24'),
(195, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 17:52:26'),
(196, 5, 'logout - User logged out', NULL, '2025-12-03 17:52:29'),
(197, 8, 'login - User logged in: capthe1', NULL, '2025-12-03 17:52:36'),
(198, 8, 'logout - User logged out', NULL, '2025-12-03 17:52:45'),
(199, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 17:52:58'),
(200, 5, 'logout - User logged out', NULL, '2025-12-03 17:59:24'),
(201, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 18:01:47'),
(202, 5, 'add_borrow - Borrow book_id=17 reader_id=2', NULL, '2025-12-03 18:02:30'),
(203, 5, 'logout - User logged out', NULL, '2025-12-03 18:35:53'),
(204, 8, 'login - User logged in: capthe1', NULL, '2025-12-03 18:35:59'),
(205, 8, 'logout - User logged out', NULL, '2025-12-03 18:36:05'),
(206, 5, 'login - User logged in: thuthu', NULL, '2025-12-03 18:49:58'),
(207, 5, 'logout - User logged out', NULL, '2025-12-03 18:50:00'),
(208, 8, 'login - User logged in: capthe1', NULL, '2025-12-03 18:50:07'),
(209, 8, 'logout - User logged out', NULL, '2025-12-03 18:50:09'),
(210, 10, 'login - User logged in: thukho', NULL, '2025-12-03 19:12:49'),
(211, 10, 'logout - User logged out', NULL, '2025-12-03 19:17:44'),
(212, 10, 'login - User logged in: thukho', NULL, '2025-12-03 19:17:51'),
(213, 10, 'logout - User logged out', NULL, '2025-12-04 03:01:23'),
(214, 10, 'login - User logged in: thukho', NULL, '2025-12-04 03:02:36'),
(215, 10, 'logout - User logged out', NULL, '2025-12-04 03:06:16'),
(216, 8, 'login - User logged in: capthe1', NULL, '2025-12-04 03:06:26'),
(217, 8, 'logout - User logged out', NULL, '2025-12-04 03:06:33'),
(218, 10, 'login - User logged in: thukho', NULL, '2025-12-04 03:12:12'),
(219, 10, 'logout - User logged out', NULL, '2025-12-04 03:13:37'),
(220, 5, 'login - User logged in: thuthu', NULL, '2025-12-04 03:13:40'),
(221, 5, 'logout - User logged out', NULL, '2025-12-04 03:27:19'),
(222, 11, 'login - User logged in: taivu', NULL, '2025-12-04 03:48:01'),
(223, 11, 'logout - User logged out', NULL, '2025-12-04 04:12:29'),
(224, 5, 'login - User logged in: thuthu', NULL, '2025-12-04 04:12:32'),
(225, 5, 'logout - User logged out', NULL, '2025-12-04 04:12:34'),
(226, 11, 'login - User logged in: taivu', NULL, '2025-12-04 04:12:45'),
(227, 11, 'logout - User logged out', NULL, '2025-12-04 06:04:17'),
(228, 11, 'login - User logged in: taivu', NULL, '2025-12-04 06:04:21'),
(229, 11, 'logout - User logged out', NULL, '2025-12-04 06:42:32'),
(230, 5, 'login - User logged in: thuthu', NULL, '2025-12-04 06:42:36'),
(231, 5, 'logout - User logged out', NULL, '2025-12-04 06:44:33'),
(232, 11, 'login - User logged in: taivu', NULL, '2025-12-04 06:44:37'),
(233, 11, 'logout - User logged out', NULL, '2025-12-04 06:44:48'),
(234, 11, 'login - User logged in: taivu', NULL, '2025-12-04 06:44:50'),
(235, 11, 'logout - User logged out', NULL, '2025-12-04 06:50:54'),
(236, 5, 'login - User logged in: thuthu', NULL, '2025-12-04 06:50:57'),
(237, 5, 'add_borrow - Borrow book_id=16 reader_id=5', NULL, '2025-12-04 07:05:53'),
(238, 5, 'login - User logged in: thuthu', NULL, '2025-12-04 14:22:06'),
(239, 5, 'logout - User logged out', NULL, '2025-12-04 15:01:15'),
(240, 11, 'login - User logged in: taivu', NULL, '2025-12-04 15:01:23'),
(241, 11, 'logout - User logged out', NULL, '2025-12-04 15:01:30'),
(242, 8, 'login - User logged in: capthe1', NULL, '2025-12-04 16:27:00'),
(243, 5, 'login - User logged in: thuthu', NULL, '2025-12-05 15:11:22'),
(244, 5, 'logout - User logged out', NULL, '2025-12-05 15:11:31'),
(245, 8, 'login - User logged in: capthe1', NULL, '2025-12-05 15:11:40'),
(246, 8, 'logout - User logged out', NULL, '2025-12-05 15:31:48'),
(247, 10, 'login - User logged in: thukho', NULL, '2025-12-05 15:31:59'),
(248, 10, 'logout - User logged out', NULL, '2025-12-05 15:32:38'),
(249, 5, 'login - User logged in: thuthu', NULL, '2025-12-05 15:32:45'),
(250, 5, 'logout - User logged out', NULL, '2025-12-05 18:33:41'),
(251, 5, 'login - User logged in: thuthu', NULL, '2025-12-05 18:35:01'),
(252, 5, 'login - User logged in: thuthu', NULL, '2025-12-06 03:05:53'),
(253, 5, 'add_borrow - Borrow book_id=16 reader_id=2', NULL, '2025-12-06 03:06:27'),
(254, 8, 'login - User logged in: capthe1', NULL, '2025-12-06 15:43:00'),
(255, 5, 'login - User logged in: thuthu', NULL, '2025-12-10 12:58:22'),
(256, 5, 'logout - User logged out', NULL, '2025-12-10 13:08:00'),
(257, 5, 'login - User logged in: thuthu', NULL, '2025-12-10 13:09:35'),
(258, 5, 'logout - User logged out', NULL, '2025-12-10 13:10:18'),
(259, 8, 'login - User logged in: capthe1', NULL, '2025-12-10 13:10:22'),
(260, 8, 'logout - User logged out', NULL, '2025-12-10 13:10:27'),
(261, 10, 'login - User logged in: thukho', NULL, '2025-12-10 13:10:35'),
(262, 10, 'logout - User logged out', NULL, '2025-12-10 13:11:35'),
(263, 8, 'login - User logged in: capthe1', NULL, '2025-12-10 13:11:40'),
(264, 8, 'logout - User logged out', NULL, '2025-12-10 13:11:45'),
(265, 5, 'login - User logged in: thuthu', NULL, '2025-12-10 13:11:49'),
(266, 5, 'logout - User logged out', NULL, '2025-12-10 13:15:08'),
(267, 8, 'login - User logged in: capthe1', NULL, '2025-12-10 13:15:11'),
(268, 8, 'logout - User logged out', NULL, '2025-12-10 13:15:15'),
(269, 10, 'login - User logged in: thukho', NULL, '2025-12-10 13:15:19'),
(270, 10, 'logout - User logged out', NULL, '2025-12-10 13:53:51'),
(271, 5, 'login - User logged in: thuthu', NULL, '2025-12-10 13:53:56'),
(272, 5, 'logout - User logged out', NULL, '2025-12-10 13:53:58'),
(273, 8, 'login - User logged in: capthe1', NULL, '2025-12-10 13:54:01'),
(274, 8, 'logout - User logged out', NULL, '2025-12-10 13:54:27'),
(275, 5, 'login - User logged in: thuthu', NULL, '2025-12-10 13:54:30'),
(276, 5, 'logout - User logged out', NULL, '2025-12-10 14:14:47'),
(277, 8, 'login - User logged in: capthe1', NULL, '2025-12-10 14:14:50'),
(278, 8, 'logout - User logged out', NULL, '2025-12-10 14:14:54'),
(279, 10, 'login - User logged in: thukho', NULL, '2025-12-10 14:15:00'),
(280, 10, 'logout - User logged out', NULL, '2025-12-10 14:57:19'),
(281, 5, 'login - User logged in: thuthu', NULL, '2025-12-10 14:57:23'),
(282, 5, 'logout - User logged out', NULL, '2025-12-10 15:04:05'),
(283, 5, 'login - User logged in: thuthu', NULL, '2025-12-10 15:04:08'),
(284, 5, 'logout - User logged out', NULL, '2025-12-10 15:47:25'),
(285, 8, 'login - User logged in: capthe1', NULL, '2025-12-10 15:47:28');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `publisher` varchar(255) DEFAULT NULL,
  `publish_year` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `location` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `cover` varchar(255) DEFAULT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `total` int(11) NOT NULL DEFAULT 0,
  `available` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `code`, `title`, `author`, `description`, `publisher`, `publish_year`, `category_id`, `quantity`, `location`, `created_at`, `cover`, `isbn`, `total`, `available`) VALUES
(16, 'DRPN', 'Sách - Đất Rừng Phương Nam  4.8  5 đánh giá', 'Nhà văn Đoàn Giỏi (1925 - 1989)', NULL, NULL, NULL, 2, 0, NULL, '2025-11-27 02:12:55', 'book_6927b3a77350b.jpg', NULL, 16, 14),
(17, 'DM1', 'Sách - Dế Mèn Phiêu Lưu Ký (tái bản 2023)', 'Tô Hoài', NULL, NULL, NULL, 2, 0, NULL, '2025-11-27 02:13:30', 'book_6927b3ca25780.jpg', NULL, 18, 16);

-- --------------------------------------------------------

--
-- Table structure for table `borrow`
--

CREATE TABLE `borrow` (
  `id` int(11) NOT NULL,
  `reader_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `book_id` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('dang_muon','da_tra','qua_han') DEFAULT 'dang_muon',
  `fine` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow`
--

INSERT INTO `borrow` (`id`, `reader_id`, `user_id`, `book_id`, `borrow_date`, `due_date`, `return_date`, `status`, `fine`, `created_at`) VALUES
(4, 2, 5, 17, '2025-12-03', '2026-01-15', NULL, 'dang_muon', 0.00, '2025-12-03 13:20:32'),
(5, 2, 5, 17, '2025-12-03', '2026-01-16', NULL, 'dang_muon', 0.00, '2025-12-03 18:02:30'),
(6, 5, 5, 16, '2025-12-04', '2026-01-15', NULL, 'dang_muon', 0.00, '2025-12-04 07:05:53'),
(7, 2, 5, 16, '2025-12-06', '2025-12-06', NULL, 'dang_muon', 0.00, '2025-12-06 03:06:27');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `code`, `name`) VALUES
(1, 'T001', 'Khoa học'),
(2, 'T002', 'Văn học'),
(3, 'T003', 'Công nghệ');

-- --------------------------------------------------------

--
-- Table structure for table `fee_receipts`
--

CREATE TABLE `fee_receipts` (
  `id` int(11) NOT NULL,
  `reader_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL COMMENT 'Người lập/thu tiền (Thủ thư/Tài vụ)',
  `amount` int(11) NOT NULL DEFAULT 0,
  `reason` varchar(255) NOT NULL COMMENT 'Lý do thu (VD: Phạt quá hạn, Phí thẻ)',
  `related_borrow_id` int(11) DEFAULT NULL COMMENT 'ID phiếu mượn nếu là tiền phạt',
  `receipt_date` date NOT NULL COMMENT 'Ngày lập phiếu thu',
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_receipts`
--

INSERT INTO `fee_receipts` (`id`, `reader_id`, `user_id`, `amount`, `reason`, `related_borrow_id`, `receipt_date`, `note`, `created_at`) VALUES
(5, 2, 10, 100000000, 'ghcgcgchg,fvkh', NULL, '2025-12-01', '', '2025-12-01 14:31:15'),
(6, 2, 10, 100000000, 'ghcccghchg', NULL, '2025-12-01', '', '2025-12-01 14:31:39'),
(7, 2, 10, 100000000, 'ghcccghc0hhhhhhhh', NULL, '2025-12-01', '', '2025-12-01 14:33:44'),
(8, 2, 10, 2147483647, 'ghcccghc0hhhhhhhh', NULL, '2025-12-01', '', '2025-12-01 14:35:48'),
(9, 2, 10, 123455, 'ggg', NULL, '2025-12-01', '', '2025-12-01 14:36:15');

-- --------------------------------------------------------

--
-- Table structure for table `readers`
--

CREATE TABLE `readers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `fullname` varchar(200) NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('Nam','Nữ','Khác') DEFAULT 'Nam',
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `readers`
--

INSERT INTO `readers` (`id`, `name`, `code`, `fullname`, `dob`, `gender`, `phone`, `email`, `address`, `created_at`) VALUES
(2, '', NULL, 'vu dinh', NULL, 'Nam', '0337804594', 'dinhvanvu1562005@gmail.com', NULL, '2025-11-27 02:00:00'),
(5, '', '3', 'huyen', '2025-12-25', 'Nam', '654646', 'jhfhyj@gmail.com', 'hanoi', '2025-12-01 15:34:48'),
(6, '', 'hậu', 'Lê Đức Hậu', '2025-12-31', 'Nam', '', 'leduchau123@gmail.com', 'hanoi', '2025-12-01 15:42:09');

-- --------------------------------------------------------

--
-- Table structure for table `reader_cards`
--

CREATE TABLE `reader_cards` (
  `id` int(11) NOT NULL,
  `reader_id` int(11) NOT NULL,
  `issued_date` date NOT NULL COMMENT 'Ngày thẻ được cấp/kích hoạt',
  `expiry_date` date NOT NULL COMMENT 'Ngày thẻ hết hạn',
  `duration_months` int(11) NOT NULL COMMENT 'Thời gian hiệu lực tính bằng tháng',
  `benefit_plan` varchar(100) DEFAULT 'Standard' COMMENT 'Gói lợi ích của thẻ',
  `card_status` enum('active','expired','locked') DEFAULT 'active',
  `created_by_user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reader_cards`
--

INSERT INTO `reader_cards` (`id`, `reader_id`, `issued_date`, `expiry_date`, `duration_months`, `benefit_plan`, `card_status`, `created_by_user_id`, `created_at`) VALUES
(1, 2, '2025-12-03', '2025-12-24', 0, 'Standard', 'active', NULL, '2025-12-01 15:28:14'),
(3, 5, '2025-12-01', '2026-12-01', 12, 'Standard', 'active', 10, '2025-12-01 15:35:22'),
(4, 6, '2025-12-01', '2026-12-01', 12, 'Standard', 'active', 10, '2025-12-01 15:42:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `role` enum('thukho','capthe','thuthu','taivu') DEFAULT NULL,
  `status` enum('active','locked') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `phone`, `password`, `fullname`, `role`, `status`, `created_at`) VALUES
(1, '', NULL, NULL, '$2y$10$7E3iZEKjUvlEjM0GpYug0e7aRzAsyybG9l6NQOPGzUBXKDl8hxW3y', 'Quản trị viên', '', 'active', '2025-11-10 12:19:00'),
(4, 'admin', NULL, NULL, '$2y$10$JwuheJdP8O4anp.KyTagdOd2Vy5G73.B9CbZ2yiU9FsD87Fe2mFqG', 'Admin', '', 'active', '2025-11-11 06:39:56'),
(5, 'thuthu', NULL, '0337804597', '$2y$10$wWPB8Llz9Lb0QtNbd889ZuosqgwLRTUWygW1WMFrYFfIrPFK36IEG', 'Thủ thư', 'thuthu', 'active', '2025-11-26 09:49:24'),
(8, 'capthe1', NULL, NULL, '$2y$10$Y6z1QHdTvFsIdRa6EabSqe4H/thKC/lqqhWtA20vX1f2pnXlv5mhq', 'Nhân viên cấp thẻ', 'capthe', 'active', '2025-11-27 05:05:25'),
(10, 'thukho', '', '', '$2y$10$S8l.pSHZYKKsMFr5IJAvauJL89pzsisx/MWih.7EELxyOOS8xf/3e', 'Thủ kho', 'thukho', 'active', '2025-11-29 15:54:40'),
(11, 'taivu', NULL, NULL, '$2y$10$.cznoUVsaMdy8pLDoQW/4upNrJr/qh66CzUgCxepEAzmntbB8nhaC', 'Tài vụ', 'taivu', 'active', '2025-12-04 03:44:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `borrow`
--
ALTER TABLE `borrow`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reader_id` (`reader_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `fk_borrow_user` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `fee_receipts`
--
ALTER TABLE `fee_receipts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reader_id` (`reader_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `related_borrow_id` (`related_borrow_id`);

--
-- Indexes for table `readers`
--
ALTER TABLE `readers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `reader_cards`
--
ALTER TABLE `reader_cards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reader_id` (`reader_id`),
  ADD KEY `fk_card_creator` (`created_by_user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=286;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `borrow`
--
ALTER TABLE `borrow`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fee_receipts`
--
ALTER TABLE `fee_receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `readers`
--
ALTER TABLE `readers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reader_cards`
--
ALTER TABLE `reader_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD CONSTRAINT `audit_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `borrow`
--
ALTER TABLE `borrow`
  ADD CONSTRAINT `borrow_ibfk_1` FOREIGN KEY (`reader_id`) REFERENCES `readers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `borrow_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_borrow_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `fee_receipts`
--
ALTER TABLE `fee_receipts`
  ADD CONSTRAINT `fk_receipt_borrow` FOREIGN KEY (`related_borrow_id`) REFERENCES `borrow` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_receipt_reader` FOREIGN KEY (`reader_id`) REFERENCES `readers` (`id`),
  ADD CONSTRAINT `fk_receipt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reader_cards`
--
ALTER TABLE `reader_cards`
  ADD CONSTRAINT `fk_card_creator` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_card_reader` FOREIGN KEY (`reader_id`) REFERENCES `readers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
