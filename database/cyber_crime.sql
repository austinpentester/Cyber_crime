-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 01, 2025 at 02:09 PM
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
-- Database: `cyber_crime`
--

-- --------------------------------------------------------

--
-- Table structure for table `accused_data`
--

CREATE TABLE `accused_data` (
  `id` int(30) NOT NULL,
  `record_id` int(32) DEFAULT NULL,
  `accused_name` varchar(255) DEFAULT NULL,
  `arrested_place` varchar(255) DEFAULT NULL,
  `arrested_Date` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `passport` text DEFAULT NULL,
  `timestamp` datetime(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accused_data`
--

INSERT INTO `accused_data` (`id`, `record_id`, `accused_name`, `arrested_place`, `arrested_Date`, `address`, `image`, `passport`, `timestamp`) VALUES
(10, 25, 'Test hello world', 'world', '2025-01-05', 'test hello worrld', 'uploads/1664952265558.jpeg', 'qwerwgnunu', '2025-01-05 19:55:38.308700');

-- --------------------------------------------------------

--
-- Table structure for table `acc_numbers`
--

CREATE TABLE `acc_numbers` (
  `id` int(32) NOT NULL,
  `acc_number` varchar(255) DEFAULT NULL,
  `record_id` int(32) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `bank_name` varchar(200) DEFAULT NULL,
  `ifsc_code` varchar(100) DEFAULT NULL,
  `branch_Name` varchar(255) DEFAULT NULL,
  `account_holder` varchar(255) DEFAULT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `amount` varchar(255) DEFAULT NULL,
  `transaction_date` date DEFAULT NULL,
  `rrn` varchar(255) DEFAULT NULL,
  `to_address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `acc_numbers`
--

INSERT INTO `acc_numbers` (`id`, `acc_number`, `record_id`, `slug`, `bank_name`, `ifsc_code`, `branch_Name`, `account_holder`, `timestamp`, `amount`, `transaction_date`, `rrn`, `to_address`) VALUES
(10, '858756858755', 24, 'account_number', 'hello', 'kuviu3', 'kebfiueb7', 'hello', '2024-11-11 19:58:43.176650', NULL, NULL, NULL, NULL),
(11, '858756858755', 24, 'account_number', 'iugiugiu', 'iugiug', 'iugui', 't87ttigi', '2024-11-11 19:58:57.271192', NULL, NULL, NULL, NULL),
(14, '98779887987987', 30, 'account_number', 'IOB', 'IOOPPBJB6464', 'vadakan kulam', 'helllooo', '2024-11-13 19:07:21.890319', NULL, NULL, NULL, NULL),
(15, '1010010101', 30, 'account_number', 'IOB', 'JHVU6644', 'Vadakankulam', 'Austin', '2024-12-15 17:02:09.831895', NULL, NULL, NULL, NULL),
(22, '79878979797', 25, 'account_number', '4', '98489984949849', 'india', 'Austin', '2024-12-18 18:32:13.639752', '500', '2024-12-19', '97977987979797', 'Hello Text some 1'),
(24, '465465444', 26, 'account_number', '1', 'IUBIBUIBUI765578', 'Indian', 'Austin', '2024-12-18 18:43:04.552024', '700', '2024-12-19', '98498489489', NULL),
(25, '54646545489465', 26, 'account_number', '1', '365566365', 'Vadakankulam', 'Arun', '2024-12-22 09:07:49.716291', '5000', '2024-12-18', '984984', NULL),
(26, '7987987987987987', 26, 'account_number', '3', '9444948HVUYVU', 'test', 'Tamil', '2024-12-22 09:08:47.422096', '98797', '2024-12-25', '8848948494', NULL),
(27, '7587578877', 33, 'account_number', '1', '5875875875478', 'jyfuyfjh', 'Austinb', '2025-01-04 14:18:57.796854', '156464', '2025-01-30', '6486096857', NULL),
(28, '098779896969', 25, 'account_number', '4', '8888888878', 'Test', 'test', '2025-01-23 18:16:40.445215', '79869889', '2025-01-24', '651566', 'test account number'),
(29, '454545454545', 35, 'account_number', '1', 'IFSC34444', 'Branch Kuluthurai', 'John', '2025-01-26 05:48:56.317272', '987987987', '2025-01-27', '987987978897', '12 Kelipakam Bank \r\nArasu maruthuvamanai opp, Vadakan kulam'),
(30, '79709907009097', 35, 'account_number', '3', 'IFSC34444', 'evrbvrbrtb', '43353534534535', '2025-01-26 05:49:58.388273', '87987', '2025-01-26', '79879879', 'oioububuibboonvounwr owuneo cwreou vovnosdv ovnwe ovnow vrovnw econwev koin wroirnvj sdvn  ');

-- --------------------------------------------------------

--
-- Table structure for table `add_application`
--

CREATE TABLE `add_application` (
  `id` int(100) NOT NULL,
  `social_media` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_application`
--

INSERT INTO `add_application` (`id`, `social_media`) VALUES
(2, 'FaceBook'),
(4, 'Whatsapp'),
(10, 'Snapchat'),
(15, 'Epay'),
(16, 'Gpay'),
(17, 'Phone Pay'),
(18, 'Telgram'),
(19, 'Skipe'),
(20, 'oiehgoieng');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(100) NOT NULL,
  `status` int(6) NOT NULL DEFAULT 0,
  `district` varchar(255) NOT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `status`, `district`, `timestamp`, `updated_at`) VALUES
(16, 'admin@admin.com', '123', 1, '29', '2024-07-27 15:44:54.359616', '2024-11-13 18:49:00.273910'),
(27, 'austin@gmail.com', '123', 1, '38', '2024-11-15 18:00:28.595541', '2024-11-15 18:00:28.595541'),
(28, 'covai@covai.com', '123', 1, '4', '2024-12-14 18:15:56.491241', '2024-12-14 18:15:56.491241');

-- --------------------------------------------------------

--
-- Table structure for table `bank_names`
--

CREATE TABLE `bank_names` (
  `id` int(32) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `timestamp` datetime(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank_names`
--

INSERT INTO `bank_names` (`id`, `bank_name`, `timestamp`) VALUES
(1, 'State Bank Of India', '2024-12-08 22:01:28.499100'),
(3, 'TMB', '2024-12-08 22:02:01.547936'),
(4, 'Austin Bank Of India', '2024-12-08 22:02:17.002708');

-- --------------------------------------------------------

--
-- Table structure for table `beneficiary_request`
--

CREATE TABLE `beneficiary_request` (
  `id` int(32) NOT NULL,
  `record_id` int(32) NOT NULL,
  `form_account_number` varchar(255) NOT NULL,
  `ifsc_code` varchar(255) DEFAULT NULL,
  `to_account` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `amount` varchar(255) DEFAULT NULL,
  `mode_of_transfer` int(32) DEFAULT NULL,
  `is_track` int(5) NOT NULL DEFAULT 1,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beneficiary_request`
--

INSERT INTO `beneficiary_request` (`id`, `record_id`, `form_account_number`, `ifsc_code`, `to_account`, `transaction_id`, `date`, `amount`, `mode_of_transfer`, `is_track`, `timestamp`, `updated_at`) VALUES
(8, 27, '7657775887578', '875875875', '8587587', '87587587', '2024-11-14', '9849849849', 1, 1, '2025-01-04 15:22:12.428010', '2025-01-04 15:22:12.428010'),
(9, 27, '65858578787587', '5875875875', '858758758', '875875875', '2024-11-20', '8755768758', 2, 1, '2025-01-04 15:22:12.428010', '2025-01-04 15:22:12.428010'),
(10, 27, '988978998797987', '77897dbu', 'austin@upi.com', '87897987897987', '2024-11-20', '10000', 2, 1, '2025-01-04 15:22:12.428010', '2025-01-04 15:22:12.428010'),
(11, 27, '98907070979', '070979076958GF', 'some@upi.com', '875875875', '2024-11-13', '10000', 1, 1, '2025-01-04 15:22:12.428010', '2025-01-04 15:22:12.428010'),
(12, 26, '97979877', '97979777', '98789789789', '9879797', '2025-01-02', '8789798798987', 1, 1, '2025-01-04 15:22:12.428010', '2025-01-04 15:22:12.428010'),
(13, 26, '6985896236', 'IFCSCodeIIII', '46t874523745', 'JYVYFHBKUDBJ', '2025-01-26', '200', 2, 1, '2025-01-26 11:16:12.591733', '2025-01-26 11:16:12.591733');

-- --------------------------------------------------------

--
-- Table structure for table `complint_type`
--

CREATE TABLE `complint_type` (
  `id` int(26) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complint_type`
--

INSERT INTO `complint_type` (`id`, `name`, `slug`, `timestamp`) VALUES
(1, 'Financial', 'financial', '2024-11-03 11:45:10'),
(2, 'Non Financial', 'non_financial', '2024-11-03 11:45:10'),
(3, 'Social Media', 'social_media', '2024-11-03 11:45:53');

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` int(11) NOT NULL,
  `district_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `district_name`) VALUES
(1, 'Ariyalur'),
(2, 'Chengalpattu'),
(3, 'Chennai'),
(4, 'Coimbatore'),
(5, 'Cuddalore'),
(6, 'Dharmapuri'),
(7, 'Dindigul'),
(8, 'Erode'),
(9, 'Kallakurichi'),
(10, 'Kancheepuram'),
(11, 'Karur'),
(12, 'Krishnagiri'),
(13, 'Madurai'),
(14, 'Mayiladuthurai'),
(15, 'Nagapattinam'),
(16, 'Namakkal'),
(17, 'Nilgiris'),
(18, 'Perambalur'),
(19, 'Pudukkottai'),
(20, 'Ramanathapuram'),
(21, 'Ranipet'),
(22, 'Salem'),
(23, 'Sivagangai'),
(24, 'Tenkasi'),
(25, 'Thanjavur'),
(26, 'Theni'),
(27, 'Thoothukudi'),
(28, 'Tiruchirappalli'),
(29, 'Tirunelveli'),
(30, 'Tirupathur'),
(31, 'Tiruppur'),
(32, 'Tiruvallur'),
(33, 'Tiruvannamalai'),
(34, 'Tiruvarur'),
(35, 'Vellore'),
(36, 'Viluppuram'),
(37, 'Virudhunagar'),
(38, 'Kanyakumari');

-- --------------------------------------------------------

--
-- Table structure for table `key_informations`
--

CREATE TABLE `key_informations` (
  `id` int(32) NOT NULL,
  `record_id` int(32) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `key_value` varchar(255) NOT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `key_informations`
--

INSERT INTO `key_informations` (`id`, `record_id`, `slug`, `key_value`, `timestamp`) VALUES
(39, 24, 'number', '9629765171', '2024-11-10 21:14:38.169017'),
(54, 24, 'number', '87687576467', '2024-11-10 21:32:39.330583'),
(55, 24, 'number', '6864986489', '2024-11-10 21:32:49.545310'),
(56, 24, 'number', '46398696435', '2024-11-10 21:36:24.454269'),
(57, 24, 'number', '68493686895', '2024-11-10 21:37:28.111438'),
(58, 24, 'number', '68493686895', '2024-11-10 21:39:57.060891'),
(59, 24, 'upi', 'dfubgiudbfuiv', '2024-11-10 21:40:06.388016'),
(67, 24, 'upi', 'fsefsfd', '2024-11-10 21:45:50.658427'),
(71, 24, 'sms_header', 'sms', '2024-11-10 21:47:19.022762'),
(72, 24, 'sms_header', 'sms', '2024-11-10 21:47:21.776238'),
(73, 24, 'email', 'austin@gmail.com', '2024-11-10 21:47:34.589303'),
(74, 24, 'email', 'austin@gmail.com', '2024-11-10 21:47:36.785112'),
(75, 24, 'domain', 'austin@gmail.com', '2024-11-10 21:47:40.867574'),
(76, 24, 'domain', 'austin@gmail.com', '2024-11-10 21:47:42.627850'),
(77, 24, 'imei', 'austin@gmail.com', '2024-11-10 21:47:46.408695'),
(78, 24, 'imei', 'austin@gmail.com', '2024-11-10 21:47:48.652136'),
(79, 24, 'number', '9629765171', '2024-11-11 19:31:21.482572'),
(82, 25, 'number', '9629765171', '2024-11-11 19:31:58.236481'),
(83, 24, 'upi', 'fsefsfd', '2024-11-11 19:33:26.935275'),
(84, 25, 'upi', 'fsefsfd', '2024-11-11 19:33:35.200233'),
(85, 27, 'number', '9629765171', '2024-11-12 17:12:17.462037'),
(86, 27, 'number', '9879879879', '2024-11-12 17:12:33.183376'),
(87, 27, 'email', 'austin@gmail.com', '2024-11-12 17:12:40.254883'),
(88, 27, 'email', 'austin@gmail.com', '2024-11-12 17:13:02.922208'),
(89, 27, 'number', '9629765171', '2024-11-12 17:13:41.426810'),
(90, 30, 'number', '987987987987', '2024-11-13 19:06:59.502095'),
(91, 30, 'upi', 'test@gyuwfyu', '2024-11-13 19:07:32.022446'),
(92, 30, 'email', 'austin@gmail.com', '2024-11-13 19:07:38.259829'),
(93, 30, 'domain', 'clovion.com\\\'', '2024-11-13 19:07:48.555505'),
(94, 24, 'number', '758758', '2024-11-17 17:28:11.284451'),
(95, 34, 'number', '3132323232', '2024-12-14 19:34:56.622573'),
(96, 35, 'domain', 'test@gmail.con', '2025-01-26 05:46:07.303418'),
(97, 35, 'imei', '98798798797', '2025-01-26 05:46:50.046868'),
(98, 35, 'number', '979879879', '2025-01-26 05:47:08.028068'),
(99, 35, 'sms_header', 'SMS Header One', '2025-01-26 05:50:27.241919');

-- --------------------------------------------------------

--
-- Table structure for table `payment_mode`
--

CREATE TABLE `payment_mode` (
  `id` int(32) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_mode`
--

INSERT INTO `payment_mode` (`id`, `slug`, `name`) VALUES
(1, 'g_pay', 'G Pay'),
(2, 'phone_pay', 'Phone Pay');

-- --------------------------------------------------------

--
-- Table structure for table `public_access`
--

CREATE TABLE `public_access` (
  `id` int(30) NOT NULL,
  `record_id` int(30) NOT NULL,
  `token` text DEFAULT NULL,
  `status` int(5) NOT NULL DEFAULT 0,
  `expiry` datetime(6) DEFAULT NULL,
  `created_at` datetime(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` datetime(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `public_access`
--

INSERT INTO `public_access` (`id`, `record_id`, `token`, `status`, `expiry`, `created_at`, `updated_at`) VALUES
(25, 24, 'OTkzOTIw', 1, '2024-12-08 18:31:00.000000', '2024-12-07 23:01:01.000138', '2024-12-07 23:01:08.882726'),
(26, 24, 'NjE1MDc3', 1, '2024-12-08 18:31:08.000000', '2024-12-07 23:01:08.904491', '2024-12-07 23:01:31.234898'),
(27, 24, 'NjQ5NzYz', 1, '2024-12-08 18:31:31.000000', '2024-12-07 23:01:31.241671', '2024-12-07 23:02:30.721962'),
(28, 24, 'NDIzMTg1', 1, '2024-12-08 18:32:30.000000', '2024-12-07 23:02:30.726298', '2024-12-07 23:02:44.052441'),
(29, 24, 'NjA3NDEy', 1, '2024-12-08 18:32:44.000000', '2024-12-07 23:02:44.060372', '2024-12-07 23:10:18.453416'),
(30, 24, 'NDgzNjUy', 1, '2024-12-08 18:40:18.000000', '2024-12-07 23:10:18.457336', '2024-12-07 23:14:04.476757'),
(31, 24, 'NDEwNzIy', 1, '2024-12-08 18:44:04.000000', '2024-12-07 23:14:04.482851', '2024-12-07 23:18:00.115043'),
(32, 24, 'MTAwNTg0', 0, '2024-12-08 18:48:00.000000', '2024-12-07 23:18:00.120053', '2024-12-07 23:18:00.120053'),
(33, 25, 'Nzk1OTYy', 1, '2024-12-08 18:57:06.000000', '2024-12-07 23:27:06.056200', '2024-12-21 21:32:39.477337'),
(34, 26, 'NDU4OTA5', 0, '2024-12-09 09:43:39.000000', '2024-12-08 14:13:39.907352', '2024-12-08 14:13:39.907352'),
(35, 34, 'NDg1OTQ1', 0, '2024-12-15 20:33:05.000000', '2024-12-15 01:03:05.551789', '2024-12-15 01:03:05.551789'),
(36, 30, 'NTgyMTIy', 0, '2024-12-16 09:38:54.000000', '2024-12-15 14:08:54.650848', '2024-12-15 14:08:54.650848'),
(37, 25, 'ODk5OTg5', 0, '2024-12-22 17:02:39.000000', '2024-12-21 21:32:39.483658', '2024-12-21 21:32:39.483658');

-- --------------------------------------------------------

--
-- Table structure for table `record`
--

CREATE TABLE `record` (
  `id` int(10) NOT NULL,
  `user_id` int(10) DEFAULT NULL,
  `case_type` varchar(255) NOT NULL,
  `case_no` int(10) DEFAULT NULL,
  `ncrp_no` int(10) DEFAULT NULL,
  `date_of_Occurance` date DEFAULT NULL,
  `place_of_Occurance` varchar(255) DEFAULT NULL,
  `dir` date DEFAULT NULL,
  `complint_type` int(10) DEFAULT NULL,
  `sub_type` int(10) DEFAULT NULL,
  `money_lost` varchar(255) DEFAULT NULL,
  `year_of_recod` varchar(255) DEFAULT NULL,
  `action_taken` varchar(255) DEFAULT NULL,
  `district` int(10) DEFAULT NULL,
  `copy_csr` int(11) NOT NULL DEFAULT 0,
  `closed_date` date DEFAULT NULL,
  `is_active` int(10) NOT NULL DEFAULT 1,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `record`
--

INSERT INTO `record` (`id`, `user_id`, `case_type`, `case_no`, `ncrp_no`, `date_of_Occurance`, `place_of_Occurance`, `dir`, `complint_type`, `sub_type`, `money_lost`, `year_of_recod`, `action_taken`, `district`, `copy_csr`, `closed_date`, `is_active`, `timestamp`, `updated_at`) VALUES
(24, 3, 'fir', 85885, 2147483647, '2024-11-13', 'instagram', '2024-11-21', 1, 10, '', '2024', 'closed', 29, 1, NULL, 1, '2024-11-10 21:11:32.272078', '2025-01-01 18:01:11.435892'),
(25, 3, 'fir', 8888888, 2147483647, '2024-11-19', 'facebook', '2024-11-19', 2, 7, '', '2024', NULL, 29, 1, NULL, 1, '2024-11-10 21:12:09.473678', '2025-01-01 18:01:36.758203'),
(26, 3, 'fir', 987, 2147483647, '2024-11-13', 'instagram', '2024-11-13', 1, 7, '', '2024', NULL, 29, 0, NULL, 1, '2024-11-12 17:10:51.166106', '2024-11-12 17:10:51.166106'),
(27, 3, 'csr', 654654, 2147483647, '2024-11-29', 'facebook', '2024-11-12', 2, 10, '', '2024', NULL, 29, 0, NULL, 1, '2024-11-12 17:11:32.867585', '2024-11-13 18:13:33.678703'),
(30, 3, 'fir', 987987, 2147483647, '2024-11-11', 'facebook', '2024-11-14', 2, 10, '', '2024', NULL, 29, 0, NULL, 1, '2024-11-13 19:04:41.787677', '2024-11-13 19:04:41.787677'),
(31, 3, 'fir', 0, 2147483647, '2024-12-19', 'facebook', '2025-01-09', 1, 7, '467', '2024', NULL, 29, 1, NULL, 1, '2024-12-01 01:26:07.860913', '2025-01-01 18:05:31.230013'),
(32, 3, 'fir', 2587, 2147483647, '2024-12-12', 'instagram', '2024-12-25', 1, 4, '5000', '2024', NULL, 29, 0, NULL, 1, '2024-12-08 16:46:08.677119', '2024-12-08 16:46:08.677119'),
(33, 3, 'fir', 4508, 2147483647, '2024-12-24', 'faceboook', '2024-12-25', 2, 6, '', '2024', NULL, 29, 0, NULL, 1, '2024-12-08 16:47:20.756625', '2024-12-08 16:47:20.756625'),
(34, 10, 'fir', 321, 2147483647, '2024-12-17', 'offline', '2024-12-16', 1, 6, '1000000', '2024', NULL, 4, 0, NULL, 1, '2024-12-14 19:10:10.567534', '2024-12-14 19:10:10.567534'),
(35, 3, 'fir', 8976, 1234567890, '2025-01-27', 'instagram', '2025-01-27', 2, 6, '', '2025', NULL, 29, 0, NULL, 1, '2025-01-26 05:37:07.166142', '2025-01-26 05:37:07.166142');

-- --------------------------------------------------------

--
-- Table structure for table `session`
--

CREATE TABLE `session` (
  `id` int(255) NOT NULL,
  `userId` varchar(255) NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `time` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `expiry` varchar(255) NOT NULL,
  `active` int(12) NOT NULL DEFAULT 1,
  `role` varchar(50) NOT NULL,
  `district` varchar(50) DEFAULT NULL,
  `ipv4` varchar(250) DEFAULT NULL,
  `ipv6` varchar(250) DEFAULT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `session`
--

INSERT INTO `session` (`id`, `userId`, `session_token`, `time`, `expiry`, `active`, `role`, `district`, `ipv4`, `ipv6`, `timestamp`, `updated_at`) VALUES
(1, '16', 'NTI3OTAw', '2024-07-27 15:57:37.256120', '2024-09-25 17:57:37', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-27 15:57:37.256120', '2024-08-01 08:28:03.397513'),
(2, '16', 'NzUxNjQ4', '2024-07-27 19:04:12.629591', '2024-09-25 21:04:12', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-27 19:04:12.629591', '2024-07-27 22:17:40.874805'),
(3, '3', 'NzQ0OTY5', '2024-07-27 19:20:34.351658', '2024-09-25 21:20:34', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-27 19:20:34.351658', '2024-07-27 22:17:40.874805'),
(4, '16', 'Njk4MDMy', '2024-07-27 19:50:03.560517', '2024-09-25 21:50:03', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-27 19:50:03.560517', '2024-07-27 22:17:40.874805'),
(5, '1', 'NjMzMTg0', '2024-07-27 19:52:46.732036', '2024-09-25 21:52:46', 0, 'super_admin', 'ALL', NULL, NULL, '2024-07-27 19:52:46.732036', '2024-07-27 22:17:40.874805'),
(6, '16', 'Njg2NDUx', '2024-07-27 20:03:30.966994', '2024-09-25 22:03:30', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-27 20:03:30.966994', '2024-07-27 22:17:40.874805'),
(7, '1', 'ODkwNzIy', '2024-07-27 20:24:45.184798', '2024-09-25 22:24:45', 0, 'super_admin', 'ALL', NULL, NULL, '2024-07-27 20:24:45.184798', '2024-07-27 22:17:40.874805'),
(8, '3', 'MTM2NDA5', '2024-07-27 20:30:34.778084', '2024-09-25 22:30:34', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-27 20:30:34.778084', '2024-07-27 22:17:40.874805'),
(9, '3', 'MzI1ODY0', '2024-07-27 20:45:20.655465', '2024-09-25 22:45:20', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-27 20:45:20.655465', '2024-07-27 22:17:40.874805'),
(10, '16', 'MTI5NDEz', '2024-07-27 20:52:17.328139', '2024-09-25 22:52:17', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-27 20:52:17.328139', '2024-07-27 22:17:40.874805'),
(11, '16', 'NjAxNjY3', '2024-07-27 20:54:40.008968', '2024-09-25 22:54:40', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-27 20:54:40.008968', '2024-07-27 22:17:40.874805'),
(12, '3', 'MjE4NTYw', '2024-07-27 21:02:03.297949', '2024-09-25 23:02:03', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-27 21:02:03.297949', '2024-07-27 22:17:40.874805'),
(13, '16', 'NTk3OTMz', '2024-07-27 21:03:33.234956', '2024-09-25 23:03:33', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-27 21:03:33.234956', '2024-07-27 22:17:40.874805'),
(14, '1', 'Mzg5NjEy', '2024-07-27 21:08:23.241568', '2024-09-25 23:08:23', 0, 'super_admin', 'ALL', NULL, NULL, '2024-07-27 21:08:23.241568', '2024-07-27 22:17:40.874805'),
(15, '3', 'OTkxNzE1', '2024-07-27 21:13:22.054758', '2024-09-25 23:13:22', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-27 21:13:22.054758', '2024-07-27 22:17:40.874805'),
(16, '3', 'ODM2NTE3', '2024-07-27 21:13:46.903839', '2024-09-25 23:13:46', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-27 21:13:46.903839', '2024-07-27 22:17:40.874805'),
(17, '17', 'NDU0NjI3', '2024-07-27 21:25:50.947843', '2024-09-25 23:25:50', 0, 'admin', 'Kanyakumari', NULL, NULL, '2024-07-27 21:25:50.947843', '2024-07-27 22:17:40.874805'),
(18, '6', 'MTg1ODI3', '2024-07-27 21:30:57.836179', '2024-09-25 23:30:57', 0, 'user', 'Kanyakumari', NULL, NULL, '2024-07-27 21:30:57.836179', '2024-07-27 22:17:40.874805'),
(19, '17', 'ODU4NTkx', '2024-07-27 21:44:57.899544', '2024-09-25 23:44:57', 0, 'admin', 'Kanyakumari', NULL, NULL, '2024-07-27 21:44:57.899544', '2024-07-27 22:17:40.874805'),
(20, '1', 'OTE1NzY4', '2024-07-27 21:46:36.366517', '2024-09-25 23:46:36', 0, 'super_admin', 'ALL', NULL, NULL, '2024-07-27 21:46:36.366517', '2024-07-27 22:17:40.874805'),
(21, '3', 'NzE3NjY1', '2024-07-27 21:48:38.133288', '2024-09-25 23:48:38', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-27 21:48:38.133288', '2024-07-27 22:17:40.874805'),
(22, '16', 'Mjk1Nzc4', '2024-07-27 21:57:13.774707', '2024-09-25 23:57:13', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-27 21:57:13.774707', '2024-07-27 22:17:40.874805'),
(23, '1', 'OTk4OTM1', '2024-07-27 22:10:00.071629', '2024-09-26 00:10:00', 0, 'super_admin', 'ALL', NULL, NULL, '2024-07-27 22:10:00.071629', '2024-07-27 22:37:08.485406'),
(24, '16', 'NTcyOTAz', '2024-07-27 22:37:25.728886', '2024-09-26 00:37:25', 1, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-27 22:37:25.728886', '2024-07-27 22:37:25.728886'),
(25, '16', 'NDY2OTAy', '2024-07-28 09:54:52.202577', '2024-09-26 11:54:52', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-07-28 09:54:52.202577', '2024-07-28 10:11:19.197856'),
(26, '3', 'MjYzNzQ3', '2024-07-28 10:11:41.766559', '2024-09-26 12:11:41', 1, 'user', 'Tirunelveli', NULL, NULL, '2024-07-28 10:11:41.766559', '2024-07-28 10:11:41.766559'),
(27, '3', 'NzQ0NTYz', '2024-07-28 17:33:19.271672', '2024-09-26 19:33:19', 1, 'user', 'Tirunelveli', NULL, NULL, '2024-07-28 17:33:19.271672', '2024-07-28 17:33:19.271672'),
(28, '3', 'NzQ5NDIy', '2024-07-31 10:19:42.186656', '2024-09-29 12:19:42', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-31 10:19:42.186656', '2024-07-31 11:51:35.101277'),
(29, '3', 'Njg3Nzk4', '2024-07-31 12:44:12.406503', '2024-09-29 14:44:12', 1, 'user', 'Tirunelveli', NULL, NULL, '2024-07-31 12:44:12.406503', '2024-07-31 12:44:12.406503'),
(30, '3', 'NDc1ODAy', '2024-07-31 16:18:52.208285', '2024-09-29 18:18:52', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-31 16:18:52.208285', '2024-07-31 18:20:32.405925'),
(31, '3', 'NTY0MTg1', '2024-07-31 18:25:30.740069', '2024-09-29 20:25:30', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-07-31 18:25:30.740069', '2024-07-31 18:26:18.518482'),
(32, '16', 'NTM5MDMy', '2024-08-01 08:23:17.631187', '2024-09-30 10:23:17', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-08-01 08:23:17.631187', '2024-08-01 08:23:17.664875'),
(33, '16', 'MzY0OTMz', '2024-08-01 08:23:39.877402', '2024-09-30 10:23:39', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-08-01 08:23:39.877402', '2024-08-01 08:23:39.943585'),
(34, '16', 'ODA1MzQw', '2024-08-01 08:24:02.369943', '2024-09-30 10:24:02', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-08-01 08:24:02.369943', '2024-08-01 08:24:02.410165'),
(35, '17', 'NjUxNDMx', '2024-08-01 08:24:35.848799', '2024-09-30 10:24:35', 0, 'admin', 'Kanyakumari', NULL, NULL, '2024-08-01 08:24:35.848799', '2024-08-01 08:24:35.906008'),
(36, '1', 'ODM2Njg4', '2024-08-01 08:26:26.693886', '2024-09-30 10:26:26', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-01 08:26:26.693886', '2024-08-01 08:26:26.745360'),
(37, '1', 'OTIyNzk0', '2024-08-01 08:27:37.178566', '2024-09-30 10:27:37', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-01 08:27:37.178566', '2024-08-01 08:27:37.220959'),
(38, '1', 'NDk0Nzcw', '2024-08-01 08:28:37.493083', '2024-09-30 10:28:37', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-01 08:28:37.493083', '2024-08-01 08:28:37.533994'),
(39, '1', 'MjU5Mzk3', '2024-08-01 08:29:42.061387', '2024-09-30 10:29:42', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-01 08:29:42.061387', '2024-08-01 08:29:42.090206'),
(40, '1', 'NzExMzU5', '2024-08-01 08:30:42.887338', '2024-09-30 10:30:42', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-01 08:30:42.887338', '2024-08-01 08:31:52.635992'),
(41, '1', 'NTMzMDI5', '2024-08-01 08:32:00.953343', '2024-09-30 10:32:00', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-01 08:32:00.953343', '2024-08-01 11:37:38.783644'),
(42, '16', 'NjE1Njgx', '2024-08-01 11:37:59.744030', '2024-09-30 13:37:59', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-08-01 11:37:59.744030', '2024-08-01 11:38:12.334929'),
(43, '1', 'ODY0MzQ4', '2024-08-01 11:39:05.885196', '2024-09-30 13:39:05', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-01 11:39:05.885196', '2024-08-01 12:00:20.716856'),
(44, '3', 'ODgyODQ0', '2024-08-01 12:41:22.373803', '2024-09-30 14:41:22', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-08-01 12:41:22.373803', '2024-08-01 12:42:40.879509'),
(45, '6', 'MzA1NTQy', '2024-08-01 12:43:08.267031', '2024-09-30 14:43:08', 0, 'user', 'Kanyakumari', NULL, NULL, '2024-08-01 12:43:08.267031', '2024-08-01 12:44:22.644670'),
(46, '3', 'MjE4NjMz', '2024-08-01 14:53:10.530231', '2024-09-30 16:53:10', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-08-01 14:53:10.530231', '2024-08-01 14:55:04.958379'),
(47, '1', 'MzA2NDA2', '2024-08-01 16:29:07.847672', '2024-09-30 18:29:07', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-01 16:29:07.847672', '2024-08-01 16:46:34.851039'),
(48, '21', 'Mjg0MDk4', '2024-08-01 16:47:09.072150', '2024-09-30 18:47:09', 0, 'admin', 'Coimbatore', NULL, NULL, '2024-08-01 16:47:09.072150', '2024-08-01 16:52:29.735625'),
(49, '3', 'MTU1Nzgx', '2024-08-01 16:53:00.569782', '2024-09-30 18:53:00', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-08-01 16:53:00.569782', '2024-08-01 17:15:09.261363'),
(50, '16', 'NzkzMzEz', '2024-08-01 19:29:22.282881', '2024-09-30 21:29:22', 0, 'admin', 'Tirunelveli', NULL, NULL, '2024-08-01 19:29:22.282881', '2024-08-01 19:54:59.537844'),
(51, '1', 'ODA5Njc5', '2024-08-04 05:52:29.589117', '2024-10-03 07:52:29', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-04 05:52:29.589117', '2024-08-04 05:57:13.872103'),
(52, '22', 'NzgyODU4', '2024-08-04 05:57:42.908874', '2024-10-03 07:57:42', 0, 'admin', 'Chennai', NULL, NULL, '2024-08-04 05:57:42.908874', '2024-08-04 06:02:11.979607'),
(53, '7', 'MTE2ODg2', '2024-08-04 06:01:25.062680', '2024-10-03 08:01:25', 0, 'user', 'Chennai', NULL, NULL, '2024-08-04 06:01:25.062680', '2024-08-04 06:14:45.966342'),
(54, '1', 'MTY2MDkx', '2024-08-04 06:03:00.973218', '2024-10-03 08:03:00', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-04 06:03:00.973218', '2024-08-04 06:06:13.473307'),
(55, '3', 'MTY2MDEx', '2024-08-04 06:14:56.402614', '2024-10-03 08:14:56', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-08-04 06:14:56.402614', '2024-08-04 06:24:36.959215'),
(56, '1', 'MjIyMjg1', '2024-08-04 06:19:08.634635', '2024-10-03 08:19:08', 0, 'super_admin', 'ALL', NULL, NULL, '2024-08-04 06:19:08.634635', '2024-08-04 13:20:33.004498'),
(57, '22', 'Nzk3OTk2', '2024-08-04 06:24:58.547810', '2024-10-03 08:24:58', 0, 'admin', 'Chennai', NULL, NULL, '2024-08-04 06:24:58.547810', '2024-08-04 06:25:28.938577'),
(58, '3', 'MjkyOTEx', '2024-08-04 13:20:55.147765', '2024-10-03 15:20:55', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-08-04 13:20:55.147765', '2024-08-04 14:26:02.655843'),
(59, '3', 'MjEzMDQz', '2024-08-06 18:12:29.490157', '2024-10-05 20:12:29', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-08-06 18:12:29.490157', '2024-08-07 18:01:27.708261'),
(60, '3', 'NTkzNDYy', '2024-08-07 19:16:05.200648', '2024-10-06 21:16:05', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-08-07 19:16:05.200648', '2024-08-07 20:13:22.706190'),
(61, '3', 'NDQwMTYx', '2024-08-10 19:45:04.676788', '2024-10-09 21:45:04', 0, 'user', 'Tirunelveli', NULL, NULL, '2024-08-10 19:45:04.676788', '2024-08-10 19:48:54.278710'),
(62, '3', 'OTU5MDM5', '2024-08-10 21:03:48.687331', '2024-10-09 23:03:48', 0, 'user', 'Tirunelveli', '223.182.228.150', '2401:4900:4ace:311f:5c0:5d64:a40a:7e47', '2024-08-10 21:03:48.687331', '2024-08-10 21:05:38.605875'),
(63, '16', 'NTI3MDI1', '2024-08-10 21:08:34.201953', '2024-10-09 23:08:34', 0, 'admin', 'Tirunelveli', '', '', '2024-08-10 21:08:34.201953', '2024-08-10 21:09:58.893314'),
(64, '16', 'NzM5NzMw', '2024-08-10 21:10:14.288109', '2024-10-09 23:10:14', 0, 'admin', 'Tirunelveli', '223.182.228.150', '2401:4900:4ace:311f:5c0:5d64:a40a:7e47', '2024-08-10 21:10:14.288109', '2024-08-10 21:10:38.806896'),
(65, '1', 'NDQ4MTY3', '2024-08-10 21:13:37.016167', '2024-10-09 23:13:37', 0, 'super_admin', 'ALL', '223.182.228.150', '2401:4900:4ace:311f:5c0:5d64:a40a:7e47', '2024-08-10 21:13:37.016167', '2024-08-10 21:15:52.536053'),
(66, '1', 'OTk3OTUy', '2024-08-10 21:16:23.553100', '2024-10-09 23:16:23', 0, 'super_admin', 'ALL', '223.182.228.150', '2401:4900:4ace:311f:5c0:5d64:a40a:7e47', '2024-08-10 21:16:23.553100', '2024-08-10 21:18:50.085030'),
(67, '1', 'ODU2NDIx', '2024-08-11 09:01:58.196134', '2024-10-10 11:01:58', 0, 'super_admin', 'ALL', '223.182.228.150', '2401:4900:4ace:311f:9ce3:e8b:ad36:baa3', '2024-08-11 09:01:58.196134', '2024-08-11 09:07:25.332472'),
(68, '16', 'MjkwNjc1', '2024-08-11 09:07:47.947474', '2024-10-10 11:07:47', 0, 'admin', 'Tirunelveli', '223.182.228.150', '2401:4900:4ace:311f:9ce3:e8b:ad36:baa3', '2024-08-11 09:07:47.947474', '2024-08-11 09:10:02.157716'),
(69, '1', 'ODk3MzU3', '2024-08-11 09:10:26.724195', '2024-10-10 11:10:26', 0, 'super_admin', 'ALL', '223.182.228.150', '2401:4900:4ace:311f:9ce3:e8b:ad36:baa3', '2024-08-11 09:10:26.724195', '2024-08-11 09:10:43.689895'),
(70, '3', 'MzEyMzcy', '2024-08-11 09:34:44.125525', '2024-10-10 11:34:44', 0, 'user', 'Tirunelveli', '223.182.228.150', '2401:4900:4ace:311f:9ce3:e8b:ad36:baa3', '2024-08-11 09:34:44.125525', '2024-08-11 09:54:56.156959'),
(71, '3', 'ODg2OTg4', '2024-08-11 10:05:25.068803', '2024-10-10 12:05:25', 0, 'user', 'Tirunelveli', '223.182.228.150', '2401:4900:4ace:311f:9ce3:e8b:ad36:baa3', '2024-08-11 10:05:25.068803', '2024-08-11 10:06:43.891893'),
(72, '1', 'ODkzNDQw', '2024-08-11 10:07:30.203151', '2024-10-10 12:07:30', 0, 'super_admin', 'ALL', '223.182.228.150', '2401:4900:4ace:311f:9ce3:e8b:ad36:baa3', '2024-08-11 10:07:30.203151', '2024-08-11 10:28:51.882996'),
(73, '16', 'MzY1NzEy', '2024-08-11 10:31:57.376956', '2024-10-10 12:31:57', 0, 'admin', 'Tirunelveli', '223.182.228.150', '2401:4900:4ace:311f:9ce3:e8b:ad36:baa3', '2024-08-11 10:31:57.376956', '2024-08-11 10:40:22.781320'),
(74, '3', 'MjEwOTYw', '2024-08-18 05:31:06.741787', '2024-10-17 07:31:06', 0, 'user', 'Tirunelveli', '27.62.41.250', '2401:4900:2310:de28:48aa:75aa:4620:de18', '2024-08-18 05:31:06.741787', '2024-08-18 05:42:39.078128'),
(75, '16', 'ODA0MjQ5', '2024-08-18 05:42:58.605398', '2024-10-17 07:42:58', 0, 'admin', 'Tirunelveli', '27.62.41.250', '2401:4900:2310:de28:48aa:75aa:4620:de18', '2024-08-18 05:42:58.605398', '2024-08-18 05:45:50.268600'),
(76, '1', 'MTMyMDI5', '2024-08-18 05:46:06.174675', '2024-10-17 07:46:06', 0, 'super_admin', 'ALL', '27.62.41.250', '2401:4900:2310:de28:48aa:75aa:4620:de18', '2024-08-18 05:46:06.174675', '2024-08-18 05:48:20.890630'),
(77, '3', 'ODc0ODAy', '2024-08-20 19:19:16.947386', '2024-10-19 21:19:16', 0, 'user', 'Tirunelveli', '117.249.137.49', '', '2024-08-20 19:19:16.947386', '2024-08-20 19:31:37.417818'),
(78, '16', 'OTEzODk0', '2024-08-20 19:31:50.571261', '2024-10-19 21:31:50', 0, 'admin', 'Tirunelveli', '117.249.137.49', '', '2024-08-20 19:31:50.571261', '2024-08-20 19:32:36.856008'),
(79, '1', 'MTMxODYw', '2024-08-20 19:33:19.809018', '2024-10-19 21:33:19', 0, 'super_admin', 'ALL', '117.249.137.49', '', '2024-08-20 19:33:19.809018', '2024-08-20 19:34:06.216003'),
(80, '3', 'MzcyMTkx', '2024-08-24 15:22:03.169451', '2024-10-23 17:22:03', 0, 'user', 'Tirunelveli', '117.209.237.73', '', '2024-08-24 15:22:03.169451', '2024-08-24 16:56:24.187910'),
(81, '3', 'NTQ0NTQx', '2024-08-24 16:56:44.474615', '2024-10-23 18:56:44', 0, 'user', 'Tirunelveli', '117.209.237.73', '', '2024-08-24 16:56:44.474615', '2024-08-25 09:11:29.143697'),
(82, '16', 'NjM5OTUw', '2024-08-25 09:19:13.981683', '2024-10-24 11:19:13', 0, 'admin', 'Tirunelveli', '223.181.244.67', '2401:4900:4a93:a8f4:705a:3a8:1512:60fe', '2024-08-25 09:19:13.981683', '2024-08-25 09:19:42.017772'),
(83, '1', 'OTI0MjU1', '2024-08-25 09:19:57.963808', '2024-10-24 11:19:57', 0, 'super_admin', 'ALL', '223.181.244.67', '2401:4900:4a93:a8f4:705a:3a8:1512:60fe', '2024-08-25 09:19:57.963808', '2024-08-25 09:20:49.725419'),
(84, '3', 'NTA0MDc4', '2024-08-27 16:48:31.592534', '2024-10-26 18:48:31', 0, 'user', 'Tirunelveli', '117.249.172.123', '', '2024-08-27 16:48:31.592534', '2024-08-27 16:52:19.222141'),
(85, '16', 'OTAzMjQ5', '2024-08-27 16:52:37.371991', '2024-10-26 18:52:37', 0, 'admin', 'Tirunelveli', '117.249.172.123', '', '2024-08-27 16:52:37.371991', '2024-08-27 16:53:33.459931'),
(86, '1', 'NTU4ODU5', '2024-08-27 16:53:55.786811', '2024-10-26 18:53:55', 0, 'super_admin', 'ALL', '117.249.172.123', '', '2024-08-27 16:53:55.786811', '2024-08-27 16:54:49.421910'),
(87, '3', 'MjA3OTEx', '2024-08-30 17:21:43.045035', '2024-10-29 18:21:43', 0, 'user', 'Tirunelveli', '117.209.192.162', '', '2024-08-30 17:21:43.045035', '2024-08-30 17:49:09.249911'),
(88, '16', 'NjQ5MjUz', '2024-08-30 17:49:38.053391', '2024-10-29 18:49:38', 0, 'admin', 'Tirunelveli', '117.209.146.7', '', '2024-08-30 17:49:38.053391', '2024-08-30 17:50:39.895641'),
(89, '1', 'MTMwNzI1', '2024-08-30 17:51:01.362209', '2024-10-29 18:51:01', 0, 'super_admin', 'ALL', '117.209.146.7', '', '2024-08-30 17:51:01.362209', '2024-08-30 17:52:26.676695'),
(90, '1', 'Nzk1MjE2', '2024-08-30 18:01:01.546965', '2024-10-29 19:01:01', 0, 'super_admin', 'ALL', '117.209.176.162', '', '2024-08-30 18:01:01.546965', '2024-08-30 19:32:22.163444'),
(91, '16', 'MTE1MDAy', '2024-08-30 19:32:41.004819', '2024-10-29 20:32:41', 0, 'admin', 'Tirunelveli', '117.209.192.162', '', '2024-08-30 19:32:41.004819', '2024-08-30 19:38:58.762087'),
(92, '3', 'ODI2MTY2', '2024-08-30 19:40:18.616224', '2024-10-29 20:40:18', 0, 'user', 'Tirunelveli', '117.209.192.162', '', '2024-08-30 19:40:18.616224', '2024-08-30 20:11:41.480716'),
(93, '3', 'NjIwMTk3', '2024-08-31 03:21:30.541544', '2024-10-30 04:21:30', 0, 'user', 'Tirunelveli', '117.209.146.7', '', '2024-08-31 03:21:30.541544', '2024-08-31 04:44:29.428617'),
(94, '16', 'MzA4NjU4', '2024-08-31 12:10:14.094750', '2024-10-30 13:10:14', 1, 'admin', 'Tirunelveli', '117.219.218.243', '', '2024-08-31 12:10:14.094750', '2024-08-31 12:10:14.094750'),
(95, '16', 'OTU4NzYw', '2024-09-01 12:48:03.906781', '2024-10-31 13:48:03', 0, 'admin', 'Tirunelveli', '', '', '2024-09-01 12:48:03.906781', '2024-09-01 12:48:20.679408'),
(96, '16', 'NzczMDU1', '2024-09-01 12:48:59.382785', '2024-10-31 13:48:59', 0, 'admin', 'Tirunelveli', '', '', '2024-09-01 12:48:59.382785', '2024-09-01 12:53:13.464793'),
(97, '3', 'NTgxMzIz', '2024-09-01 13:04:21.678391', '2024-10-31 14:04:21', 0, 'user', 'Tirunelveli', '117.246.74.11', '', '2024-09-01 13:04:21.678391', '2024-09-01 13:05:43.246789'),
(98, '1', 'ODE2MDM4', '2024-09-01 13:06:18.772365', '2024-10-31 14:06:18', 0, 'super_admin', 'ALL', '117.246.74.11', '', '2024-09-01 13:06:18.772365', '2024-09-01 13:07:31.578473'),
(99, '16', 'NzQyMjg2', '2024-09-01 13:08:25.234411', '2024-10-31 14:08:25', 0, 'admin', 'Tirunelveli', '117.246.74.11', '', '2024-09-01 13:08:25.234411', '2024-09-01 13:12:04.957780'),
(100, '1', 'NzI2NDEw', '2024-09-01 13:12:40.861227', '2024-10-31 14:12:40', 0, 'super_admin', 'ALL', '117.246.74.11', '', '2024-09-01 13:12:40.861227', '2024-09-01 13:32:54.117394'),
(101, '16', 'MjQ5NzMx', '2024-09-01 16:11:52.016039', '2024-10-31 17:11:52', 0, 'admin', 'Tirunelveli', '106.211.241.48', '2401:4900:4838:91cf:bcb7:41d7:ef0d:920a', '2024-09-01 16:11:52.016039', '2024-09-01 16:12:49.267092'),
(102, '1', 'ODU5ODI0', '2024-09-01 16:13:10.343406', '2024-10-31 17:13:10', 0, 'super_admin', 'ALL', '106.211.241.48', '2401:4900:4838:91cf:bcb7:41d7:ef0d:920a', '2024-09-01 16:13:10.343406', '2024-09-01 17:17:00.895762'),
(103, '3', 'ODY0MDI0', '2024-09-01 17:17:21.660243', '2024-10-31 18:17:21', 0, 'user', 'Tirunelveli', '106.211.241.48', '2401:4900:4838:91cf:bcb7:41d7:ef0d:920a', '2024-09-01 17:17:21.660243', '2024-09-01 17:32:51.031403'),
(104, '3', 'ODk0Njk4', '2024-09-02 17:26:19.395578', '2024-11-01 18:26:19', 0, 'user', 'Tirunelveli', '117.246.84.0', '', '2024-09-02 17:26:19.395578', '2024-09-02 17:33:53.168687'),
(105, '16', 'NDU0Mzky', '2024-09-03 18:16:48.507891', '2024-11-02 19:16:48', 0, 'admin', 'Tirunelveli', '117.249.156.44', '', '2024-09-03 18:16:48.507891', '2024-09-03 19:07:13.217497'),
(106, '3', 'ODE0MzIy', '2024-09-03 19:07:30.098707', '2024-11-02 20:07:30', 0, 'user', 'Tirunelveli', '117.249.196.115', '', '2024-09-03 19:07:30.098707', '2024-09-14 06:01:56.283559'),
(107, '3', 'NjAwNTcx', '2024-09-14 06:02:30.640331', '2024-11-13 07:02:30', 0, 'user', 'Tirunelveli', '223.181.239.93', '2401:4900:173e:3a4e:f8e9:f182:b964:5fe9', '2024-09-14 06:02:30.640331', '2024-09-14 06:28:32.662022'),
(108, '16', 'ODU1MzE0', '2024-09-14 06:29:21.817022', '2024-11-13 07:29:21', 0, 'admin', 'Tirunelveli', '223.181.239.93', '2401:4900:173e:3a4e:f41f:c112:dbc6:814f', '2024-09-14 06:29:21.817022', '2024-09-14 06:32:09.115597'),
(109, '1', 'NTMyNTcw', '2024-09-14 06:32:23.774637', '2024-11-13 07:32:23', 0, 'super_admin', 'ALL', '223.181.239.93', '2401:4900:173e:3a4e:f41f:c112:dbc6:814f', '2024-09-14 06:32:23.774637', '2024-09-14 07:20:35.530527'),
(110, '3', 'MTQ0NTg1', '2024-09-14 07:21:08.851509', '2024-11-13 08:21:08', 0, 'user', 'Tirunelveli', '', '', '2024-09-14 07:21:08.851509', '2024-09-21 14:44:51.713981'),
(111, '3', 'OTM2NTI5', '2024-09-21 14:45:20.329211', '2024-11-20 15:45:20', 0, 'user', 'Tirunelveli', '223.185.201.209', '2401:4900:2626:b6de:d9a4:29f6:30f1:34dc', '2024-09-21 14:45:20.329211', '2024-09-21 14:47:41.643379'),
(112, '3', 'NjY2MTE3', '2024-09-21 14:47:48.177848', '2024-11-20 15:47:48', 0, 'user', 'Tirunelveli', '223.185.201.209', '2401:4900:2626:b6de:d9a4:29f6:30f1:34dc', '2024-09-21 14:47:48.177848', '2024-09-21 15:20:05.872545'),
(113, '3', 'Njg1NTA1', '2024-09-21 15:20:56.624097', '2024-11-20 16:20:56', 0, 'user', 'Tirunelveli', '223.185.201.209', '2401:4900:2626:b6de:d9a4:29f6:30f1:34dc', '2024-09-21 15:20:56.624097', '2024-09-22 10:07:27.824343'),
(114, '3', 'Njc4Mzk4', '2024-09-22 11:44:30.925175', '2024-11-21 12:44:30', 0, 'user', 'Tirunelveli', '106.198.19.113', '2401:4900:232e:c447:2c37:728e:a3f1:980d', '2024-09-22 11:44:30.925175', '2024-09-22 15:19:52.066336'),
(115, '3', 'ODUxMDQx', '2024-09-22 15:20:22.813570', '2024-11-21 16:20:22', 0, 'user', 'Tirunelveli', '106.197.37.212', '2401:4900:3389:edbe:245e:e98e:6385:ba4b', '2024-09-22 15:20:22.813570', '2024-09-29 11:33:47.583722'),
(116, '3', 'NTc3Nzkw', '2024-09-29 11:33:55.485618', '2024-11-28 12:33:55', 0, 'user', 'Tirunelveli', '106.211.209.32', '2401:4900:22c8:9031:71bb:a385:f730:b4cd', '2024-09-29 11:33:55.485618', '2024-09-29 17:39:31.957532'),
(117, '3', 'OTg5NTk1', '2024-09-29 17:39:36.329818', '2024-11-28 18:39:36', 0, 'user', 'Tirunelveli', '106.211.209.32', '2401:4900:22c8:9031:5b1:b1e4:5e3f:7c0', '2024-09-29 17:39:36.329818', '2024-10-02 05:34:06.000561'),
(118, '3', 'NTk1OTk4', '2024-10-02 05:34:14.626025', '2024-12-01 06:34:14', 0, 'user', 'Tirunelveli', '106.197.88.134', '2401:4900:6068:9c34:dd3b:903:d580:138f', '2024-10-02 05:34:14.626025', '2024-10-02 06:47:40.297977'),
(119, '16', 'MzU3MzI4', '2024-10-02 06:48:25.299299', '2024-12-01 07:48:25', 0, 'admin', 'Tirunelveli', '106.197.88.134', '2401:4900:6068:9c34:dd3b:903:d580:138f', '2024-10-02 06:48:25.299299', '2024-10-06 12:13:36.323318'),
(120, '16', 'NTI2Mjgw', '2024-10-02 08:50:01.678212', '2024-12-01 09:50:01', 1, 'admin', 'Tirunelveli', '106.197.88.134', '2401:4900:6068:9c34:dd3b:903:d580:138f', '2024-10-02 08:50:01.678212', '2024-10-02 08:50:01.678212'),
(121, '16', 'MjY1MTc0', '2024-10-06 12:13:47.111037', '2024-12-05 13:13:47', 0, 'admin', 'Tirunelveli', '106.221.24.132', '2401:4900:64f8:905a:c445:a02c:88b3:6e8a', '2024-10-06 12:13:47.111037', '2024-10-06 12:14:04.075263'),
(122, '1', 'MjI4MDAy', '2024-10-06 12:14:21.689087', '2024-12-05 13:14:21', 1, 'super_admin', 'ALL', '106.221.24.132', '2401:4900:64f8:905a:c445:a02c:88b3:6e8a', '2024-10-06 12:14:21.689087', '2024-10-06 12:14:21.689087'),
(123, '16', 'OTc5MDU5', '2024-10-12 11:32:05.226809', '2024-12-11 12:32:05', 1, 'admin', 'Tirunelveli', '106.222.116.79', '2401:4900:4c18:90d0:d57a:940c:d072:2cdd', '2024-10-12 11:32:05.226809', '2024-10-12 11:32:05.226809'),
(124, '3', 'NDU3NDI2', '2024-10-12 12:11:53.258598', '2024-12-11 13:11:53', 0, 'user', 'Tirunelveli', '106.222.116.79', '2401:4900:4c18:90d0:d57a:940c:d072:2cdd', '2024-10-12 12:11:53.258598', '2024-10-12 20:29:14.075572'),
(125, '3', 'NzU4Mzkx', '2024-10-12 20:29:19.914796', '2024-12-11 21:29:19', 0, 'user', 'Tirunelveli', '106.198.121.180', '2401:4900:4ac0:97df:edd5:ab76:4b62:f060', '2024-10-12 20:29:19.914796', '2024-10-13 07:55:07.890211'),
(126, '3', 'NzA1NDIz', '2024-10-13 07:55:13.511364', '2024-12-12 08:55:13', 0, 'user', 'Tirunelveli', '106.198.121.180', '2401:4900:4ac0:97df:493:993e:b6a2:9189', '2024-10-13 07:55:13.511364', '2024-10-13 15:05:01.423547'),
(127, '3', 'NDQ4ODE4', '2024-10-13 17:42:09.740408', '2024-12-12 18:42:09', 0, 'user', 'Tirunelveli', '106.198.121.180', '2401:4900:4ac0:97df:5001:682c:991f:b4ea', '2024-10-13 17:42:09.740408', '2024-10-13 17:42:13.790995'),
(128, '3', 'NTY2NjYz', '2024-10-13 17:43:47.747809', '2024-12-12 18:43:47', 0, 'user', 'Tirunelveli', '106.198.121.180', '2401:4900:4ac0:97df:5001:682c:991f:b4ea', '2024-10-13 17:43:47.747809', '2024-10-27 06:13:35.145669'),
(129, '3', 'MjI4NzA2', '2024-10-27 06:13:43.330491', '2024-12-26 07:13:43', 0, 'user', 'Tirunelveli', '106.222.116.66', '2401:4900:4c18:9f0d:c87e:7d7d:e077:53be', '2024-10-27 06:13:43.330491', '2024-10-29 04:55:24.418186'),
(130, '3', 'OTQ4Mjky', '2024-10-29 04:55:30.374353', '2024-12-28 05:55:30', 0, 'user', 'Tirunelveli', '223.185.200.156', '2401:4900:2623:69f8:e9a2:831e:96a:73fd', '2024-10-29 04:55:30.374353', '2024-10-30 14:07:23.525423'),
(131, '3', 'MjQyNzky', '2024-10-30 14:07:29.059971', '2024-12-29 15:07:29', 1, 'user', 'Tirunelveli', '223.182.212.224', '2401:4900:4ac8:1dd0:a117:f0dc:b657:62e7', '2024-10-30 14:07:29.059971', '2024-10-30 14:07:29.059971'),
(132, '3', 'OTQ4NzEx', '2024-10-31 06:18:01.865486', '2024-12-30 07:18:01', 1, 'user', 'Tirunelveli', '', '', '2024-10-31 06:18:01.865486', '2024-10-31 06:18:01.865486'),
(133, '3', 'OTUwMDkw', '2024-10-31 06:23:59.624150', '2024-12-30 07:23:59', 1, 'user', 'Tirunelveli', '', '', '2024-10-31 06:23:59.624150', '2024-10-31 06:23:59.624150'),
(134, '3', 'Mzk3ODk0', '2024-10-31 07:34:29.619967', '2024-12-30 08:34:29', 0, 'user', 'Tirunelveli', '106.217.17.40', '2401:4900:4848:9cba:e516:ef82:e2f8:7d32', '2024-10-31 07:34:29.619967', '2024-11-03 07:23:43.705910'),
(135, '3', 'MzYyNTA0', '2024-11-03 07:23:48.911253', '2025-01-02 08:23:48', 0, 'user', 'Tirunelveli', '223.185.195.193', '2401:4900:261c:ebc:19ca:100d:6a21:f3b0', '2024-11-03 07:23:48.911253', '2024-11-03 14:32:51.803243'),
(136, '3', 'NzQ1Nzc0', '2024-11-03 14:35:37.233689', '2025-01-02 15:35:37', 0, 'user', '29', '223.185.195.193', '2401:4900:261c:ebc:20ed:407f:8e0a:b6de', '2024-11-03 14:35:37.233689', '2024-11-03 16:21:25.851866'),
(137, '1', 'OTE0OTk2', '2024-11-03 16:21:46.159953', '2025-01-02 17:21:46', 0, 'super_admin', 'ALL', '223.185.195.193', '2401:4900:261c:ebc:20ed:407f:8e0a:b6de', '2024-11-03 16:21:46.159953', '2024-11-03 16:37:57.968139'),
(138, '3', 'NzEzNDYx', '2024-11-03 16:38:18.817195', '2025-01-02 17:38:18', 0, 'user', '29', '223.185.195.193', '2401:4900:261c:ebc:20ed:407f:8e0a:b6de', '2024-11-03 16:38:18.817195', '2024-11-09 09:32:17.772209'),
(139, '3', 'ODMwMzky', '2024-11-09 09:32:23.805838', '2025-01-08 10:32:23', 0, 'user', '29', '27.60.167.182', '2401:4900:9167:ce0b:1d6:f1b0:f3de:ff48', '2024-11-09 09:32:23.805838', '2024-11-09 12:36:15.789718'),
(140, '3', 'OTE5NDg4', '2024-11-09 12:36:23.207969', '2025-01-08 13:36:23', 0, 'user', '29', '27.60.167.182', '2401:4900:9167:ce0b:8d35:2dde:60ec:dbc4', '2024-11-09 12:36:23.207969', '2024-11-09 20:16:37.422957'),
(141, '16', 'NzM2ODY2', '2024-11-09 20:16:54.623541', '2025-01-08 21:16:54', 0, 'admin', 'Tirunelveli', '171.79.63.208', '2401:4900:7b72:3bdd:345f:c50d:1925:d80d', '2024-11-09 20:16:54.623541', '2024-11-09 20:17:26.587759'),
(142, '3', 'ODU0ODI2', '2024-11-10 05:27:19.378880', '2025-01-09 06:27:19', 0, 'user', '29', '', '', '2024-11-10 05:27:19.378880', '2024-11-10 10:14:46.539822'),
(143, '16', 'MjExNTk3', '2024-11-10 10:14:59.271015', '2025-01-09 11:14:59', 0, 'admin', 'Tirunelveli', '27.60.167.14', '2401:4900:67ab:3c9d:6005:79e5:8c50:b4e4', '2024-11-10 10:14:59.271015', '2024-11-10 10:19:48.539053'),
(144, '3', 'MzA5NTUx', '2024-11-10 10:19:58.725266', '2025-01-09 11:19:58', 0, 'user', '29', '27.60.167.14', '2401:4900:67ab:3c9d:6005:79e5:8c50:b4e4', '2024-11-10 10:19:58.725266', '2024-11-10 10:21:29.018608'),
(145, '3', 'NDY4ODcy', '2024-11-10 14:28:29.593010', '2025-01-09 15:28:29', 0, 'user', '29', '106.217.17.32', '2401:4900:4848:9ce0:8b6:b23f:c1f8:4203', '2024-11-10 14:28:29.593010', '2024-11-10 18:53:31.334527'),
(146, '1', 'MjA3NTky', '2024-11-10 18:53:44.240098', '2025-01-09 19:53:44', 0, 'super_admin', 'ALL', '106.217.17.32', '2401:4900:4848:9ce0:802:fc21:4560:c20c', '2024-11-10 18:53:44.240098', '2024-11-10 18:57:08.025941'),
(147, '3', 'MTE5MjYw', '2024-11-10 18:59:23.350675', '2025-01-09 19:59:23', 0, 'user', '29', '106.217.17.32', '2401:4900:4848:9ce0:802:fc21:4560:c20c', '2024-11-10 18:59:23.350675', '2024-11-10 19:03:41.068854'),
(148, '3', 'OTA1NDQz', '2024-11-10 19:03:47.743905', '2025-01-09 20:03:47', 0, 'user', '29', '106.217.17.32', '2401:4900:4848:9ce0:802:fc21:4560:c20c', '2024-11-10 19:03:47.743905', '2024-11-10 21:50:16.835886'),
(149, '3', 'MzQ2Mzk0', '2024-11-11 17:45:08.762075', '2025-01-10 18:45:08', 0, 'user', '29', '', '', '2024-11-11 17:45:08.762075', '2024-11-12 17:05:56.921098'),
(150, '3', 'NDEzNTk0', '2024-11-12 17:06:17.929511', '2025-01-11 18:06:17', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:7c38:b330:f29f:6fa5', '2024-11-12 17:06:17.929511', '2024-11-12 17:52:35.498755'),
(151, '1', 'NjQ1Mzg5', '2024-11-12 17:53:02.805386', '2025-01-11 18:53:02', 0, 'super_admin', 'ALL', '106.197.88.141', '2401:4900:6068:9ca6:7c38:b330:f29f:6fa5', '2024-11-12 17:53:02.805386', '2024-11-12 17:54:53.478540'),
(152, '3', 'MTgyNTYx', '2024-11-12 17:57:02.527367', '2025-01-11 18:57:02', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:7c38:b330:f29f:6fa5', '2024-11-12 17:57:02.527367', '2024-11-12 19:20:26.254725'),
(153, '3', 'Mzk5ODM3', '2024-11-13 17:11:22.408997', '2025-01-12 18:11:22', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:7c3c:ca23:ba35:32a8', '2024-11-13 17:11:22.408997', '2024-11-13 18:43:12.079161'),
(154, '16', 'NTI5MzUx', '2024-11-13 18:44:46.559958', '2025-01-12 19:44:46', 0, 'admin', 'Tirunelveli', '106.197.88.141', '2401:4900:6068:9ca6:7c3c:ca23:ba35:32a8', '2024-11-13 18:44:46.559958', '2024-11-13 18:49:08.772040'),
(155, '16', 'NzY5NDQ4', '2024-11-13 18:49:22.754888', '2025-01-12 19:49:22', 0, 'admin', '29', '106.197.88.141', '2401:4900:6068:9ca6:7c3c:ca23:ba35:32a8', '2024-11-13 18:49:22.754888', '2024-11-13 18:49:49.481050'),
(156, '3', 'MjI4Mjk2', '2024-11-13 18:50:06.409804', '2025-01-12 19:50:06', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:7c3c:ca23:ba35:32a8', '2024-11-13 18:50:06.409804', '2024-11-13 18:50:20.867248'),
(157, '9', 'NTE0OTc5', '2024-11-13 18:50:26.725833', '2025-01-12 19:50:26', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:7c3c:ca23:ba35:32a8', '2024-11-13 18:50:26.725833', '2024-11-13 18:51:34.495987'),
(158, '3', 'NTc5MjY3', '2024-11-13 18:51:44.487836', '2025-01-12 19:51:44', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:7c3c:ca23:ba35:32a8', '2024-11-13 18:51:44.487836', '2024-11-13 19:32:14.769731'),
(159, '3', 'NzE2Mzkw', '2024-11-14 17:32:05.887261', '2025-01-13 18:32:05', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:9816:944d:4c5e:bedc', '2024-11-14 17:32:05.887261', '2024-11-15 17:50:45.036919'),
(160, '3', 'NTA2ODQ0', '2024-11-15 17:50:55.090916', '2025-01-14 18:50:55', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:9806:ffd9:2419:f1ae', '2024-11-15 17:50:55.090916', '2024-11-15 17:52:33.905939'),
(161, '16', 'OTk1NDM1', '2024-11-15 17:52:45.109686', '2025-01-14 18:52:45', 0, 'admin', '29', '106.197.88.141', '2401:4900:6068:9ca6:9806:ffd9:2419:f1ae', '2024-11-15 17:52:45.109686', '2024-11-15 17:55:07.958229'),
(162, '1', 'ODcwMjYy', '2024-11-15 17:55:20.171052', '2025-01-14 18:55:20', 0, 'super_admin', 'ALL', '106.197.88.141', '2401:4900:6068:9ca6:9806:ffd9:2419:f1ae', '2024-11-15 17:55:20.171052', '2024-11-15 18:09:33.380477'),
(163, '3', 'MTk3NjM4', '2024-11-15 18:09:53.926130', '2025-01-14 19:09:53', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:9806:ffd9:2419:f1ae', '2024-11-15 18:09:53.926130', '2024-11-15 19:29:25.838263'),
(164, '3', 'NTUwMTI4', '2024-11-16 15:14:13.547209', '2025-01-15 16:14:13', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:ade7:cdac:1cd0:8fe3', '2024-11-16 15:14:13.547209', '2024-11-16 17:42:46.708074'),
(165, '1', 'NTc1OTcy', '2024-11-16 17:43:01.515667', '2025-01-15 18:43:01', 0, 'super_admin', 'ALL', '106.197.88.141', '2401:4900:6068:9ca6:ade7:cdac:1cd0:8fe3', '2024-11-16 17:43:01.515667', '2024-11-16 18:35:20.848667'),
(166, '16', 'NzI4NzQ5', '2024-11-16 18:35:50.710434', '2025-01-15 19:35:50', 0, 'admin', '29', '106.197.88.141', '2401:4900:6068:9ca6:ade7:cdac:1cd0:8fe3', '2024-11-16 18:35:50.710434', '2024-11-16 18:44:41.805770'),
(167, '3', 'MTQ2Mjc4', '2024-11-16 18:45:01.543788', '2025-01-15 19:45:01', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:ade7:cdac:1cd0:8fe3', '2024-11-16 18:45:01.543788', '2024-11-16 18:48:51.383580'),
(168, '3', 'OTA5MDQx', '2024-11-17 05:35:44.603232', '2025-01-16 06:35:44', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:20f3:6d3b:248e:cbd2', '2024-11-17 05:35:44.603232', '2024-11-17 09:27:44.221365'),
(169, '1', 'NTA2NjIx', '2024-11-17 09:28:13.796768', '2025-01-16 10:28:13', 0, 'super_admin', 'ALL', '106.197.88.141', '2401:4900:6068:9ca6:20f3:6d3b:248e:cbd2', '2024-11-17 09:28:13.796768', '2024-11-17 10:12:20.661347'),
(170, '3', 'MTAzOTM5', '2024-11-17 10:12:42.375891', '2025-01-16 11:12:42', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:20f3:6d3b:248e:cbd2', '2024-11-17 10:12:42.375891', '2024-11-17 10:17:19.056243'),
(171, '3', 'ODAzMzgz', '2024-11-17 16:27:22.382836', '2025-01-16 17:27:22', 0, 'user', '29', '106.197.88.141', '2401:4900:6068:9ca6:9446:bd79:8530:1dd9', '2024-11-17 16:27:22.382836', '2024-11-23 08:00:07.099695'),
(172, '1', 'MzgxNzAz', '2024-11-23 08:00:33.440768', '2025-01-22 09:00:33', 0, 'super_admin', 'ALL', '', '', '2024-11-23 08:00:33.440768', '2024-11-23 08:07:49.297728'),
(173, '16', 'NTgxMzUz', '2024-11-23 08:08:16.827213', '2025-01-22 09:08:16', 0, 'admin', '29', '', '', '2024-11-23 08:08:16.827213', '2024-11-23 08:12:03.146729'),
(174, '3', 'NjA2NzEy', '2024-11-23 08:12:21.231277', '2025-01-22 09:12:21', 0, 'user', '29', '', '', '2024-11-23 08:12:21.231277', '2024-11-30 17:01:25.706661'),
(175, '3', 'MzQ5NTQx', '2024-11-30 17:03:13.964561', '2025-01-29 18:03:13', 0, 'user', '29', '223.185.205.163', '2401:4900:262b:94b:ad5e:fd08:3260:6413', '2024-11-30 17:03:13.964561', '2024-11-30 17:05:53.288329'),
(176, '1', 'NDQxODkx', '2024-11-30 17:06:50.808849', '2025-01-29 18:06:50', 0, 'super_admin', 'ALL', '223.185.205.163', '2401:4900:262b:94b:ad5e:fd08:3260:6413', '2024-11-30 17:06:50.808849', '2024-11-30 17:13:28.343539'),
(177, '3', 'NjMyNzYz', '2024-11-30 17:13:53.989148', '2025-01-29 18:13:53', 0, 'user', '29', '223.185.205.163', '2401:4900:262b:94b:ad5e:fd08:3260:6413', '2024-11-30 17:13:53.989148', '2024-12-01 01:23:42.310036'),
(178, '3', 'NDg3OTQ3', '2024-12-01 01:23:50.982967', '2025-01-30 02:23:50', 0, 'user', '29', '106.197.104.147', '2401:4900:6078:91de:d16:63ae:69a1:d0a2', '2024-12-01 01:23:50.982967', '2024-12-01 01:33:17.090457'),
(179, '16', 'NjI0ODUy', '2024-12-01 01:33:33.158491', '2025-01-30 02:33:33', 0, 'admin', '29', '106.197.104.147', '2401:4900:6078:91de:d16:63ae:69a1:d0a2', '2024-12-01 01:33:33.158491', '2024-12-01 01:35:15.758994'),
(180, '1', 'ODcyODM2', '2024-12-01 01:35:38.807681', '2025-01-30 02:35:38', 0, 'super_admin', 'ALL', '106.197.104.147', '2401:4900:6078:91de:d16:63ae:69a1:d0a2', '2024-12-01 01:35:38.807681', '2024-12-01 01:45:32.608919'),
(181, '3', 'MTAwODcz', '2024-12-01 01:45:53.262985', '2025-01-30 02:45:53', 0, 'user', '29', '106.197.104.147', '2401:4900:6078:91de:d16:63ae:69a1:d0a2', '2024-12-01 01:45:53.262985', '2024-12-01 02:17:04.315889'),
(182, '1', 'NzQwODQ2', '2024-12-01 02:17:15.563832', '2025-01-30 03:17:15', 0, 'super_admin', 'ALL', '106.197.104.147', '2401:4900:6078:91de:d16:63ae:69a1:d0a2', '2024-12-01 02:17:15.563832', '2024-12-01 02:48:52.288681'),
(183, '16', 'MTQ1MjE2', '2024-12-01 02:49:11.384503', '2025-01-30 03:49:11', 0, 'admin', '29', '106.197.104.147', '2401:4900:6078:91de:d16:63ae:69a1:d0a2', '2024-12-01 02:49:11.384503', '2024-12-01 02:49:20.450881'),
(184, '3', 'Nzg4MTA4', '2024-12-01 02:49:35.278386', '2025-01-30 03:49:35', 0, 'user', '29', '106.197.104.147', '2401:4900:6078:91de:d16:63ae:69a1:d0a2', '2024-12-01 02:49:35.278386', '2024-12-01 03:05:11.901118'),
(185, '1', 'NDUxNzcy', '2024-12-01 03:05:32.355119', '2025-01-30 04:05:32', 0, 'super_admin', 'ALL', '106.197.104.147', '2401:4900:6078:91de:d16:63ae:69a1:d0a2', '2024-12-01 03:05:32.355119', '2024-12-01 03:12:51.454859'),
(186, '3', 'MjQ4MTk5', '2024-12-01 09:36:57.304998', '2025-01-30 10:36:57', 0, 'user', '29', '106.197.104.147', '2401:4900:6078:91de:2d8f:26d6:edb0:ed1e', '2024-12-01 09:36:57.304998', '2024-12-01 09:36:58.182251'),
(187, '3', 'NjU3NTk4', '2024-12-01 09:37:13.744303', '2025-01-30 10:37:13', 0, 'user', '29', '106.197.104.147', '2401:4900:6078:91de:2d8f:26d6:edb0:ed1e', '2024-12-01 09:37:13.744303', '2024-12-01 18:06:10.315246'),
(188, '16', 'MjQ3Nzc4', '2024-12-01 18:06:29.714005', '2025-01-30 19:06:29', 0, 'admin', '29', '106.197.104.132', '2401:4900:6078:9cb0:883c:3bb2:653f:a25', '2024-12-01 18:06:29.714005', '2024-12-01 18:35:46.515288'),
(189, '1', 'OTU4NzQ1', '2024-12-01 18:36:00.464945', '2025-01-30 19:36:00', 0, 'super_admin', 'ALL', '106.197.104.132', '2401:4900:6078:9cb0:883c:3bb2:653f:a25', '2024-12-01 18:36:00.464945', '2024-12-01 19:18:48.054956'),
(190, '3', 'Mjc5MzI0', '2024-12-01 19:19:20.100962', '2025-01-30 20:19:20', 0, 'user', '29', '106.197.104.132', '2401:4900:6078:9cb0:883c:3bb2:653f:a25', '2024-12-01 19:19:20.100962', '2024-12-01 19:31:26.459697'),
(191, '27', 'NDA3NTIw', '2024-12-06 17:43:48.827828', '2025-02-04 18:43:48', 0, 'admin', '38', '106.197.104.128', '2401:4900:6078:9033:f40b:7370:fdfb:c19c', '2024-12-06 17:43:48.827828', '2024-12-06 17:45:29.249049'),
(192, '3', 'NDM0NDI0', '2024-12-06 17:45:54.596260', '2025-02-04 18:45:54', 0, 'user', '29', '106.197.104.128', '2401:4900:6078:9033:f40b:7370:fdfb:c19c', '2024-12-06 17:45:54.596260', '2024-12-06 18:51:51.961111'),
(193, '3', 'MTk3NjA4', '2024-12-06 19:00:32.162420', '2025-02-04 20:00:32', 0, 'user', '29', '106.197.104.128', '2401:4900:6078:9033:f40b:7370:fdfb:c19c', '2024-12-06 19:00:32.162420', '2024-12-07 04:02:30.239551'),
(194, '3', 'NTMxOTg0', '2024-12-07 04:02:35.724846', '2025-02-05 05:02:35', 0, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:dc3:921c:e1cf:4796', '2024-12-07 04:02:35.724846', '2024-12-07 04:42:13.404520'),
(195, '3', 'MzQwMDQw', '2024-12-07 04:42:19.360085', '2025-02-05 05:42:19', 0, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:dc3:921c:e1cf:4796', '2024-12-07 04:42:19.360085', '2024-12-07 06:44:27.095645'),
(196, '3', 'MTIzMDYw', '2024-12-07 06:44:37.762978', '2025-02-05 07:44:37', 0, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 06:44:37.762978', '2024-12-07 07:02:00.636456'),
(197, '16', 'MjU0MjM4', '2024-12-07 07:02:11.673288', '2025-02-05 08:02:11', 0, 'admin', '29', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 07:02:11.673288', '2024-12-07 07:21:43.436305'),
(198, '3', 'OTE5NzE4', '2024-12-07 07:22:16.583548', '2025-02-05 08:22:16', 0, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 07:22:16.583548', '2024-12-07 07:22:24.322291'),
(199, '1', 'NDY3NTY5', '2024-12-07 07:22:34.878071', '2025-02-05 08:22:34', 0, 'super_admin', 'ALL', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 07:22:34.878071', '2024-12-07 07:25:05.827972'),
(200, '16', 'MzI5ODg3', '2024-12-07 07:25:26.760471', '2025-02-05 08:25:26', 0, 'admin', '29', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 07:25:26.760471', '2024-12-07 07:32:07.531870'),
(201, '3', 'NDEyNDAw', '2024-12-07 07:32:26.535615', '2025-02-05 08:32:26', 0, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 07:32:26.535615', '2024-12-07 07:37:45.773907'),
(202, '3', 'NDQxNzI5', '2024-12-07 07:46:41.674735', '2025-02-05 08:46:41', 1, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 07:46:41.674735', '2024-12-07 07:46:41.674735'),
(203, '3', 'Njg3MDg3', '2024-12-07 07:57:24.168301', '2025-02-05 08:57:24', 1, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 07:57:24.168301', '2024-12-07 07:57:24.168301'),
(204, '3', 'Nzg1MTAy', '2024-12-07 08:01:31.301896', '2025-02-05 09:01:31', 0, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 08:01:31.301896', '2024-12-07 10:50:54.653670'),
(205, '16', 'NzU4NDA0', '2024-12-07 10:51:14.810022', '2025-02-05 11:51:14', 0, 'admin', '29', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 10:51:14.810022', '2024-12-07 10:52:25.971497'),
(206, '1', 'NDkwODk2', '2024-12-07 10:52:38.713142', '2025-02-05 11:52:38', 0, 'super_admin', 'ALL', '106.220.248.133', '2401:4900:4d48:9ce8:f460:cf8a:33d5:932', '2024-12-07 10:52:38.713142', '2024-12-07 10:53:50.472754'),
(207, '3', 'NDYxNjQw', '2024-12-07 15:56:17.512204', '2025-02-05 16:56:17', 0, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:344b:b3f:4562:5a74', '2024-12-07 15:56:17.512204', '2024-12-08 08:42:51.110241'),
(208, '3', 'OTU0NDA5', '2024-12-07 17:03:05.336748', '2025-02-05 18:03:05', 0, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:344b:b3f:4562:5a74', '2024-12-07 17:03:05.336748', '2024-12-07 17:53:12.997806'),
(209, '3', 'MzY2NTMx', '2024-12-07 17:53:15.485092', '2025-02-05 18:53:15', 0, 'user', '29', '106.220.248.133', '2401:4900:4d48:9ce8:344b:b3f:4562:5a74', '2024-12-07 17:53:15.485092', '2024-12-08 16:22:43.540203'),
(210, '3', 'MzI2MDU1', '2024-12-08 08:42:59.163647', '2025-02-06 09:42:59', 0, 'user', '29', '223.185.205.47', '2401:4900:263d:470f:2da6:8ae6:bbbe:add6', '2024-12-08 08:42:59.163647', '2024-12-08 13:43:48.582288'),
(211, '1', 'NDgzNjcw', '2024-12-08 13:44:25.298377', '2025-02-06 14:44:25', 0, 'super_admin', 'ALL', '223.181.217.135', '2401:4900:1739:3a7f:d0d6:c1a6:a479:b145', '2024-12-08 13:44:25.298377', '2024-12-08 15:34:09.383036'),
(212, '3', 'OTIyNjk2', '2024-12-08 15:34:22.738664', '2025-02-06 16:34:22', 0, 'user', '29', '223.181.217.135', '2401:4900:1739:3a7f:dc94:73a3:1329:9b3', '2024-12-08 15:34:22.738664', '2024-12-08 16:09:46.082715'),
(213, '1', 'Nzc0NTk4', '2024-12-08 16:10:16.449923', '2025-02-06 17:10:16', 0, 'super_admin', 'ALL', '223.181.217.135', '2401:4900:1739:3a7f:dc94:73a3:1329:9b3', '2024-12-08 16:10:16.449923', '2024-12-14 17:47:57.858246'),
(214, '1', 'OTEzOTYz', '2024-12-08 16:23:18.749970', '2025-02-06 17:23:18', 0, 'super_admin', 'ALL', '223.181.217.135', '', '2024-12-08 16:23:18.749970', '2024-12-08 16:33:40.696919'),
(215, '3', 'OTU0NzU1', '2024-12-08 16:34:17.345810', '2025-02-06 17:34:17', 0, 'user', '29', '223.181.217.135', '', '2024-12-08 16:34:17.345810', '2024-12-08 16:54:37.447486'),
(216, '3', 'NzI0MjQ0', '2024-12-08 16:54:48.890171', '2025-02-06 17:54:48', 0, 'user', '29', '223.181.217.135', '', '2024-12-08 16:54:48.890171', '2024-12-15 19:41:32.573393'),
(217, '3', 'NDk1OTQ4', '2024-12-14 17:48:19.040539', '2025-02-12 18:48:19', 0, 'user', '29', '106.208.18.9', '2401:4900:2348:43d7:8d7:ed3b:957b:3c9f', '2024-12-14 17:48:19.040539', '2024-12-14 18:09:45.859818'),
(218, '16', 'NTcwMzE3', '2024-12-14 18:10:05.771331', '2025-02-12 19:10:05', 0, 'admin', '29', '106.208.18.9', '2401:4900:2348:43d7:8d7:ed3b:957b:3c9f', '2024-12-14 18:10:05.771331', '2024-12-14 18:10:39.357832'),
(219, '1', 'MTYwNzc3', '2024-12-14 18:14:56.711681', '2025-02-12 19:14:56', 0, 'super_admin', 'ALL', '106.208.18.9', '2401:4900:2348:43d7:8d7:ed3b:957b:3c9f', '2024-12-14 18:14:56.711681', '2024-12-14 18:16:48.029311'),
(220, '28', 'MTg5NzI5', '2024-12-14 18:17:04.371533', '2025-02-12 19:17:04', 0, 'admin', '4', '106.208.18.9', '2401:4900:2348:43d7:8d7:ed3b:957b:3c9f', '2024-12-14 18:17:04.371533', '2024-12-14 19:04:04.261886'),
(221, '10', 'NTg5NjAw', '2024-12-14 19:06:24.853925', '2025-02-12 20:06:24', 0, 'user', '4', '106.208.18.9', '2401:4900:2348:43d7:8d7:ed3b:957b:3c9f', '2024-12-14 19:06:24.853925', '2024-12-14 19:36:19.375592'),
(222, '3', 'NTk1NjEw', '2024-12-14 19:36:47.634403', '2025-02-12 20:36:47', 0, 'user', '29', '106.208.18.9', '2401:4900:2348:43d7:8d7:ed3b:957b:3c9f', '2024-12-14 19:36:47.634403', '2024-12-14 19:48:50.978394'),
(223, '1', 'ODgwNDEy', '2024-12-14 19:49:22.816787', '2025-02-12 20:49:22', 0, 'super_admin', 'ALL', '106.208.18.9', '2401:4900:2348:43d7:8d7:ed3b:957b:3c9f', '2024-12-14 19:49:22.816787', '2024-12-14 19:55:12.941746'),
(224, '16', 'MTEyMzU0', '2024-12-14 20:01:10.835813', '2025-02-12 21:01:10', 0, 'admin', '29', '106.208.18.9', '2401:4900:2348:43d7:8d7:ed3b:957b:3c9f', '2024-12-14 20:01:10.835813', '2024-12-14 20:03:11.691549'),
(225, '3', 'MTYyMDA0', '2024-12-15 04:58:53.601955', '2025-02-13 05:58:53', 0, 'user', '29', '106.208.18.9', '2401:4900:2348:43d7:e5df:cdbb:9d2e:14b1', '2024-12-15 04:58:53.601955', '2024-12-15 08:20:59.220988'),
(226, '3', 'MzkzMjQ2', '2024-12-15 08:21:20.321047', '2025-02-13 09:21:20', 0, 'user', '29', '106.197.88.144', '2401:4900:6068:9cae:7421:691b:62b0:8ad7', '2024-12-15 08:21:20.321047', '2024-12-21 15:17:26.200660'),
(227, '3', 'NzgwMjU1', '2024-12-18 17:40:39.419982', '2025-02-16 18:40:39', 0, 'user', '29', '106.197.104.135', '2401:4900:6078:9026:d51:7e7a:b240:47f0', '2024-12-18 17:40:39.419982', '2024-12-18 19:15:03.827739'),
(228, '3', 'MTUxODE0', '2024-12-21 15:21:56.973299', '2025-02-19 16:21:56', 0, 'user', '29', '223.181.203.231', '', '2024-12-21 15:21:56.973299', '2024-12-22 06:57:34.202631'),
(229, '3', 'MTU5NjUz', '2024-12-22 06:57:47.825586', '2025-02-20 07:57:47', 0, 'user', '29', '223.181.203.231', '2401:4900:4a9c:4542:5f4:92d8:ad5e:883a', '2024-12-22 06:57:47.825586', '2024-12-25 19:00:07.910744'),
(230, '3', 'NjE2MTkz', '2024-12-25 19:00:18.614367', '2025-02-23 20:00:18', 0, 'user', '29', '106.222.116.68', '2401:4900:4c18:9026:1430:a0c2:b2c5:72d8', '2024-12-25 19:00:18.614367', '2024-12-25 19:06:55.491252'),
(231, '3', 'MTI0NTEz', '2024-12-25 19:07:03.646047', '2025-02-23 20:07:03', 0, 'user', '29', '106.222.116.68', '2401:4900:4c18:9026:1430:a0c2:b2c5:72d8', '2024-12-25 19:07:03.646047', '2024-12-25 19:14:40.017881'),
(232, '1', 'ODM4MjQz', '2024-12-25 19:15:04.548864', '2025-02-23 20:15:04', 0, 'super_admin', 'ALL', '106.222.116.68', '2401:4900:4c18:9026:1430:a0c2:b2c5:72d8', '2024-12-25 19:15:04.548864', '2024-12-28 15:56:16.786198'),
(233, '1', 'NzU1OTE3', '2024-12-25 19:29:47.509987', '2025-02-23 20:29:47', 0, 'super_admin', 'ALL', '106.222.116.68', '2401:4900:4c18:9026:1430:a0c2:b2c5:72d8', '2024-12-25 19:29:47.509987', '2024-12-25 20:25:42.031043'),
(234, '3', 'NDQxMjkx', '2024-12-25 20:25:59.440932', '2025-02-23 21:25:59', 0, 'user', '29', '106.222.116.68', '2401:4900:4c18:9026:1430:a0c2:b2c5:72d8', '2024-12-25 20:25:59.440932', '2024-12-28 15:57:18.107022'),
(235, '3', 'NDkzNTYz', '2024-12-28 15:57:26.124242', '2025-02-26 16:57:26', 0, 'user', '29', '106.222.116.68', '', '2024-12-28 15:57:26.124242', '2024-12-28 16:48:41.392008'),
(236, '3', 'NDgwNTc0', '2024-12-28 16:50:00.384657', '2025-02-26 17:50:00', 0, 'user', '29', '106.222.116.68', '2401:4900:4c18:9026:35af:e011:6b21:54c1', '2024-12-28 16:50:00.384657', '2024-12-28 16:52:30.960415'),
(237, '3', 'MzgxMjgz', '2024-12-28 16:52:43.851059', '2025-02-26 17:52:43', 0, 'user', '29', '106.222.116.68', '2401:4900:4c18:9026:35af:e011:6b21:54c1', '2024-12-28 16:52:43.851059', '2025-01-01 18:23:15.151156'),
(238, '3', 'ODAxMjgy', '2025-01-04 13:46:43.176650', '2025-03-05 14:46:43', 1, 'user', '29', '106.211.209.17', '', '2025-01-04 13:46:43.176650', '2025-01-04 13:46:43.176650'),
(239, '3', 'ODIyMzYy', '2025-01-23 17:54:37.215999', '2025-03-24 18:54:37', 0, 'user', '29', '', '', '2025-01-23 17:54:37.215999', '2025-01-23 18:31:16.119752');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` int(32) NOT NULL,
  `record_id` int(32) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `add_application_id` int(32) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `profile_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `record_id`, `slug`, `add_application_id`, `link`, `profile_name`) VALUES
(2, 21, 'social_media', 2, 'egnwuebgu', 'oirngobno'),
(6, 24, 'social_media', 0, 'https://www.youtube.com/watch?v=rxp_zOtY-IA&list=RDWJbu2Ib3ozE&index=9	', 'nbbb'),
(7, 24, 'social_media', 2, 'eeeee', 'eeee'),
(8, 25, 'social_media', 4, 'eeeee', 'seeeee'),
(9, 33, 'social_media', 4, 'google.com', 'google user'),
(10, 35, 'social_media', 17, 'https://google/indyta', 'Test er');

-- --------------------------------------------------------

--
-- Table structure for table `socilmedia_request`
--

CREATE TABLE `socilmedia_request` (
  `id` int(32) NOT NULL,
  `record_id` int(32) NOT NULL,
  `application_id` int(255) NOT NULL,
  `victim_social_media` varchar(255) NOT NULL,
  `is_aprove` int(5) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `socilmedia_request`
--

INSERT INTO `socilmedia_request` (`id`, `record_id`, `application_id`, `victim_social_media`, `is_aprove`) VALUES
(7, 30, 10, '987987', 0),
(12, 26, 4, '5694645', 0),
(14, 35, 17, 'developer', 0);

-- --------------------------------------------------------

--
-- Table structure for table `station_limit`
--

CREATE TABLE `station_limit` (
  `id` int(255) NOT NULL,
  `station_Limit` varchar(255) NOT NULL,
  `SubDivision` int(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `station_limit`
--

INSERT INTO `station_limit` (`id`, `station_Limit`, `SubDivision`) VALUES
(11, 'Krishnapuram', 1),
(12, 'Vadakankulam', 1),
(13, 'Test Ooor', 13);

-- --------------------------------------------------------

--
-- Table structure for table `sub_category`
--

CREATE TABLE `sub_category` (
  `id` int(10) NOT NULL,
  `complint_type` varchar(255) NOT NULL,
  `sub_Category` varchar(255) NOT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sub_category`
--

INSERT INTO `sub_category` (`id`, `complint_type`, `sub_Category`, `timestamp`) VALUES
(2, 'Financial', 'Loan Fraud', '2024-07-10 11:52:28.734995'),
(4, 'Financial', 'Job Fraud', '2024-07-10 11:54:52.195302'),
(6, 'Non Financial', 'Cyber Bulling', '2024-07-10 11:56:13.233482'),
(7, 'Non Financial', 'Fake Call', '2024-07-10 11:56:46.241860'),
(9, 'Financial', 'Lotry', '2024-07-27 15:53:39.394203'),
(10, 'Non Financial', 'Black Mail', '2024-07-27 15:55:01.091461'),
(11, 'Social Media', 'Hacking', '2024-07-27 15:55:24.456239'),
(15, 'test', 'Financial', '2024-09-01 16:13:29.837645'),
(17, 'ubeviu', 'Financial', '2024-11-17 09:41:44.126526'),
(18, 'Job Fraudwww', 'Financial', '2024-11-17 09:44:09.093288'),
(19, 'hviusbvuibdfv', 'Financial', '2024-11-17 09:45:14.384568');

-- --------------------------------------------------------

--
-- Table structure for table `sub_division`
--

CREATE TABLE `sub_division` (
  `id` int(255) NOT NULL,
  `Division` varchar(255) NOT NULL,
  `district` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sub_division`
--

INSERT INTO `sub_division` (`id`, `Division`, `district`) VALUES
(1, 'Valliyoor Sub-Division', 29),
(11, 'test', 10),
(12, 'test11', 7),
(13, 'kanapathipuram', 11);

-- --------------------------------------------------------

--
-- Table structure for table `super_admin`
--

CREATE TABLE `super_admin` (
  `id` int(50) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `super_admin`
--

INSERT INTO `super_admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `track_request`
--

CREATE TABLE `track_request` (
  `id` int(20) NOT NULL,
  `record_id` int(20) DEFAULT NULL,
  `track_beneficiary` int(5) NOT NULL DEFAULT 1,
  `track_bank` int(5) NOT NULL DEFAULT 1,
  `track_socialMedia` int(5) NOT NULL DEFAULT 1,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `track_request`
--

INSERT INTO `track_request` (`id`, `record_id`, `track_beneficiary`, `track_bank`, `track_socialMedia`, `timestamp`, `updated_at`) VALUES
(1, 26, 0, 0, 0, '2025-01-05 09:55:08.227915', '2025-01-05 12:07:32.575849'),
(2, 30, 1, 1, 1, '2025-01-05 11:25:36.177311', '2025-01-05 11:25:36.177311'),
(3, 27, 1, 1, 1, '2025-01-26 05:34:47.916208', '2025-01-26 05:34:47.916208');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(32) NOT NULL,
  `full_name` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `phone_number` varchar(40) NOT NULL,
  `password` varchar(40) NOT NULL,
  `gender` varchar(70) NOT NULL,
  `station_Limit` varchar(100) DEFAULT NULL,
  `sub_division` varchar(100) DEFAULT NULL,
  `status` int(40) NOT NULL DEFAULT 0,
  `district` varchar(255) NOT NULL,
  `timestamp` datetime(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone_number`, `password`, `gender`, `station_Limit`, `sub_division`, `status`, `district`, `timestamp`, `updated_at`) VALUES
(3, 'Austin R', 'austin@gmail.com', '9629765171', '123', 'male', NULL, NULL, 1, '29', '2024-07-27 21:29:33.188380', '2024-12-18 19:12:17.240481'),
(9, 'Arun', 'arun@gmail.com', '9879879878', '123', 'male', NULL, NULL, 1, '29', '2024-11-14 00:14:09.824465', '2024-11-13 18:49:28.687829'),
(10, 'Agash R', 'agash@gmail.com', '8969857854', '123', 'male', NULL, NULL, 1, '4', '2024-12-14 23:44:02.187772', '2024-12-14 19:08:17.976874');

-- --------------------------------------------------------

--
-- Table structure for table `victim_bank`
--

CREATE TABLE `victim_bank` (
  `id` int(10) NOT NULL,
  `record_id` int(10) DEFAULT NULL,
  `account_no` varchar(255) DEFAULT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `ifsc_code` varchar(255) DEFAULT NULL,
  `branch` varchar(255) DEFAULT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `victim_bank`
--

INSERT INTO `victim_bank` (`id`, `record_id`, `account_no`, `account_name`, `bank_name`, `ifsc_code`, `branch`, `timestamp`) VALUES
(2, 24, '321231231231235552', 'Major', 'Indian Bank', '654jygfig87', 'Vdakankulam', '2024-11-10 21:14:25.593728'),
(3, 30, '321321321', '6545465465', 'IOB', 'IUGUGU64984', 'vadakan kulam', '2024-11-13 19:06:48.354074'),
(4, 26, '456778587578757', 'Austin', 'SBI', 'IYBH', 'indian BNK', '2024-12-08 09:24:51.829385'),
(5, 35, '987987987987', 'Anish', 'State Bank of india', 'IFSC987', 'Branch  Vadakankulam', '2025-01-26 05:41:31.703418');

-- --------------------------------------------------------

--
-- Table structure for table `victim_info`
--

CREATE TABLE `victim_info` (
  `id` int(10) NOT NULL,
  `record_id` int(10) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `father_name` varchar(255) DEFAULT NULL,
  `phone_no` varchar(255) DEFAULT NULL,
  `village_name` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `sub_division` int(10) DEFAULT NULL,
  `station_limit` int(10) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `gist_of_case` text DEFAULT NULL,
  `age` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `is_victim` int(11) NOT NULL DEFAULT 0,
  `complainant_name` varchar(255) DEFAULT NULL,
  `complainant_father_name` varchar(255) DEFAULT NULL,
  `complainant_phone_number` varchar(255) DEFAULT NULL,
  `complainant_address` varchar(255) DEFAULT NULL,
  `complainant_relation` varchar(255) DEFAULT NULL,
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `victim_info`
--

INSERT INTO `victim_info` (`id`, `record_id`, `name`, `father_name`, `phone_no`, `village_name`, `pincode`, `sub_division`, `station_limit`, `address`, `gist_of_case`, `age`, `gender`, `is_victim`, `complainant_name`, `complainant_father_name`, `complainant_phone_number`, `complainant_address`, `complainant_relation`, `timestamp`, `updated_at`) VALUES
(24, 24, 'major', 'lt col', '9877898797', 'india', '789456', 1, 0, 'india', 'text  fdiubiufbdbt0hjrhr', '54', 'male', 0, 'karupasami', 'kupasami', '7844445655', 'test hello', '<br />\r\n<b>Warning</b>:  Undefined variable $Complainant_relation in <b>C:\\xampp\\htdocs\\Cyber_crime\\Pages\\viewCase\\victimdetails.php</b> on line <b>43</b><br />\r\n', '2024-11-10 21:13:45.616363', '2024-11-11 19:40:53.478627'),
(25, 25, 'test', 'dather', '98798798798', 'krishnapyram', '123456984', 1, 12, 'address', 'test case ', '87', 'male', 0, '', '', '', '', '<br />\r\n<b>Warning</b>:  Undefined variable $Complainant_relation in <b>C:\\xampp\\htdocs\\Cyber_crime\\Pages\\viewCase\\victimdetails.php</b> on line <b>43</b><br />\r\n', '2024-11-13 17:48:10.368642', '2024-12-25 20:51:41.343632'),
(26, 26, 'tedt4555', 'test', '7899879878', 'krishnapuram', '627133', 1, 0, 'addresss tamil nadu', 'test case entru', '21', 'male', 0, '', '', '', '', '<br />\r\n<b>Warning</b>:  Undefined variable $Complainant_relation in <b>C:\\xampp\\htdocs\\Cyber_crime\\Pages\\viewCase\\victimdetails.php</b> on line <b>43</b><br />\r\n', '2024-11-13 18:04:29.516602', '2024-12-08 09:24:15.297206'),
(27, 27, 'test er', 'tester dad', '7899879878', 'kaniyakumari', '626563', 1, 11, 'address for tester', 'hello test er', '65', 'female', 0, '', '', '', '', '<br />\r\n<b>Warning</b>:  Undefined variable $Complainant_relation in <b>C:\\xampp\\htdocs\\Cyber_crime\\Pages\\viewCase\\victimdetails.php</b> on line <b>43</b><br />\r\n', '2024-11-13 18:05:15.929584', '2024-12-28 16:46:05.357501'),
(30, 30, 'Austin', 'Ravi', '688489498498', 'kjvbksbdb', '9849847', 1, 0, 'sbcsuiuiiubui', 'hello test', '21', 'female', 0, '', '', '', '', '<br />\r\n<b>Warning</b>:  Undefined variable $Complainant_relation in <b>C:\\xampp\\htdocs\\Cyber_crime\\Pages\\viewCase\\victimdetails.php</b> on line <b>43</b><br />\r\n', '2024-12-15 08:43:12.215076', '2024-12-15 08:43:12.215076'),
(31, 35, 'Anish Kumar', 'Suraesh kumar', '9879879879', 'kuluthurai', '9879887', 1, 12, 'anish kannan', 'ivan ahh emathitagoooooo', '22', 'male', 0, '', '', '', '', '<br />\r\n<b>Warning</b>:  Undefined variable $Complainant_relation in <b>C:\\xampp\\htdocs\\Cyber_crime\\Pages\\viewCase\\victimdetails.php</b> on line <b>43</b><br />\r\n', '2025-01-26 05:40:14.550320', '2025-01-26 05:40:14.550320');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accused_data`
--
ALTER TABLE `accused_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_fk_5` (`record_id`);

--
-- Indexes for table `acc_numbers`
--
ALTER TABLE `acc_numbers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `key_inforamation_fk` (`record_id`);

--
-- Indexes for table `add_application`
--
ALTER TABLE `add_application`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bank_names`
--
ALTER TABLE `bank_names`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `beneficiary_request`
--
ALTER TABLE `beneficiary_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_fk_br` (`record_id`);

--
-- Indexes for table `complint_type`
--
ALTER TABLE `complint_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `key_informations`
--
ALTER TABLE `key_informations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_fk_2` (`record_id`);

--
-- Indexes for table `payment_mode`
--
ALTER TABLE `payment_mode`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `public_access`
--
ALTER TABLE `public_access`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_fk_public_access` (`record_id`);

--
-- Indexes for table `record`
--
ALTER TABLE `record`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_fk` (`user_id`);

--
-- Indexes for table `session`
--
ALTER TABLE `session`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `socilmedia_request`
--
ALTER TABLE `socilmedia_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_fk_request` (`record_id`),
  ADD KEY `record_fk_request` (`application_id`);

--
-- Indexes for table `station_limit`
--
ALTER TABLE `station_limit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_divition_fk` (`SubDivision`);

--
-- Indexes for table `sub_category`
--
ALTER TABLE `sub_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_division`
--
ALTER TABLE `sub_division`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `super_admin`
--
ALTER TABLE `super_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `track_request`
--
ALTER TABLE `track_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_fk_track` (`record_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `victim_bank`
--
ALTER TABLE `victim_bank`
  ADD PRIMARY KEY (`id`),
  ADD KEY `victim_fk` (`record_id`);

--
-- Indexes for table `victim_info`
--
ALTER TABLE `victim_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_fk` (`record_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accused_data`
--
ALTER TABLE `accused_data`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `acc_numbers`
--
ALTER TABLE `acc_numbers`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `add_application`
--
ALTER TABLE `add_application`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `bank_names`
--
ALTER TABLE `bank_names`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `beneficiary_request`
--
ALTER TABLE `beneficiary_request`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `complint_type`
--
ALTER TABLE `complint_type`
  MODIFY `id` int(26) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `key_informations`
--
ALTER TABLE `key_informations`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `payment_mode`
--
ALTER TABLE `payment_mode`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `public_access`
--
ALTER TABLE `public_access`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `record`
--
ALTER TABLE `record`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `session`
--
ALTER TABLE `session`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=240;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `socilmedia_request`
--
ALTER TABLE `socilmedia_request`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `station_limit`
--
ALTER TABLE `station_limit`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `sub_category`
--
ALTER TABLE `sub_category`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `sub_division`
--
ALTER TABLE `sub_division`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `super_admin`
--
ALTER TABLE `super_admin`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `track_request`
--
ALTER TABLE `track_request`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `victim_bank`
--
ALTER TABLE `victim_bank`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `victim_info`
--
ALTER TABLE `victim_info`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accused_data`
--
ALTER TABLE `accused_data`
  ADD CONSTRAINT `record_fk_5` FOREIGN KEY (`record_id`) REFERENCES `record` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `acc_numbers`
--
ALTER TABLE `acc_numbers`
  ADD CONSTRAINT `key_inforamation_fk` FOREIGN KEY (`record_id`) REFERENCES `record` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `beneficiary_request`
--
ALTER TABLE `beneficiary_request`
  ADD CONSTRAINT `record_fk_br` FOREIGN KEY (`record_id`) REFERENCES `record` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `key_informations`
--
ALTER TABLE `key_informations`
  ADD CONSTRAINT `record_fk_2` FOREIGN KEY (`record_id`) REFERENCES `record` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `public_access`
--
ALTER TABLE `public_access`
  ADD CONSTRAINT `record_fk_public_access` FOREIGN KEY (`record_id`) REFERENCES `record` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `socilmedia_request`
--
ALTER TABLE `socilmedia_request`
  ADD CONSTRAINT `application_fk_request` FOREIGN KEY (`record_id`) REFERENCES `record` (`id`),
  ADD CONSTRAINT `record_fk_request` FOREIGN KEY (`application_id`) REFERENCES `add_application` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `station_limit`
--
ALTER TABLE `station_limit`
  ADD CONSTRAINT `sub_divition_fk` FOREIGN KEY (`SubDivision`) REFERENCES `sub_division` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `track_request`
--
ALTER TABLE `track_request`
  ADD CONSTRAINT `record_fk_track` FOREIGN KEY (`record_id`) REFERENCES `record` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `victim_bank`
--
ALTER TABLE `victim_bank`
  ADD CONSTRAINT `victim_fk` FOREIGN KEY (`record_id`) REFERENCES `record` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `victim_info`
--
ALTER TABLE `victim_info`
  ADD CONSTRAINT `record_fk` FOREIGN KEY (`record_id`) REFERENCES `record` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
