-- =====================================================================
-- Associa8 — complete database (schema + sample data)
--
-- This single file is the whole database. It already includes every
-- schema change made to date, so there are no separate migrations.
--
-- Fresh install:  create an empty database and import this file, e.g.
--   mysql -u <user> -p <database> < db/associa8.sql
-- Docker imports it automatically the first time the db volume is created.
--
-- It contains SAMPLE data (demo organisations and accounts). Do not use
-- it to overwrite a live database that holds real customer data.
-- =====================================================================

-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: cmp_c
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB-ubu2204

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `acc-info`
--

DROP TABLE IF EXISTS `acc-info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `acc-info` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `org_id` int(15) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`),
  KEY `acc_info_org_fk` (`org_id`),
  CONSTRAINT `acc_info_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `acc-info`
--

LOCK TABLES `acc-info` WRITE;
/*!40000 ALTER TABLE `acc-info` DISABLE KEYS */;
INSERT INTO `acc-info` VALUES
(1,1,'ifeanyi','$2y$10$y13pYMPQX9gxSV6Bi/e4.uE6FfVLZUjuzKicqwdO1G.ROkRLU99nS','888888','active','2026-10-08 18:39:54'),
(3,26,'oabikay','$2y$10$gt.1fHRO2ZUteGMClzNLoOk3.opDpTl3y73bwrM5QpteAMfH9KkNu','777777','active','2026-10-08 18:39:54'),
(8,1,'ei711283@gmail.com','$2y$10$U5An9K.DVJmQBEOjQ0KFnumq8jjnS/ESXxw38AgFJuEnqIjMIrCJC','','disabled','2026-10-09 12:14:52'),
(10,1,'ifevnyi@proton.me','$2y$10$6w5M5Faqablunuxrk9IxzOwCnjkwVoVXmVeaQfryn5oXzusdbSrOK','','active','2026-10-09 12:52:46'),
(12,1,'eifeanyi320@gmail.com','$2y$10$/GNlvixOEoq9WKQDZLEw..XR7WncWuZ2Obhy3DcgP8umA5/T8pe.W','','active','2026-10-09 14:13:17');
/*!40000 ALTER TABLE `acc-info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned NOT NULL,
  `action_type` varchar(50) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`),
  CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` VALUES
(1,1,'offline_payment_recorded','Offline payment OFF-20261009-8272AE7A76A7; NGN 5000.00; event; method: cash; recorded by: ifeanyi','2026-10-09 12:45:21'),
(2,1,'offline_payment_recorded','Offline payment OFF-20261016-0029F3A25EE6; NGN 5000.00; membership dues; method: bank transfer; recorded by: ifeanyi','2026-10-16 12:34:38'),
(3,13,'offline_payment_recorded','Offline payment OFF-20261016-A602BF621C97; NGN 35342.36; membership dues; method: bank transfer; recorded by: ifeanyi','2026-10-16 15:11:57'),
(4,1,'offline_payment_recorded','Offline payment OFF-20261016-00535AE0085F; NGN 45678.38; membership dues; method: bank transfer; recorded by: ifeanyi','2026-10-16 15:15:47'),
(5,1,'offline_payment_recorded','Offline payment OFF-20261019-F39472992BA6; NGN 79035.00; membership dues; method: bank transfer; recorded by: ifeanyi','2026-10-19 12:49:02');
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin-info`
--

DROP TABLE IF EXISTS `admin-info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin-info` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `org_id` int(15) NOT NULL,
  `acc_id` int(30) DEFAULT NULL,
  `first-name` varchar(100) NOT NULL,
  `last-name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` bigint(20) DEFAULT NULL,
  `job-title` varchar(200) NOT NULL,
  `role` varchar(40) NOT NULL,
  `zone_id` int(10) unsigned DEFAULT NULL,
  `subzone_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `admin_info_org_fk` (`org_id`),
  KEY `admin_info_acc_fk` (`acc_id`),
  CONSTRAINT `admin_info_acc_fk` FOREIGN KEY (`acc_id`) REFERENCES `acc-info` (`id`) ON DELETE SET NULL,
  CONSTRAINT `admin_info_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin-info`
--

