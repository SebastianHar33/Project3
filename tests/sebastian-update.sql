-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 14, 2025 at 07:50 AM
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
-- Database: `easywork`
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
(2, 'BrightPath Solutions', 'contact@brightpath.com', '0401000001', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(3, 'NovaCare Agency', 'info@novacare.com', '0401000002', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(4, 'Pulse Staffing', 'hello@pulsestaffing.com', '0401000003', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(5, 'Silverline Services', 'support@silverline.com.au', '0401000004', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(6, 'CareLink Partners', 'admin@carelink.com', '0401000005', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(7, 'TrueNorth Health', 'inquiries@truenorthhealth.org', '0401000006', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(8, 'SafeHands Agency', 'contact@safehands.com.au', '0401000007', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(9, 'WellSpring Services', 'team@wellspring.com', '0401000008', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(10, 'Optima Support', 'optima@support.org', '0401000009', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(11, 'Unity Health Group', 'unity@healthgroup.com', '0401000010', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(12, 'HarborCare', 'contact@harborcare.com', '0401000011', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(13, 'MedicoLink', 'info@medicolink.net', '0401000012', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(14, 'Sarah Thompson', 'sarah.t@example.com', '0402000001', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(15, 'Michael Nguyen', 'michael.n@example.com', '0402000002', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(16, 'Lisa & Co. Consulting', 'lisa.co@example.com', '0402000003', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(17, 'James Patel', 'james.patel@example.com', '0402000004', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(18, 'Emily Zhao', 'emily.zhao@example.com', '0402000005', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(19, 'Anderson Family', 'anderson.family@example.com', '0402000006', '2025-03-24 10:00:00', '2025-04-14 14:59:35', 0, 'Agency'),
(20, 'Olivia Martin', 'olivia.m@example.com', '0402000007', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(21, 'Noah’s Therapy', 'noah.therapy@example.com', '0402000008', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(22, 'Benjamin Clarke', 'ben.clarke@example.com', '0402000009', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(23, 'Grace Lee', 'grace.lee@example.com', '0402000010', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(24, 'Mason Wright', 'mason.wright@example.com', '0402000011', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(25, 'The Rivera Household', 'rivera.house@example.com', '0402000012', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0, ''),
(46, 'test', 'test@test.com', '5645645646', '2025-04-14 15:41:38', '2025-04-14 15:41:38', 1, 'Agency'),
(47, 'test', 'test@test.com', '5645645646', '2025-04-14 15:46:53', '2025-04-14 15:46:53', 5, 'Agency');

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
(1, 'global', 'website-title', 'Website Title', 'Shown on the home page, as well as any tabs in the users browser.', 'text', 'EasyWorks', 'ugie-cake/cakephp-content-blocks-example-app', '2025-03-16 03:54:36'),
(2, 'global', 'logo', 'Logo', 'Shown in the centre of the home page, and also in the top corner of all administration pages.', 'image', '/content-blocks/uploads/logo.c5a96cefc5d6cbebe7e6f6df2df4bb58.png', '/content-blocks/uploads/logo.5a283714f3a77558135ffdf00d58fbb3.png', '2025-03-16 04:07:00'),
(4, 'home', 'copyright-message', 'Copyright Message', 'Copyright information shown at the bottom of the home page.', 'text', 'Copyright (C): EasyWorks 2025', 'Copyright (c): EasyWorks 2025', '2025-03-16 04:11:12');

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
(1, 14, 0, 'Phone', '22 Murray St, Abbotsford VIC', '2025-03-25 09:00:00', NULL, 65, 2.00, 'Completed', NULL, 'Follow-up call for health appointment.', NULL, '2025-03-26 10:00:00', '2025-03-26 11:00:00'),
(2, 2, 0, 'On Site', 'Royal Melbourne Hospital, Parkville VIC', '2025-03-26 13:00:00', NULL, 80, 4.00, 'Completed', NULL, 'In-person translation for medical consultation.', NULL, '2025-03-26 11:10:00', '2025-03-26 15:30:00'),
(3, 16, 0, 'Video', 'Online Zoom Session', '2025-03-28 10:30:00', NULL, 70, 2.00, 'Pending', NULL, 'Interpreter for court proceedings.', NULL, '2025-03-26 12:00:00', '2025-03-26 12:10:00'),
(4, 4, 0, 'On Site', 'Dandenong Justice Centre, Dandenong VIC', '2025-04-02 09:00:00', NULL, 75, 3.00, 'Completed', NULL, 'Legal support for family court case.', NULL, '2025-03-26 13:30:00', '2025-03-26 13:45:00'),
(5, 15, 0, 'Phone', '12 High St, Glen Waverley VIC', '2025-03-30 14:00:00', NULL, 60, 1.00, 'Pending', NULL, 'Brief consultation with social services.', NULL, '2025-03-26 14:00:00', '2025-03-26 14:00:00'),
(6, 10, 0, 'On Site', 'Sunshine Hospital, St Albans VIC', '2025-03-29 08:30:00', NULL, 85, 6.00, 'Completed', NULL, 'Assisting surgical team with patient translation.', NULL, '2025-03-26 15:00:00', '2025-03-26 15:45:00'),
(7, 20, 0, 'Video', 'Google Meet Session', '2025-04-01 11:00:00', NULL, 55, 2.00, 'Pending', NULL, 'Job interview translation.', NULL, '2025-03-26 16:00:00', '2025-03-26 16:05:00'),
(8, 3, 0, 'Phone', 'Maternal Health Centre, Preston VIC', '2025-04-03 15:00:00', NULL, 65, 2.00, 'Completed', NULL, 'Interpreter needed for pregnancy follow-up.', NULL, '2025-03-26 17:00:00', '2025-03-26 17:15:00'),
(9, 17, 0, 'On Site', '58 Market St, South Melbourne VIC', '2025-04-04 09:00:00', NULL, 70, 4.00, 'Pending', NULL, 'Real estate contract explanation.', NULL, '2025-03-26 17:30:00', '2025-03-26 17:45:00'),
(10, 5, 0, 'Video', 'Zoom - Legal Aid Victoria', '2025-04-05 13:30:00', NULL, 90, 2.00, 'Completed', NULL, 'Urgent legal translation.', NULL, '2025-03-26 18:00:00', '2025-03-26 18:10:00'),
(11, 19, 0, 'Phone', '15 Union Rd, Ascot Vale VIC', '2025-04-06 10:00:00', NULL, 60, 1.00, 'Pending', NULL, 'Telephone consultation with Centrelink.', NULL, '2025-03-26 18:30:00', '2025-03-26 18:45:00'),
(12, 6, 0, 'On Site', 'Box Hill Hospital, Box Hill VIC', '2025-04-07 08:45:00', NULL, 75, 5.00, 'Completed', NULL, 'Interpreter for discharge planning.', NULL, '2025-03-26 19:00:00', '2025-03-26 19:20:00'),
(13, 2, 0, 'On Site', 'Monash Medical Centre, Clayton VIC', '2025-03-26 10:00:00', NULL, 80, 3.00, 'Completed', NULL, 'Interpreter for surgery consultation.', NULL, '2025-03-26 19:30:00', '2025-03-26 19:40:00'),
(14, 5, 0, 'Video', 'Online via Teams', '2025-04-03 11:00:00', NULL, 75, 2.00, 'Pending', NULL, 'Translation support for remote business meeting.', NULL, '2025-03-26 19:45:00', '2025-03-26 19:55:00'),
(15, 6, 0, 'Phone', 'Call to Box Hill Medical Imaging', '2025-03-28 14:00:00', NULL, 65, 1.00, 'Completed', NULL, 'Short call regarding appointment scheduling.', NULL, '2025-03-26 20:00:00', '2025-03-26 20:05:00'),
(16, 7, 0, 'On Site', 'Footscray Health Centre, Footscray VIC', '2025-04-01 09:30:00', NULL, 85, 4.00, 'Pending', NULL, 'Interpreter for NDIS plan meeting.', NULL, '2025-03-26 20:10:00', '2025-03-26 20:15:00'),
(17, 8, 0, 'Video', 'Zoom session', '2025-03-30 15:00:00', NULL, 70, 2.00, 'Completed', NULL, 'Remote court hearing translation.', NULL, '2025-03-26 20:20:00', '2025-03-26 20:30:00'),
(18, 9, 0, 'Phone', 'Conference call with Alfred Hospital', '2025-04-02 16:00:00', NULL, 60, 2.00, 'Pending', NULL, 'Medical records explanation.', NULL, '2025-03-26 20:35:00', '2025-03-26 20:40:00'),
(19, 11, 0, 'On Site', 'Alfred Hospital, Prahran VIC', '2025-04-04 08:00:00', NULL, 90, 6.00, 'Completed', NULL, 'Full-day interpreting for emergency patient intake.', NULL, '2025-03-26 20:45:00', '2025-03-26 20:55:00'),
(20, 12, 0, 'Phone', 'Client call to Medicare office', '2025-04-05 10:00:00', NULL, 60, 1.00, 'Pending', NULL, 'Interpreter to help client update personal details.', NULL, '2025-03-26 21:00:00', '2025-03-26 21:05:00'),
(21, 18, 0, 'Video', 'Online via Zoom', '2025-04-06 11:00:00', NULL, 70, 3.00, 'Completed', NULL, 'Visa application support.', NULL, '2025-03-26 21:10:00', '2025-03-26 21:20:00'),
(22, 21, 0, 'On Site', '45 Collins St, Melbourne VIC', '2025-04-07 14:00:00', NULL, 80, 4.00, 'Pending', NULL, 'Interpreter for insurance claim review.', NULL, '2025-03-26 21:25:00', '2025-03-26 21:30:00'),
(23, 22, 0, 'Phone', 'Call to RMIT Admissions Office', '2025-03-29 09:30:00', NULL, 65, 1.00, 'Completed', NULL, 'Supporting client with university enrolment questions.', NULL, '2025-03-26 21:35:00', '2025-03-26 21:45:00'),
(24, 23, 0, 'On Site', 'Rialto Towers, 525 Collins St, Melbourne VIC', '2025-04-01 13:00:00', NULL, 75, 3.00, 'Completed', NULL, 'Client required interpreter for tax consultation.', NULL, '2025-03-26 21:50:00', '2025-03-26 22:00:00'),
(25, 25, 0, 'Video', 'Google Meet', '2025-04-08 15:30:00', NULL, 70, 2.00, 'Pending', NULL, 'Remote support for housing application process.', NULL, '2025-03-26 22:05:00', '2025-03-26 22:10:00'),
(30, 46, 0, 'On Site', 'b', '2025-04-22 15:44:00', NULL, 23, 0.25, 'pending', NULL, 'www.google.com ', NULL, '2025-04-14 15:44:33', '2025-04-14 15:44:33'),
(31, 47, 0, 'On Site', 'Sydney', '2025-04-15 15:47:00', NULL, 213, 3.50, 'pending', NULL, 'www.google.com ', NULL, '2025-04-14 15:47:19', '2025-04-14 15:47:19');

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
(1, 2222.00, '2025-03-01', 'monthly', 5),
(2, 2222.00, '2025-03-25', 'daily', 5),
(13, 33333333.00, '2025-04-01', 'monthly', 5);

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
(5, 'Sebastian', 'sebastian@admin.com', '$2y$10$nFpRGf.43crlkzhCsF5tXO.If92K2NnNqvfkw.MwmUpPXRYtzczhe', '2025-04-14 15:46:10', '2025-04-14 15:46:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agencies`
--
ALTER TABLE `agencies`
  ADD PRIMARY KEY (`id`) USING BTREE;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `content_blocks`
--
ALTER TABLE `content_blocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `target`
--
ALTER TABLE `target`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
