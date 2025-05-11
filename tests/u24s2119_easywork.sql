-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 26, 2025 at 03:15 PM
-- Server version: 11.4.5-MariaDB
-- PHP Version: 8.3.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u24s2119_easywork`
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
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `agencies`
--

INSERT INTO `agencies` (`id`, `name`, `email`, `phone`, `created`, `modified`) VALUES
(2, 'BrightPath Solutions', 'contact@brightpath.com', '0401000001', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(3, 'NovaCare Agency', 'info@novacare.com', '0401000002', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(4, 'Pulse Staffing', 'hello@pulsestaffing.com', '0401000003', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(5, 'Silverline Services', 'support@silverline.com.au', '0401000004', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(6, 'CareLink Partners', 'admin@carelink.com', '0401000005', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(7, 'TrueNorth Health', 'inquiries@truenorthhealth.org', '0401000006', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(8, 'SafeHands Agency', 'contact@safehands.com.au', '0401000007', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(9, 'WellSpring Services', 'team@wellspring.com', '0401000008', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(10, 'Optima Support', 'optima@support.org', '0401000009', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(11, 'Unity Health Group', 'unity@healthgroup.com', '0401000010', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(12, 'HarborCare', 'contact@harborcare.com', '0401000011', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(13, 'MedicoLink', 'info@medicolink.net', '0401000012', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(14, 'Sarah Thompson', 'sarah.t@example.com', '0402000001', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(15, 'Michael Nguyen', 'michael.n@example.com', '0402000002', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(16, 'Lisa & Co. Consulting', 'lisa.co@example.com', '0402000003', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(17, 'James Patel', 'james.patel@example.com', '0402000004', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(18, 'Emily Zhao', 'emily.zhao@example.com', '0402000005', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(19, 'Anderson Family', 'anderson.family@example.com', '0402000006', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(20, 'Olivia Martin', 'olivia.m@example.com', '0402000007', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(21, 'Noah’s Therapy', 'noah.therapy@example.com', '0402000008', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(22, 'Benjamin Clarke', 'ben.clarke@example.com', '0402000009', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(23, 'Grace Lee', 'grace.lee@example.com', '0402000010', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(24, 'Mason Wright', 'mason.wright@example.com', '0402000011', '2025-03-24 10:00:00', '2025-03-24 10:00:00'),
(25, 'The Rivera Household', 'rivera.house@example.com', '0402000012', '2025-03-24 10:00:00', '2025-03-24 10:00:00');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content_blocks`
--

INSERT INTO `content_blocks` (`id`, `parent`, `slug`, `label`, `description`, `type`, `value`, `previous_value`, `modified`) VALUES
(1, 'global', 'website-title', 'Website Title', 'Shown on the home page, as well as any tabs in the users browser.', 'text', 'EasyWorks', 'ugie-cake/cakephp-content-blocks-example-app', '2025-03-16 06:54:36'),
(2, 'global', 'logo', 'Logo', 'Shown in the centre of the home page, and also in the top corner of all administration pages.', 'image', '/content-blocks/uploads/logo.c5a96cefc5d6cbebe7e6f6df2df4bb58.png', '/content-blocks/uploads/logo.5a283714f3a77558135ffdf00d58fbb3.png', '2025-03-16 07:07:00'),
(4, 'home', 'copyright-message', 'Copyright Message', 'Copyright information shown at the bottom of the home page.', 'text', 'Copyright (C): EasyWorks 2025', 'Copyright (c): EasyWorks 2025', '2025-03-16 07:11:12');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content_blocks_phinxlog`
--

INSERT INTO `content_blocks_phinxlog` (`version`, `migration_name`, `start_time`, `end_time`, `breakpoint`) VALUES
(20230402063959, 'ContentBlocksMigration', '2025-03-16 05:58:54', '2025-03-16 05:58:54', 0);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `agency_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `dateStartTime` datetime DEFAULT NULL,
  `dateEndTime` datetime DEFAULT NULL,
  `rate` decimal(10,0) DEFAULT NULL,
  `duration` decimal(10,0) DEFAULT NULL,
  `status` varchar(64) DEFAULT 'upcoming',
  `estimate` decimal(10,0) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `paymentStatus` varchar(64) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `agency_id`, `title`, `type`, `location`, `dateStartTime`, `dateEndTime`, `rate`, `duration`, `status`, `estimate`, `notes`, `paymentStatus`, `created`, `modified`) VALUES