LOCK TABLES `admin-info` WRITE;
/*!40000 ALTER TABLE `admin-info` DISABLE KEYS */;
INSERT INTO `admin-info` VALUES
(1,1,1,'Olumide','Abikoye','heekwe@sfkdfmd',232443434,'eerrtrt','super_admin',NULL,NULL),
(2,1,NULL,'23kj23kj2','k3j4jk3434','heekwe@rad',232443434,'eerrtrt','super_admin',NULL,NULL),
(3,1,NULL,'ghhhhhh','hdfdkhf','eiojerk@keruier',2147483647,'eerrtrt','super_admin',NULL,NULL),
(4,1,NULL,'Ifeanyi','whejwje','eowoiwe@djksdl',903232434,'title','super_admin',NULL,NULL),
(14,1,NULL,'Ifeanyi','eze','ifevnyi@yahoo.com',777777777,'gamer','admin',NULL,NULL),
(16,1,NULL,'uiewiwe','Ezeh','kshdfdkf@gmail.com',2147483647,'4304dkjdfdkf','admin',NULL,NULL),
(20,1,NULL,'Ifeanyi','Ezeh','ggggg@yahoo.com',2147483647,'doctor','admin',NULL,NULL),
(23,1,NULL,'ffffffff','Ezeh','qqqqqqqqqqq@dsds',2147483647,'doctor','admin',NULL,NULL),
(24,1,NULL,'Ifeanyi','k3j4jk3434','luobikay@yahoo.com',2147483647,'ddddddddd','super_admin',NULL,NULL),
(26,26,3,'Olumide','Abikoye','oabikay@yahoo.com',2147483647,'Developer','admin',NULL,NULL),
(31,1,8,'Ifeanyi','Ezeh','ei711283@gmail.com',7043277337,'','admin',NULL,NULL),
(33,1,10,'ifevnyi','Ez','ifevnyi@proton.me',9163398468,'','admin',NULL,NULL),
(35,1,12,'jj','ok','eifeanyi320@gmail.com',7043277337,'','zonal_admin',1,NULL);
/*!40000 ALTER TABLE `admin-info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin_notifications`
--

DROP TABLE IF EXISTS `admin_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_admin_notifications_account_unread` (`org_id`,`account_id`,`is_read`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_notifications`
--

LOCK TABLES `admin_notifications` WRITE;
/*!40000 ALTER TABLE `admin_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin_remember_tokens`
--

DROP TABLE IF EXISTS `admin_remember_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_remember_tokens` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `account_id` int(30) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `last_active_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_remember_tokens_token_hash` (`token_hash`),
  KEY `admin_remember_tokens_account_id` (`account_id`),
  KEY `admin_remember_tokens_expires_at` (`expires_at`),
  CONSTRAINT `admin_remember_tokens_account_fk` FOREIGN KEY (`account_id`) REFERENCES `acc-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_remember_tokens`
--

LOCK TABLES `admin_remember_tokens` WRITE;
/*!40000 ALTER TABLE `admin_remember_tokens` DISABLE KEYS */;
INSERT INTO `admin_remember_tokens` VALUES
(3,1,'c59a9af9a369f6b2d751b3356c0738c83241f34a7281e606c963f57084456046','2026-12-09 10:55:28','2026-11-13 10:19:42','2026-11-09 11:55:28');
/*!40000 ALTER TABLE `admin_remember_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admissions`
--

DROP TABLE IF EXISTS `admissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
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
  `cbt_exam_id` int(10) unsigned DEFAULT NULL,
  `cbt_scheduled_at` datetime DEFAULT NULL,
  `reviewed_by` int(10) unsigned DEFAULT NULL,
  `applied_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `application_number` (`application_number`),
  KEY `reviewed_by` (`reviewed_by`),
  KEY `admissions_org_fk` (`org_id`),
  KEY `admissions_cbt_exam_idx` (`cbt_exam_id`),
  CONSTRAINT `admissions_cbt_exam_fk` FOREIGN KEY (`cbt_exam_id`) REFERENCES `cbt_exams` (`id`) ON DELETE SET NULL,
  CONSTRAINT `admissions_ibfk_1` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `admissions_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admissions`
--

LOCK TABLES `admissions` WRITE;
/*!40000 ALTER TABLE `admissions` DISABLE KEYS */;
INSERT INTO `admissions` VALUES
(1,1,'APP-2026-001','Chioma Ihugba','chiomaihugba@gmail.com','04033333333','',NULL,NULL,NULL,'under_review',NULL,NULL,'2026-09-25 04:52:03',NULL,NULL,NULL,NULL,NULL,'2026-09-06 18:58:00'),
(2,1,'APP-2026-002','Osemudiamhen Moses Osas','osasmoses@proton.me','08043281337','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-09-14 09:53:54'),
(3,1,'APP-2026-003','Sodipe Tumininu Esther','queentutu234@gmail.com','09163398468','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-09-14 09:56:27'),
(4,1,'APP-2026-004','Ezeh Ifeanyi Wisdom','ei711283@gmail.com','07043277337','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-09-14 13:20:54'),
(5,1,'APP-2026-005','Somto Ihugba','somtoihugba@yahoo.com','08037613490','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','under_review',NULL,'$2y$10$dh/p4XuBxVcMJunZKuDLaevxon2NAwU37GBky//PGCuyLblv8iM96','2026-10-09 01:41:28','2026-10-09 01:41:28',NULL,3,NULL,NULL,'2026-09-15 14:43:11'),
(6,1,'APP-2026-006','Daniel Solomon','danielsolomon@gmail.com','09167773267','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-09-15 14:45:15'),
(7,1,'APP-2026-007','Ogandu Stephanie Chinemerem','sheisstephanie222@gmail.com','07046834219','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','approved',NULL,NULL,'2026-10-18 01:41:55',NULL,NULL,NULL,NULL,NULL,'2026-09-15 14:50:27'),
(9,1,'APP-2026-008','Ezeh Chinaza Elizabeth','chinazaez@gmail.com','08099559999','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','under_review',NULL,NULL,'2026-10-22 03:20:33',NULL,NULL,NULL,NULL,NULL,'2026-09-17 10:55:18'),
(10,1,'APP-2026-009','Folarin Balogun','folabalogun@gmail.com','09034245643','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','approved',NULL,NULL,'2026-09-25 23:09:04','2026-09-24 13:09:33',NULL,3,NULL,NULL,'2026-09-17 11:51:47'),
(11,1,'APP-2026-010','Agu Values','aguvalues@gmail.com','09067653281','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','cbt_completed',NULL,NULL,'2026-09-25 23:07:30','2026-09-24 13:07:50',NULL,3,NULL,NULL,'2026-09-20 20:56:18'),
(12,1,'APP-2026-011','Lewyike God\'s-Kingdom','lewygk@yahoo.com','07064532397','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','approved',NULL,NULL,'2026-09-25 23:01:26','2026-09-24 13:04:31',NULL,3,NULL,NULL,'2026-09-20 20:58:45'),
(13,1,'APP-2026-012','Jacob Ramsey','jacobramsey@gmail.com','04033333333','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','under_review',NULL,NULL,'2026-09-25 04:47:46','2026-09-23 18:51:09',NULL,3,NULL,NULL,'2026-09-22 12:35:12'),
(14,1,'APP-2026-013','Ifeanyi wisdom','eifeanyi320@gmail.com','09163398468','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','approved',NULL,NULL,'2026-09-26 22:34:12','2026-09-25 12:39:01',NULL,3,NULL,NULL,'2026-09-25 11:33:46'),
(15,1,'APP-2026-017','Delu Sunbo','delusumbo@gmail.com','07043277337','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','approved',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-16 14:57:35'),
(19,1,'APP-2026-014','ifeanyi ifeanyi','ifevnyi@proton.me','09163398468','Olumide Abikoye','oabikay@yahoo.com','09050408571','Employer','cbt_completed',NULL,NULL,'2026-10-24 23:30:06','2026-10-23 12:33:09','2026-10-23 11:33:09',3,NULL,NULL,'2026-10-23 12:25:17'),
(20,1,'0','Ayomide Shomolu','ayo@gmail.com','8012345678','Olumide Abikoye','oabikay@yahoo.com','8087654321','Uncle','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-23 17:39:46'),
(24,1,'APP-2026-015','Ayomide Shomolu','ayo22@gmail.com','8012345678','Olumide Abikoye','oabikay@yahoo.com','8087654321','Uncle','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-23 18:31:28'),
(25,1,'APP-2026-016','Chimsom Chuka Eze','chuka222@gmail.com','8072383231','Olumide Abikoye','oabikay@yahoo.com','8023234777','Neighbor','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-23 18:31:35'),
(26,1,'APP-2026-018','james','yes@gmail.com','9058948473','Olumide Abikoye','oabikay221@yahoo.com','97436346343','father','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-10 16:57:18'),
(27,1,'APP-2026-019','Chiom Chuka Eze','chu222@gmail.com','80783231','Olumide Abikoye','oabika323y@yahoo.com','8023234777','Neighbor','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-10 16:59:54'),
(28,1,'APP-2026-020','jaes','es@gmail.com','9038948473','Olumide Abikoye','oabikay221@yahoo.com','97436346343','father','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-10 16:59:58'),
(29,1,'APP-2026-021','raymond','raym@gmail.com','8.04342E+13','Olumide Abikoye','oabikay221@yahoo.com','8087654321','Uncle','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-10 17:02:41'),
(30,1,'APP-2026-022','guye Chuka Eze','guye@gmail.com','80783231','Olumide Abikoye','oabika323y@yahoo.com','8023234777','Neighbor','approved',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-10 17:02:44');
/*!40000 ALTER TABLE `admissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_logs`
--

DROP TABLE IF EXISTS `attendance_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `member_id` int(10) unsigned DEFAULT NULL,
  `check_in` datetime NOT NULL,
  `check_out` datetime DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `status` enum('present','late','absent') DEFAULT 'present',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `member_id` (`member_id`),
  CONSTRAINT `attendance_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_logs_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_logs`
--

LOCK TABLES `attendance_logs` WRITE;
/*!40000 ALTER TABLE `attendance_logs` DISABLE KEYS */;
INSERT INTO `attendance_logs` VALUES
(4,NULL,1,'2026-10-08 14:53:00',NULL,NULL,NULL,'present','2026-10-08 15:59:46'),
(5,NULL,5,'2026-10-13 10:54:00',NULL,NULL,NULL,'absent','2026-10-13 11:55:20'),
(6,NULL,1,'2026-10-16 11:36:00',NULL,NULL,NULL,'present','2026-10-16 12:36:15'),
(8,NULL,2,'2026-10-19 11:29:00',NULL,NULL,NULL,'present','2026-10-19 12:29:54');
/*!40000 ALTER TABLE `attendance_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cbt_exams`
--

DROP TABLE IF EXISTS `cbt_exams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cbt_exams` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT 60,
  `pass_mark` int(11) NOT NULL DEFAULT 50,
  `status` enum('draft','active','closed') DEFAULT 'draft',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `cbt_exams_org_fk` (`org_id`),
  CONSTRAINT `cbt_exams_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cbt_exams`
--

LOCK TABLES `cbt_exams` WRITE;
/*!40000 ALTER TABLE `cbt_exams` DISABLE KEYS */;
INSERT INTO `cbt_exams` VALUES
(1,26,'Roll up',60,50,'active','2026-09-09 23:52:04'),
(2,NULL,'rew',60,50,'draft','2026-09-15 17:19:50'),
(3,1,'Premier league History',60,70,'active','2026-09-22 12:10:51'),
(4,1,'History',10,50,'active','2026-10-16 15:01:59'),
(5,1,'Web design exam',90,70,'draft','2026-10-20 11:25:03'),
(6,1,'ifeanyi',60,50,'draft','2026-10-21 12:56:40');
/*!40000 ALTER TABLE `cbt_exams` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cbt_questions`
--

DROP TABLE IF EXISTS `cbt_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cbt_questions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `exam_id` int(10) unsigned NOT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `option_e` varchar(255) DEFAULT NULL,
  `correct_option` enum('A','B','C','D','E') NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `exam_id` (`exam_id`),
  CONSTRAINT `cbt_questions_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `cbt_exams` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cbt_questions`
--

LOCK TABLES `cbt_questions` WRITE;
/*!40000 ALTER TABLE `cbt_questions` DISABLE KEYS */;
INSERT INTO `cbt_questions` VALUES
(1,1,'Roll it up','Yes','No','IDGAF','No I\'m Gay','','D',NULL,'2026-09-09 23:59:36'),
(2,3,'Which of these clubs is the biggest football club in london?','West Ham','Ass-nal','Totteham Hotspur','Millwall','Chelsea','E',NULL,'2026-09-22 12:15:14'),
(3,3,'In October 2009, Sunderland scored a famous, bizarre goal against Liverpool thanks to a deflection off an unexpected object sitting on the pitch. What was the object, and who was responsible for it?','A giant inflatable flamingo brought out by the club mascot','A red beach ball thrown onto the pitch by a 16-year-old Liverpool fan','A stray seagull that had legally signed a contract as a central defender','A half-eaten steak pie dropped by the assistant referee','Arsène Wenger’s famous oversized sleeping-bag jacket','B',NULL,'2026-09-22 15:24:50'),
(4,3,'In April 2005, Newcastle United players Kieron Dyer and Lee Bowyer etched their names into Premier League history during a 3-0 defeat against Aston Villa. What unbelievable event occurred?','They decided to play rock-paper-scissors in the center circle to decide who takes a throw-in','They engaged in a full-blown fistfight with each other on the pitch while playing for the same team','They attempted a synchronized double-tackle on the referee','They sat on the grass and went on strike until the manager substituted them','They accidentally passed the ball to Aston Villa\'s manager','B',NULL,'2026-09-22 15:32:48'),
(5,3,'When Sheffield Wednesday forward Paolo Di Canio was shown a red card in 1998 and pushed referee Paul Alcock, what made the moment go down in internet comedy history?','The referee executed a martial arts counter-attack on the spot','The referee stumbled backward and collapsed in dramatic, super slow-motion like a falling tree','The referee accidentally high-fived Di Canio instead of pointing off the pitch','The ball boy ran onto the field to referee the remaining 20 minutes','Di Canio immediately pulled out a pizza slice to apologize','B',NULL,'2026-09-22 15:35:45'),
(6,3,'In 2005, Arsenal legends Robert Pires and Thierry Henry attempted to recreate Johan Cruyff\'s iconic \"passed penalty\" routine against Manchester City. What actually happened?','Henry kicked the ball out of the stadium entirely','Pires miskicked, grazed the top of the ball, panicked, touched it again, and gave away a free kick','The goalkeeper intercepted the pass and scored on the other end','The referee confiscated the ball for \"excessive swagger\"','Both players ran toward the ball at the same time and bumped heads','B',NULL,'2026-09-22 15:37:57'),
(7,3,'After scoring the opening goal in Manchester City’s legendary 6-1 thrashing of Manchester United at Old Trafford in 2011, what iconic slogan did Mario Balotelli reveal on his undershirt?','\"Is This Paid In Cash?\"','\"WHY ALWAYS ME?\"','\"Don\'t Set Off Fireworks In My Bathroom\"','\"Sorry Sir Alex\"','\"I Thought This Was A Friendly\"','B',NULL,'2026-09-22 15:47:52'),
(8,3,'In 2003, Birmingham City midfielder David Dunn attempted a super-flashy \"rabona\" cross against rivals Aston Villa. How did that turn out for him?','He tripped over his own legs, kicked his own ankle, and collapsed flat on his face','He scored an overhead bicycle kick from outside the penalty box','The ball landed in the manager\'s cup of hot tea','He accidentally chipped his own goalkeeper from 40 yards away','The referee booked him for \"showing off\"','A',NULL,'2026-09-22 15:54:59'),
(9,3,'In 2009, Hull City’s Jimmy Bullard scored a penalty against Manchester City and led one of the most famous goal celebrations in football history. What did he do?','He took off his jersey to reveal a shirt that said \"Hire Me Pep\"','He ran to the opposition fans and challenged them to a arm-wrestling contest','He sat all his teammates down on the pitch and gave them a mock, angry team talk like manager Phil Brown','He pulled out a folding chair and took a quick 30-second nap on the pitch','He did the moonwalk all the way back to the center circle','C',NULL,'2026-09-22 15:57:42'),
(10,3,'During the infamous \"Battle of Old Trafford\" between Arsenal and Manchester United in 2003, what did Arsenal defender Martin Keown do immediately after Ruud van Nistelrooy missed a last-minute penalty?','He offered Van Nistelrooy a gentle hug to cheer him up','He executed a backflip directly over the referee','He sprinted to the corner flag and snapped it in half','He jumped straight over Van Nistelrooy, screamed in his face, and smashed him on the back of the head','He ran off the pitch and sat in the dugout','D',NULL,'2026-09-22 15:59:57'),
(11,3,'In February 2016, Manchester United manager Louis van Gaal got so fed up with Arsenal players diving that he decided to demonstrate it to the fourth official. What did he do on the touchline?','He threw his clipboards and glasses directly at the referee','He started rolling on the grass for two full minutes','He called his assistant manager over and tackled him to the ground','He challenged the linesman to a footrace along the touchline','He dramatically threw himself backward onto his back, lying flat on the floor live on TV','E',NULL,'2026-09-22 16:01:44'),
(12,2,'this','ha','hu','he','ho','hi','E',NULL,'2026-10-08 15:08:48'),
(13,4,'how many letters are in an alphabet?','23','24','25','26','27','D',NULL,'2026-10-16 15:06:15'),
(24,6,'What is the capital of France?','Paris','Lyon','Marseille','Nice',NULL,'A','uploads/cbt-questions/43efa5c814edf420bc9a0e620e27c2bc.jpg','2026-10-23 12:12:56'),
(25,6,'What is the capital of Nigeria?','Lagos','Edo','Enugu','Abuja','Kebbi','D','uploads/cbt-questions/b1f2d610668f904e2c8a4fa153a355f8.jpg','2026-10-23 12:12:56'),
(26,6,'What is the capital of the U.S.A?','Florida','New York','Washington','Ohio',NULL,'C',NULL,'2026-10-23 12:12:56'),
(28,6,'What is the capital of Nigeria?','Lagos','Edo','Enugu','Abuja','Kebbi','D','uploads/cbt-questions/abe353df7037bea9bb9dab1c8fbc1ee9.jpg','2026-11-10 16:54:01'),
(29,6,'What is the capital of the U.S.A?','Florida','New York','Washington','Ohio',NULL,'C',NULL,'2026-11-10 16:54:01');
/*!40000 ALTER TABLE `cbt_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cbt_rate_limits`
--

DROP TABLE IF EXISTS `cbt_rate_limits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cbt_rate_limits` (
  `action_key` varchar(40) NOT NULL,
  `subject_hash` char(64) NOT NULL,
  `window_started_at` datetime NOT NULL,
  `attempts` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`action_key`,`subject_hash`),
  KEY `idx_cbt_rate_limits_window` (`window_started_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cbt_rate_limits`
--

LOCK TABLES `cbt_rate_limits` WRITE;
/*!40000 ALTER TABLE `cbt_rate_limits` DISABLE KEYS */;
INSERT INTO `cbt_rate_limits` VALUES
('cbt_code_request_ip','eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3','2026-10-23 11:32:02',1),
('cbt_code_verify_admission','ef2d127de37b942baad06145e54b0c619a1f22327b2ebbcfbec78f5564afe39d','2026-10-07 14:06:33',1),
('cbt_code_verify_email','483b9ab38cdbcd2fa6d16c69ddf4545a548b358395ac46ac6d268194d72eefce','2026-10-23 11:33:08',1),
('cbt_code_verify_ip','eff8e7ca506627fe15dda5e0e512fcaad70b6d520f37cc76597fdb4f2d83a1a3','2026-10-23 11:33:08',1);
/*!40000 ALTER TABLE `cbt_rate_limits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cbt_results`
--

DROP TABLE IF EXISTS `cbt_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cbt_results` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) DEFAULT NULL,
  `exam_id` int(10) unsigned NOT NULL,
  `member_id` int(10) unsigned DEFAULT NULL,
  `admission_id` int(10) unsigned DEFAULT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `status` enum('passed','failed') NOT NULL,
  `taken_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_cbt_admission_attempt` (`admission_id`),
  KEY `exam_id` (`exam_id`),
  KEY `member_id` (`member_id`),
  KEY `cbt_results_org_fk` (`org_id`),
  CONSTRAINT `cbt_results_admission_fk` FOREIGN KEY (`admission_id`) REFERENCES `admissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cbt_results_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `cbt_exams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cbt_results_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cbt_results_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cbt_results`
--

LOCK TABLES `cbt_results` WRITE;
/*!40000 ALTER TABLE `cbt_results` DISABLE KEYS */;
INSERT INTO `cbt_results` VALUES
(1,1,3,NULL,12,100,'passed','2026-09-24 12:06:35'),
(2,1,3,NULL,11,10,'failed','2026-09-24 12:08:49'),
(3,1,3,NULL,10,60,'failed','2026-09-24 13:33:34'),
(7,1,3,NULL,19,20,'failed','2026-10-23 11:40:02');
/*!40000 ALTER TABLE `cbt_results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documents`
--

DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `documents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `owner_name` varchar(150) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` varchar(20) DEFAULT NULL,
  `category` varchar(50) DEFAULT 'General',
  `uploaded_by` int(10) unsigned DEFAULT NULL,
  `zone_id` int(10) unsigned DEFAULT NULL,
  `subzone_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `uploaded_by` (`uploaded_by`),
  KEY `documents_org_fk` (`org_id`),
  CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `documents_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
INSERT INTO `documents` VALUES
(5,1,'sumgba','john doe','uploads/documents/doc_6aa68c0e84b403.61473684.png','PNG','299 KB','General',NULL,NULL,NULL,'2026-09-13 12:42:06'),
(8,1,'new',NULL,'uploads/documents/doc_6ab04746a0f107.07973435.pdf','PDF','231 KB','General',NULL,2,NULL,'2026-09-20 21:51:18'),
(11,1,'Donald Trump Nudes','Kamala Harris','uploads/documents/doc_6ab1716a0c3bc8.51394726.png','PNG','67 KB','General',1,1,NULL,'2026-09-21 19:03:22'),
(12,1,'Queen Elizabeth\'s Drug case','Prince Charles','uploads/documents/doc_6ab248399a18c7.82019220.png','PNG','67 KB','General',1,2,NULL,'2026-09-22 10:19:54'),
(14,1,'Tinubuuuu','Peter obi','uploads/documents/doc_6ab510a6636fe6.94342018.png','PDF','67 KB','General',1,2,NULL,'2026-09-24 12:59:34'),
(15,26,'Aledoy org test','Lu Abikoye','uploads/documents/doc_6ace2d6e6939b3.62979833.png','PNG','193 KB','General',NULL,NULL,NULL,'2026-10-13 14:09:02'),
(16,1,'sumgba','john doe','uploads/documents/doc_6ad7492ca0c821.57203653.jpeg','JPEG','124 KB','General',1,2,NULL,'2026-10-20 11:57:48');
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_attendance`
--

DROP TABLE IF EXISTS `event_attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_attendance` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned NOT NULL,
  `event_id` int(10) unsigned NOT NULL,
  `status` enum('attended','missed','excused') DEFAULT 'missed',
  `recorded_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_member_event` (`member_id`,`event_id`),
  KEY `member_id` (`member_id`),
  KEY `event_id` (`event_id`),
  CONSTRAINT `event_attendance_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `event_attendance_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_attendance`
--

LOCK TABLES `event_attendance` WRITE;
/*!40000 ALTER TABLE `event_attendance` DISABLE KEYS */;
/*!40000 ALTER TABLE `event_attendance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_rsvps`
--

DROP TABLE IF EXISTS `event_rsvps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_rsvps` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned NOT NULL,
  `event_id` int(10) unsigned NOT NULL,
  `status` enum('booked','waitlisted','cancelled') DEFAULT 'booked',
  `booked_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_member_event_rsvp` (`member_id`,`event_id`),
  KEY `member_id` (`member_id`),
  KEY `event_id` (`event_id`),
  CONSTRAINT `event_rsvps_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `event_rsvps_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_rsvps`
--

LOCK TABLES `event_rsvps` WRITE;
/*!40000 ALTER TABLE `event_rsvps` DISABLE KEYS */;
INSERT INTO `event_rsvps` VALUES
(1,1,1,'booked','2026-10-08 17:59:19'),
(2,1,4,'booked','2026-10-08 17:53:32'),
(3,1,3,'booked','2026-10-08 17:53:44'),
(4,1,5,'booked','2026-10-13 13:59:15'),
(5,1,6,'booked','2026-10-16 12:10:23'),
(6,1,8,'cancelled','2026-10-27 11:48:08'),
(7,1,7,'booked','2026-10-20 11:54:32'),
(8,1,10,'booked','2026-10-27 12:01:09'),
(9,1,11,'booked','2026-11-10 17:11:23');
/*!40000 ALTER TABLE `event_rsvps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `event_type` varchar(50) DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `capacity` int(10) unsigned DEFAULT NULL,
  `booking_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `status` enum('scheduled','cancelled') NOT NULL DEFAULT 'scheduled',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `events_org_date` (`org_id`,`event_date`,`status`),
  CONSTRAINT `events_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES
(1,1,'See Gobe Saturday 🎉🔥💥','Party','2026-10-17','12:00:00','Eko Hotel',NULL,0.00,NULL,'scheduled','2026-10-08 17:09:37'),
(2,1,'ssssssss','sssssssss','2026-10-24','00:00:00','sssssssss',NULL,0.00,NULL,'cancelled','2026-10-08 17:17:44'),
(3,1,'Run away concert','Concert','2026-10-18','18:30:00','National Theatre',100,0.00,NULL,'scheduled','2026-10-08 17:50:05'),
(4,1,'Game Night','Games','2026-10-20','20:00:00','Lekki Arcade Arena',NULL,0.00,NULL,'scheduled','2026-10-08 17:53:14'),
(5,1,'Aledoy meetup','Organization','2026-10-22','13:06:00','Aledoy',NULL,0.00,NULL,'scheduled','2026-10-13 13:06:44'),
(6,1,'ffffff','meeting','2026-10-24','11:56:00','Eko Hotel',NULL,0.00,'wwwwwwwwww','scheduled','2026-10-16 11:55:32'),
(7,1,'test','bbbbbbbbbb','2026-10-21','21:51:00','National Theatre',19,0.00,NULL,'scheduled','2026-10-16 15:46:31'),
(8,1,'New years','Party','2026-10-27','13:00:00','Eko Hotel',35,0.00,NULL,'scheduled','2026-10-20 11:52:51'),
(9,1,'Lu\'s Retirement Speach','Service','2048-12-26','17:00:00','Aledoy',NULL,5450000.00,NULL,'scheduled','2026-10-23 18:05:28'),
(10,1,'James Clear','Service','2026-10-29','00:00:00','Asshole rock',NULL,23342.00,NULL,'scheduled','2026-10-27 11:54:54'),
(11,1,'OBLEEEE','Party','2026-12-25','22:10:00','Eko Hotel',NULL,45000.00,NULL,'scheduled','2026-11-10 17:10:53');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `finance_transactions`
--

DROP TABLE IF EXISTS `finance_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `finance_transactions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `reference` varchar(50) NOT NULL,
  `member_id` int(10) unsigned DEFAULT NULL,
  `levy_id` int(10) unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `type` enum('membership_dues','admission_fee','event','levy','other') NOT NULL,
  `status` enum('pending','successful','failed') DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `reference` (`reference`),
  KEY `member_id` (`member_id`),
  KEY `finance_transactions_levy_fk` (`levy_id`),
  CONSTRAINT `finance_transactions_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE SET NULL,
  CONSTRAINT `finance_transactions_levy_fk` FOREIGN KEY (`levy_id`) REFERENCES `levies` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `finance_transactions`
--

LOCK TABLES `finance_transactions` WRITE;
/*!40000 ALTER TABLE `finance_transactions` DISABLE KEYS */;
INSERT INTO `finance_transactions` VALUES
(1,'DEMO-FIN-PAY-001',NULL,NULL,45000.00,'membership_dues','successful','2026-10-08 08:00:00','2026-10-08 08:00:00'),
(2,'DEMO-FIN-PAY-002',NULL,NULL,15000.00,'other','successful','2026-09-12 09:30:00','2026-09-12 09:30:00'),
(3,'DEMO-FIN-PAY-003',NULL,NULL,25000.00,'membership_dues','pending',NULL,'2026-10-07 10:15:00'),
(4,'DEMO-FIN-PAY-004',NULL,NULL,5000.00,'other','failed',NULL,'2026-10-06 11:45:00'),
(13,'OFF-20261009-8272AE7A76A7',1,NULL,5000.00,'event','successful','2026-10-09 11:44:00','2026-10-09 12:45:21'),
(14,'OFF-20261016-0029F3A25EE6',1,NULL,5000.00,'membership_dues','successful','2026-10-16 11:32:00','2026-10-16 12:34:38'),
(15,'OFF-20261016-A602BF621C97',13,NULL,35342.36,'membership_dues','successful','2026-10-16 14:10:00','2026-10-16 15:11:57'),
(16,'OFF-20261016-00535AE0085F',1,NULL,45678.38,'membership_dues','successful','2026-10-16 14:15:00','2026-10-16 15:15:47'),
(17,'OFF-20261019-F39472992BA6',1,NULL,79035.00,'membership_dues','successful','2026-10-19 11:48:00','2026-10-19 12:49:02'),
(18,'PAY-1-20261026142518-DBA1848D',1,NULL,10885993.26,'membership_dues','pending',NULL,'2026-10-26 15:25:19'),
(19,'PAY-1-20261026143259-EE88AC43',1,NULL,25473.01,'membership_dues','pending',NULL,'2026-10-26 15:33:01'),
(20,'PAY-1-20261027103850-A49D257B',1,NULL,5000.00,'membership_dues','successful','2026-10-27 10:39:39','2026-10-27 11:38:56'),
(21,'EVT-9-1-1793098101-E2F60F23',1,NULL,5450000.00,'event','pending',NULL,'2026-10-27 11:48:22'),
(22,'EVT-10-1-1793098852-A75C8883',1,NULL,23342.00,'event','successful','2026-10-27 12:01:09','2026-10-27 12:00:53'),
(23,'PAY-1-20261027133507-928B2912',1,NULL,43297.64,'membership_dues','successful','2026-10-27 13:35:50','2026-10-27 14:35:09'),
(24,'EVT-9-1-1794319458-268C1EF2',1,NULL,5450000.00,'event','pending',NULL,'2026-11-10 15:04:22'),
(25,'EVT-11-1-1794327070-EECE185C',1,NULL,45000.00,'event','successful','2026-11-10 17:11:23','2026-11-10 17:11:11'),
(26,'PAY-1-20261110161224-26CCB565',1,NULL,50000.00,'membership_dues','successful','2026-11-10 16:12:35','2026-11-10 17:12:24');
/*!40000 ALTER TABLE `finance_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `levies`
--

DROP TABLE IF EXISTS `levies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `levies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) NOT NULL,
  `title` varchar(150) NOT NULL,
  `amount` decimal(12,2) unsigned NOT NULL,
  `due_date` date NOT NULL,
  `scope_type` enum('organization','zone','subzone') NOT NULL,
  `scope_id` int(10) unsigned DEFAULT NULL,
  `created_by` int(30) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `levies_org_due_date` (`org_id`,`due_date`),
  CONSTRAINT `levies_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `levies`
--

LOCK TABLES `levies` WRITE;
/*!40000 ALTER TABLE `levies` DISABLE KEYS */;
/*!40000 ALTER TABLE `levies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `member_levies`
--

DROP TABLE IF EXISTS `member_levies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `member_levies` (
  `levy_id` int(10) unsigned NOT NULL,
  `member_id` int(10) unsigned NOT NULL,
  `amount` decimal(12,2) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`levy_id`,`member_id`),
  KEY `member_levies_member_fk` (`member_id`),
  CONSTRAINT `member_levies_levy_fk` FOREIGN KEY (`levy_id`) REFERENCES `levies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `member_levies_member_fk` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_levies`
--

LOCK TABLES `member_levies` WRITE;
/*!40000 ALTER TABLE `member_levies` DISABLE KEYS */;
/*!40000 ALTER TABLE `member_levies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `member_notification_preferences`
--

DROP TABLE IF EXISTS `member_notification_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `member_notification_preferences` (
  `member_id` int(10) unsigned NOT NULL,
  `email_due_reminder` tinyint(1) NOT NULL DEFAULT 1,
  `email_event_reminder` tinyint(1) NOT NULL DEFAULT 1,
  `email_general_announcement` tinyint(1) NOT NULL DEFAULT 1,
  `sms_reminder` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`member_id`),
  CONSTRAINT `member_notification_preferences_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_notification_preferences`
--

LOCK TABLES `member_notification_preferences` WRITE;
/*!40000 ALTER TABLE `member_notification_preferences` DISABLE KEYS */;
INSERT INTO `member_notification_preferences` VALUES
(1,1,1,1,1);
/*!40000 ALTER TABLE `member_notification_preferences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `member_sessions`
--

DROP TABLE IF EXISTS `member_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `member_sessions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned NOT NULL,
  `device_label` varchar(150) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `last_active_at` datetime DEFAULT current_timestamp(),
  `created_at` datetime DEFAULT current_timestamp(),
  `token_hash` char(64) DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `member_sessions_token_hash` (`token_hash`),
  KEY `member_id` (`member_id`),
  KEY `member_sessions_expires_at` (`expires_at`),
  CONSTRAINT `member_sessions_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_sessions`
--

LOCK TABLES `member_sessions` WRITE;
/*!40000 ALTER TABLE `member_sessions` DISABLE KEYS */;
INSERT INTO `member_sessions` VALUES
(4,1,'Remembered browser','::1','2026-11-10 14:03:17','2026-10-22 17:47:30','8b370329ee400acd84f8c383f25ac772a9e01c11d1ac1f04e5ab627cc90a3ddf','2026-11-21 16:47:30');
/*!40000 ALTER TABLE `member_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `members` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) NOT NULL,
  `member_code` varchar(30) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `code` varchar(15) NOT NULL,
  `zone_id` int(10) unsigned DEFAULT NULL,
  `subzone_id` int(10) unsigned DEFAULT NULL,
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
  `title_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `member_code` (`member_code`),
  UNIQUE KEY `email` (`email`),
  KEY `members_ibfk_zone` (`zone_id`),
  KEY `title_id` (`title_id`),
  KEY `members_org_fk` (`org_id`),
  CONSTRAINT `members_ibfk_title` FOREIGN KEY (`title_id`) REFERENCES `titles` (`id`) ON DELETE SET NULL,
  CONSTRAINT `members_ibfk_zone` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`),
  CONSTRAINT `members_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `members`
--

LOCK TABLES `members` WRITE;
/*!40000 ALTER TABLE `members` DISABLE KEYS */;
INSERT INTO `members` VALUES
(1,1,'ASC-001','Ezeh','Ifeanyi','ei711283@gmail.com','$2y$10$k8P7gejVHhD8TjKesOTOk.MWLd1Xg345ERcF0vBMCBoZBlyPlUVpm','07043277337','ASC-001',1,1,'2006-07-20','','Enugu','','uploads/profile-photos/7f63c8d4dbcee3b8ba6d607c95a06be1.jpg',NULL,NULL,'Chinaza','',0,'English (Nigeria)','Africa/Lagos','DD/MM/YYYY','Nigeria/Naira','active','2026-09-06','2026-09-06 18:08:33','2026-10-21 16:11:09',3),
(2,1,'ASC-002','Daniel','Solomon','danielsolomon@gmail.com','$2y$10$/82uHdPjeRmxiedDTQBdO.v2A./Cnv7a6mFXg.GizPGjDisb1TunK','08099999999','ASC-002',1,2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'English (Nigeria)','Africa/Lagos','DD/MM/YYYY','Nigeria/Naira','active','2026-09-06','2026-09-06 18:40:56','2026-10-21 16:12:14',5),
(3,1,'ASC-003','Fola','Shomolu','folasho@gmail.com','$2y$10$6bfD.ZHuW4kKCBJ0y7FUcOQB5tkeEZKkhx9wjZQbr2V9s.Xc8W8xG','07043277337','ASC-003',2,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'English (Nigeria)','Africa/Lagos','DD/MM/YYYY','Nigeria/Naira','active','2026-09-20','2026-09-20 20:37:29','2026-10-21 16:12:45',5),
(4,1,'ASC-004','Lewyike','God\'s-Kingdom','lewygk@yahoo.com','$2y$10$0XvWAkF8W0VgQzSUqqmXxuAHxW0FGL6RE7/aHtmJg2EuKmlfGtWpS','07064532397','ASC-004',2,3,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'English (Nigeria)','Africa/Lagos','DD/MM/YYYY','Nigeria/Naira','pending','2026-09-24','2026-09-24 12:13:27','2026-10-21 16:13:30',4),
(5,1,'ASC-005','Folarin','Balogun','folabalogun@gmail.com','$2y$10$4c.c6H.0QxtYRk3pgfsCfuoX.2FY2m6Or01j1c6mNWTtlOKjJ5DnW','09034245643','ASC-005',2,6,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'English (Nigeria)','Africa/Lagos','DD/MM/YYYY','Nigeria/Naira','active','2026-09-24','2026-09-24 14:01:42','2026-10-16 14:44:48',NULL),
(13,1,'ASC-006','Ifeanyi','wisdom','eifeanyi320@gmail.com','$2y$10$a/W31sod0.przPNyZWuS6OjXPNENFnqPVdmJWJd94mbSua.wLTGiu','09163398468','ASC-006',2,6,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'English (Nigeria)','Africa/Lagos','DD/MM/YYYY','Nigeria/Naira','active','2026-10-16','2026-10-16 14:37:17','2026-10-21 16:30:11',7),
(15,1,'ASC-007','Delu','Sunbo','delusumbo@gmail.com','$2y$10$nAGEprnYkR2FJoctsoXiAOHa1uBnI/XdZoAmfNtIZ.euqMMscMiZ2','07043277337','ASC-007',3,7,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'English (Nigeria)','Africa/Lagos','DD/MM/YYYY','Nigeria/Naira','active','2026-10-20','2026-10-20 16:13:35','2026-10-21 16:43:08',9),
(16,1,'ASC-008','guye','Chuka Eze','guye@gmail.com','$2y$10$s6PrGvxJHs/WjbKXxnIzje9mbtFVh59JTk5jMTSLcNCpTatyVvrhe','80783231','ASC-008',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'English (Nigeria)','Africa/Lagos','DD/MM/YYYY','Nigeria/Naira','active','2026-11-13','2026-11-13 12:09:47','2026-11-13 12:09:47',NULL);
/*!40000 ALTER TABLE `members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `message_replies`
--

DROP TABLE IF EXISTS `message_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `message_replies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `thread_id` int(10) unsigned NOT NULL,
  `member_id` int(10) unsigned DEFAULT NULL,
  `admin_account_id` int(30) DEFAULT NULL,
  `sender_type` enum('member','staff') NOT NULL DEFAULT 'member',
  `sender_name` varchar(150) DEFAULT NULL,
  `body` text NOT NULL,
  `sent_at` datetime(6) DEFAULT current_timestamp(6),
  PRIMARY KEY (`id`),
  KEY `thread_id` (`thread_id`),
  KEY `member_id` (`member_id`),
  KEY `message_replies_thread_sent` (`thread_id`,`sent_at`),
  KEY `message_replies_admin_account` (`admin_account_id`),
  CONSTRAINT `message_replies_admin_account_fk` FOREIGN KEY (`admin_account_id`) REFERENCES `acc-info` (`id`) ON DELETE SET NULL,
  CONSTRAINT `message_replies_ibfk_1` FOREIGN KEY (`thread_id`) REFERENCES `message_threads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `message_replies_ibfk_2` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `message_replies`
--

LOCK TABLES `message_replies` WRITE;
/*!40000 ALTER TABLE `message_replies` DISABLE KEYS */;
INSERT INTO `message_replies` VALUES
(1,1,1,NULL,'member','Ezeh Ifeanyi','ok bettt','2026-10-13 15:33:55.152994'),
(2,1,NULL,1,'staff','23kj23kj2 k3j4jk3434','ok please send the project overview','2026-10-14 09:33:58.976942'),
(3,2,2,NULL,'member','Daniel Solomon','BROO','2026-10-15 13:26:10.497543'),
(4,1,NULL,1,'staff','23kj23kj2 k3j4jk3434','good game','2026-10-15 13:33:43.119515'),
(5,2,NULL,1,'staff','23kj23kj2 k3j4jk3434','rrrrr','2026-10-16 11:15:03.409469'),
(6,1,1,NULL,'member','Ezeh Ifeanyi','yeahhh','2026-10-16 12:27:43.731518');
/*!40000 ALTER TABLE `message_replies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `message_threads`
--

DROP TABLE IF EXISTS `message_threads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `message_threads` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned NOT NULL,
  `org_id` int(15) NOT NULL,
  `sender_name` varchar(150) NOT NULL,
  `sender_avatar_initials` varchar(5) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `tag` varchar(50) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `member_last_read_at` datetime(6) DEFAULT NULL,
  `staff_last_read_at` datetime(6) DEFAULT NULL,
  `sent_at` datetime(6) DEFAULT current_timestamp(6),
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`),
  KEY `message_threads_org_sent` (`org_id`,`sent_at`),
  CONSTRAINT `message_threads_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `message_threads_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `message_threads`
--

LOCK TABLES `message_threads` WRITE;
/*!40000 ALTER TABLE `message_threads` DISABLE KEYS */;
INSERT INTO `message_threads` VALUES
(1,1,1,'Ezeh Ifeanyi','EI','New website design','Hello, i suggest we begin planning a new design','Member message',0,'2026-10-20 10:59:04.756677','2026-11-10 14:07:55.138442','2026-10-13 15:14:50.616792'),
(2,2,1,'Daniel Solomon','DS','test member','Broo can you see this','Member message',0,'2026-10-15 15:24:12.981593','2026-10-20 10:59:45.605859','2026-10-15 13:21:58.126189');
/*!40000 ALTER TABLE `message_threads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned DEFAULT NULL,
  `admission_id` int(10) unsigned DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`),
  KEY `notifications_admission_idx` (`admission_id`),
  CONSTRAINT `notifications_admission_fk` FOREIGN KEY (`admission_id`) REFERENCES `admissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES
(1,NULL,13,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-09-22 12:35:12'),
(2,NULL,13,'under_review','Application status: Under Review','Your Associa8 application is now under review.',0,'2026-09-22 12:38:02'),
(3,NULL,13,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-09-23 17:47:46'),
(4,NULL,1,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-09-23 17:52:03'),
(5,NULL,12,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-09-24 12:01:29'),
(6,NULL,12,'cbt_completed','Application status: Cbt Completed','Your CBT assessment is complete. Score: 100%. Result: Passed. Final admission approval is still pending.',0,'2026-09-24 12:06:35'),
(7,NULL,11,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-09-24 12:07:31'),
(8,NULL,11,'cbt_completed','Application status: Cbt Completed','Your CBT assessment is complete. Score: 10%. Result: Failed. Final admission approval is still pending.',0,'2026-09-24 12:08:49'),
(9,NULL,10,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-09-24 12:09:04'),
(10,NULL,12,'approved','Application status: Approved','Your Associa8 application is now approved.',0,'2026-09-24 12:13:27'),
(11,NULL,10,'cbt_completed','Application status: Cbt Completed','Your CBT assessment is complete. Score: 60%. Result: Failed. Final admission approval is still pending.',0,'2026-09-24 13:33:34'),
(12,NULL,10,'approved','Application status: Approved','Your Associa8 application is now approved.',0,'2026-09-24 14:01:42'),
(13,NULL,14,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-09-25 11:33:47'),
(14,NULL,14,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-09-25 11:34:12'),
(15,NULL,5,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-10-07 14:41:29'),
(16,NULL,14,'approved','Application status: Approved','Your Associa8 application is now approved.',0,'2026-10-16 14:37:18'),
(17,NULL,7,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-10-16 14:41:55'),
(18,NULL,7,'approved','Application status: Approved','Your Associa8 application is now approved.',0,'2026-10-16 14:42:22'),
(19,NULL,15,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-10-16 14:57:35'),
(23,NULL,15,'approved','Application status: Approved','Your Associa8 application is now approved.',0,'2026-10-20 16:13:36'),
(24,NULL,9,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-10-20 16:20:33'),
(32,NULL,19,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-10-23 12:25:17'),
(33,NULL,19,'under_review','Application status: Under Review','Your application is under review. You have 24 hours to request your CBT access code, followed by a 12-hour grace period.',0,'2026-10-23 12:30:07'),
(34,NULL,19,'cbt_completed','Application status: Cbt Completed','Your CBT assessment is complete. Score: 20%. Result: Failed. Final admission approval is still pending.',0,'2026-10-23 12:40:02'),
(35,NULL,24,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-10-23 18:31:28'),
(36,NULL,25,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-10-23 18:31:36'),
(37,NULL,26,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-11-10 16:57:19'),
(38,NULL,27,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-11-10 16:59:55'),
(39,NULL,28,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-11-10 16:59:58'),
(40,NULL,29,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-11-10 17:02:41'),
(41,NULL,30,'pending','Application status: Pending','Your Associa8 application is now pending.',0,'2026-11-10 17:02:44'),
(42,NULL,30,'approved','Application status: Approved','Your Associa8 application is now approved.',0,'2026-11-13 12:09:53');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `org-info`
--

DROP TABLE IF EXISTS `org-info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `org-info` (
  `id` int(15) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `type` varchar(80) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `country` varchar(50) NOT NULL,
  `state` varchar(40) NOT NULL,
  `pricing` varchar(50) NOT NULL,
  `total-members` int(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `org-info`
--

LOCK TABLES `org-info` WRITE;
/*!40000 ALTER TABLE `org-info` DISABLE KEYS */;
INSERT INTO `org-info` VALUES
(1,'Chelsea','church','sdfdf@eereref','2147483647','erk/ejrjker','state1','professional',2),
(2,'mdnsddsddf','church','sdfd@gmail.com','2147483647','erk/ejrjker','state1','professional',2),
(3,'ksdhskdshkd','association','errrrrrrr@kjfdf','2147483647','nigeria','state2','professional',3),
(4,'eiueureur','association','sjkeukjwe@gma.com','2147483647','nigeria','state2','professional',6),
(5,'games','club','fffffffff@gmail.com','2147483647','Nigeria','state3','professional',1031),
(10,'iukerjkher','ngo','eiamd@gsnd','9999','jsdjksjkd','state2','basic',3),
(14,'ddddddddd','association','ifevnyi@yahoo.com','2147483647','Kenya','state3','elite',3),
(16,'new','ngo','rat@gmail.com','2147483647','Kenya','state2','professional',2),
(20,'ksdhskdshkd','ngo','ei711283@gmail.com','2147483647','oilkerljerjler','state1','professional',2),
(23,'mdnsddsddf','ngo','eifeanyi320@gmail.com','2147483647','Botswana','state2','elite',5),
(24,'mdnsddsddf','church','luobikay@yahoo.com','2147483647','Mozambique','state2','professional',9),
(26,'Aledoy Solution Limited','corporate','solutions@aledoy.com','2147483647','Nigeria','state3','elite',30);
/*!40000 ALTER TABLE `org-info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `org_subscriptions`
--

DROP TABLE IF EXISTS `org_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `org_subscriptions` (
  `org_id` int(11) NOT NULL,
  `plan` varchar(50) NOT NULL,
  `status` enum('trialing','pending','active','past_due','cancelled') NOT NULL DEFAULT 'pending',
  `trial_ends_at` datetime DEFAULT NULL COMMENT 'UTC',
  `current_period_end` datetime DEFAULT NULL COMMENT 'UTC; end of the last paid month',
  `paystack_customer_code` varchar(64) DEFAULT NULL,
  `paystack_subscription_code` varchar(64) DEFAULT NULL,
  `paystack_email_token` varchar(64) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`org_id`),
  KEY `idx_org_subscriptions_customer` (`paystack_customer_code`),
  CONSTRAINT `org_subscriptions_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `org_subscriptions`
--

LOCK TABLES `org_subscriptions` WRITE;
/*!40000 ALTER TABLE `org_subscriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `org_subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `portal_settings`
--

DROP TABLE IF EXISTS `portal_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `portal_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) DEFAULT NULL,
  `portal_key` varchar(30) NOT NULL,
  `start_at` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `portal_key` (`portal_key`),
  KEY `portal_settings_org_fk` (`org_id`),
  CONSTRAINT `portal_settings_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portal_settings`
--

LOCK TABLES `portal_settings` WRITE;
/*!40000 ALTER TABLE `portal_settings` DISABLE KEYS */;
INSERT INTO `portal_settings` VALUES
(1,NULL,'admission','2026-09-30 19:49:00','2026-10-28 19:49:00','2026-09-15 12:37:21'),
(2,NULL,'cbt','2026-09-22 12:01:00','2026-09-30 12:02:00','2026-09-22 12:02:10');
/*!40000 ALTER TABLE `portal_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_invitations`
--

DROP TABLE IF EXISTS `staff_invitations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff_invitations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) NOT NULL,
  `invited_by` int(30) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(16) DEFAULT NULL,
  `job_title` varchar(200) NOT NULL,
  `role` varchar(40) NOT NULL,
  `zone_id` int(10) unsigned DEFAULT NULL,
  `subzone_id` int(10) unsigned DEFAULT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `accepted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `staff_invitations_email` (`email`),
  UNIQUE KEY `staff_invitations_token_hash` (`token_hash`),
  KEY `staff_invitations_org_status` (`org_id`,`accepted_at`,`expires_at`),
  KEY `staff_invitations_inviter_fk` (`invited_by`),
  KEY `staff_invitations_zone_fk` (`zone_id`),
  KEY `staff_invitations_subzone_fk` (`subzone_id`),
  CONSTRAINT `staff_invitations_inviter_fk` FOREIGN KEY (`invited_by`) REFERENCES `acc-info` (`id`) ON DELETE CASCADE,
  CONSTRAINT `staff_invitations_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE,
  CONSTRAINT `staff_invitations_subzone_fk` FOREIGN KEY (`subzone_id`) REFERENCES `subzones` (`id`) ON DELETE SET NULL,
  CONSTRAINT `staff_invitations_zone_fk` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_invitations`
--

LOCK TABLES `staff_invitations` WRITE;
/*!40000 ALTER TABLE `staff_invitations` DISABLE KEYS */;
INSERT INTO `staff_invitations` VALUES
(1,1,1,'Ifeanyi','Ezeh','ei711283@gmail.com','07043277337','','admin',NULL,NULL,'fdaa2aa0b26ef6a261fe8bd740d3bb4d8a81a2ed53d367c3e44f9a1a86099a34','2026-10-11 11:13:57','2026-10-09 11:14:52','2026-10-09 11:38:38'),
(3,1,1,'ifevnyi','Ez','ifevnyi@proton.me','09163398468','','admin',NULL,NULL,'305a4897f2bc62c9da9a0a8eafb76db0232a89cba3abbbdbb4f6402faa2e26f4','2026-10-11 11:50:40','2026-10-09 11:52:46','2026-10-09 12:50:40'),
(4,1,1,'jj','ok','eifeanyi320@gmail.com','07043277337','','admin',NULL,NULL,'b81bfdc109bbb68d8236e82cd92e204851bf942e3f696c1170dab190fca61e94','2026-10-11 12:53:19','2026-10-09 13:13:17','2026-10-09 13:53:19'),
(6,1,1,'Hailey','Pain','pain@gmail.com','+2348043242222','Frontend','admin',NULL,NULL,'526a020ec572ebfde7c7d2d4aa9af72c44508bc765b3162aaad0bfa939a499c5','2026-10-18 09:57:08',NULL,'2026-10-16 10:57:08'),
(7,1,1,'David','Blessing','blessdave1234@gmail.com','07043277337','','admin',NULL,NULL,'5f8317995d29c1ab777771ca0ff577f6797c155d72c675eeb71184109e4d3023','2026-10-18 14:49:12',NULL,'2026-10-16 15:49:12'),
(8,1,1,'Daniel','Solomon','danielsolomon@gmail.com','08099999999','','zonal_admin',1,2,'37c81068fe0e280d5a067dd865cad20aa981f9aa70d361526a0902410dfc5dd7','2026-10-28 12:56:06',NULL,'2026-10-26 13:56:06'),
(9,1,1,'Delu','Sunbo','delusumbo@gmail.com','07043277337','Frontend','subzonal_admin',3,7,'faa4478393d5a69e88ccea89803794bfaaf3645a1a167d149b152e6e5d373d2a','2026-11-12 16:06:42',NULL,'2026-11-10 17:06:42');
/*!40000 ALTER TABLE `staff_invitations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscription_payments`
--

DROP TABLE IF EXISTS `subscription_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscription_payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(11) NOT NULL,
  `plan` varchar(50) NOT NULL,
  `reference` varchar(100) NOT NULL,
  `amount_kobo` int(10) unsigned NOT NULL,
  `status` enum('pending','success','failed') NOT NULL DEFAULT 'pending',
  `initiated_by` int(11) DEFAULT NULL COMMENT 'acc-info.id of the admin who started checkout',
  `period_start` datetime DEFAULT NULL COMMENT 'UTC',
  `period_end` datetime DEFAULT NULL COMMENT 'UTC',
  `paid_at` datetime DEFAULT NULL COMMENT 'UTC',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_subscription_payment_reference` (`reference`),
  KEY `idx_subscription_payments_org` (`org_id`,`created_at`),
  CONSTRAINT `subscription_payments_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscription_payments`
--

LOCK TABLES `subscription_payments` WRITE;
/*!40000 ALTER TABLE `subscription_payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscription_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subzones`
--

DROP TABLE IF EXISTS `subzones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subzones` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `zone_id` int(10) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `coordinator_name` varchar(150) DEFAULT NULL,
  `annual_dues` decimal(12,2) unsigned NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `zone_subzone_name` (`zone_id`,`name`),
  KEY `zone_id` (`zone_id`),
  CONSTRAINT `subzones_ibfk_zone` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subzones`
--

LOCK TABLES `subzones` WRITE;
/*!40000 ALTER TABLE `subzones` DISABLE KEYS */;
INSERT INTO `subzones` VALUES
(1,1,'New york city','Barry Allen',2453432.93,'2026-09-06 12:30:19'),
(2,1,'Florida','Barry Allen',3295682.00,'2026-09-14 13:54:41'),
(3,2,'Yorkshire','Tom holland',1367475.69,'2026-09-14 13:59:24'),
(4,2,'Tyneside','Eddy Howe',1500000.00,'2026-09-14 14:00:44'),
(6,2,'Manchester','Cristiano Ronaldo',2000000.00,'2026-09-15 17:12:02'),
(7,3,'Lagos','Olumide Abikoye',3238474.53,'2026-10-21 16:34:28');
/*!40000 ALTER TABLE `subzones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suspensions`
--

DROP TABLE IF EXISTS `suspensions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `suspensions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) DEFAULT NULL,
  `member_id` int(10) unsigned NOT NULL,
  `reason` varchar(255) NOT NULL,
  `action_type` enum('suspension','reinstatement') NOT NULL DEFAULT 'suspension',
  `status` enum('active','under_review','completed') NOT NULL DEFAULT 'active',
  `action_date` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`),
  KEY `status` (`status`),
  KEY `suspensions_org_fk` (`org_id`),
  CONSTRAINT `suspensions_ibfk_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `suspensions_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suspensions`
--

LOCK TABLES `suspensions` WRITE;
/*!40000 ALTER TABLE `suspensions` DISABLE KEYS */;
INSERT INTO `suspensions` VALUES
(1,NULL,1,'yowa','suspension','active','2026-09-06','2026-09-06 18:25:19'),
(2,NULL,2,'gdgdh','suspension','under_review','2026-09-15','2026-09-15 17:14:45'),
(3,NULL,1,'ghfr','reinstatement','completed','2026-09-17','2026-09-17 11:09:59'),
(4,NULL,1,'sdksdsd','suspension','active','2026-09-17','2026-09-17 11:47:16'),
(5,NULL,2,'sdsssss','suspension','active','2026-09-17','2026-09-17 11:48:36'),
(6,NULL,2,'this','reinstatement','completed','2026-09-17','2026-09-17 16:45:59'),
(7,NULL,2,'Nah ashawo','suspension','active','2026-09-21','2026-09-21 15:48:31'),
(8,NULL,1,'Good guy','reinstatement','completed','2026-09-21','2026-09-21 15:48:59'),
(9,NULL,2,'blah','reinstatement','completed','2026-09-21','2026-09-21 18:43:18'),
(10,1,4,'Late comer','suspension','under_review','2026-10-20','2026-10-20 15:57:39');
/*!40000 ALTER TABLE `suspensions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `titles`
--

DROP TABLE IF EXISTS `titles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `titles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) NOT NULL,
  `scope` enum('hq','zone','subzone') NOT NULL DEFAULT 'hq',
  `title` varchar(100) NOT NULL,
  `level` tinyint(3) unsigned NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `titles_org_scope_level_unique` (`org_id`,`scope`,`level`),
  UNIQUE KEY `titles_org_scope_title_unique` (`org_id`,`scope`,`title`),
  CONSTRAINT `titles_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `titles`
--

LOCK TABLES `titles` WRITE;
/*!40000 ALTER TABLE `titles` DISABLE KEYS */;
INSERT INTO `titles` VALUES
(3,1,'hq','President',1,'Head on a global scope','2026-10-20 11:34:38'),
(4,1,'hq','Vice-president',2,'Second in command on a global scope','2026-10-20 11:34:53'),
(5,1,'zone','President',1,'Head on a zonal level','2026-10-21 16:07:39'),
(7,1,'zone','Vice-president',2,'Second in command on a zonal level','2026-10-21 16:22:07'),
(8,1,'subzone','President',1,'Head on a sub-zonal level','2026-10-21 16:27:30'),
(9,1,'subzone','Vice-president',2,'Second in command on a sub-zonal level','2026-10-21 16:29:09');
/*!40000 ALTER TABLE `titles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_module_permissions`
--

DROP TABLE IF EXISTS `user_module_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_module_permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `module_key` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_module_unique` (`user_id`,`module_key`),
  CONSTRAINT `user_module_permissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_module_permissions`
--

LOCK TABLES `user_module_permissions` WRITE;
/*!40000 ALTER TABLE `user_module_permissions` DISABLE KEYS */;
INSERT INTO `user_module_permissions` VALUES
(2,1,'admission'),
(3,1,'attendance'),
(1,1,'cbt_management');
/*!40000 ALTER TABLE `user_module_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin') NOT NULL DEFAULT 'admin',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Delu','Sumbo','delusumbo@gmail.com','$2y$10$wkeIJPUV3pBVJUtEgXsRHuI.i8XdVQhFr0bbI27oM.wyyA1h6avb6','admin','active','2026-09-21 17:58:03','2026-11-30 10:54:50');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `zones`
--

DROP TABLE IF EXISTS `zones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `zones` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `org_id` int(15) NOT NULL,
  `name` varchar(100) NOT NULL,
  `coordinator_name` varchar(150) DEFAULT NULL,
  `annual_dues` decimal(12,2) unsigned NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `org_name_unique` (`org_id`,`name`),
  CONSTRAINT `zones_org_fk` FOREIGN KEY (`org_id`) REFERENCES `org-info` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `zones`
--

LOCK TABLES `zones` WRITE;
/*!40000 ALTER TABLE `zones` DISABLE KEYS */;
INSERT INTO `zones` VALUES
(1,1,'U.S.A','Ezeh Ifeanyi',8562273.71,'2026-09-06 10:06:47'),
(2,1,'England','Peter Parker',5356000.00,'2026-09-14 13:57:42'),
(3,1,'Nigeria','Barry Allen',5322244.00,'2026-10-20 11:42:34');
/*!40000 ALTER TABLE `zones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'cmp_c'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed

-- ---------------------------------------------------------------------
-- Every organisation starts on a 30-day trial counted from import time.
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `org_subscriptions` (`org_id`, `plan`, `status`, `trial_ends_at`)
SELECT o.`id`,
       CASE WHEN LOWER(COALESCE(o.`pricing`, '')) IN ('basic', 'professional', 'elite') THEN LOWER(o.`pricing`) ELSE 'basic' END,
       'trialing',
       UTC_TIMESTAMP() + INTERVAL 30 DAY
FROM `org-info` o;
