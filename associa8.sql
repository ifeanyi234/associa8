-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2026 at 12:19 PM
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
-- Database: `associa8`
--

-- --------------------------------------------------------

--
-- Table structure for table `acc-info`
--

CREATE TABLE `acc-info` (
  `id` int(30) NOT NULL,
  `org_id` int(15) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `acc-info`
--

INSERT INTO `acc-info` (`id`, `org_id`, `username`, `password`, `otp`, `status`, `created_at`) VALUES
(1, 1, 'ifeanyi', '$2y$10$y13pYMPQX9gxSV6Bi/e4.uE6FfVLZUjuzKicqwdO1G.ROkRLU99nS', '888888', 'active', '2026-10-08 18:39:54'),
(3, 26, 'oabikay', '$2y$10$gt.1fHRO2ZUteGMClzNLoOk3.opDpTl3y73bwrM5QpteAMfH9KkNu', '777777', 'active', '2026-10-08 18:39:54'),
(8, 1, 'ei711283@gmail.com', '$2y$10$U5An9K.DVJmQBEOjQ0KFnumq8jjnS/ESXxw38AgFJuEnqIjMIrCJC', '', 'disabled', '2026-10-09 12:14:52'),
(10, 1, 'ifevnyi@proton.me', '$2y$10$6w5M5Faqablunuxrk9IxzOwCnjkwVoVXmVeaQfryn5oXzusdbSrOK', '', 'active', '2026-10-09 12:52:46'),
(12, 1, 'eifeanyi320@gmail.com', '$2y$10$/GNlvixOEoq9WKQDZLEw..XR7WncWuZ2Obhy3DcgP8umA5/T8pe.W', '', 'active', '2026-10-09 14:13:17');

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED NOT NULL,
  `action_type` varchar(50) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `member_id`, `action_type`, `description`, `created_at`) VALUES
(1, 1, 'offline_payment_recorded', 'Offline payment OFF-20261009-8272AE7A76A7; NGN 5000.00; event; method: cash; recorded by: ifeanyi', '2026-10-09 12:45:21'),
(2, 1, 'offline_payment_recorded', 'Offline payment OFF-20261016-0029F3A25EE6; NGN 5000.00; membership dues; method: bank transfer; recorded by: ifeanyi', '2026-10-16 12:34:38'),
(3, 13, 'offline_payment_recorded', 'Offline payment OFF-20261016-A602BF621C97; NGN 35342.36; membership dues; method: bank transfer; recorded by: ifeanyi', '2026-10-16 15:11:57'),
(4, 1, 'offline_payment_recorded', 'Offline payment OFF-20261016-00535AE0085F; NGN 45678.38; membership dues; method: bank transfer; recorded by: ifeanyi', '2026-10-16 15:15:47'),
(5, 1, 'offline_payment_recorded', 'Offline payment OFF-20261019-F39472992BA6; NGN 79035.00; membership dues; method: bank transfer; recorded by: ifeanyi', '2026-10-19 12:49:02');

-- --------------------------------------------------------

--
-- Table structure for table `admin-info`
--