(1, 14, 'Phone', 'Private', '22 Murray St, Abbotsford VIC', '2025-03-25 09:00:00', NULL, 65, 2, 'Completed', NULL, 'Follow-up call for health appointment.', NULL, '2025-03-26 10:00:00', '2025-03-26 11:00:00'),
(2, 2, 'On Site', 'Client', 'Royal Melbourne Hospital, Parkville VIC', '2025-03-26 13:00:00', NULL, 80, 4, 'Completed', NULL, 'In-person translation for medical consultation.', NULL, '2025-03-26 11:10:00', '2025-03-26 15:30:00'),
(3, 16, 'Video', 'Private', 'Online Zoom Session', '2025-03-28 10:30:00', NULL, 70, 2, 'Pending', NULL, 'Interpreter for court proceedings.', NULL, '2025-03-26 12:00:00', '2025-03-26 12:10:00'),
(4, 4, 'On Site', 'Client', 'Dandenong Justice Centre, Dandenong VIC', '2025-04-02 09:00:00', NULL, 75, 3, 'Completed', NULL, 'Legal support for family court case.', NULL, '2025-03-26 13:30:00', '2025-03-26 13:45:00'),
(5, 15, 'Phone', 'Private', '12 High St, Glen Waverley VIC', '2025-03-30 14:00:00', NULL, 60, 1, 'Pending', NULL, 'Brief consultation with social services.', NULL, '2025-03-26 14:00:00', '2025-03-26 14:00:00'),
(6, 10, 'On Site', 'Client', 'Sunshine Hospital, St Albans VIC', '2025-03-29 08:30:00', NULL, 85, 6, 'Completed', NULL, 'Assisting surgical team with patient translation.', NULL, '2025-03-26 15:00:00', '2025-03-26 15:45:00'),
(7, 20, 'Video', 'Private', 'Google Meet Session', '2025-04-01 11:00:00', NULL, 55, 2, 'Pending', NULL, 'Job interview translation.', NULL, '2025-03-26 16:00:00', '2025-03-26 16:05:00'),
(8, 3, 'Phone', 'Client', 'Maternal Health Centre, Preston VIC', '2025-04-03 15:00:00', NULL, 65, 2, 'Completed', NULL, 'Interpreter needed for pregnancy follow-up.', NULL, '2025-03-26 17:00:00', '2025-03-26 17:15:00'),
(9, 17, 'On Site', 'Private', '58 Market St, South Melbourne VIC', '2025-04-04 09:00:00', NULL, 70, 4, 'Pending', NULL, 'Real estate contract explanation.', NULL, '2025-03-26 17:30:00', '2025-03-26 17:45:00'),
(10, 5, 'Video', 'Client', 'Zoom - Legal Aid Victoria', '2025-04-05 13:30:00', NULL, 90, 2, 'Completed', NULL, 'Urgent legal translation.', NULL, '2025-03-26 18:00:00', '2025-03-26 18:10:00'),
(11, 19, 'Phone', 'Private', '15 Union Rd, Ascot Vale VIC', '2025-04-06 10:00:00', NULL, 60, 1, 'Pending', NULL, 'Telephone consultation with Centrelink.', NULL, '2025-03-26 18:30:00', '2025-03-26 18:45:00'),
(12, 6, 'On Site', 'Client', 'Box Hill Hospital, Box Hill VIC', '2025-04-07 08:45:00', NULL, 75, 5, 'Completed', NULL, 'Interpreter for discharge planning.', NULL, '2025-03-26 19:00:00', '2025-03-26 19:20:00'),
(13, 2, 'On Site', 'Client', 'Monash Medical Centre, Clayton VIC', '2025-03-26 10:00:00', NULL, 80, 3, 'Completed', NULL, 'Interpreter for surgery consultation.', NULL, '2025-03-26 19:30:00', '2025-03-26 19:40:00'),
(14, 5, 'Video', 'Client', 'Online via Teams', '2025-04-03 11:00:00', NULL, 75, 2, 'Pending', NULL, 'Translation support for remote business meeting.', NULL, '2025-03-26 19:45:00', '2025-03-26 19:55:00'),
(15, 6, 'Phone', 'Client', 'Call to Box Hill Medical Imaging', '2025-03-28 14:00:00', NULL, 65, 1, 'Completed', NULL, 'Short call regarding appointment scheduling.', NULL, '2025-03-26 20:00:00', '2025-03-26 20:05:00'),
(16, 7, 'On Site', 'Client', 'Footscray Health Centre, Footscray VIC', '2025-04-01 09:30:00', NULL, 85, 4, 'Pending', NULL, 'Interpreter for NDIS plan meeting.', NULL, '2025-03-26 20:10:00', '2025-03-26 20:15:00'),
(17, 8, 'Video', 'Client', 'Zoom session', '2025-03-30 15:00:00', NULL, 70, 2, 'Completed', NULL, 'Remote court hearing translation.', NULL, '2025-03-26 20:20:00', '2025-03-26 20:30:00'),
(18, 9, 'Phone', 'Client', 'Conference call with Alfred Hospital', '2025-04-02 16:00:00', NULL, 60, 2, 'Pending', NULL, 'Medical records explanation.', NULL, '2025-03-26 20:35:00', '2025-03-26 20:40:00'),
(19, 11, 'On Site', 'Client', 'Alfred Hospital, Prahran VIC', '2025-04-04 08:00:00', NULL, 90, 6, 'Completed', NULL, 'Full-day interpreting for emergency patient intake.', NULL, '2025-03-26 20:45:00', '2025-03-26 20:55:00'),
(20, 12, 'Phone', 'Client', 'Client call to Medicare office', '2025-04-05 10:00:00', NULL, 60, 1, 'Pending', NULL, 'Interpreter to help client update personal details.', NULL, '2025-03-26 21:00:00', '2025-03-26 21:05:00'),
(21, 18, 'Video', 'Private', 'Online via Zoom', '2025-04-06 11:00:00', NULL, 70, 3, 'Completed', NULL, 'Visa application support.', NULL, '2025-03-26 21:10:00', '2025-03-26 21:20:00'),
(22, 21, 'On Site', 'Private', '45 Collins St, Melbourne VIC', '2025-04-07 14:00:00', NULL, 80, 4, 'Pending', NULL, 'Interpreter for insurance claim review.', NULL, '2025-03-26 21:25:00', '2025-03-26 21:30:00'),
(23, 22, 'Phone', 'Private', 'Call to RMIT Admissions Office', '2025-03-29 09:30:00', NULL, 65, 1, 'Completed', NULL, 'Supporting client with university enrolment questions.', NULL, '2025-03-26 21:35:00', '2025-03-26 21:45:00'),
(24, 23, 'On Site', 'Private', 'Rialto Towers, 525 Collins St, Melbourne VIC', '2025-04-01 13:00:00', NULL, 75, 3, 'Completed', NULL, 'Client required interpreter for tax consultation.', NULL, '2025-03-26 21:50:00', '2025-03-26 22:00:00'),
(25, 25, 'Video', 'Private', 'Google Meet', '2025-04-08 15:30:00', NULL, 70, 2, 'Pending', NULL, 'Remote support for housing application process.', NULL, '2025-03-26 22:05:00', '2025-03-26 22:10:00');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cost` int(11) NOT NULL,
  `createDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `target`
--

CREATE TABLE `target` (
  `id` int(11) NOT NULL,
  `target` decimal(10,2) NOT NULL,
  `month` date NOT NULL,
  `type` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `target`
--

INSERT INTO `target` (`id`, `target`, `month`, `type`) VALUES
(1, 1500.00, '2025-03-01', 'monthly'),
(2, 500.00, '2025-03-25', 'daily'),
(13, 2000.00, '2025-04-01', 'monthly');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agencies`
--
ALTER TABLE `agencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content_blocks`
--
ALTER TABLE `content_blocks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content_blocks_phinxlog`
--
ALTER TABLE `content_blocks_phinxlog`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `agency_key` (`agency_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `phinxlog`
--
ALTER TABLE `phinxlog`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `target`
--
ALTER TABLE `target`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agencies`
--
ALTER TABLE `agencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `content_blocks`
--
ALTER TABLE `content_blocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `target`
--
ALTER TABLE `target`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
