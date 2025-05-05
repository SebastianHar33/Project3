-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2025 at 04:47 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `easywork2`
--

-- --------------------------------------------------------

--
-- Table structure for table `agencies`
--

CREATE TABLE `agencies` (
  `id` int(11) NOT NULL,
  `name` varchar(64) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `agencies`
--

INSERT INTO `agencies` (`id`, `name`, `email`, `phone`, `created`, `modified`, `user_id`, `type`) VALUES
(50, 'monash', 'monash@gmail.co', '8888888888', '2025-04-21 01:44:03', '2025-04-28 14:54:18', 13, 'Agency'),
(53, 'Test', 'ian@admin1.com', '0412345678', '2025-04-22 16:07:56', '2025-04-22 16:08:07', 11, 'Private'),
(366, '2M', 'interpreting@2m.com.au', '(07) 3367 8722', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency'),
(367, 'All Graduates', 'autonotifications@allgraduates.com.au', '0396053000', '2025-04-22 10:25:25', '2025-05-01 10:39:22', 15, 'Agency'),
(368, 'ATL', 'onlinebookings@atl.com.au', '0292313288', '2025-04-22 10:25:25', '2025-05-01 10:39:43', 15, 'Agency'),
(369, 'Australian Multi Lingual Services', 'jberry@amls.com.au', '0424 245 160', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency'),
(371, 'Cabrini Hospital', 'cbulbul@cabrini.com.au', '(03) 9508 1409 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(372, 'Carbone Lawyers', 'info@carbonelawyers.com.au', '1800 286 636', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(373, 'Conlan Cummings Lawyers', 'raffaella@conlancummings.com.au', '03  9375 2616', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(374, 'Coulter Legal', 'nbus@coulterlegal.com.au', '03 5273 5273', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(375, 'Culture Verse', 'invoices@cultureverse.com.au', '03 9682 0259 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(376, 'Elias Hanna Family Lawyers', 'elias@ehfamilylawyers.com.au', '1300 114 965', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(377, 'Greg Thomas Barristers & Solicitors', 'admin@gregthomas.com.au', '9329 4433', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(378, 'Instituto Cervantes de Sydney', 'dirsyd@cervantes.es', '(02) 9274 9200 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(379, 'JI Translation', 'info@jitranslation.com', '0487 357 132', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency'),
(380, 'Medico Legal Communications Pty Ltd ', 'admin@medico-legal.net.au', '1300 733 603 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency'),
(382, 'NAATI', 'finance@naati.com.au', '(02) 6260 3035', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(383, 'On Call Interpreters and Translators', 'ng.mail@oncallinterpreters.com', '(03) 8807 2300', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency'),
(384, 'Orygen Health', 'pinar.simsir@orygen.org.au', '03 9966 9356', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(385, 'Oz Pathway Pty Ltd', 'Visa3@ozpathway.com', '03 9639 9926', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(386, 'Professional Intepreting Centre', 'info@interpretingcentre.com.au', '(03) 9482 3634', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(387, 'Royal Children\'s Hospital', 'rch.interpreters@rch.org.au', '03 9345 5038', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(388, 'Small Fires Publishing Pty Ltd', 'grace@smallfires.co', '0450 727 009', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(389, 'Speak Your Language', 'admin@syl.com.au', '02 8734 3900', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency'),
(390, 'Sylaba Translations', 'sonia@sylaba.com.au', '0435 478 254', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency'),
(391, 'The Institute of Postcolonial Studies', 'carlos.morreo@ipcs.org.au', '0490 130 004', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(392, 'TranslationZ', 'webmaster@translationz.org', '(03) 9034 5299', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency'),
(393, 'Valos Black & Associates', 'sandra@valosblack.com', '9670 4333', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private'),
(394, '2M', 'interpreting@2m.com.au', '(07) 3367 8722', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(395, 'All Graduates Interpreting & Translating', 'autonotifications@allgraduates.com.au', '03 9605 3000', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(396, 'ATL (Associated Translators & Linguists)', 'onlinebookings@atl.com.au', '02 9231 3288', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(397, 'Australian Multi Lingual Services', 'jberry@amls.com.au', '0424 245 160', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(398, 'Berlitz Australia', 'rohan.baker@berlitz.com.au', '0481 199 889', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(399, 'Cabrini Hospital', 'cbulbul@cabrini.com.au', '(03) 9508 1409 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(400, 'Carbone Lawyers', 'info@carbonelawyers.com.au', '1800 286 636', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(401, 'Conlan Cummings Lawyers', 'raffaella@conlancummings.com.au', '03  9375 2616', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(402, 'Coulter Legal', 'nbus@coulterlegal.com.au', '03 5273 5273', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(403, 'Culture Verse', 'invoices@cultureverse.com.au', '03 9682 0259 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(404, 'Elias Hanna Family Lawyers', 'elias@ehfamilylawyers.com.au', '1300 114 965', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(405, 'Greg Thomas Barristers & Solicitors', 'admin@gregthomas.com.au', '9329 4433', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(406, 'Instituto Cervantes de Sydney', 'dirsyd@cervantes.es', '(02) 9274 9200 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(407, 'JI Translation', 'info@jitranslation.com', '0487 357 132', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(408, 'Medico Legal Communications Pty Ltd ', 'admin@medico-legal.net.au', '1300 733 603 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(409, 'MNSW Translations Department', 'languageservices@multicultural.nsw.gov.au', '1300 651 500', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(410, 'NAATI', 'finance@naati.com.au', '(02) 6260 3035', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(411, 'On Call Interpreters and Translators', 'ng.mail@oncallinterpreters.com', '(03) 8807 2300', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(412, 'Orygen Health', 'pinar.simsir@orygen.org.au', '03 9966 9356', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(413, 'Oz Pathway Pty Ltd', 'Visa3@ozpathway.com', '03 9639 9926', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(414, 'Professional Intepreting Centre', 'info@interpretingcentre.com.au', '(03) 9482 3634', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(415, 'Royal Children\'s Hospital', 'rch.interpreters@rch.org.au', '03 9345 5038', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(416, 'Small Fires Publishing Pty Ltd', 'grace@smallfires.co', '0450 727 009', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(417, 'Speak Your Language', 'admin@syl.com.au', '02 8734 3900', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(418, 'Sylaba Translations', 'sonia@sylaba.com.au', '0435 478 254', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(419, 'The Institute of Postcolonial Studies', 'carlos.morreo@ipcs.org.au', '0490 130 004', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(420, 'TranslationZ', 'webmaster@translationz.org', '(03) 9034 5299', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency'),
(421, 'Valos Black & Associates', 'sandra@valosblack.com', '9670 4333', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private'),
(422, 'TIS', 'noreply@tisnational.gov.au', '13001326', '2025-04-24 13:41:14', '2025-04-24 13:41:14', 15, 'Agency'),
(424, 'acx', 'ahk@gmail.com', '0411111111', '2025-04-28 14:58:03', '2025-04-28 14:58:03', 13, 'Private'),
(425, '今天周末了吗', '1569631650@qq.com', '5965547033', '2025-04-28 16:00:51', '2025-04-28 16:00:51', 16, 'Agency'),
(426, 'Junhao Lu', 'jluu0083@student.monash.edu', '5965547033', '2025-04-28 16:02:55', '2025-05-01 10:00:03', 16, 'Agency'),
(427, 'Ian', 'ian.admin@admin.com', '0412345678', '2025-04-28 16:07:40', '2025-04-28 16:07:40', 17, 'Agency'),
(428, 'hello', 'hello@hello.com', '0312341234', '2025-04-28 23:35:11', '2025-04-28 23:35:11', 13, 'Private'),
(430, 'hi', 'hkjh@hi.com', '9876543456', '2025-04-28 23:38:46', '2025-04-28 23:38:46', 13, 'Agency'),
(431, '1222', '122@q.com', '2222222222', '2025-04-29 00:16:19', '2025-04-29 00:16:19', 16, 'Agency'),
(432, 'yo', 'yo@gmail.com', '0143235546', '2025-05-01 09:34:01', '2025-05-01 09:34:01', 13, 'Private'),
(433, 'he', 'he@gmail.com', '0893727628', '2025-05-01 09:40:01', '2025-05-01 09:40:01', 13, 'Agency'),
(434, 'hel', 'h9@gmail.co', '1239102380', '2025-05-01 09:49:26', '2025-05-01 09:49:26', 13, 'Agency'),
(435, 'Junhao Lu', '1569631610@qq.com', '0481767231', '2025-05-01 09:59:53', '2025-05-01 10:00:07', 16, 'Private'),
(438, 'Ian', 'ian.admin@easywork.com', '0412345678', '2025-05-05 00:40:35', '2025-05-05 00:40:35', 11, 'private'),
(439, 'Test', 'test@test.com', '0412345678', '2025-05-05 00:42:14', '2025-05-05 00:42:14', 11, 'Private');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(64) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `text` text NOT NULL,
  `sent` tinyint(1) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `archived` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `phone`, `subject`, `text`, `sent`, `created`, `archived`) VALUES
(8, 'Ian', 'test@test.com', '0412345678', 'hello', 'abc123', 0, '2025-05-04 13:20:35', 1),
(9, 'Ian', 'test@test.com', '3472853492', 'hello', 'asdasd', 0, '2025-05-04 13:21:11', 0),
(10, 'Ian', 'test@test.com', '0412345678', 'hello', 'aasdsad', 0, '2025-05-04 13:21:59', 0),
(11, 'Ian', 'test@test.com', '0412345678', 'hello', 'asdasd', 1, '2025-05-04 13:23:33', 0),
(12, 'Ian', 'ian.admin@admin.com', '0412345678', 'hello', 'asdasdas', 1, '2025-05-04 13:24:53', 0),
(13, 'Test', 'test@test.com', '0412345678', 'hello', 'asdasd', 0, '2025-05-04 13:27:58', 1),
(14, 'Ian', 'test@test.com', '0412345678', 'hello', 'asdasdfasfd', 0, '2025-05-04 13:36:50', 0),
(15, 'test', 'ian.admin@admin.com', '0412345678', 'hello', 'asdasdasds', 0, '2025-05-04 13:57:37', 0);

-- --------------------------------------------------------

--
-- Table structure for table `content_blocks`
--

CREATE TABLE `content_blocks` (
  `id` int(11) NOT NULL,
  `parent` varchar(128) NOT NULL,
  `slug` varchar(128) NOT NULL,
  `label` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `type` varchar(32) NOT NULL,
  `value` text DEFAULT NULL,
  `previous_value` text DEFAULT NULL,
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `content_blocks`
--

INSERT INTO `content_blocks` (`id`, `parent`, `slug`, `label`, `description`, `type`, `value`, `previous_value`, `modified`) VALUES
(1, 'global', 'website-title', 'Website Title', 'Shown on the home page, as well as any tabs in the users browser.', 'text', 'The Language Desk', 'EasyWorks', '2025-04-27 16:07:00'),
(2, 'global', 'logo', 'Logo', 'Shown in the centre of the home page, and also in the top corner of all administration pages.', 'image', '/content-blocks/uploads/logo.4ff71101693bb41708860c51a419647b.jpg', '/content-blocks/uploads/logo.d71c97dcbac6aa059bc5119be2e6dc5e.png', '2025-04-27 16:21:54'),
(4, 'home', 'copyright-message', 'Copyright Message', 'Copyright information shown at the bottom of the home page.', 'text', 'Copyright (C): The Language Desk 2025', 'Copyright (C): EasyWorks 2025', '2025-04-27 16:23:52');

-- --------------------------------------------------------

--
-- Table structure for table `content_blocks_phinxlog`
--

CREATE TABLE `content_blocks_phinxlog` (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `content_blocks_phinxlog`
--

INSERT INTO `content_blocks_phinxlog` (`version`, `migration_name`, `start_time`, `end_time`, `breakpoint`) VALUES
(20230402063959, 'ContentBlocksMigration', '2025-03-16 02:58:54', '2025-03-16 02:58:54', 0);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `agency_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `dateStartTime` datetime DEFAULT NULL,
  `dateEndTime` datetime DEFAULT NULL,
  `rate` decimal(10,0) DEFAULT NULL,
  `duration` decimal(5,2) DEFAULT NULL,
  `status` varchar(64) DEFAULT 'pending',
  `estimate` decimal(10,0) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `paymentStatus` varchar(64) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `agency_id`, `user_id`, `title`, `location`, `dateStartTime`, `dateEndTime`, `rate`, `duration`, `status`, `estimate`, `notes`, `paymentStatus`, `created`, `modified`) VALUES
(68, 50, 13, 'On Site', 'monash', '2025-04-23 01:44:00', NULL, 60, 3.25, 'Completed', NULL, 'No notes', 'Paid', '2025-04-21 01:45:24', '2025-05-01 09:20:43'),
(438, 367, 15, 'On-Site', 'V.O. - 1Apr2025_NAATI_Spanish', '2025-04-01 09:00:00', NULL, 65, 3.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(439, 383, 15, 'Phone', 'Fair Work Commission - Brisbane', '2025-04-01 09:00:00', NULL, 65, 1.50, 'Completed', NULL, 'xxcld same day', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(440, 383, 15, 'Video', 'The Benevolent Society', '2025-04-01 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'Xtnd\' 5\'', 'Received', '2025-04-22 11:47:34', '2025-04-24 16:42:01'),
(441, 382, 15, 'On-Site', 'Role- Playing Rehearsal', '2025-04-02 09:00:00', NULL, 65, 3.00, 'Completed', NULL, ' - Janetta did it for me', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(442, 383, 15, 'Video', 'Home Made', '2025-04-02 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(443, 383, 15, 'Phone', 'CCS', '2025-04-02 09:00:00', NULL, 65, 0.45, 'Completed', NULL, '', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(444, 382, 15, 'On-Site', 'Role- Playing Test', '2025-04-03 09:00:00', NULL, 65, 6.00, 'Completed', NULL, ' - Janetta did it for me', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(445, 383, 15, 'Video', 'PAH', '2025-04-03 09:00:00', NULL, 65, 1.00, 'Completed', NULL, ' - Had connx issues - when they finally picked up, at around 4.50pm, they couldn\'t hear me. Tried calling them and no response, nor did the agency when they called them. So a note was made. (I called the clinic, the technical number and On Call).', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(447, 383, 15, 'On Site', 'Xt CL Birth Certificate', '2025-04-07 09:00:00', NULL, 100, 0.50, 'Completed', NULL, 'Translation at home', 'Received', '2025-04-22 11:47:34', '2025-04-24 15:56:30'),
(448, 383, 15, 'Phone', 'Refugee Legal', '2025-04-07 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(449, 383, 15, 'Video', 'Dr Jeffrey Persson', '2025-04-07 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'xtnd 19\'', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(450, 383, 15, 'Video', 'RMH', '2025-04-07 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(451, 383, 15, 'Video', 'Fair Work Commission - Brisbane', '2025-04-08 09:00:00', NULL, 65, 2.00, 'Completed', NULL, ' - They rescheduled and didn\'t advice the agency so it was cancelled on the day.', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(452, 383, 15, 'Phone', 'Queensland Courts', '2025-04-09 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(453, 383, 15, 'Phone', 'South Western Sydney Local Health District', '2025-04-09 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(454, 383, 15, 'Video', 'MRD', '2025-04-09 09:00:00', NULL, 65, 3.25, 'Completed', NULL, ' - Yo corté antes creyendo que acababa a las 12.15pm', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(455, 383, 15, 'Video', 'Mind Australia', '2025-04-09 09:00:00', NULL, 65, 1.50, 'Completed', NULL, ' - Yo cancelé pero parece ser que ellos también y recibí mensaje diciendo que cancelaban \"con fee\" (??)', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(456, 367, 15, 'Video', 'ROYAL MELB HOSPITAL - City Campus', '2025-04-10 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(457, 383, 15, 'Video', 'Belmont Community Health', '2025-04-10 09:00:00', NULL, 65, 0.50, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(458, 383, 15, 'Phone', 'HIV/AIDS LEGAL CENTRE', '2025-04-10 09:00:00', NULL, 65, 0.50, 'Completed', NULL, '', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(459, 368, 15, 'Phone', 'Victor Vazquez Tintos/CW-859958 - Olivia Doyle', '2025-04-11 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(460, 383, 15, 'Phone', 'AR-25101058 - Angelica Garces - Dandenong Hospital', '2025-04-11 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(461, 383, 15, 'Phone', 'General Division - Social Services', '2025-04-11 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(462, 383, 15, 'Phone', 'North Canberra Hospital', '2025-04-11 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'xxcld <24hrs - Cancelled the day before less than 24hrs before the scheduled time.', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(463, 368, 15, 'Phone', 'Edwin Acero Castellanos - PAO:160467/Natalie McClarance', '2025-04-14 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(464, 368, 15, 'Video', 'Manolo Martinez - M094327615/Matthew Chapman', '2025-04-14 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(465, 383, 15, 'Video', 'National Occupational Therapy - NDIS', '2025-04-14 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(466, 383, 15, 'Phone', 'Galambila Aborginal Health Service', '2025-04-14 09:00:00', NULL, 65, 0.67, 'Completed', NULL, '', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(467, 383, 15, 'Video', 'MRD', '2025-04-14 09:00:00', NULL, 65, 2.25, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(468, 383, 15, 'Video', 'Mental Health Tribunal Hearing', '2025-04-14 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(469, 383, 15, 'Phone', 'Magistrates\' Court Victoria', '2025-04-15 09:00:00', NULL, 65, 0.92, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(470, 383, 15, 'Phone', 'Anglesea Reception - Physiotherapy', '2025-04-15 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(471, 383, 15, 'Video', 'The Benevolent Society', '2025-04-15 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'Xtnd\' 15\'', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(472, 383, 15, 'Video', 'RMH', '2025-04-15 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(473, 383, 15, 'Video', 'Bendigo Community Health Services Limited - User Pay', '2025-04-15 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(474, 383, 15, 'Video', 'Fair Work Commission - Brisbane', '2025-04-16 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(475, 383, 15, 'Video', 'Home Affairs', '2025-04-16 09:00:00', NULL, 65, 2.50, 'Completed', NULL, ' - They postponed the assignment and cancelled it on the spot', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(476, 383, 15, 'Phone', 'IMMIGRATION ADVICE & RIGHTS CENTRE INC', '2025-04-16 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(477, 383, 15, 'Video', 'MRD', '2025-04-16 09:00:00', NULL, 65, 1.25, 'Completed', NULL, ' - Issues with link but remained on standby as the rep said an interpreter was not really required.', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(478, 383, 15, 'Phone', 'South Western Sydney Local Health District', '2025-04-17 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'xtnd 8\'', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(479, 383, 15, 'Video', 'Home Affairs', '2025-04-17 09:00:00', NULL, 65, 2.50, 'Completed', NULL, ' - They postponed the assignment and cancelled it on the spot', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(480, 383, 15, 'Phone', 'Hanna Legal', '2025-04-17 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(481, 383, 15, 'Phone', 'Southport Magistrate Court - CAMPOS SAYES, Javier', '2025-04-17 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(482, 383, 15, 'Phone', 'Dandenong Hospital', '2025-04-17 09:00:00', NULL, 65, 0.50, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(483, 383, 15, 'Video', 'Legal Aid Commission of NSW', '2025-04-22 09:00:00', NULL, 65, 2.00, 'Completed', NULL, 'No notes', 'Billable', '2025-04-22 11:47:34', '2025-05-01 10:27:42'),
(484, 371, 15, 'Video', 'ART - Sydney Registry', '2025-04-22 09:00:00', NULL, 65, 2.50, 'Completed', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-05-01 10:28:08'),
(485, 380, 15, 'On-Site', '', '2025-04-23 09:00:00', NULL, 65, 1.50, 'Pending', NULL, 'Litttles Lawyers - Ms Karol Africano Cagua - Ref No. 230821J - Settlement Conference with Adam Attard & Francine Battiato', 'Received', '2025-04-22 11:47:34', '2025-04-27 17:22:12'),
(486, 368, 15, 'Video', 'Ms Kaileen Anne Lynch - CCE Lisa', '2025-05-08 11:00:00', NULL, 65, 2.00, 'Pending', NULL, '', 'Invoiced', '2025-04-22 11:47:34', '2025-04-24 16:57:14'),
(487, 422, 15, 'Phone', 'HIV/AIDS LEGAL CENTRE', '2025-04-24 09:00:00', NULL, 65, 1.50, 'Pending', NULL, 'Job Ref: 258099938\r\n', NULL, '2025-04-22 11:47:34', '2025-04-27 17:22:03'),
(488, 383, 15, 'Phone', 'Monash Health', '2025-04-24 09:00:00', NULL, 65, 1.00, 'Pending', NULL, '', 'Billable', '2025-04-22 11:47:34', '2025-04-27 17:21:53'),
(489, 383, 15, 'Video', 'MRD', '2025-04-28 09:00:00', NULL, 65, 3.00, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(490, 383, 15, 'Video', 'Fair Work Commission - WA - Perth', '2025-04-29 14:00:00', NULL, 65, 2.00, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-24 15:47:54'),
(491, 366, 15, 'On-Site', 'Melbourne Magistrate Court', '2025-05-01 09:00:00', NULL, 65, 3.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(492, 368, 15, 'On-Site', 'Juana (Juanita) Arguijo - Claim No 7676182 - Dr Denise Cupina', '2025-05-01 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(493, 383, 15, 'On-Site', 'Sexual Health Victoria (SHV)', '2025-05-02 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(494, 383, 15, 'Phone', 'Fair Work Commission - Sydney', '2025-05-05 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(495, 383, 15, 'Video', 'MRD', '2025-05-05 09:00:00', NULL, 65, 1.75, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(496, 383, 15, 'Video', 'Caraniche Pty Ltd | DH AOD', '2025-05-06 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(497, 383, 15, 'On-Site', 'Royal Womens Hospital', '2025-05-07 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(498, 383, 15, 'On-Site', 'Dr Michael Lowy/German Pared Claim No. 193922-1', '2025-05-09 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(499, 383, 15, 'Phone', 'Senaida Giron Betancourt', '2025-05-09 09:00:00', NULL, 65, 1.00, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(500, 368, 15, 'Phone', 'German Pared- Claim No. 193922-1', '2025-05-14 09:00:00', NULL, 65, 2.00, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(501, 383, 15, 'Phone', 'Prof Kulasekara M T Wijeratne', '2025-05-14 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(502, 383, 15, 'Phone', 'Diabetes Australia', '2025-05-15 09:00:00', NULL, 65, 0.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(503, 383, 15, 'On-Site', 'ART - Melbourne Registry', '2025-05-19 09:00:00', NULL, 65, 2.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(504, 383, 15, 'On-Site', 'St Vincents Hospital', '2025-05-20 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(505, 383, 15, 'On-Site', 'St Vincents Hospital', '2025-05-20 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(506, 383, 15, 'On-Site', 'Royal Womens Hospital', '2025-05-21 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(507, 383, 15, 'Video', 'Dr PAUL BIRD', '2025-05-21 09:00:00', NULL, 65, 0.67, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(508, 383, 15, 'Video', 'MRD', '2025-05-21 09:00:00', NULL, 65, 1.25, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(509, 383, 15, 'Video', 'ART Perth Registry', '2025-05-22 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(510, 383, 15, 'Video', 'RMH', '2025-05-26 09:00:00', NULL, 65, 1.00, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(511, 382, 15, 'On-Site', 'Role - Play', '2025-05-28 09:00:00', NULL, 65, 6.00, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(512, 382, 15, 'On-Site', 'Role - Play', '2025-05-29 09:00:00', NULL, 65, 6.00, 'pending', NULL, '', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34'),
(513, 393, 15, 'On Site', 'home', '2025-04-30 09:50:00', NULL, 50, 3.00, 'pending', NULL, 'waiting for details', NULL, '2025-04-24 15:51:19', '2025-04-24 15:51:19'),
(514, 50, 13, 'On Site', 'monash', '2025-04-30 14:21:00', NULL, 20, 3.00, 'pending', NULL, '', NULL, '2025-04-28 14:21:42', '2025-04-28 14:21:42'),
(515, 424, 13, 'On Site', 'monash', '2025-04-28 14:45:00', NULL, 70, 2.00, 'pending', NULL, '', NULL, '2025-04-28 14:45:49', '2025-04-28 14:58:41'),
(519, 426, 16, 'On Site', 'abc', '2025-04-29 16:04:00', NULL, 456, 0.25, 'Completed', NULL, '11', NULL, '2025-04-28 16:04:24', '2025-04-28 19:48:28'),
(520, 427, 17, 'Phone', '234', '2025-04-29 16:07:00', NULL, 234, 0.25, 'pending', NULL, '234', NULL, '2025-04-28 16:07:53', '2025-04-28 16:07:53'),
(521, 394, 11, 'On Site', '123', '2025-04-29 16:37:00', NULL, 60, 0.25, 'pending', NULL, 'Interpretation of service for Zoo', NULL, '2025-04-28 16:37:13', '2025-04-28 16:37:13'),
(522, 395, 11, 'On Site', '123', '2025-04-29 16:37:00', NULL, 60, 0.25, 'pending', NULL, 'https://www.google.com/', NULL, '2025-04-28 16:37:29', '2025-04-28 16:37:29'),
(523, 394, 11, 'On Site', '123', '2025-04-29 16:37:00', NULL, 235, 0.25, 'Completed', NULL, '123', NULL, '2025-04-28 16:37:48', '2025-04-28 16:38:31'),
(524, 426, 16, 'Video', '1', '2025-04-28 23:22:00', NULL, 1, 9.25, 'pending', NULL, '2', NULL, '2025-04-28 23:21:05', '2025-04-28 23:21:05'),
(525, 50, 13, 'Phone', 'monash', '2025-05-15 09:15:00', NULL, 50, 3.25, 'pending', NULL, '', NULL, '2025-05-01 09:15:31', '2025-05-01 09:15:31'),
(526, 426, 16, 'On Site', '1', '2025-05-01 12:40:00', NULL, 1, 0.50, 'pending', NULL, '', NULL, '2025-05-01 09:40:37', '2025-05-01 09:40:37'),
(527, 426, 16, 'On Site', '1', '2025-05-01 12:59:00', NULL, 2, 0.50, 'pending', NULL, '', NULL, '2025-05-01 09:59:26', '2025-05-01 09:59:26'),
(530, 438, 11, 'Phone', 'N/A', '2025-05-12 00:40:00', NULL, 100, 3.00, 'pending', NULL, 'KYI-608', NULL, '2025-05-05 00:40:35', '2025-05-05 00:40:35'),
(531, 53, 11, 'Phone', 'Melbourne Zoo', '2025-05-06 00:41:00', NULL, 60, 0.25, 'pending', NULL, 'Interpretation of service for patient', NULL, '2025-05-05 00:41:44', '2025-05-05 00:41:44'),
(532, 439, 11, 'Phone', 'N/A', '2025-05-07 00:42:00', NULL, 100, 1.00, 'pending', NULL, 'MIR-020', NULL, '2025-05-05 00:42:14', '2025-05-05 00:42:14');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cost` int(11) NOT NULL,
  `createDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `phinxlog`
--

CREATE TABLE `phinxlog` (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `name` varchar(64) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `date` datetime NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `mode` varchar(255) NOT NULL,
  `duration` decimal(5,2) NOT NULL,
  `notes` text NOT NULL,
  `reference` varchar(64) NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `name`, `email`, `phone`, `date`, `status`, `mode`, `duration`, `notes`, `reference`, `created`, `modified`) VALUES
(5, 'Ian', 'ian.admin@admin.com', '0412345678', '2025-05-05 17:06:00', 'Accepted', 'Phone', 5.00, 'avc', 'PRE-037', '2025-05-04 17:06:40', '2025-05-05 00:34:27'),
(6, 'Test', 'test@test.com', '0412345678', '2025-05-07 00:12:00', 'Rejected', 'Phone', 5.00, 'asdasdasdad', 'UPD-190', '2025-05-05 00:12:51', '2025-05-05 00:12:59'),
(7, 'Test', 'ian.admin@admin.com', '0412345678', '2025-05-07 00:15:00', 'Accepted', 'Phone', 5.00, 'asdasdasdas', 'YPI-600', '2025-05-05 00:15:45', '2025-05-05 00:39:57'),
(8, 'Ian', 'ian.admin@easywork.com', '0412345678', '2025-05-12 00:40:00', 'Accepted', 'Phone', 3.00, 'abc', 'KYI-608', '2025-05-05 00:40:31', '2025-05-05 00:40:35'),
(9, 'Test', 'test@test.com', '0412345678', '2025-05-07 00:42:00', 'Accepted', 'Phone', 1.00, 'asdfasdfdasfsa', 'MIR-020', '2025-05-05 00:42:07', '2025-05-05 00:42:14');

-- --------------------------------------------------------

--
-- Table structure for table `target`
--

CREATE TABLE `target` (
  `id` int(11) NOT NULL,
  `target` decimal(10,2) NOT NULL,
  `month` date NOT NULL,
  `type` varchar(20) DEFAULT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `target`
--

INSERT INTO `target` (`id`, `target`, `month`, `type`, `user_id`) VALUES
(19, 300.00, '2025-04-21', 'daily', 14),
(20, 2000.00, '2025-04-01', 'monthly', 14),
(21, 300.00, '2025-04-22', 'daily', 11),
(22, 1000.00, '2025-04-01', 'monthly', 11),
(23, 350.00, '2025-04-22', 'daily', 15),
(24, 8000.00, '2025-04-01', 'monthly', 15),
(25, 500.00, '2025-04-23', 'daily', 15),
(26, 500.00, '2025-04-24', 'daily', 15),
(27, 3000.00, '2025-05-01', 'monthly', 15),
(28, 6000.00, '2025-05-01', 'monthly', 13),
(29, 500.00, '2025-05-01', 'monthly', 16),
(30, 3333.00, '2025-04-01', 'monthly', 16),
(31, 500.00, '2025-05-01', 'daily', 15);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(64) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created`, `modified`) VALUES
(10, 'tester', 'tester@example.com', '$2y$10$p5uj//Szq3iDEnZRlLXnT.2V5AYwUcNfErW3T1YWUF3fm4bG.Xbvm', '2025-04-20 20:19:24', '2025-04-20 20:19:24'),
(11, 'Ian', 'ian.admin@easyworks.com', '$2y$10$8guV1j11SGvVzOhU6jwXC.uyNDFiSghfECQfGU/oIAXfTW65mOpLW', '2025-04-20 20:22:04', '2025-04-20 20:22:04'),
(12, 'Enoch', 'enoch123@gmail.com', '$2y$10$F6atEJYZmVP/uTJ0l5qEgODxUx5NN8cqzV7sR63nEuBPZ2q/3YxpG', '2025-04-21 01:34:08', '2025-04-21 01:34:08'),
(13, 'evelyn', 'evelynh3ndriks@gmail.com', '$2y$10$yHMup0Q0ElgNHLzH5XSEE.Q6RAka.xEv62PXbQm11MAPdLNsgLXYa', '2025-04-21 01:39:44', '2025-04-21 01:41:44'),
(15, 'Tania', 'taniapineda.stuart@gmail.com', '$2y$10$F8zL12S88YC9wfm8MREUreCJ5Xr5T7Gkl1jjgFtte9iUeZpfrQN5G', '2025-04-22 17:06:00', '2025-04-22 17:18:20'),
(16, 'Junhao', '1569631650@qq.com', '$2y$10$Gb5PimJK1SDaNO5loUSXKOH9xsEzNbeOAILUTsACSRX8NuxiAktY2', '2025-04-28 15:59:32', '2025-04-28 15:59:32'),
(17, 'Ian', 'ian.admin@easywork.com', '$2y$10$l3bb2fVgTs8f39kTtfzboO1uOENkkLqF0F5kLLcclVdT8J7ocJBK6', '2025-04-28 16:07:20', '2025-04-28 16:07:20'),
(18, 'Jundi Jiang', '569969428@qq.com', '$2y$10$INWH6.ypW9S//ksUBaEJ7uP2TfJZoZySkHt.ZC7.wougHaSLNk/6e', '2025-05-01 09:24:56', '2025-05-01 09:24:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agencies`
--
ALTER TABLE `agencies`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content_blocks`
--
ALTER TABLE `content_blocks`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `content_blocks_phinxlog`
--
ALTER TABLE `content_blocks_phinxlog`
  ADD PRIMARY KEY (`version`) USING BTREE;

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD KEY `agency_key` (`agency_id`) USING BTREE;

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD KEY `user_id` (`user_id`) USING BTREE;

--
-- Indexes for table `phinxlog`
--
ALTER TABLE `phinxlog`
  ADD PRIMARY KEY (`version`) USING BTREE;

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `target`
--
ALTER TABLE `target`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `email` (`email`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agencies`
--
ALTER TABLE `agencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=440;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `content_blocks`
--
ALTER TABLE `content_blocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=533;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `target`
--
ALTER TABLE `target`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `agency_key` FOREIGN KEY (`agency_id`) REFERENCES `agencies` (`id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