CREATE TABLE `admin-info` (
  `id` int(30) NOT NULL,
  `org_id` int(15) NOT NULL,
  `acc_id` int(30) DEFAULT NULL,
  `first-name` varchar(100) NOT NULL,
  `last-name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` bigint(20) DEFAULT NULL,
  `job-title` varchar(200) NOT NULL,
  `role` varchar(40) NOT NULL,
  `zone_id` int(10) UNSIGNED DEFAULT NULL,
  `subzone_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin-info`
--

INSERT INTO `admin-info` (`id`, `org_id`, `acc_id`, `first-name`, `last-name`, `email`, `phone`, `job-title`, `role`, `zone_id`, `subzone_id`) VALUES
(1, 1, 1, 'Olumide', 'Abikoye', 'heekwe@sfkdfmd', 232443434, 'eerrtrt', 'super_admin', NULL, NULL),
(2, 1, NULL, '23kj23kj2', 'k3j4jk3434', 'heekwe@rad', 232443434, 'eerrtrt', 'super_admin', NULL, NULL),
(3, 1, NULL, 'ghhhhhh', 'hdfdkhf', 'eiojerk@keruier', 2147483647, 'eerrtrt', 'super_admin', NULL, NULL),
(4, 1, NULL, 'Ifeanyi', 'whejwje', 'eowoiwe@djksdl', 903232434, 'title', 'super_admin', NULL, NULL),
(14, 1, NULL, 'Ifeanyi', 'eze', 'ifevnyi@yahoo.com', 777777777, 'gamer', 'admin', NULL, NULL),
(16, 1, NULL, 'uiewiwe', 'Ezeh', 'kshdfdkf@gmail.com', 2147483647, '4304dkjdfdkf', 'admin', NULL, NULL),
(20, 1, NULL, 'Ifeanyi', 'Ezeh', 'ggggg@yahoo.com', 2147483647, 'doctor', 'admin', NULL, NULL),
(23, 1, NULL, 'ffffffff', 'Ezeh', 'qqqqqqqqqqq@dsds', 2147483647, 'doctor', 'manager', NULL, NULL),
(24, 1, NULL, 'Ifeanyi', 'k3j4jk3434', 'luobikay@yahoo.com', 2147483647, 'ddddddddd', 'super_admin', NULL, NULL),
(26, 26, 3, 'Olumide', 'Abikoye', 'oabikay@yahoo.com', 2147483647, 'Developer', 'admin', NULL, NULL),
(31, 1, 8, 'Ifeanyi', 'Ezeh', 'ei711283@gmail.com', 7043277337, '', 'manager', NULL, NULL),
(33, 1, 10, 'ifevnyi', 'Ez', 'ifevnyi@proton.me', 9163398468, '', 'admin', NULL, NULL),
(35, 1, 12, 'jj', 'ok', 'eifeanyi320@gmail.com', 7043277337, '', 'zonal_admin', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_remember_tokens`
--

CREATE TABLE `admin_remember_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `account_id` int(30) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `last_active_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_remember_tokens`
--

INSERT INTO `admin_remember_tokens` (`id`, `account_id`, `token_hash`, `expires_at`, `last_active_at`, `created_at`) VALUES
(3, 1, 'c59a9af9a369f6b2d751b3356c0738c83241f34a7281e606c963f57084456046', '2026-12-09 10:55:28', '2026-11-13 10:19:42', '2026-11-09 11:55:28');

-- --------------------------------------------------------

--
-- Table structure for table `admissions`
--

CREATE TABLE `admissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) DEFAULT NULL,
  `application_number` varchar(30) NOT NULL,
  `applicant_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `guarantor_name` varchar(100) NOT NULL,
  `guarantor_email` varchar(100) DEFAULT NULL,
  `guarantor_phone` varchar(20) DEFAULT NULL,
  `guarantor_relationship` varchar(50) DEFAULT NULL,
  `status` enum('pending','under_review','cbt_completed','approved','rejected') DEFAULT 'pending',
  `exam_code` varchar(10) DEFAULT NULL,
  `exam_code_hash` varchar(255) DEFAULT NULL,
  `cbt_response_deadline` datetime DEFAULT NULL,
  `exam_expires_at` datetime DEFAULT NULL,
  `cbt_attempt_started_at` datetime DEFAULT NULL,
  `cbt_exam_id` int(10) UNSIGNED DEFAULT NULL,
  `cbt_scheduled_at` datetime DEFAULT NULL,
  `reviewed_by` int(10) UNSIGNED DEFAULT NULL,
  `applied_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admissions`
--

INSERT INTO `admissions` (`id`, `org_id`, `application_number`, `applicant_name`, `email`, `phone`, `guarantor_name`, `guarantor_email`, `guarantor_phone`, `guarantor_relationship`, `status`, `exam_code`, `exam_code_hash`, `cbt_response_deadline`, `exam_expires_at`, `cbt_attempt_started_at`, `cbt_exam_id`, `cbt_scheduled_at`, `reviewed_by`, `applied_at`) VALUES
(1, 1, 'APP-2026-001', 'Chioma Ihugba', 'chiomaihugba@gmail.com', '04033333333', '', NULL, NULL, NULL, 'under_review', NULL, NULL, '2026-09-25 04:52:03', NULL, NULL, NULL, NULL, NULL, '2026-09-06 18:58:00'),
(2, 1, 'APP-2026-002', 'Osemudiamhen Moses Osas', 'osasmoses@proton.me', '08043281337', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-14 09:53:54'),
(3, 1, 'APP-2026-003', 'Sodipe Tumininu Esther', 'queentutu234@gmail.com', '09163398468', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-14 09:56:27'),
(4, 1, 'APP-2026-004', 'Ezeh Ifeanyi Wisdom', 'ei711283@gmail.com', '07043277337', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-14 13:20:54'),
(5, 1, 'APP-2026-005', 'Somto Ihugba', 'somtoihugba@yahoo.com', '08037613490', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'under_review', NULL, '$2y$10$dh/p4XuBxVcMJunZKuDLaevxon2NAwU37GBky//PGCuyLblv8iM96', '2026-10-09 01:41:28', '2026-10-09 01:41:28', NULL, 3, NULL, NULL, '2026-09-15 14:43:11'),
(6, 1, 'APP-2026-006', 'Daniel Solomon', 'danielsolomon@gmail.com', '09167773267', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-15 14:45:15'),
(7, 1, 'APP-2026-007', 'Ogandu Stephanie Chinemerem', 'sheisstephanie222@gmail.com', '07046834219', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'approved', NULL, NULL, '2026-10-18 01:41:55', NULL, NULL, NULL, NULL, NULL, '2026-09-15 14:50:27'),
(9, 1, 'APP-2026-008', 'Ezeh Chinaza Elizabeth', 'chinazaez@gmail.com', '08099559999', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'under_review', NULL, NULL, '2026-10-22 03:20:33', NULL, NULL, NULL, NULL, NULL, '2026-09-17 10:55:18'),
(10, 1, 'APP-2026-009', 'Folarin Balogun', 'folabalogun@gmail.com', '09034245643', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'approved', NULL, NULL, '2026-09-25 23:09:04', '2026-09-24 13:09:33', NULL, 3, NULL, NULL, '2026-09-17 11:51:47'),
(11, 1, 'APP-2026-010', 'Agu Values', 'aguvalues@gmail.com', '09067653281', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'cbt_completed', NULL, NULL, '2026-09-25 23:07:30', '2026-09-24 13:07:50', NULL, 3, NULL, NULL, '2026-09-20 20:56:18'),
(12, 1, 'APP-2026-011', 'Lewyike God\'s-Kingdom', 'lewygk@yahoo.com', '07064532397', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'approved', NULL, NULL, '2026-09-25 23:01:26', '2026-09-24 13:04:31', NULL, 3, NULL, NULL, '2026-09-20 20:58:45'),
(13, 1, 'APP-2026-012', 'Jacob Ramsey', 'jacobramsey@gmail.com', '04033333333', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'under_review', NULL, NULL, '2026-09-25 04:47:46', '2026-09-23 18:51:09', NULL, 3, NULL, NULL, '2026-09-22 12:35:12'),
(14, 1, 'APP-2026-013', 'Ifeanyi wisdom', 'eifeanyi320@gmail.com', '09163398468', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'approved', NULL, NULL, '2026-09-26 22:34:12', '2026-09-25 12:39:01', NULL, 3, NULL, NULL, '2026-09-25 11:33:46'),
(15, 1, 'APP-2026-017', 'Delu Sunbo', 'delusumbo@gmail.com', '07043277337', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'approved', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-16 14:57:35'),
(19, 1, 'APP-2026-014', 'ifeanyi ifeanyi', 'ifevnyi@proton.me', '09163398468', 'Olumide Abikoye', 'oabikay@yahoo.com', '09050408571', 'Employer', 'cbt_completed', NULL, NULL, '2026-10-24 23:30:06', '2026-10-23 12:33:09', '2026-10-23 11:33:09', 3, NULL, NULL, '2026-10-23 12:25:17'),
(20, 1, '0', 'Ayomide Shomolu', 'ayo@gmail.com', '8012345678', 'Olumide Abikoye', 'oabikay@yahoo.com', '8087654321', 'Uncle', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-23 17:39:46'),
(24, 1, 'APP-2026-015', 'Ayomide Shomolu', 'ayo22@gmail.com', '8012345678', 'Olumide Abikoye', 'oabikay@yahoo.com', '8087654321', 'Uncle', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-23 18:31:28'),
(25, 1, 'APP-2026-016', 'Chimsom Chuka Eze', 'chuka222@gmail.com', '8072383231', 'Olumide Abikoye', 'oabikay@yahoo.com', '8023234777', 'Neighbor', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-23 18:31:35'),
(26, 1, 'APP-2026-018', 'james', 'yes@gmail.com', '9058948473', 'Olumide Abikoye', 'oabikay221@yahoo.com', '97436346343', 'father', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-10 16:57:18'),
(27, 1, 'APP-2026-019', 'Chiom Chuka Eze', 'chu222@gmail.com', '80783231', 'Olumide Abikoye', 'oabika323y@yahoo.com', '8023234777', 'Neighbor', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-10 16:59:54'),
(28, 1, 'APP-2026-020', 'jaes', 'es@gmail.com', '9038948473', 'Olumide Abikoye', 'oabikay221@yahoo.com', '97436346343', 'father', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-10 16:59:58'),
(29, 1, 'APP-2026-021', 'raymond', 'raym@gmail.com', '8.04342E+13', 'Olumide Abikoye', 'oabikay221@yahoo.com', '8087654321', 'Uncle', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-10 17:02:41'),
(30, 1, 'APP-2026-022', 'guye Chuka Eze', 'guye@gmail.com', '80783231', 'Olumide Abikoye', 'oabika323y@yahoo.com', '8023234777', 'Neighbor', 'approved', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-10 17:02:44');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_logs`
--

CREATE TABLE `attendance_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `member_id` int(10) UNSIGNED DEFAULT NULL,
  `check_in` datetime NOT NULL,
  `check_out` datetime DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `status` enum('present','late','absent') DEFAULT 'present',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_logs`
--

INSERT INTO `attendance_logs` (`id`, `user_id`, `member_id`, `check_in`, `check_out`, `latitude`, `longitude`, `status`, `created_at`) VALUES
(4, NULL, 1, '2026-10-08 14:53:00', NULL, NULL, NULL, 'present', '2026-10-08 15:59:46'),
(5, NULL, 5, '2026-10-13 10:54:00', NULL, NULL, NULL, 'absent', '2026-10-13 11:55:20'),
(6, NULL, 1, '2026-10-16 11:36:00', NULL, NULL, NULL, 'present', '2026-10-16 12:36:15'),
(8, NULL, 2, '2026-10-19 11:29:00', NULL, NULL, NULL, 'present', '2026-10-19 12:29:54');

-- --------------------------------------------------------

--
-- Table structure for table `cbt_exams`
--

CREATE TABLE `cbt_exams` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT 60,
  `pass_mark` int(11) NOT NULL DEFAULT 50,
  `status` enum('draft','active','closed') DEFAULT 'draft',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cbt_exams`
--

INSERT INTO `cbt_exams` (`id`, `org_id`, `title`, `duration_minutes`, `pass_mark`, `status`, `created_at`) VALUES
(1, 26, 'Roll up', 60, 50, 'active', '2026-09-09 23:52:04'),
(2, NULL, 'rew', 60, 50, 'draft', '2026-09-15 17:19:50'),
(3, 1, 'Premier league History', 60, 70, 'active', '2026-09-22 12:10:51'),
(4, 1, 'History', 10, 50, 'active', '2026-10-16 15:01:59'),
(5, 1, 'Web design exam', 90, 70, 'draft', '2026-10-20 11:25:03'),
(6, 1, 'ifeanyi', 60, 50, 'draft', '2026-10-21 12:56:40');

-- --------------------------------------------------------

--
-- Table structure for table `cbt_questions`
--

CREATE TABLE `cbt_questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `exam_id` int(10) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `option_e` varchar(255) DEFAULT NULL,
  `correct_option` enum('A','B','C','D','E') NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cbt_questions`
--

INSERT INTO `cbt_questions` (`id`, `exam_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `correct_option`, `image_path`, `created_at`) VALUES
(1, 1, 'Roll it up', 'Yes', 'No', 'IDGAF', 'No I\'m Gay', '', 'D', NULL, '2026-09-09 23:59:36'),
(2, 3, 'Which of these clubs is the biggest football club in london?', 'West Ham', 'Ass-nal', 'Totteham Hotspur', 'Millwall', 'Chelsea', 'E', NULL, '2026-09-22 12:15:14'),
(3, 3, 'In October 2009, Sunderland scored a famous, bizarre goal against Liverpool thanks to a deflection off an unexpected object sitting on the pitch. What was the object, and who was responsible for it?', 'A giant inflatable flamingo brought out by the club mascot', 'A red beach ball thrown onto the pitch by a 16-year-old Liverpool fan', 'A stray seagull that had legally signed a contract as a central defender', 'A half-eaten steak pie dropped by the assistant referee', 'Arsène Wenger’s famous oversized sleeping-bag jacket', 'B', NULL, '2026-09-22 15:24:50'),
(4, 3, 'In April 2005, Newcastle United players Kieron Dyer and Lee Bowyer etched their names into Premier League history during a 3-0 defeat against Aston Villa. What unbelievable event occurred?', 'They decided to play rock-paper-scissors in the center circle to decide who takes a throw-in', 'They engaged in a full-blown fistfight with each other on the pitch while playing for the same team', 'They attempted a synchronized double-tackle on the referee', 'They sat on the grass and went on strike until the manager substituted them', 'They accidentally passed the ball to Aston Villa\'s manager', 'B', NULL, '2026-09-22 15:32:48'),
(5, 3, 'When Sheffield Wednesday forward Paolo Di Canio was shown a red card in 1998 and pushed referee Paul Alcock, what made the moment go down in internet comedy history?', 'The referee executed a martial arts counter-attack on the spot', 'The referee stumbled backward and collapsed in dramatic, super slow-motion like a falling tree', 'The referee accidentally high-fived Di Canio instead of pointing off the pitch', 'The ball boy ran onto the field to referee the remaining 20 minutes', 'Di Canio immediately pulled out a pizza slice to apologize', 'B', NULL, '2026-09-22 15:35:45'),
(6, 3, 'In 2005, Arsenal legends Robert Pires and Thierry Henry attempted to recreate Johan Cruyff\'s iconic \"passed penalty\" routine against Manchester City. What actually happened?', 'Henry kicked the ball out of the stadium entirely', 'Pires miskicked, grazed the top of the ball, panicked, touched it again, and gave away a free kick', 'The goalkeeper intercepted the pass and scored on the other end', 'The referee confiscated the ball for \"excessive swagger\"', 'Both players ran toward the ball at the same time and bumped heads', 'B', NULL, '2026-09-22 15:37:57'),
(7, 3, 'After scoring the opening goal in Manchester City’s legendary 6-1 thrashing of Manchester United at Old Trafford in 2011, what iconic slogan did Mario Balotelli reveal on his undershirt?', '\"Is This Paid In Cash?\"', '\"WHY ALWAYS ME?\"', '\"Don\'t Set Off Fireworks In My Bathroom\"', '\"Sorry Sir Alex\"', '\"I Thought This Was A Friendly\"', 'B', NULL, '2026-09-22 15:47:52'),
(8, 3, 'In 2003, Birmingham City midfielder David Dunn attempted a super-flashy \"rabona\" cross against rivals Aston Villa. How did that turn out for him?', 'He tripped over his own legs, kicked his own ankle, and collapsed flat on his face', 'He scored an overhead bicycle kick from outside the penalty box', 'The ball landed in the manager\'s cup of hot tea', 'He accidentally chipped his own goalkeeper from 40 yards away', 'The referee booked him for \"showing off\"', 'A', NULL, '2026-09-22 15:54:59'),
(9, 3, 'In 2009, Hull City’s Jimmy Bullard scored a penalty against Manchester City and led one of the most famous goal celebrations in football history. What did he do?', 'He took off his jersey to reveal a shirt that said \"Hire Me Pep\"', 'He ran to the opposition fans and challenged them to a arm-wrestling contest', 'He sat all his teammates down on the pitch and gave them a mock, angry team talk like manager Phil Brown', 'He pulled out a folding chair and took a quick 30-second nap on the pitch', 'He did the moonwalk all the way back to the center circle', 'C', NULL, '2026-09-22 15:57:42'),
(10, 3, 'During the infamous \"Battle of Old Trafford\" between Arsenal and Manchester United in 2003, what did Arsenal defender Martin Keown do immediately after Ruud van Nistelrooy missed a last-minute penalty?', 'He offered Van Nistelrooy a gentle hug to cheer him up', 'He executed a backflip directly over the referee', 'He sprinted to the corner flag and snapped it in half', 'He jumped straight over Van Nistelrooy, screamed in his face, and smashed him on the back of the head', 'He ran off the pitch and sat in the dugout', 'D', NULL, '2026-09-22 15:59:57'),
(11, 3, 'In February 2016, Manchester United manager Louis van Gaal got so fed up with Arsenal players diving that he decided to demonstrate it to the fourth official. What did he do on the touchline?', 'He threw his clipboards and glasses directly at the referee', 'He started rolling on the grass for two full minutes', 'He called his assistant manager over and tackled him to the ground', 'He challenged the linesman to a footrace along the touchline', 'He dramatically threw himself backward onto his back, lying flat on the floor live on TV', 'E', NULL, '2026-09-22 16:01:44'),
(12, 2, 'this', 'ha', 'hu', 'he', 'ho', 'hi', 'E', NULL, '2026-10-08 15:08:48'),
(13, 4, 'how many letters are in an alphabet?', '23', '24', '25', '26', '27', 'D', NULL, '2026-10-16 15:06:15'),
(24, 6, 'What is the capital of France?', 'Paris', 'Lyon', 'Marseille', 'Nice', NULL, 'A', 'uploads/cbt-questions/43efa5c814edf420bc9a0e620e27c2bc.jpg', '2026-10-23 12:12:56'),
(25, 6, 'What is the capital of Nigeria?', 'Lagos', 'Edo', 'Enugu', 'Abuja', 'Kebbi', 'D', 'uploads/cbt-questions/b1f2d610668f904e2c8a4fa153a355f8.jpg', '2026-10-23 12:12:56'),
(26, 6, 'What is the capital of the U.S.A?', 'Florida', 'New York', 'Washington', 'Ohio', NULL, 'C', NULL, '2026-10-23 12:12:56'),
(28, 6, 'What is the capital of Nigeria?', 'Lagos', 'Edo', 'Enugu', 'Abuja', 'Kebbi', 'D', 'uploads/cbt-questions/abe353df7037bea9bb9dab1c8fbc1ee9.jpg', '2026-11-10 16:54:01'),
(29, 6, 'What is the capital of the U.S.A?', 'Florida', 'New York', 'Washington', 'Ohio', NULL, 'C', NULL, '2026-11-10 16:54:01');

-- --------------------------------------------------------

--
-- Table structure for table `cbt_rate_limits`
--

CREATE TABLE `cbt_rate_limits` (
  `action_key` varchar(40) NOT NULL,
  `subject_hash` char(64) NOT NULL,
  `window_started_at` datetime NOT NULL,
  `attempts` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cbt_rate_limits`
--

INSERT INTO `cbt_rate_limits` (`action_key`, `subject_hash`, `window_started_at`, `attempts`) VALUES
('cbt_code_request_ip', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3', '2026-10-23 11:32:02', 1),
('cbt_code_verify_admission', 'ef2d127de37b942baad06145e54b0c619a1f22327b2ebbcfbec78f5564afe39d', '2026-10-07 14:06:33', 1),
('cbt_code_verify_email', '483b9ab38cdbcd2fa6d16c69ddf4545a548b358395ac46ac6d268194d72eefce', '2026-10-23 11:33:08', 1),
('cbt_code_verify_ip', 'eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3', '2026-10-23 11:33:08', 1);

-- --------------------------------------------------------

--
-- Table structure for table `cbt_results`
--

CREATE TABLE `cbt_results` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) DEFAULT NULL,
  `exam_id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED DEFAULT NULL,
  `admission_id` int(10) UNSIGNED DEFAULT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `status` enum('passed','failed') NOT NULL,
  `taken_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cbt_results`
--

INSERT INTO `cbt_results` (`id`, `org_id`, `exam_id`, `member_id`, `admission_id`, `score`, `status`, `taken_at`) VALUES
(1, 1, 3, NULL, 12, 100, 'passed', '2026-09-24 12:06:35'),
(2, 1, 3, NULL, 11, 10, 'failed', '2026-09-24 12:08:49'),
(3, 1, 3, NULL, 10, 60, 'failed', '2026-09-24 13:33:34'),
(7, 1, 3, NULL, 19, 20, 'failed', '2026-10-23 11:40:02');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `owner_name` varchar(150) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` varchar(20) DEFAULT NULL,
  `category` varchar(50) DEFAULT 'General',
  `uploaded_by` int(10) UNSIGNED DEFAULT NULL,
  `zone_id` int(10) UNSIGNED DEFAULT NULL,
  `subzone_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `org_id`, `title`, `owner_name`, `file_path`, `file_type`, `file_size`, `category`, `uploaded_by`, `zone_id`, `subzone_id`, `created_at`) VALUES
(5, 1, 'sumgba', 'john doe', 'uploads/documents/doc_6aa68c0e84b403.61473684.png', 'PNG', '299 KB', 'General', NULL, NULL, NULL, '2026-09-13 12:42:06'),
(8, 1, 'new', NULL, 'uploads/documents/doc_6ab04746a0f107.07973435.pdf', 'PDF', '231 KB', 'General', NULL, 2, NULL, '2026-09-20 21:51:18'),
(11, 1, 'Donald Trump Nudes', 'Kamala Harris', 'uploads/documents/doc_6ab1716a0c3bc8.51394726.png', 'PNG', '67 KB', 'General', 1, 1, NULL, '2026-09-21 19:03:22'),
(12, 1, 'Queen Elizabeth\'s Drug case', 'Prince Charles', 'uploads/documents/doc_6ab248399a18c7.82019220.png', 'PNG', '67 KB', 'General', 1, 2, NULL, '2026-09-22 10:19:54'),
(14, 1, 'Tinubuuuu', 'Peter obi', 'uploads/documents/doc_6ab510a6636fe6.94342018.png', 'PDF', '67 KB', 'General', 1, 2, NULL, '2026-09-24 12:59:34'),
(15, 26, 'Aledoy org test', 'Lu Abikoye', 'uploads/documents/doc_6ace2d6e6939b3.62979833.png', 'PNG', '193 KB', 'General', NULL, NULL, NULL, '2026-10-13 14:09:02'),
(16, 1, 'sumgba', 'john doe', 'uploads/documents/doc_6ad7492ca0c821.57203653.jpeg', 'JPEG', '124 KB', 'General', 1, 2, NULL, '2026-10-20 11:57:48');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `event_type` varchar(50) DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `capacity` int(10) UNSIGNED DEFAULT NULL,
  `booking_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `status` enum('scheduled','cancelled') NOT NULL DEFAULT 'scheduled',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `org_id`, `title`, `event_type`, `event_date`, `event_time`, `venue`, `capacity`, `booking_fee`, `description`, `status`, `created_at`) VALUES
(1, 1, 'See Gobe Saturday 🎉🔥💥', 'Party', '2026-10-17', '12:00:00', 'Eko Hotel', NULL, 0.00, NULL, 'scheduled', '2026-10-08 17:09:37'),
(2, 1, 'ssssssss', 'sssssssss', '2026-10-24', '00:00:00', 'sssssssss', NULL, 0.00, NULL, 'cancelled', '2026-10-08 17:17:44'),
(3, 1, 'Run away concert', 'Concert', '2026-10-18', '18:30:00', 'National Theatre', 100, 0.00, NULL, 'scheduled', '2026-10-08 17:50:05'),
(4, 1, 'Game Night', 'Games', '2026-10-20', '20:00:00', 'Lekki Arcade Arena', NULL, 0.00, NULL, 'scheduled', '2026-10-08 17:53:14'),
(5, 1, 'Aledoy meetup', 'Organization', '2026-10-22', '13:06:00', 'Aledoy', NULL, 0.00, NULL, 'scheduled', '2026-10-13 13:06:44'),
(6, 1, 'ffffff', 'meeting', '2026-10-24', '11:56:00', 'Eko Hotel', NULL, 0.00, 'wwwwwwwwww', 'scheduled', '2026-10-16 11:55:32'),
(7, 1, 'test', 'bbbbbbbbbb', '2026-10-21', '21:51:00', 'National Theatre', 19, 0.00, NULL, 'scheduled', '2026-10-16 15:46:31'),
(8, 1, 'New years', 'Party', '2026-10-27', '13:00:00', 'Eko Hotel', 35, 0.00, NULL, 'scheduled', '2026-10-20 11:52:51'),
(9, 1, 'Lu\'s Retirement Speach', 'Service', '2048-12-26', '17:00:00', 'Aledoy', NULL, 5450000.00, NULL, 'scheduled', '2026-10-23 18:05:28'),
(10, 1, 'James Clear', 'Service', '2026-10-29', '00:00:00', 'Asshole rock', NULL, 23342.00, NULL, 'scheduled', '2026-10-27 11:54:54'),
(11, 1, 'OBLEEEE', 'Party', '2026-12-25', '22:10:00', 'Eko Hotel', NULL, 45000.00, NULL, 'scheduled', '2026-11-10 17:10:53');

-- --------------------------------------------------------

--
-- Table structure for table `event_attendance`
--

CREATE TABLE `event_attendance` (
  `id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `status` enum('attended','missed','excused') DEFAULT 'missed',
  `recorded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_rsvps`
--

CREATE TABLE `event_rsvps` (
  `id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `status` enum('booked','waitlisted','cancelled') DEFAULT 'booked',
  `booked_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_rsvps`
--

INSERT INTO `event_rsvps` (`id`, `member_id`, `event_id`, `status`, `booked_at`) VALUES
(1, 1, 1, 'booked', '2026-10-08 17:59:19'),
(2, 1, 4, 'booked', '2026-10-08 17:53:32'),
(3, 1, 3, 'booked', '2026-10-08 17:53:44'),
(4, 1, 5, 'booked', '2026-10-13 13:59:15'),
(5, 1, 6, 'booked', '2026-10-16 12:10:23'),
(6, 1, 8, 'cancelled', '2026-10-27 11:48:08'),
(7, 1, 7, 'booked', '2026-10-20 11:54:32'),
(8, 1, 10, 'booked', '2026-10-27 12:01:09'),
(9, 1, 11, 'booked', '2026-11-10 17:11:23');

-- --------------------------------------------------------

--
-- Table structure for table `finance_transactions`
--

CREATE TABLE `finance_transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `reference` varchar(50) NOT NULL,
  `member_id` int(10) UNSIGNED DEFAULT NULL,
  `levy_id` int(10) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `type` enum('membership_dues','admission_fee','event','levy','other') NOT NULL,
  `status` enum('pending','successful','failed') DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `finance_transactions`
--

INSERT INTO `finance_transactions` (`id`, `reference`, `member_id`, `levy_id`, `amount`, `type`, `status`, `paid_at`, `created_at`) VALUES
(1, 'DEMO-FIN-PAY-001', NULL, NULL, 45000.00, 'membership_dues', 'successful', '2026-10-08 08:00:00', '2026-10-08 08:00:00'),
(2, 'DEMO-FIN-PAY-002', NULL, NULL, 15000.00, 'other', 'successful', '2026-09-12 09:30:00', '2026-09-12 09:30:00'),
(3, 'DEMO-FIN-PAY-003', NULL, NULL, 25000.00, 'membership_dues', 'pending', NULL, '2026-10-07 10:15:00'),
(4, 'DEMO-FIN-PAY-004', NULL, NULL, 5000.00, 'other', 'failed', NULL, '2026-10-06 11:45:00'),
(13, 'OFF-20261009-8272AE7A76A7', 1, NULL, 5000.00, 'event', 'successful', '2026-10-09 11:44:00', '2026-10-09 12:45:21'),
(14, 'OFF-20261016-0029F3A25EE6', 1, NULL, 5000.00, 'membership_dues', 'successful', '2026-10-16 11:32:00', '2026-10-16 12:34:38'),
(15, 'OFF-20261016-A602BF621C97', 13, NULL, 35342.36, 'membership_dues', 'successful', '2026-10-16 14:10:00', '2026-10-16 15:11:57'),
(16, 'OFF-20261016-00535AE0085F', 1, NULL, 45678.38, 'membership_dues', 'successful', '2026-10-16 14:15:00', '2026-10-16 15:15:47'),
(17, 'OFF-20261019-F39472992BA6', 1, NULL, 79035.00, 'membership_dues', 'successful', '2026-10-19 11:48:00', '2026-10-19 12:49:02'),
(18, 'PAY-1-20261026142518-DBA1848D', 1, NULL, 10885993.26, 'membership_dues', 'pending', NULL, '2026-10-26 15:25:19'),
(19, 'PAY-1-20261026143259-EE88AC43', 1, NULL, 25473.01, 'membership_dues', 'pending', NULL, '2026-10-26 15:33:01'),
(20, 'PAY-1-20261027103850-A49D257B', 1, NULL, 5000.00, 'membership_dues', 'successful', '2026-10-27 10:39:39', '2026-10-27 11:38:56'),
(21, 'EVT-9-1-1793098101-E2F60F23', 1, NULL, 5450000.00, 'event', 'pending', NULL, '2026-10-27 11:48:22'),
(22, 'EVT-10-1-1793098852-A75C8883', 1, NULL, 23342.00, 'event', 'successful', '2026-10-27 12:01:09', '2026-10-27 12:00:53'),
(23, 'PAY-1-20261027133507-928B2912', 1, NULL, 43297.64, 'membership_dues', 'successful', '2026-10-27 13:35:50', '2026-10-27 14:35:09'),
(24, 'EVT-9-1-1794319458-268C1EF2', 1, NULL, 5450000.00, 'event', 'pending', NULL, '2026-11-10 15:04:22'),
(25, 'EVT-11-1-1794327070-EECE185C', 1, NULL, 45000.00, 'event', 'successful', '2026-11-10 17:11:23', '2026-11-10 17:11:11'),
(26, 'PAY-1-20261110161224-26CCB565', 1, NULL, 50000.00, 'membership_dues', 'successful', '2026-11-10 16:12:35', '2026-11-10 17:12:24');

-- --------------------------------------------------------

--
-- Table structure for table `levies`
--

CREATE TABLE `levies` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) NOT NULL,
  `title` varchar(150) NOT NULL,
  `amount` decimal(12,2) UNSIGNED NOT NULL,
  `due_date` date NOT NULL,
  `scope_type` enum('organization','zone','subzone') NOT NULL,
  `scope_id` int(10) UNSIGNED DEFAULT NULL,
  `created_by` int(30) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) NOT NULL,
  `member_code` varchar(30) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `code` varchar(15) NOT NULL,
  `zone_id` int(10) UNSIGNED DEFAULT NULL,
  `subzone_id` int(10) UNSIGNED DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `state_of_origin` varchar(100) DEFAULT NULL,
  `home_address` text DEFAULT NULL,
  `profile_photo_path` varchar(255) DEFAULT NULL,
  `tier` varchar(50) DEFAULT NULL,
  `membership_valid_until` date DEFAULT NULL,
  `emergency_contact_name` varchar(150) DEFAULT NULL,
  `emergency_contact_phone` varchar(30) DEFAULT NULL,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `language` varchar(50) DEFAULT 'English (Nigeria)',
  `timezone` varchar(50) DEFAULT 'Africa/Lagos',
  `date_format` varchar(20) DEFAULT 'DD/MM/YYYY',
  `currency_display` varchar(20) DEFAULT 'Nigeria/Naira',
  `status` enum('active','pending','suspended') DEFAULT 'active',
  `joined_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `title_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `org_id`, `member_code`, `first_name`, `last_name`, `email`, `password`, `phone`, `code`, `zone_id`, `subzone_id`, `date_of_birth`, `occupation`, `state_of_origin`, `home_address`, `profile_photo_path`, `tier`, `membership_valid_until`, `emergency_contact_name`, `emergency_contact_phone`, `two_factor_enabled`, `language`, `timezone`, `date_format`, `currency_display`, `status`, `joined_date`, `created_at`, `updated_at`, `title_id`) VALUES
(1, 1, 'ASC-001', 'Ezeh', 'Ifeanyi', 'ei711283@gmail.com', '$2y$10$k8P7gejVHhD8TjKesOTOk.MWLd1Xg345ERcF0vBMCBoZBlyPlUVpm', '07043277337', 'ASC-001', 1, 1, '2006-07-20', '', 'Enugu', '', 'uploads/profile-photos/7f63c8d4dbcee3b8ba6d607c95a06be1.jpg', NULL, NULL, 'Chinaza', '', 0, 'English (Nigeria)', 'Africa/Lagos', 'DD/MM/YYYY', 'Nigeria/Naira', 'active', '2026-09-06', '2026-09-06 18:08:33', '2026-10-21 16:11:09', 3),
(2, 1, 'ASC-002', 'Daniel', 'Solomon', 'danielsolomon@gmail.com', '$2y$10$/82uHdPjeRmxiedDTQBdO.v2A./Cnv7a6mFXg.GizPGjDisb1TunK', '08099999999', 'ASC-002', 1, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'English (Nigeria)', 'Africa/Lagos', 'DD/MM/YYYY', 'Nigeria/Naira', 'active', '2026-09-06', '2026-09-06 18:40:56', '2026-10-21 16:12:14', 5),
(3, 1, 'ASC-003', 'Fola', 'Shomolu', 'folasho@gmail.com', '$2y$10$6bfD.ZHuW4kKCBJ0y7FUcOQB5tkeEZKkhx9wjZQbr2V9s.Xc8W8xG', '07043277337', 'ASC-003', 2, 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'English (Nigeria)', 'Africa/Lagos', 'DD/MM/YYYY', 'Nigeria/Naira', 'active', '2026-09-20', '2026-09-20 20:37:29', '2026-10-21 16:12:45', 5),
(4, 1, 'ASC-004', 'Lewyike', 'God\'s-Kingdom', 'lewygk@yahoo.com', '$2y$10$0XvWAkF8W0VgQzSUqqmXxuAHxW0FGL6RE7/aHtmJg2EuKmlfGtWpS', '07064532397', 'ASC-004', 2, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'English (Nigeria)', 'Africa/Lagos', 'DD/MM/YYYY', 'Nigeria/Naira', 'pending', '2026-09-24', '2026-09-24 12:13:27', '2026-10-21 16:13:30', 4),
(5, 1, 'ASC-005', 'Folarin', 'Balogun', 'folabalogun@gmail.com', '$2y$10$4c.c6H.0QxtYRk3pgfsCfuoX.2FY2m6Or01j1c6mNWTtlOKjJ5DnW', '09034245643', 'ASC-005', 2, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'English (Nigeria)', 'Africa/Lagos', 'DD/MM/YYYY', 'Nigeria/Naira', 'active', '2026-09-24', '2026-09-24 14:01:42', '2026-10-16 14:44:48', NULL),
(13, 1, 'ASC-006', 'Ifeanyi', 'wisdom', 'eifeanyi320@gmail.com', '$2y$10$a/W31sod0.przPNyZWuS6OjXPNENFnqPVdmJWJd94mbSua.wLTGiu', '09163398468', 'ASC-006', 2, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'English (Nigeria)', 'Africa/Lagos', 'DD/MM/YYYY', 'Nigeria/Naira', 'active', '2026-10-16', '2026-10-16 14:37:17', '2026-10-21 16:30:11', 7),
(15, 1, 'ASC-007', 'Delu', 'Sunbo', 'delusumbo@gmail.com', '$2y$10$nAGEprnYkR2FJoctsoXiAOHa1uBnI/XdZoAmfNtIZ.euqMMscMiZ2', '07043277337', 'ASC-007', 3, 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'English (Nigeria)', 'Africa/Lagos', 'DD/MM/YYYY', 'Nigeria/Naira', 'active', '2026-10-20', '2026-10-20 16:13:35', '2026-10-21 16:43:08', 9),
(16, 1, 'ASC-008', 'guye', 'Chuka Eze', 'guye@gmail.com', '$2y$10$s6PrGvxJHs/WjbKXxnIzje9mbtFVh59JTk5jMTSLcNCpTatyVvrhe', '80783231', 'ASC-008', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'English (Nigeria)', 'Africa/Lagos', 'DD/MM/YYYY', 'Nigeria/Naira', 'active', '2026-11-13', '2026-11-13 12:09:47', '2026-11-13 12:09:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `member_levies`
--

CREATE TABLE `member_levies` (
  `levy_id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED NOT NULL,
  `amount` decimal(12,2) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `member_notification_preferences`
--

CREATE TABLE `member_notification_preferences` (
  `member_id` int(10) UNSIGNED NOT NULL,
  `email_due_reminder` tinyint(1) NOT NULL DEFAULT 1,
  `email_event_reminder` tinyint(1) NOT NULL DEFAULT 1,
  `email_general_announcement` tinyint(1) NOT NULL DEFAULT 1,
  `sms_reminder` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member_notification_preferences`
--

INSERT INTO `member_notification_preferences` (`member_id`, `email_due_reminder`, `email_event_reminder`, `email_general_announcement`, `sms_reminder`) VALUES
(1, 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `member_sessions`
--

CREATE TABLE `member_sessions` (
  `id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED NOT NULL,
  `device_label` varchar(150) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `last_active_at` datetime DEFAULT current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp(),
  `token_hash` char(64) DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member_sessions`
--

INSERT INTO `member_sessions` (`id`, `member_id`, `device_label`, `ip_address`, `last_active_at`, `created_at`, `token_hash`, `expires_at`) VALUES
(4, 1, 'Remembered browser', '::1', '2026-11-10 14:03:17', '2026-10-22 17:47:30', '8b370329ee400acd84f8c383f25ac772a9e01c11d1ac1f04e5ab627cc90a3ddf', '2026-11-21 16:47:30');

-- --------------------------------------------------------

--
-- Table structure for table `message_replies`
--

CREATE TABLE `message_replies` (
  `id` int(10) UNSIGNED NOT NULL,
  `thread_id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED DEFAULT NULL,
  `admin_account_id` int(30) DEFAULT NULL,
  `sender_type` enum('member','staff') NOT NULL DEFAULT 'member',
  `sender_name` varchar(150) DEFAULT NULL,
  `body` text NOT NULL,
  `sent_at` datetime(6) DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_replies`
--

INSERT INTO `message_replies` (`id`, `thread_id`, `member_id`, `admin_account_id`, `sender_type`, `sender_name`, `body`, `sent_at`) VALUES
(1, 1, 1, NULL, 'member', 'Ezeh Ifeanyi', 'ok bettt', '2026-10-13 15:33:55.152994'),
(2, 1, NULL, 1, 'staff', '23kj23kj2 k3j4jk3434', 'ok please send the project overview', '2026-10-14 09:33:58.976942'),
(3, 2, 2, NULL, 'member', 'Daniel Solomon', 'BROO', '2026-10-15 13:26:10.497543'),
(4, 1, NULL, 1, 'staff', '23kj23kj2 k3j4jk3434', 'good game', '2026-10-15 13:33:43.119515'),
(5, 2, NULL, 1, 'staff', '23kj23kj2 k3j4jk3434', 'rrrrr', '2026-10-16 11:15:03.409469'),
(6, 1, 1, NULL, 'member', 'Ezeh Ifeanyi', 'yeahhh', '2026-10-16 12:27:43.731518');

-- --------------------------------------------------------

--
-- Table structure for table `message_threads`
--

CREATE TABLE `message_threads` (
  `id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) NOT NULL,
  `sender_name` varchar(150) NOT NULL,
  `sender_avatar_initials` varchar(5) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `tag` varchar(50) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `member_last_read_at` datetime(6) DEFAULT NULL,
  `staff_last_read_at` datetime(6) DEFAULT NULL,
  `sent_at` datetime(6) DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_threads`
--

INSERT INTO `message_threads` (`id`, `member_id`, `org_id`, `sender_name`, `sender_avatar_initials`, `subject`, `body`, `tag`, `is_read`, `member_last_read_at`, `staff_last_read_at`, `sent_at`) VALUES
(1, 1, 1, 'Ezeh Ifeanyi', 'EI', 'New website design', 'Hello, i suggest we begin planning a new design', 'Member message', 0, '2026-10-20 10:59:04.756677', '2026-11-10 14:07:55.138442', '2026-10-13 15:14:50.616792'),
(2, 2, 1, 'Daniel Solomon', 'DS', 'test member', 'Broo can you see this', 'Member message', 0, '2026-10-15 15:24:12.981593', '2026-10-20 10:59:45.605859', '2026-10-15 13:21:58.126189');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `member_id` int(10) UNSIGNED DEFAULT NULL,
  `admission_id` int(10) UNSIGNED DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `member_id`, `admission_id`, `type`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, NULL, 13, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-09-22 12:35:12'),
(2, NULL, 13, 'under_review', 'Application status: Under Review', 'Your Associa8 application is now under review.', 0, '2026-09-22 12:38:02'),
(3, NULL, 13, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-09-23 17:47:46'),
(4, NULL, 1, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-09-23 17:52:03'),
(5, NULL, 12, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-09-24 12:01:29'),
(6, NULL, 12, 'cbt_completed', 'Application status: Cbt Completed', 'Your CBT assessment is complete. Score: 100%. Result: Passed. Final admission approval is still pending.', 0, '2026-09-24 12:06:35'),
(7, NULL, 11, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-09-24 12:07:31'),
(8, NULL, 11, 'cbt_completed', 'Application status: Cbt Completed', 'Your CBT assessment is complete. Score: 10%. Result: Failed. Final admission approval is still pending.', 0, '2026-09-24 12:08:49'),
(9, NULL, 10, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-09-24 12:09:04'),
(10, NULL, 12, 'approved', 'Application status: Approved', 'Your Associa8 application is now approved.', 0, '2026-09-24 12:13:27'),
(11, NULL, 10, 'cbt_completed', 'Application status: Cbt Completed', 'Your CBT assessment is complete. Score: 60%. Result: Failed. Final admission approval is still pending.', 0, '2026-09-24 13:33:34'),
(12, NULL, 10, 'approved', 'Application status: Approved', 'Your Associa8 application is now approved.', 0, '2026-09-24 14:01:42'),
(13, NULL, 14, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-09-25 11:33:47'),
(14, NULL, 14, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-09-25 11:34:12'),
(15, NULL, 5, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-10-07 14:41:29'),
(16, NULL, 14, 'approved', 'Application status: Approved', 'Your Associa8 application is now approved.', 0, '2026-10-16 14:37:18'),
(17, NULL, 7, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-10-16 14:41:55'),
(18, NULL, 7, 'approved', 'Application status: Approved', 'Your Associa8 application is now approved.', 0, '2026-10-16 14:42:22'),
(19, NULL, 15, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-10-16 14:57:35'),
(23, NULL, 15, 'approved', 'Application status: Approved', 'Your Associa8 application is now approved.', 0, '2026-10-20 16:13:36'),
(24, NULL, 9, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-10-20 16:20:33'),
(32, NULL, 19, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-10-23 12:25:17'),
(33, NULL, 19, 'under_review', 'Application status: Under Review', 'Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.', 0, '2026-10-23 12:30:07'),
(34, NULL, 19, 'cbt_completed', 'Application status: Cbt Completed', 'Your CBT assessment is complete. Score: 20%. Result: Failed. Final admission approval is still pending.', 0, '2026-10-23 12:40:02'),
(35, NULL, 24, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-10-23 18:31:28'),
(36, NULL, 25, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-10-23 18:31:36'),
(37, NULL, 26, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-11-10 16:57:19'),
(38, NULL, 27, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-11-10 16:59:55'),
(39, NULL, 28, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-11-10 16:59:58'),
(40, NULL, 29, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-11-10 17:02:41'),
(41, NULL, 30, 'pending', 'Application status: Pending', 'Your Associa8 application is now pending.', 0, '2026-11-10 17:02:44'),
(42, NULL, 30, 'approved', 'Application status: Approved', 'Your Associa8 application is now approved.', 0, '2026-11-13 12:09:53');

-- --------------------------------------------------------

--
-- Table structure for table `org-info`
--

CREATE TABLE `org-info` (
  `id` int(15) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(80) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `country` varchar(50) NOT NULL,
  `state` varchar(40) NOT NULL,
  `pricing` varchar(50) NOT NULL,
  `total-members` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `org-info`
--

INSERT INTO `org-info` (`id`, `name`, `type`, `email`, `phone`, `country`, `state`, `pricing`, `total-members`) VALUES
(1, 'Chelsea', 'church', 'sdfdf@eereref', '2147483647', 'erk/ejrjker', 'state1', 'professional', 2),
(2, 'mdnsddsddf', 'church', 'sdfd@gmail.com', '2147483647', 'erk/ejrjker', 'state1', 'professional', 2),
(3, 'ksdhskdshkd', 'association', 'errrrrrrr@kjfdf', '2147483647', 'nigeria', 'state2', 'professional', 3),
(4, 'eiueureur', 'association', 'sjkeukjwe@gma.com', '2147483647', 'nigeria', 'state2', 'professional', 6),
(5, 'games', 'club', 'fffffffff@gmail.com', '2147483647', 'Nigeria', 'state3', 'professional', 1031),
(10, 'iukerjkher', 'ngo', 'eiamd@gsnd', '9999', 'jsdjksjkd', 'state2', 'basic', 3),
(14, 'ddddddddd', 'association', 'ifevnyi@yahoo.com', '2147483647', 'Kenya', 'state3', 'elite', 3),
(16, 'new', 'ngo', 'rat@gmail.com', '2147483647', 'Kenya', 'state2', 'professional', 2),
(20, 'ksdhskdshkd', 'ngo', 'ei711283@gmail.com', '2147483647', 'oilkerljerjler', 'state1', 'professional', 2),
(23, 'mdnsddsddf', 'ngo', 'eifeanyi320@gmail.com', '2147483647', 'Botswana', 'state2', 'elite', 5),
(24, 'mdnsddsddf', 'church', 'luobikay@yahoo.com', '2147483647', 'Mozambique', 'state2', 'professional', 9),
(26, 'Aledoy Solution Limited', 'corporate', 'solutions@aledoy.com', '2147483647', 'Nigeria', 'state3', 'elite', 30);

-- --------------------------------------------------------

--
-- Table structure for table `portal_settings`
--

CREATE TABLE `portal_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) DEFAULT NULL,
  `portal_key` varchar(30) NOT NULL,
  `start_at` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portal_settings`
--

INSERT INTO `portal_settings` (`id`, `org_id`, `portal_key`, `start_at`, `end_at`, `updated_at`) VALUES
(1, NULL, 'admission', '2026-09-30 19:49:00', '2026-10-28 19:49:00', '2026-09-15 12:37:21'),
(2, NULL, 'cbt', '2026-09-22 12:01:00', '2026-09-30 12:02:00', '2026-09-22 12:02:10');

-- --------------------------------------------------------

--
-- Table structure for table `staff_invitations`
--

CREATE TABLE `staff_invitations` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) NOT NULL,
  `invited_by` int(30) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(16) DEFAULT NULL,
  `job_title` varchar(200) NOT NULL,
  `role` varchar(40) NOT NULL,
  `zone_id` int(10) UNSIGNED DEFAULT NULL,
  `subzone_id` int(10) UNSIGNED DEFAULT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `accepted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_invitations`
--

INSERT INTO `staff_invitations` (`id`, `org_id`, `invited_by`, `first_name`, `last_name`, `email`, `phone`, `job_title`, `role`, `zone_id`, `subzone_id`, `token_hash`, `expires_at`, `accepted_at`, `created_at`) VALUES
(1, 1, 1, 'Ifeanyi', 'Ezeh', 'ei711283@gmail.com', '07043277337', '', 'staff', NULL, NULL, 'fdaa2aa0b26ef6a261fe8bd740d3bb4d8a81a2ed53d367c3e44f9a1a86099a34', '2026-10-11 11:13:57', '2026-10-09 11:14:52', '2026-10-09 11:38:38'),
(3, 1, 1, 'ifevnyi', 'Ez', 'ifevnyi@proton.me', '09163398468', '', 'admin', NULL, NULL, '305a4897f2bc62c9da9a0a8eafb76db0232a89cba3abbbdbb4f6402faa2e26f4', '2026-10-11 11:50:40', '2026-10-09 11:52:46', '2026-10-09 12:50:40'),
(4, 1, 1, 'jj', 'ok', 'eifeanyi320@gmail.com', '07043277337', '', 'staff', NULL, NULL, 'b81bfdc109bbb68d8236e82cd92e204851bf942e3f696c1170dab190fca61e94', '2026-10-11 12:53:19', '2026-10-09 13:13:17', '2026-10-09 13:53:19'),
(6, 1, 1, 'Hailey', 'Pain', 'pain@gmail.com', '+2348043242222', 'Frontend', 'staff', NULL, NULL, '526a020ec572ebfde7c7d2d4aa9af72c44508bc765b3162aaad0bfa939a499c5', '2026-10-18 09:57:08', NULL, '2026-10-16 10:57:08'),
(7, 1, 1, 'David', 'Blessing', 'blessdave1234@gmail.com', '07043277337', '', 'staff', NULL, NULL, '5f8317995d29c1ab777771ca0ff577f6797c155d72c675eeb71184109e4d3023', '2026-10-18 14:49:12', NULL, '2026-10-16 15:49:12'),
(8, 1, 1, 'Daniel', 'Solomon', 'danielsolomon@gmail.com', '08099999999', '', 'zonal_admin', 1, 2, '37c81068fe0e280d5a067dd865cad20aa981f9aa70d361526a0902410dfc5dd7', '2026-10-28 12:56:06', NULL, '2026-10-26 13:56:06'),
(9, 1, 1, 'Delu', 'Sunbo', 'delusumbo@gmail.com', '07043277337', 'Frontend', 'subzonal_admin', 3, 7, 'faa4478393d5a69e88ccea89803794bfaaf3645a1a167d149b152e6e5d373d2a', '2026-11-12 16:06:42', NULL, '2026-11-10 17:06:42');

-- --------------------------------------------------------

--
-- Table structure for table `subzones`
--

CREATE TABLE `subzones` (
  `id` int(10) UNSIGNED NOT NULL,
  `zone_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `coordinator_name` varchar(150) DEFAULT NULL,
  `annual_dues` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subzones`
--

INSERT INTO `subzones` (`id`, `zone_id`, `name`, `coordinator_name`, `annual_dues`, `created_at`) VALUES
(1, 1, 'New york city', 'Barry Allen', 2453432.93, '2026-09-06 12:30:19'),
(2, 1, 'Florida', 'Barry Allen', 3295682.00, '2026-09-14 13:54:41'),
(3, 2, 'Yorkshire', 'Tom holland', 1367475.69, '2026-09-14 13:59:24'),
(4, 2, 'Tyneside', 'Eddy Howe', 1500000.00, '2026-09-14 14:00:44'),
(6, 2, 'Manchester', 'Cristiano Ronaldo', 2000000.00, '2026-09-15 17:12:02'),
(7, 3, 'Lagos', 'Olumide Abikoye', 3238474.53, '2026-10-21 16:34:28');

-- --------------------------------------------------------

--
-- Table structure for table `suspensions`
--

CREATE TABLE `suspensions` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) DEFAULT NULL,
  `member_id` int(10) UNSIGNED NOT NULL,
  `reason` varchar(255) NOT NULL,
  `action_type` enum('suspension','reinstatement') NOT NULL DEFAULT 'suspension',
  `status` enum('active','under_review','completed') NOT NULL DEFAULT 'active',
  `action_date` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suspensions`
--

INSERT INTO `suspensions` (`id`, `org_id`, `member_id`, `reason`, `action_type`, `status`, `action_date`, `created_at`) VALUES
(1, NULL, 1, 'yowa', 'suspension', 'active', '2026-09-06', '2026-09-06 18:25:19'),
(2, NULL, 2, 'gdgdh', 'suspension', 'under_review', '2026-09-15', '2026-09-15 17:14:45'),
(3, NULL, 1, 'ghfr', 'reinstatement', 'completed', '2026-09-17', '2026-09-17 11:09:59'),
(4, NULL, 1, 'sdksdsd', 'suspension', 'active', '2026-09-17', '2026-09-17 11:47:16'),
(5, NULL, 2, 'sdsssss', 'suspension', 'active', '2026-09-17', '2026-09-17 11:48:36'),
(6, NULL, 2, 'this', 'reinstatement', 'completed', '2026-09-17', '2026-09-17 16:45:59'),
(7, NULL, 2, 'Nah ashawo', 'suspension', 'active', '2026-09-21', '2026-09-21 15:48:31'),
(8, NULL, 1, 'Good guy', 'reinstatement', 'completed', '2026-09-21', '2026-09-21 15:48:59'),
(9, NULL, 2, 'blah', 'reinstatement', 'completed', '2026-09-21', '2026-09-21 18:43:18'),
(10, 1, 4, 'Late comer', 'suspension', 'under_review', '2026-10-20', '2026-10-20 15:57:39');

-- --------------------------------------------------------

--
-- Table structure for table `titles`
--

CREATE TABLE `titles` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) NOT NULL,
  `scope` enum('hq','zone','subzone') NOT NULL DEFAULT 'hq',
  `title` varchar(100) NOT NULL,
  `level` tinyint(3) UNSIGNED NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `titles`
--

INSERT INTO `titles` (`id`, `org_id`, `scope`, `title`, `level`, `description`, `created_at`) VALUES
(3, 1, 'hq', 'President', 1, 'Head on a global scope', '2026-10-20 11:34:38'),
(4, 1, 'hq', 'Vice-president', 2, 'Second in command on a global scope', '2026-10-20 11:34:53'),
(5, 1, 'zone', 'President', 1, 'Head on a zonal level', '2026-10-21 16:07:39'),
(7, 1, 'zone', 'Vice-president', 2, 'Second in command on a zonal level', '2026-10-21 16:22:07'),
(8, 1, 'subzone', 'President', 1, 'Head on a sub-zonal level', '2026-10-21 16:27:30'),
(9, 1, 'subzone', 'Vice-president', 2, 'Second in command on a sub-zonal level', '2026-10-21 16:29:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','manager','staff') NOT NULL DEFAULT 'staff',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Delu', 'Sumbo', 'delusumbo@gmail.com', '$2y$10$wkeIJPUV3pBVJUtEgXsRHuI.i8XdVQhFr0bbI27oM.wyyA1h6avb6', 'staff', 'active', '2026-09-21 17:58:03', '2026-09-21 17:58:03');

-- --------------------------------------------------------

--
-- Table structure for table `user_module_permissions`
--

CREATE TABLE `user_module_permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `module_key` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_module_permissions`
--

INSERT INTO `user_module_permissions` (`id`, `user_id`, `module_key`) VALUES
(2, 1, 'admission'),
(3, 1, 'attendance'),
(1, 1, 'cbt_management');

-- --------------------------------------------------------

--
-- Table structure for table `zones`
--

CREATE TABLE `zones` (
  `id` int(10) UNSIGNED NOT NULL,
  `org_id` int(15) NOT NULL,
  `name` varchar(100) NOT NULL,
  `coordinator_name` varchar(150) DEFAULT NULL,
  `annual_dues` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `zones`
--

INSERT INTO `zones` (`id`, `org_id`, `name`, `coordinator_name`, `annual_dues`, `created_at`) VALUES
(1, 1, 'U.S.A', 'Ezeh Ifeanyi', 8562273.71, '2026-09-06 10:06:47'),
(2, 1, 'England', 'Peter Parker', 5356000.00, '2026-09-14 13:57:42'),
(3, 1, 'Nigeria', 'Barry Allen', 5322244.00, '2026-10-20 11:42:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `acc-info`
--
ALTER TABLE `acc-info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_username` (`username`),
  ADD KEY `acc_info_org_fk` (`org_id`);

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `admin-info`
--
ALTER TABLE `admin-info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `admin_info_org_fk` (`org_id`),
  ADD KEY `admin_info_acc_fk` (`acc_id`);

--
-- Indexes for table `admin_remember_tokens`
--
ALTER TABLE `admin_remember_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_remember_tokens_token_hash` (`token_hash`),
  ADD KEY `admin_remember_tokens_account_id` (`account_id`),
  ADD KEY `admin_remember_tokens_expires_at` (`expires_at`);

--
-- Indexes for table `admissions`
--
ALTER TABLE `admissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `application_number` (`application_number`),
  ADD KEY `reviewed_by` (`reviewed_by`),
  ADD KEY `admissions_org_fk` (`org_id`),
  ADD KEY `admissions_cbt_exam_idx` (`cbt_exam_id`);

--
-- Indexes for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `cbt_exams`
--
ALTER TABLE `cbt_exams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cbt_exams_org_fk` (`org_id`);

--
-- Indexes for table `cbt_questions`
--
ALTER TABLE `cbt_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_id` (`exam_id`);

--
-- Indexes for table `cbt_rate_limits`
--
ALTER TABLE `cbt_rate_limits`
  ADD PRIMARY KEY (`action_key`,`subject_hash`),
  ADD KEY `idx_cbt_rate_limits_window` (`window_started_at`);

--
-- Indexes for table `cbt_results`
--
ALTER TABLE `cbt_results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_cbt_admission_attempt` (`admission_id`),
  ADD KEY `exam_id` (`exam_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `cbt_results_org_fk` (`org_id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`),
  ADD KEY `documents_org_fk` (`org_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_org_date` (`org_id`,`event_date`,`status`);

--
-- Indexes for table `event_attendance`
--
ALTER TABLE `event_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_member_event` (`member_id`,`event_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `event_rsvps`
--
ALTER TABLE `event_rsvps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_member_event_rsvp` (`member_id`,`event_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `finance_transactions`
--
ALTER TABLE `finance_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `finance_transactions_levy_fk` (`levy_id`);

--
-- Indexes for table `levies`
--
ALTER TABLE `levies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `levies_org_due_date` (`org_id`,`due_date`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `member_code` (`member_code`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `members_ibfk_zone` (`zone_id`),
  ADD KEY `title_id` (`title_id`),
  ADD KEY `members_org_fk` (`org_id`);

--
-- Indexes for table `member_levies`
--
ALTER TABLE `member_levies`
  ADD PRIMARY KEY (`levy_id`,`member_id`),
  ADD KEY `member_levies_member_fk` (`member_id`);

--
-- Indexes for table `member_notification_preferences`
--
ALTER TABLE `member_notification_preferences`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `member_sessions`
--
ALTER TABLE `member_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `member_sessions_token_hash` (`token_hash`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `member_sessions_expires_at` (`expires_at`);

--
-- Indexes for table `message_replies`
--
ALTER TABLE `message_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `thread_id` (`thread_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `message_replies_thread_sent` (`thread_id`,`sent_at`),
  ADD KEY `message_replies_admin_account` (`admin_account_id`);

--
-- Indexes for table `message_threads`
--
ALTER TABLE `message_threads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `message_threads_org_sent` (`org_id`,`sent_at`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `notifications_admission_idx` (`admission_id`);

--
-- Indexes for table `org-info`
--
ALTER TABLE `org-info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `portal_settings`
--
ALTER TABLE `portal_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `portal_key` (`portal_key`),
  ADD KEY `portal_settings_org_fk` (`org_id`);

--
-- Indexes for table `staff_invitations`
--
ALTER TABLE `staff_invitations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_invitations_email` (`email`),
  ADD UNIQUE KEY `staff_invitations_token_hash` (`token_hash`),
  ADD KEY `staff_invitations_org_status` (`org_id`,`accepted_at`,`expires_at`),
  ADD KEY `staff_invitations_inviter_fk` (`invited_by`),
  ADD KEY `staff_invitations_zone_fk` (`zone_id`),
  ADD KEY `staff_invitations_subzone_fk` (`subzone_id`);

--
-- Indexes for table `subzones`
--
ALTER TABLE `subzones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `zone_subzone_name` (`zone_id`,`name`),
  ADD KEY `zone_id` (`zone_id`);

--
-- Indexes for table `suspensions`
--
ALTER TABLE `suspensions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `status` (`status`),
  ADD KEY `suspensions_org_fk` (`org_id`);

--
-- Indexes for table `titles`
--
ALTER TABLE `titles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `titles_org_scope_level_unique` (`org_id`,`scope`,`level`),
  ADD UNIQUE KEY `titles_org_scope_title_unique` (`org_id`,`scope`,`title`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_module_permissions`
--
ALTER TABLE `user_module_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_module_unique` (`user_id`,`module_key`);

--
-- Indexes for table `zones`
--
ALTER TABLE `zones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `org_name_unique` (`org_id`,`name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `acc-info`
--
ALTER TABLE `acc-info`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin-info`
--
ALTER TABLE `admin-info`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `admin_remember_tokens`
--
ALTER TABLE `admin_remember_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admissions`
--
ALTER TABLE `admissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cbt_exams`
--
ALTER TABLE `cbt_exams`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cbt_questions`
--
ALTER TABLE `cbt_questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `cbt_results`
--
ALTER TABLE `cbt_results`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `event_attendance`
--
ALTER TABLE `event_attendance`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_rsvps`
--
ALTER TABLE `event_rsvps`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `finance_transactions`
--
ALTER TABLE `finance_transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `levies`
--
ALTER TABLE `levies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `member_sessions`
--
ALTER TABLE `member_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `message_replies`
--
ALTER TABLE `message_replies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `message_threads`
--
ALTER TABLE `message_threads`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `org-info`
--
ALTER TABLE `org-info`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `portal_settings`
--
ALTER TABLE `portal_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `staff_invitations`
--
ALTER TABLE `staff_invitations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `subzones`
--
ALTER TABLE `subzones`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `suspensions`
--
ALTER TABLE `suspensions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `titles`
--
ALTER TABLE `titles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_module_permissions`
--
ALTER TABLE `user_module_permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `zones`
--
ALTER TABLE `zones`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `acc-info`
--
ALTER TABLE `acc-info`
  ADD CONSTRAINT `acc_info_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `admin-info`
--
ALTER TABLE `admin-info`
  ADD CONSTRAINT `admin_info_acc_fk` FOREIGN KEY (`acc_id`) REFERENCES `acc-info` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admin_info_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `admin_remember_tokens`
--
ALTER TABLE `admin_remember_tokens`
  ADD CONSTRAINT `admin_remember_tokens_account_fk` FOREIGN KEY (`account_id`) REFERENCES `acc-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `admissions`
--
ALTER TABLE `admissions`
  ADD CONSTRAINT `admissions_cbt_exam_fk` FOREIGN KEY (`cbt_exam_id`) REFERENCES `cbt_exams` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_ibfk_1` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  ADD CONSTRAINT `attendance_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_logs_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cbt_exams`
--
ALTER TABLE `cbt_exams`
  ADD CONSTRAINT `cbt_exams_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cbt_questions`
--
ALTER TABLE `cbt_questions`
  ADD CONSTRAINT `cbt_questions_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `cbt_exams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cbt_results`
--
ALTER TABLE `cbt_results`
  ADD CONSTRAINT `cbt_results_admission_fk` FOREIGN KEY (`admission_id`) REFERENCES `admissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cbt_results_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `cbt_exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cbt_results_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cbt_results_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `documents_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_attendance`
--
ALTER TABLE `event_attendance`
  ADD CONSTRAINT `event_attendance_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_attendance_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_rsvps`
--
ALTER TABLE `event_rsvps`
  ADD CONSTRAINT `event_rsvps_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_rsvps_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `finance_transactions`
--
ALTER TABLE `finance_transactions`
  ADD CONSTRAINT `finance_transactions_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `finance_transactions_levy_fk` FOREIGN KEY (`levy_id`) REFERENCES `levies` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `levies`
--
ALTER TABLE `levies`
  ADD CONSTRAINT `levies_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_ibfk_title` FOREIGN KEY (`title_id`) REFERENCES `titles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `members_ibfk_zone` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`),
  ADD CONSTRAINT `members_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `member_levies`
--
ALTER TABLE `member_levies`
  ADD CONSTRAINT `member_levies_levy_fk` FOREIGN KEY (`levy_id`) REFERENCES `levies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `member_levies_member_fk` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `member_notification_preferences`
--
ALTER TABLE `member_notification_preferences`
  ADD CONSTRAINT `member_notification_preferences_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `member_sessions`
--
ALTER TABLE `member_sessions`
  ADD CONSTRAINT `member_sessions_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_replies`
--
ALTER TABLE `message_replies`
  ADD CONSTRAINT `message_replies_admin_account_fk` FOREIGN KEY (`admin_account_id`) REFERENCES `acc-info` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `message_replies_ibfk_1` FOREIGN KEY (`thread_id`) REFERENCES `message_threads` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `message_replies_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_threads`
--
ALTER TABLE `message_threads`
  ADD CONSTRAINT `message_threads_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `message_threads_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_admission_fk` FOREIGN KEY (`admission_id`) REFERENCES `admissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portal_settings`
--
ALTER TABLE `portal_settings`
  ADD CONSTRAINT `portal_settings_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_invitations`
--
ALTER TABLE `staff_invitations`
  ADD CONSTRAINT `staff_invitations_inviter_fk` FOREIGN KEY (`invited_by`) REFERENCES `acc-info` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_invitations_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staff_invitations_subzone_fk` FOREIGN KEY (`subzone_id`) REFERENCES `subzones` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `staff_invitations_zone_fk` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `subzones`
--
ALTER TABLE `subzones`
  ADD CONSTRAINT `subzones_ibfk_zone` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `suspensions`
--
ALTER TABLE `suspensions`
  ADD CONSTRAINT `suspensions_ibfk_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `suspensions_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `titles`
--
ALTER TABLE `titles`
  ADD CONSTRAINT `titles_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_module_permissions`
--
ALTER TABLE `user_module_permissions`
  ADD CONSTRAINT `user_module_permissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `zones`
--
ALTER TABLE `zones`
  ADD CONSTRAINT `zones_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
