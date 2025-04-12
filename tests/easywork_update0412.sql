/*
 Navicat Premium Data Transfer

 Source Server         : local
 Source Server Type    : MySQL
 Source Server Version : 50726
 Source Host           : 127.0.0.1:3306
 Source Schema         : easywork

 Target Server Type    : MySQL
 Target Server Version : 50726
 File Encoding         : 65001

 Date: 12/04/2025 19:34:32
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for agencies
-- ----------------------------
DROP TABLE IF EXISTS `agencies`;
CREATE TABLE `agencies`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created` datetime NULL DEFAULT NULL,
  `modified` datetime NULL DEFAULT NULL,
  `user_id` int(11) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 46 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of agencies
-- ----------------------------
INSERT INTO `agencies` VALUES (2, 'BrightPath Solutions', 'contact@brightpath.com', '0401000001', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (3, 'NovaCare Agency', 'info@novacare.com', '0401000002', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (4, 'Pulse Staffing', 'hello@pulsestaffing.com', '0401000003', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (5, 'Silverline Services', 'support@silverline.com.au', '0401000004', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (6, 'CareLink Partners', 'admin@carelink.com', '0401000005', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (7, 'TrueNorth Health', 'inquiries@truenorthhealth.org', '0401000006', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (8, 'SafeHands Agency', 'contact@safehands.com.au', '0401000007', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (9, 'WellSpring Services', 'team@wellspring.com', '0401000008', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (10, 'Optima Support', 'optima@support.org', '0401000009', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (11, 'Unity Health Group', 'unity@healthgroup.com', '0401000010', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (12, 'HarborCare', 'contact@harborcare.com', '0401000011', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (13, 'MedicoLink', 'info@medicolink.net', '0401000012', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (14, 'Sarah Thompson', 'sarah.t@example.com', '0402000001', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (15, 'Michael Nguyen', 'michael.n@example.com', '0402000002', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (16, 'Lisa & Co. Consulting', 'lisa.co@example.com', '0402000003', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (17, 'James Patel', 'james.patel@example.com', '0402000004', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (18, 'Emily Zhao', 'emily.zhao@example.com', '0402000005', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (19, 'Anderson Family', 'anderson.family@example.com', '0402000006', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (20, 'Olivia Martin', 'olivia.m@example.com', '0402000007', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (21, 'Noah’s Therapy', 'noah.therapy@example.com', '0402000008', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (22, 'Benjamin Clarke', 'ben.clarke@example.com', '0402000009', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (23, 'Grace Lee', 'grace.lee@example.com', '0402000010', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (24, 'Mason Wright', 'mason.wright@example.com', '0402000011', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);
INSERT INTO `agencies` VALUES (25, 'The Rivera Household', 'rivera.house@example.com', '0402000012', '2025-03-24 10:00:00', '2025-03-24 10:00:00', 0);

-- ----------------------------
-- Table structure for content_blocks
-- ----------------------------
DROP TABLE IF EXISTS `content_blocks`;
CREATE TABLE `content_blocks`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `label` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `previous_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of content_blocks
-- ----------------------------
INSERT INTO `content_blocks` VALUES (1, 'global', 'website-title', 'Website Title', 'Shown on the home page, as well as any tabs in the users browser.', 'text', 'EasyWorks', 'ugie-cake/cakephp-content-blocks-example-app', '2025-03-16 14:54:36');
INSERT INTO `content_blocks` VALUES (2, 'global', 'logo', 'Logo', 'Shown in the centre of the home page, and also in the top corner of all administration pages.', 'image', '/content-blocks/uploads/logo.c5a96cefc5d6cbebe7e6f6df2df4bb58.png', '/content-blocks/uploads/logo.5a283714f3a77558135ffdf00d58fbb3.png', '2025-03-16 15:07:00');
INSERT INTO `content_blocks` VALUES (4, 'home', 'copyright-message', 'Copyright Message', 'Copyright information shown at the bottom of the home page.', 'text', 'Copyright (C): EasyWorks 2025', 'Copyright (c): EasyWorks 2025', '2025-03-16 15:11:12');

-- ----------------------------
-- Table structure for content_blocks_phinxlog
-- ----------------------------
DROP TABLE IF EXISTS `content_blocks_phinxlog`;
CREATE TABLE `content_blocks_phinxlog`  (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`version`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of content_blocks_phinxlog
-- ----------------------------
INSERT INTO `content_blocks_phinxlog` VALUES (20230402063959, 'ContentBlocksMigration', '2025-03-16 13:58:54', '2025-03-16 13:58:54', 0);

-- ----------------------------
-- Table structure for jobs
-- ----------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `agency_id` int(11) NULL DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `dateStartTime` datetime NULL DEFAULT NULL,
  `dateEndTime` datetime NULL DEFAULT NULL,
  `rate` decimal(10, 0) NULL DEFAULT NULL,
  `duration` decimal(10, 0) NULL DEFAULT NULL,
  `status` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'pending',
  `estimate` decimal(10, 0) NULL DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `paymentStatus` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created` datetime NULL DEFAULT NULL,
  `modified` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `agency_key`(`agency_id`) USING BTREE,
  CONSTRAINT `agency_key` FOREIGN KEY (`agency_id`) REFERENCES `agencies` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 30 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of jobs
-- ----------------------------
INSERT INTO `jobs` VALUES (1, 14, 0, 'Phone', 'Private', '22 Murray St, Abbotsford VIC', '2025-03-25 09:00:00', NULL, 65, 2, 'Completed', NULL, 'Follow-up call for health appointment.', NULL, '2025-03-26 10:00:00', '2025-03-26 11:00:00');
INSERT INTO `jobs` VALUES (2, 2, 0, 'On Site', 'Client', 'Royal Melbourne Hospital, Parkville VIC', '2025-03-26 13:00:00', NULL, 80, 4, 'Completed', NULL, 'In-person translation for medical consultation.', NULL, '2025-03-26 11:10:00', '2025-03-26 15:30:00');
INSERT INTO `jobs` VALUES (3, 16, 0, 'Video', 'Private', 'Online Zoom Session', '2025-03-28 10:30:00', NULL, 70, 2, 'Pending', NULL, 'Interpreter for court proceedings.', NULL, '2025-03-26 12:00:00', '2025-03-26 12:10:00');
INSERT INTO `jobs` VALUES (4, 4, 0, 'On Site', 'Client', 'Dandenong Justice Centre, Dandenong VIC', '2025-04-02 09:00:00', NULL, 75, 3, 'Completed', NULL, 'Legal support for family court case.', NULL, '2025-03-26 13:30:00', '2025-03-26 13:45:00');
INSERT INTO `jobs` VALUES (5, 15, 0, 'Phone', 'Private', '12 High St, Glen Waverley VIC', '2025-03-30 14:00:00', NULL, 60, 1, 'Pending', NULL, 'Brief consultation with social services.', NULL, '2025-03-26 14:00:00', '2025-03-26 14:00:00');
INSERT INTO `jobs` VALUES (6, 10, 0, 'On Site', 'Client', 'Sunshine Hospital, St Albans VIC', '2025-03-29 08:30:00', NULL, 85, 6, 'Completed', NULL, 'Assisting surgical team with patient translation.', NULL, '2025-03-26 15:00:00', '2025-03-26 15:45:00');
INSERT INTO `jobs` VALUES (7, 20, 0, 'Video', 'Private', 'Google Meet Session', '2025-04-01 11:00:00', NULL, 55, 2, 'Pending', NULL, 'Job interview translation.', NULL, '2025-03-26 16:00:00', '2025-03-26 16:05:00');
INSERT INTO `jobs` VALUES (8, 3, 0, 'Phone', 'Client', 'Maternal Health Centre, Preston VIC', '2025-04-03 15:00:00', NULL, 65, 2, 'Completed', NULL, 'Interpreter needed for pregnancy follow-up.', NULL, '2025-03-26 17:00:00', '2025-03-26 17:15:00');
INSERT INTO `jobs` VALUES (9, 17, 0, 'On Site', 'Private', '58 Market St, South Melbourne VIC', '2025-04-04 09:00:00', NULL, 70, 4, 'Pending', NULL, 'Real estate contract explanation.', NULL, '2025-03-26 17:30:00', '2025-03-26 17:45:00');
INSERT INTO `jobs` VALUES (10, 5, 0, 'Video', 'Client', 'Zoom - Legal Aid Victoria', '2025-04-05 13:30:00', NULL, 90, 2, 'Completed', NULL, 'Urgent legal translation.', NULL, '2025-03-26 18:00:00', '2025-03-26 18:10:00');
INSERT INTO `jobs` VALUES (11, 19, 0, 'Phone', 'Private', '15 Union Rd, Ascot Vale VIC', '2025-04-06 10:00:00', NULL, 60, 1, 'Pending', NULL, 'Telephone consultation with Centrelink.', NULL, '2025-03-26 18:30:00', '2025-03-26 18:45:00');
INSERT INTO `jobs` VALUES (12, 6, 0, 'On Site', 'Client', 'Box Hill Hospital, Box Hill VIC', '2025-04-07 08:45:00', NULL, 75, 5, 'Completed', NULL, 'Interpreter for discharge planning.', NULL, '2025-03-26 19:00:00', '2025-03-26 19:20:00');
INSERT INTO `jobs` VALUES (13, 2, 0, 'On Site', 'Client', 'Monash Medical Centre, Clayton VIC', '2025-03-26 10:00:00', NULL, 80, 3, 'Completed', NULL, 'Interpreter for surgery consultation.', NULL, '2025-03-26 19:30:00', '2025-03-26 19:40:00');
INSERT INTO `jobs` VALUES (14, 5, 0, 'Video', 'Client', 'Online via Teams', '2025-04-03 11:00:00', NULL, 75, 2, 'Pending', NULL, 'Translation support for remote business meeting.', NULL, '2025-03-26 19:45:00', '2025-03-26 19:55:00');
INSERT INTO `jobs` VALUES (15, 6, 0, 'Phone', 'Client', 'Call to Box Hill Medical Imaging', '2025-03-28 14:00:00', NULL, 65, 1, 'Completed', NULL, 'Short call regarding appointment scheduling.', NULL, '2025-03-26 20:00:00', '2025-03-26 20:05:00');
INSERT INTO `jobs` VALUES (16, 7, 0, 'On Site', 'Client', 'Footscray Health Centre, Footscray VIC', '2025-04-01 09:30:00', NULL, 85, 4, 'Pending', NULL, 'Interpreter for NDIS plan meeting.', NULL, '2025-03-26 20:10:00', '2025-03-26 20:15:00');
INSERT INTO `jobs` VALUES (17, 8, 0, 'Video', 'Client', 'Zoom session', '2025-03-30 15:00:00', NULL, 70, 2, 'Completed', NULL, 'Remote court hearing translation.', NULL, '2025-03-26 20:20:00', '2025-03-26 20:30:00');
INSERT INTO `jobs` VALUES (18, 9, 0, 'Phone', 'Client', 'Conference call with Alfred Hospital', '2025-04-02 16:00:00', NULL, 60, 2, 'Pending', NULL, 'Medical records explanation.', NULL, '2025-03-26 20:35:00', '2025-03-26 20:40:00');
INSERT INTO `jobs` VALUES (19, 11, 0, 'On Site', 'Client', 'Alfred Hospital, Prahran VIC', '2025-04-04 08:00:00', NULL, 90, 6, 'Completed', NULL, 'Full-day interpreting for emergency patient intake.', NULL, '2025-03-26 20:45:00', '2025-03-26 20:55:00');
INSERT INTO `jobs` VALUES (20, 12, 0, 'Phone', 'Client', 'Client call to Medicare office', '2025-04-05 10:00:00', NULL, 60, 1, 'Pending', NULL, 'Interpreter to help client update personal details.', NULL, '2025-03-26 21:00:00', '2025-03-26 21:05:00');
INSERT INTO `jobs` VALUES (21, 18, 0, 'Video', 'Private', 'Online via Zoom', '2025-04-06 11:00:00', NULL, 70, 3, 'Completed', NULL, 'Visa application support.', NULL, '2025-03-26 21:10:00', '2025-03-26 21:20:00');
INSERT INTO `jobs` VALUES (22, 21, 0, 'On Site', 'Private', '45 Collins St, Melbourne VIC', '2025-04-07 14:00:00', NULL, 80, 4, 'Pending', NULL, 'Interpreter for insurance claim review.', NULL, '2025-03-26 21:25:00', '2025-03-26 21:30:00');
INSERT INTO `jobs` VALUES (23, 22, 0, 'Phone', 'Private', 'Call to RMIT Admissions Office', '2025-03-29 09:30:00', NULL, 65, 1, 'Completed', NULL, 'Supporting client with university enrolment questions.', NULL, '2025-03-26 21:35:00', '2025-03-26 21:45:00');
INSERT INTO `jobs` VALUES (24, 23, 0, 'On Site', 'Private', 'Rialto Towers, 525 Collins St, Melbourne VIC', '2025-04-01 13:00:00', NULL, 75, 3, 'Completed', NULL, 'Client required interpreter for tax consultation.', NULL, '2025-03-26 21:50:00', '2025-03-26 22:00:00');
INSERT INTO `jobs` VALUES (25, 25, 0, 'Video', 'Private', 'Google Meet', '2025-04-08 15:30:00', NULL, 70, 2, 'Pending', NULL, 'Remote support for housing application process.', NULL, '2025-03-26 22:05:00', '2025-03-26 22:10:00');

-- ----------------------------
-- Table structure for payment
-- ----------------------------
DROP TABLE IF EXISTS `payment`;
CREATE TABLE `payment`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `cost` int(11) NOT NULL,
  `createDate` date NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id`(`user_id`) USING BTREE,
  CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of payment
-- ----------------------------

-- ----------------------------
-- Table structure for phinxlog
-- ----------------------------
DROP TABLE IF EXISTS `phinxlog`;
CREATE TABLE `phinxlog`  (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`version`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of phinxlog
-- ----------------------------

-- ----------------------------
-- Table structure for target
-- ----------------------------
DROP TABLE IF EXISTS `target`;
CREATE TABLE `target`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `target` decimal(10, 2) NOT NULL,
  `month` date NOT NULL,
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 16 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of target
-- ----------------------------
INSERT INTO `target` VALUES (1, 2222.00, '2025-03-01', 'monthly', 5);
INSERT INTO `target` VALUES (2, 2222.00, '2025-03-25', 'daily', 5);
INSERT INTO `target` VALUES (13, 33333333.00, '2025-04-01', 'monthly', 5);

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created` datetime NULL DEFAULT NULL,
  `modified` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `email`(`email`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------

SET FOREIGN_KEY_CHECKS = 1;
