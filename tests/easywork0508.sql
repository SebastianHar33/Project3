/*
 Navicat Premium Data Transfer

 Source Server         : local
 Source Server Type    : MySQL
 Source Server Version : 50726 (5.7.26)
 Source Host           : localhost:3307
 Source Schema         : easywork4

 Target Server Type    : MySQL
 Target Server Version : 50726 (5.7.26)
 File Encoding         : 65001

 Date: 08/05/2025 18:30:40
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
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 440 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of agencies
-- ----------------------------
INSERT INTO `agencies` VALUES (50, 'monash', 'monash@gmail.co', '8888888888', '2025-04-21 01:44:03', '2025-04-28 14:54:18', 13, 'Agency');
INSERT INTO `agencies` VALUES (53, 'Test', 'ian@admin1.com', '0412345678', '2025-04-22 16:07:56', '2025-04-22 16:08:07', 11, 'Private');
INSERT INTO `agencies` VALUES (366, '2M', 'interpreting@2m.com.au', '(07) 3367 8722', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency');
INSERT INTO `agencies` VALUES (367, 'All Graduates', 'autonotifications@allgraduates.com.au', '0396053000', '2025-04-22 10:25:25', '2025-05-01 10:39:22', 15, 'Agency');
INSERT INTO `agencies` VALUES (368, 'ATL', 'onlinebookings@atl.com.au', '0292313288', '2025-04-22 10:25:25', '2025-05-01 10:39:43', 15, 'Agency');
INSERT INTO `agencies` VALUES (369, 'Australian Multi Lingual Services', 'jberry@amls.com.au', '0424 245 160', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency');
INSERT INTO `agencies` VALUES (371, 'Cabrini Hospital', 'cbulbul@cabrini.com.au', '(03) 9508 1409 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (372, 'Carbone Lawyers', 'info@carbonelawyers.com.au', '1800 286 636', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (373, 'Conlan Cummings Lawyers', 'raffaella@conlancummings.com.au', '03  9375 2616', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (374, 'Coulter Legal', 'nbus@coulterlegal.com.au', '03 5273 5273', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (375, 'Culture Verse', 'invoices@cultureverse.com.au', '03 9682 0259 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (376, 'Elias Hanna Family Lawyers', 'elias@ehfamilylawyers.com.au', '1300 114 965', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (377, 'Greg Thomas Barristers & Solicitors', 'admin@gregthomas.com.au', '9329 4433', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (378, 'Instituto Cervantes de Sydney', 'dirsyd@cervantes.es', '(02) 9274 9200 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (379, 'JI Translation', 'info@jitranslation.com', '0487 357 132', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency');
INSERT INTO `agencies` VALUES (380, 'Medico Legal Communications Pty Ltd ', 'admin@medico-legal.net.au', '1300 733 603 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency');
INSERT INTO `agencies` VALUES (382, 'NAATI', 'finance@naati.com.au', '(02) 6260 3035', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (383, 'On Call Interpreters and Translators', 'ng.mail@oncallinterpreters.com', '(03) 8807 2300', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency');
INSERT INTO `agencies` VALUES (384, 'Orygen Health', 'pinar.simsir@orygen.org.au', '03 9966 9356', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (385, 'Oz Pathway Pty Ltd', 'Visa3@ozpathway.com', '03 9639 9926', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (386, 'Professional Intepreting Centre', 'info@interpretingcentre.com.au', '(03) 9482 3634', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (387, 'Royal Children\'s Hospital', 'rch.interpreters@rch.org.au', '03 9345 5038', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (388, 'Small Fires Publishing Pty Ltd', 'grace@smallfires.co', '0450 727 009', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (389, 'Speak Your Language', 'admin@syl.com.au', '02 8734 3900', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency');
INSERT INTO `agencies` VALUES (390, 'Sylaba Translations', 'sonia@sylaba.com.au', '0435 478 254', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency');
INSERT INTO `agencies` VALUES (391, 'The Institute of Postcolonial Studies', 'carlos.morreo@ipcs.org.au', '0490 130 004', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (392, 'TranslationZ', 'webmaster@translationz.org', '(03) 9034 5299', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Agency');
INSERT INTO `agencies` VALUES (393, 'Valos Black & Associates', 'sandra@valosblack.com', '9670 4333', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 15, 'Private');
INSERT INTO `agencies` VALUES (394, '2M', 'interpreting@2m.com.au', '(07) 3367 8722', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (395, 'All Graduates Interpreting & Translating', 'autonotifications@allgraduates.com.au', '03 9605 3000', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (396, 'ATL (Associated Translators & Linguists)', 'onlinebookings@atl.com.au', '02 9231 3288', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (397, 'Australian Multi Lingual Services', 'jberry@amls.com.au', '0424 245 160', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (398, 'Berlitz Australia', 'rohan.baker@berlitz.com.au', '0481 199 889', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (399, 'Cabrini Hospital', 'cbulbul@cabrini.com.au', '(03) 9508 1409 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (400, 'Carbone Lawyers', 'info@carbonelawyers.com.au', '1800 286 636', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (401, 'Conlan Cummings Lawyers', 'raffaella@conlancummings.com.au', '03  9375 2616', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (402, 'Coulter Legal', 'nbus@coulterlegal.com.au', '03 5273 5273', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (403, 'Culture Verse', 'invoices@cultureverse.com.au', '03 9682 0259 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (404, 'Elias Hanna Family Lawyers', 'elias@ehfamilylawyers.com.au', '1300 114 965', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (405, 'Greg Thomas Barristers & Solicitors', 'admin@gregthomas.com.au', '9329 4433', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (406, 'Instituto Cervantes de Sydney', 'dirsyd@cervantes.es', '(02) 9274 9200 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (407, 'JI Translation', 'info@jitranslation.com', '0487 357 132', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (408, 'Medico Legal Communications Pty Ltd ', 'admin@medico-legal.net.au', '1300 733 603 ', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (409, 'MNSW Translations Department', 'languageservices@multicultural.nsw.gov.au', '1300 651 500', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (410, 'NAATI', 'finance@naati.com.au', '(02) 6260 3035', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (411, 'On Call Interpreters and Translators', 'ng.mail@oncallinterpreters.com', '(03) 8807 2300', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (412, 'Orygen Health', 'pinar.simsir@orygen.org.au', '03 9966 9356', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (413, 'Oz Pathway Pty Ltd', 'Visa3@ozpathway.com', '03 9639 9926', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (414, 'Professional Intepreting Centre', 'info@interpretingcentre.com.au', '(03) 9482 3634', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (415, 'Royal Children\'s Hospital', 'rch.interpreters@rch.org.au', '03 9345 5038', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (416, 'Small Fires Publishing Pty Ltd', 'grace@smallfires.co', '0450 727 009', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (417, 'Speak Your Language', 'admin@syl.com.au', '02 8734 3900', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (418, 'Sylaba Translations', 'sonia@sylaba.com.au', '0435 478 254', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (419, 'The Institute of Postcolonial Studies', 'carlos.morreo@ipcs.org.au', '0490 130 004', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (420, 'TranslationZ', 'webmaster@translationz.org', '(03) 9034 5299', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Agency');
INSERT INTO `agencies` VALUES (421, 'Valos Black & Associates', 'sandra@valosblack.com', '9670 4333', '2025-04-22 10:25:25', '2025-04-22 10:25:25', 11, 'Private');
INSERT INTO `agencies` VALUES (422, 'TIS', 'noreply@tisnational.gov.au', '13001326', '2025-04-24 13:41:14', '2025-04-24 13:41:14', 15, 'Agency');
INSERT INTO `agencies` VALUES (424, 'acx', 'ahk@gmail.com', '0411111111', '2025-04-28 14:58:03', '2025-04-28 14:58:03', 13, 'Private');
INSERT INTO `agencies` VALUES (425, '今天周末了吗', '1569631650@qq.com', '5965547033', '2025-04-28 16:00:51', '2025-04-28 16:00:51', 16, 'Agency');
INSERT INTO `agencies` VALUES (426, 'Junhao Lu', 'jluu0083@student.monash.edu', '5965547033', '2025-04-28 16:02:55', '2025-05-01 10:00:03', 16, 'Agency');
INSERT INTO `agencies` VALUES (427, 'Ian', 'ian.admin@admin.com', '0412345678', '2025-04-28 16:07:40', '2025-04-28 16:07:40', 17, 'Agency');
INSERT INTO `agencies` VALUES (428, 'hello', 'hello@hello.com', '0312341234', '2025-04-28 23:35:11', '2025-04-28 23:35:11', 13, 'Private');
INSERT INTO `agencies` VALUES (430, 'hi', 'hkjh@hi.com', '9876543456', '2025-04-28 23:38:46', '2025-04-28 23:38:46', 13, 'Agency');
INSERT INTO `agencies` VALUES (431, '1222', '122@q.com', '2222222222', '2025-04-29 00:16:19', '2025-04-29 00:16:19', 16, 'Agency');
INSERT INTO `agencies` VALUES (432, 'yo', 'yo@gmail.com', '0143235546', '2025-05-01 09:34:01', '2025-05-01 09:34:01', 13, 'Private');
INSERT INTO `agencies` VALUES (433, 'he', 'he@gmail.com', '0893727628', '2025-05-01 09:40:01', '2025-05-01 09:40:01', 13, 'Agency');
INSERT INTO `agencies` VALUES (434, 'hel', 'h9@gmail.co', '1239102380', '2025-05-01 09:49:26', '2025-05-01 09:49:26', 13, 'Agency');
INSERT INTO `agencies` VALUES (435, 'Junhao Lu', '1569631610@qq.com', '0481767231', '2025-05-01 09:59:53', '2025-05-01 10:00:07', 16, 'Private');
INSERT INTO `agencies` VALUES (438, 'Ian', 'ian.admin@easywork.com', '0412345678', '2025-05-05 00:40:35', '2025-05-05 00:40:35', 11, 'private');
INSERT INTO `agencies` VALUES (439, 'Test', 'test@test.com', '0412345678', '2025-05-05 00:42:14', '2025-05-05 00:42:14', 11, 'Private');

-- ----------------------------
-- Table structure for contact
-- ----------------------------
DROP TABLE IF EXISTS `contact`;
CREATE TABLE `contact`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sent` tinyint(1) NOT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `archived` tinyint(1) NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 16 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of contact
-- ----------------------------
INSERT INTO `contact` VALUES (8, 'Ian', 'test@test.com', '0412345678', 'hello', 'abc123', 0, '2025-05-04 21:20:35', 1);
INSERT INTO `contact` VALUES (9, 'Ian', 'test@test.com', '3472853492', 'hello', 'asdasd', 0, '2025-05-04 21:21:11', 0);
INSERT INTO `contact` VALUES (10, 'Ian', 'test@test.com', '0412345678', 'hello', 'aasdsad', 0, '2025-05-04 21:21:59', 0);
INSERT INTO `contact` VALUES (11, 'Ian', 'test@test.com', '0412345678', 'hello', 'asdasd', 1, '2025-05-04 21:23:33', 0);
INSERT INTO `contact` VALUES (12, 'Ian', 'ian.admin@admin.com', '0412345678', 'hello', 'asdasdas', 1, '2025-05-04 21:24:53', 0);
INSERT INTO `contact` VALUES (13, 'Test', 'test@test.com', '0412345678', 'hello', 'asdasd', 0, '2025-05-04 21:27:58', 1);
INSERT INTO `contact` VALUES (14, 'Ian', 'test@test.com', '0412345678', 'hello', 'asdasdfasfd', 0, '2025-05-04 21:36:50', 0);
INSERT INTO `contact` VALUES (15, 'test', 'ian.admin@admin.com', '0412345678', 'hello', 'asdasdasds', 0, '2025-05-04 21:57:37', 0);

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
) ENGINE = InnoDB AUTO_INCREMENT = 119 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of content_blocks
-- ----------------------------
INSERT INTO `content_blocks` VALUES (1, 'global', 'website-title', 'Website Title', 'Shown on the home page, as well as any tabs in the users browser.', 'text', 'The Language Desk', 'EasyWorks', '2025-04-28 00:07:00');
INSERT INTO `content_blocks` VALUES (2, 'global', 'logo', 'Logo', 'Shown in the centre of the home page, and also in the top corner of all administration pages.', 'image', '/content-blocks/uploads/logo.4ff71101693bb41708860c51a419647b.jpg', '/content-blocks/uploads/logo.d71c97dcbac6aa059bc5119be2e6dc5e.png', '2025-04-28 00:21:54');
INSERT INTO `content_blocks` VALUES (4, 'home', 'copyright-message', 'Copyright Message', 'Copyright information shown at the bottom of the home page.', 'text', 'Copyright (C): The Language Desk 2025', 'Copyright (C): EasyWorks 2025', '2025-04-28 00:23:52');
INSERT INTO `content_blocks` VALUES (92, 'landing-banner', 'slide1-title', 'Slider 1 - Title', 'Title for the first slide', 'text', 'Professional Language Support', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (93, 'landing-banner', 'slide1-description', 'Slider 1 - Description', 'Description text for the first slide', 'text', 'Bridging communication gaps with expertise and care.', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (94, 'landing-banner', 'slide1-image', 'Slider 1 - Background Image', 'Background image for the first slide', 'image', 'interpreter.jpg', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (95, 'landing-banner', 'slide2-title', 'Slider 2 - Title', 'Title for the second slide', 'text', 'Contact Us', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (96, 'landing-banner', 'slide2-description', 'Slider 2 - Description', 'Description text for the second slide', 'text', 'We\'re here to answer your questions and support your needs.', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (97, 'landing-banner', 'slide2-image', 'Slider 2 - Background Image', 'Background image for the second slide', 'image', 'contact.jpg', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (98, 'landing-banner', 'slide3-title', 'Slider 3 - Title', 'Title for the third slide', 'text', 'Certified NAATI Interpreter', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (99, 'landing-banner', 'slide3-description', 'Slider 3 - Description', 'Description text for the third slide', 'text', 'Specialized in Medical, Legal, and Community settings.', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (100, 'landing-banner', 'slide3-image', 'Slider 3 - Background Image', 'Background image for the third slide', 'image', 'images/banner-02.jpg', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (101, 'landing-banner', 'slide4-title', 'Slider 4 - Title', 'Title for the fourth slide', 'text', 'Available Across Australia', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (102, 'landing-banner', 'slide4-description', 'Slider 4 - Description', 'Description text for the fourth slide', 'text', 'Phone, Video, and On-site appointments tailored to you.', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (103, 'landing-banner', 'slide4-image', 'Slider 4 - Background Image', 'Background image for the fourth slide', 'image', 'images/banner-03.jpg', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (104, 'landing-about', 'about-title', 'About Me - Title', 'Title for the About Me section', 'text', 'Spanish Interpreter & Translator', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (105, 'landing-about', 'about-image', 'About Me - Image', 'Profile photo', 'image', 'profile.jpg', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (106, 'landing-about', 'about-description', 'About Me - Description', 'Detailed introduction about me', 'html', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin at pellentesque turpis, ac euismod arcu. Nulla laoreet mollis ornare. In risus orci, blandit vitae tristique non, euismod sit amet arcu. Aliquam malesuada laoreet nibh a ultrices. Cras auctor turpis ac velit bibendum, at dictum elit commodo. Curabitur pretium efficitur volutpat. Nunc laoreet mi eu justo sagittis viverra. Mauris eleifend mauris id lectus consectetur, eget malesuada enim bibendum. Nunc scelerisque eget ligula ac varius. Donec at semper neque, et laoreet ex. Sed at laoreet velit, non porta dolor. Nunc pharetra ex et vehicula condimentum. Pellentesque tristique vel felis cursus blandit. Phasellus sollicitudin mi sed augue sodales suscipit.</p>', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (107, 'landing-about', 'about-features', 'About Me - Features List', 'List of features in the About Me section', 'html', '<li>Lorem ipsum dolor sit amet</li><li>Lorem ipsum dolor sit amet</li><li>Lorem ipsum dolor sit amet</li>', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (108, 'landing-services', 'services-title', 'Services - Title', 'Main title for the Services section', 'text', 'Language Support Tailored for You', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (109, 'landing-services', 'service1-title', 'Service 1 - Title', 'Title for the first service', 'text', 'Lorem ipsum dolor sit amet', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (110, 'landing-services', 'service1-description', 'Service 1 - Description', 'Description for the first service', 'text', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (111, 'landing-services', 'service2-title', 'Service 2 - Title', 'Title for the second service', 'text', 'Lorem ipsum dolor sit amet', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (112, 'landing-services', 'service2-description', 'Service 2 - Description', 'Description for the second service', 'text', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (113, 'landing-services', 'service3-title', 'Service 3 - Title', 'Title for the third service', 'text', 'Lorem ipsum dolor sit amet', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (114, 'landing-services', 'service3-description', 'Service 3 - Description', 'Description for the third service', 'text', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (115, 'landing-contact', 'contact-title', 'Contact Us - Title', 'Title for the Contact Us section', 'text', 'Get In Touch With Us', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (116, 'landing-contact', 'contact-description', 'Contact Us - Description', 'Description text for the Contact Us section', 'text', 'If you have any inquiries or need assistance, please feel free to reach out to us. We\'re happy to help you with interpreting services, bookings, and general questions.', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (117, 'landing-contact', 'contact-phone', 'Contact Us - Phone', 'Contact phone number', 'text', '010-020-0340', NULL, '2025-05-08 18:23:40');
INSERT INTO `content_blocks` VALUES (118, 'landing-contact', 'contact-email', 'Contact Us - Email', 'Contact email address', 'text', 'info@villa.co', NULL, '2025-05-08 18:23:40');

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
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of content_blocks_phinxlog
-- ----------------------------
INSERT INTO `content_blocks_phinxlog` VALUES (20230402063959, 'ContentBlocksMigration', '2025-03-16 10:58:54', '2025-03-16 10:58:54', 0);

-- ----------------------------
-- Table structure for jobs
-- ----------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `agency_id` int(11) NULL DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `dateStartTime` datetime NULL DEFAULT NULL,
  `dateEndTime` datetime NULL DEFAULT NULL,
  `rate` decimal(10, 0) NULL DEFAULT NULL,
  `duration` decimal(5, 2) NULL DEFAULT NULL,
  `status` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'pending',
  `estimate` decimal(10, 0) NULL DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `paymentStatus` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created` datetime NULL DEFAULT NULL,
  `modified` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `agency_key`(`agency_id`) USING BTREE,
  CONSTRAINT `agency_key` FOREIGN KEY (`agency_id`) REFERENCES `agencies` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 533 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of jobs
-- ----------------------------
INSERT INTO `jobs` VALUES (68, 50, 13, 'On Site', 'monash', '2025-04-23 01:44:00', NULL, 60, 3.25, 'Completed', NULL, 'No notes', 'agency', 'Paid', '2025-04-21 01:45:24', '2025-05-01 09:20:43');
INSERT INTO `jobs` VALUES (438, 367, 15, 'On-Site', 'V.O. - 1Apr2025_NAATI_Spanish', '2025-04-01 09:00:00', NULL, 65, 3.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (439, 383, 15, 'Phone', 'Fair Work Commission - Brisbane', '2025-04-01 09:00:00', NULL, 65, 1.50, 'Completed', NULL, 'xxcld same day', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (440, 383, 15, 'Video', 'The Benevolent Society', '2025-04-01 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'Xtnd\' 5\'', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-24 16:42:01');
INSERT INTO `jobs` VALUES (441, 382, 15, 'On-Site', 'Role- Playing Rehearsal', '2025-04-02 09:00:00', NULL, 65, 3.00, 'Completed', NULL, ' - Janetta did it for me', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (442, 383, 15, 'Video', 'Home Made', '2025-04-02 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (443, 383, 15, 'Phone', 'CCS', '2025-04-02 09:00:00', NULL, 65, 0.45, 'Completed', NULL, '', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (444, 382, 15, 'On-Site', 'Role- Playing Test', '2025-04-03 09:00:00', NULL, 65, 6.00, 'Completed', NULL, ' - Janetta did it for me', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (445, 383, 15, 'Video', 'PAH', '2025-04-03 09:00:00', NULL, 65, 1.00, 'Completed', NULL, ' - Had connx issues - when they finally picked up, at around 4.50pm, they couldn\'t hear me. Tried calling them and no response, nor did the agency when they called them. So a note was made. (I called the clinic, the technical number and On Call).', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (447, 383, 15, 'On Site', 'Xt CL Birth Certificate', '2025-04-07 09:00:00', NULL, 100, 0.50, 'Completed', NULL, 'Translation at home', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-24 15:56:30');
INSERT INTO `jobs` VALUES (448, 383, 15, 'Phone', 'Refugee Legal', '2025-04-07 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (449, 383, 15, 'Video', 'Dr Jeffrey Persson', '2025-04-07 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'xtnd 19\'', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (450, 383, 15, 'Video', 'RMH', '2025-04-07 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (451, 383, 15, 'Video', 'Fair Work Commission - Brisbane', '2025-04-08 09:00:00', NULL, 65, 2.00, 'Completed', NULL, ' - They rescheduled and didn\'t advice the agency so it was cancelled on the day.', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (452, 383, 15, 'Phone', 'Queensland Courts', '2025-04-09 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (453, 383, 15, 'Phone', 'South Western Sydney Local Health District', '2025-04-09 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (454, 383, 15, 'Video', 'MRD', '2025-04-09 09:00:00', NULL, 65, 3.25, 'Completed', NULL, ' - Yo corté antes creyendo que acababa a las 12.15pm', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (455, 383, 15, 'Video', 'Mind Australia', '2025-04-09 09:00:00', NULL, 65, 1.50, 'Completed', NULL, ' - Yo cancelé pero parece ser que ellos también y recibí mensaje diciendo que cancelaban \"con fee\" (??)', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (456, 367, 15, 'Video', 'ROYAL MELB HOSPITAL - City Campus', '2025-04-10 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (457, 383, 15, 'Video', 'Belmont Community Health', '2025-04-10 09:00:00', NULL, 65, 0.50, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (458, 383, 15, 'Phone', 'HIV/AIDS LEGAL CENTRE', '2025-04-10 09:00:00', NULL, 65, 0.50, 'Completed', NULL, '', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (459, 368, 15, 'Phone', 'Victor Vazquez Tintos/CW-859958 - Olivia Doyle', '2025-04-11 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (460, 383, 15, 'Phone', 'AR-25101058 - Angelica Garces - Dandenong Hospital', '2025-04-11 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (461, 383, 15, 'Phone', 'General Division - Social Services', '2025-04-11 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (462, 383, 15, 'Phone', 'North Canberra Hospital', '2025-04-11 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'xxcld <24hrs - Cancelled the day before less than 24hrs before the scheduled time.', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (463, 368, 15, 'Phone', 'Edwin Acero Castellanos - PAO:160467/Natalie McClarance', '2025-04-14 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (464, 368, 15, 'Video', 'Manolo Martinez - M094327615/Matthew Chapman', '2025-04-14 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (465, 383, 15, 'Video', 'National Occupational Therapy - NDIS', '2025-04-14 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (466, 383, 15, 'Phone', 'Galambila Aborginal Health Service', '2025-04-14 09:00:00', NULL, 65, 0.67, 'Completed', NULL, '', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (467, 383, 15, 'Video', 'MRD', '2025-04-14 09:00:00', NULL, 65, 2.25, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (468, 383, 15, 'Video', 'Mental Health Tribunal Hearing', '2025-04-14 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (469, 383, 15, 'Phone', 'Magistrates\' Court Victoria', '2025-04-15 09:00:00', NULL, 65, 0.92, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (470, 383, 15, 'Phone', 'Anglesea Reception - Physiotherapy', '2025-04-15 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (471, 383, 15, 'Video', 'The Benevolent Society', '2025-04-15 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'Xtnd\' 15\'', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (472, 383, 15, 'Video', 'RMH', '2025-04-15 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (473, 383, 15, 'Video', 'Bendigo Community Health Services Limited - User Pay', '2025-04-15 09:00:00', NULL, 65, 1.50, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (474, 383, 15, 'Video', 'Fair Work Commission - Brisbane', '2025-04-16 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (475, 383, 15, 'Video', 'Home Affairs', '2025-04-16 09:00:00', NULL, 65, 2.50, 'Completed', NULL, ' - They postponed the assignment and cancelled it on the spot', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (476, 383, 15, 'Phone', 'IMMIGRATION ADVICE & RIGHTS CENTRE INC', '2025-04-16 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (477, 383, 15, 'Video', 'MRD', '2025-04-16 09:00:00', NULL, 65, 1.25, 'Completed', NULL, ' - Issues with link but remained on standby as the rep said an interpreter was not really required.', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (478, 383, 15, 'Phone', 'South Western Sydney Local Health District', '2025-04-17 09:00:00', NULL, 65, 1.00, 'Completed', NULL, 'xtnd 8\'', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (479, 383, 15, 'Video', 'Home Affairs', '2025-04-17 09:00:00', NULL, 65, 2.50, 'Completed', NULL, ' - They postponed the assignment and cancelled it on the spot', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (480, 383, 15, 'Phone', 'Hanna Legal', '2025-04-17 09:00:00', NULL, 65, 1.00, 'Completed', NULL, '', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (481, 383, 15, 'Phone', 'Southport Magistrate Court - CAMPOS SAYES, Javier', '2025-04-17 09:00:00', NULL, 65, 2.00, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (482, 383, 15, 'Phone', 'Dandenong Hospital', '2025-04-17 09:00:00', NULL, 65, 0.50, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (483, 383, 15, 'Video', 'Legal Aid Commission of NSW', '2025-04-22 09:00:00', NULL, 65, 2.00, 'Completed', NULL, 'No notes', 'agency', 'Billable', '2025-04-22 11:47:34', '2025-05-01 10:27:42');
INSERT INTO `jobs` VALUES (484, 371, 15, 'Video', 'ART - Sydney Registry', '2025-04-22 09:00:00', NULL, 65, 2.50, 'Completed', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-05-01 10:28:08');
INSERT INTO `jobs` VALUES (485, 380, 15, 'On-Site', '', '2025-04-23 09:00:00', NULL, 65, 1.50, 'Pending', NULL, 'Litttles Lawyers - Ms Karol Africano Cagua - Ref No. 230821J - Settlement Conference with Adam Attard & Francine Battiato', 'agency', 'Received', '2025-04-22 11:47:34', '2025-04-27 17:22:12');
INSERT INTO `jobs` VALUES (486, 368, 15, 'Video', 'Ms Kaileen Anne Lynch - CCE Lisa', '2025-05-08 11:00:00', NULL, 65, 2.00, 'Pending', NULL, '', 'agency', 'Invoiced', '2025-04-22 11:47:34', '2025-04-24 16:57:14');
INSERT INTO `jobs` VALUES (487, 422, 15, 'Phone', 'HIV/AIDS LEGAL CENTRE', '2025-04-24 09:00:00', NULL, 65, 1.50, 'Pending', NULL, 'Job Ref: 258099938\r\n', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-27 17:22:03');
INSERT INTO `jobs` VALUES (488, 383, 15, 'Phone', 'Monash Health', '2025-04-24 09:00:00', NULL, 65, 1.00, 'Pending', NULL, '', 'agency', 'Billable', '2025-04-22 11:47:34', '2025-04-27 17:21:53');
INSERT INTO `jobs` VALUES (489, 383, 15, 'Video', 'MRD', '2025-04-28 09:00:00', NULL, 65, 3.00, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (490, 383, 15, 'Video', 'Fair Work Commission - WA - Perth', '2025-04-29 14:00:00', NULL, 65, 2.00, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-24 15:47:54');
INSERT INTO `jobs` VALUES (491, 366, 15, 'On-Site', 'Melbourne Magistrate Court', '2025-05-01 09:00:00', NULL, 65, 3.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (492, 368, 15, 'On-Site', 'Juana (Juanita) Arguijo - Claim No 7676182 - Dr Denise Cupina', '2025-05-01 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (493, 383, 15, 'On-Site', 'Sexual Health Victoria (SHV)', '2025-05-02 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (494, 383, 15, 'Phone', 'Fair Work Commission - Sydney', '2025-05-05 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (495, 383, 15, 'Video', 'MRD', '2025-05-05 09:00:00', NULL, 65, 1.75, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (496, 383, 15, 'Video', 'Caraniche Pty Ltd | DH AOD', '2025-05-06 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (497, 383, 15, 'On-Site', 'Royal Womens Hospital', '2025-05-07 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (498, 383, 15, 'On-Site', 'Dr Michael Lowy/German Pared Claim No. 193922-1', '2025-05-09 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (499, 383, 15, 'Phone', 'Senaida Giron Betancourt', '2025-05-09 09:00:00', NULL, 65, 1.00, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (500, 368, 15, 'Phone', 'German Pared- Claim No. 193922-1', '2025-05-14 09:00:00', NULL, 65, 2.00, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (501, 383, 15, 'Phone', 'Prof Kulasekara M T Wijeratne', '2025-05-14 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (502, 383, 15, 'Phone', 'Diabetes Australia', '2025-05-15 09:00:00', NULL, 65, 0.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (503, 383, 15, 'On-Site', 'ART - Melbourne Registry', '2025-05-19 09:00:00', NULL, 65, 2.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (504, 383, 15, 'On-Site', 'St Vincents Hospital', '2025-05-20 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (505, 383, 15, 'On-Site', 'St Vincents Hospital', '2025-05-20 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (506, 383, 15, 'On-Site', 'Royal Womens Hospital', '2025-05-21 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (507, 383, 15, 'Video', 'Dr PAUL BIRD', '2025-05-21 09:00:00', NULL, 65, 0.67, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (508, 383, 15, 'Video', 'MRD', '2025-05-21 09:00:00', NULL, 65, 1.25, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (509, 383, 15, 'Video', 'ART Perth Registry', '2025-05-22 09:00:00', NULL, 65, 1.50, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (510, 383, 15, 'Video', 'RMH', '2025-05-26 09:00:00', NULL, 65, 1.00, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (511, 382, 15, 'On-Site', 'Role - Play', '2025-05-28 09:00:00', NULL, 65, 6.00, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (512, 382, 15, 'On-Site', 'Role - Play', '2025-05-29 09:00:00', NULL, 65, 6.00, 'pending', NULL, '', 'agency', NULL, '2025-04-22 11:47:34', '2025-04-22 11:47:34');
INSERT INTO `jobs` VALUES (513, 393, 15, 'On Site', 'home', '2025-04-30 09:50:00', NULL, 50, 3.00, 'pending', NULL, 'waiting for details', 'agency', NULL, '2025-04-24 15:51:19', '2025-04-24 15:51:19');
INSERT INTO `jobs` VALUES (514, 50, 13, 'On Site', 'monash', '2025-04-30 14:21:00', NULL, 20, 3.00, 'pending', NULL, '', 'agency', NULL, '2025-04-28 14:21:42', '2025-04-28 14:21:42');
INSERT INTO `jobs` VALUES (515, 424, 13, 'On Site', 'monash', '2025-04-28 14:45:00', NULL, 70, 2.00, 'pending', NULL, '', 'agency', NULL, '2025-04-28 14:45:49', '2025-04-28 14:58:41');
INSERT INTO `jobs` VALUES (519, 426, 16, 'On Site', 'abc', '2025-04-29 16:04:00', NULL, 456, 0.25, 'Completed', NULL, '11', 'agency', NULL, '2025-04-28 16:04:24', '2025-04-28 19:48:28');
INSERT INTO `jobs` VALUES (520, 427, 17, 'Phone', '234', '2025-04-29 16:07:00', NULL, 234, 0.25, 'pending', NULL, '234', 'agency', NULL, '2025-04-28 16:07:53', '2025-04-28 16:07:53');
INSERT INTO `jobs` VALUES (521, 394, 11, 'On Site', '123', '2025-04-29 16:37:00', NULL, 60, 0.25, 'pending', NULL, 'Interpretation of service for Zoo', 'agency', NULL, '2025-04-28 16:37:13', '2025-04-28 16:37:13');
INSERT INTO `jobs` VALUES (522, 395, 11, 'On Site', '123', '2025-04-29 16:37:00', NULL, 60, 0.25, 'pending', NULL, 'https://www.google.com/', 'agency', NULL, '2025-04-28 16:37:29', '2025-04-28 16:37:29');
INSERT INTO `jobs` VALUES (523, 394, 11, 'On Site', '123', '2025-04-29 16:37:00', NULL, 235, 0.25, 'Completed', NULL, '123', 'agency', NULL, '2025-04-28 16:37:48', '2025-04-28 16:38:31');
INSERT INTO `jobs` VALUES (524, 426, 16, 'Video', '1', '2025-04-28 23:22:00', NULL, 1, 9.25, 'pending', NULL, '2', 'agency', NULL, '2025-04-28 23:21:05', '2025-04-28 23:21:05');
INSERT INTO `jobs` VALUES (525, 50, 13, 'Phone', 'monash', '2025-05-15 09:15:00', NULL, 50, 3.25, 'pending', NULL, '', 'agency', NULL, '2025-05-01 09:15:31', '2025-05-01 09:15:31');
INSERT INTO `jobs` VALUES (526, 426, 16, 'On Site', '1', '2025-05-01 12:40:00', NULL, 1, 0.50, 'pending', NULL, '', 'agency', NULL, '2025-05-01 09:40:37', '2025-05-01 09:40:37');
INSERT INTO `jobs` VALUES (527, 426, 16, 'On Site', '1', '2025-05-01 12:59:00', NULL, 2, 0.50, 'pending', NULL, '', 'agency', NULL, '2025-05-01 09:59:26', '2025-05-01 09:59:26');
INSERT INTO `jobs` VALUES (530, 438, 11, 'Phone', 'N/A', '2025-05-12 00:40:00', NULL, 100, 3.00, 'pending', NULL, 'KYI-608', 'agency', NULL, '2025-05-05 00:40:35', '2025-05-05 00:40:35');
INSERT INTO `jobs` VALUES (531, 53, 11, 'Phone', 'Melbourne Zoo', '2025-05-06 00:41:00', NULL, 60, 0.25, 'pending', NULL, 'Interpretation of service for patient', 'agency', NULL, '2025-05-05 00:41:44', '2025-05-05 00:41:44');
INSERT INTO `jobs` VALUES (532, 439, 11, 'Phone', 'N/A', '2025-05-07 00:42:00', NULL, 100, 1.00, 'pending', NULL, 'MIR-020', 'agency', NULL, '2025-05-05 00:42:14', '2025-05-05 00:42:14');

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
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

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
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of phinxlog
-- ----------------------------

-- ----------------------------
-- Table structure for requests
-- ----------------------------
DROP TABLE IF EXISTS `requests`;
CREATE TABLE `requests`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `date` datetime NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending',
  `mode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `duration` decimal(5, 2) NOT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reference` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 11 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of requests
-- ----------------------------
INSERT INTO `requests` VALUES (5, 'Ian', 'ian.admin@admin.com', '0412345678', '2025-05-05 17:06:00', 'Accepted', 'Phone', 5.00, 'avc', 'PRE-037', '2025-05-04 17:06:40', '2025-05-05 00:34:27');
INSERT INTO `requests` VALUES (6, 'Test', 'test@test.com', '0412345678', '2025-05-07 00:12:00', 'Rejected', 'Phone', 5.00, 'asdasdasdad', 'UPD-190', '2025-05-05 00:12:51', '2025-05-05 00:12:59');
INSERT INTO `requests` VALUES (7, 'Test', 'ian.admin@admin.com', '0412345678', '2025-05-07 00:15:00', 'Accepted', 'Phone', 5.00, 'asdasdasdas', 'YPI-600', '2025-05-05 00:15:45', '2025-05-05 00:39:57');
INSERT INTO `requests` VALUES (8, 'Ian', 'ian.admin@easywork.com', '0412345678', '2025-05-12 00:40:00', 'Accepted', 'Phone', 3.00, 'abc', 'KYI-608', '2025-05-05 00:40:31', '2025-05-05 00:40:35');
INSERT INTO `requests` VALUES (9, 'Test', 'test@test.com', '0412345678', '2025-05-07 00:42:00', 'Accepted', 'Phone', 1.00, 'asdfasdfdasfsa', 'MIR-020', '2025-05-05 00:42:07', '2025-05-05 00:42:14');
INSERT INTO `requests` VALUES (10, '3123', '31231@qq.com', '123', '2025-05-08 17:46:00', 'pending', '3123', 1.00, '31231', 'JRY-581', '2025-05-08 19:40:50', '2025-05-08 19:40:50');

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
) ENGINE = InnoDB AUTO_INCREMENT = 32 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of target
-- ----------------------------
INSERT INTO `target` VALUES (19, 300.00, '2025-04-21', 'daily', 14);
INSERT INTO `target` VALUES (20, 2000.00, '2025-04-01', 'monthly', 14);
INSERT INTO `target` VALUES (21, 300.00, '2025-04-22', 'daily', 11);
INSERT INTO `target` VALUES (22, 1000.00, '2025-04-01', 'monthly', 11);
INSERT INTO `target` VALUES (23, 350.00, '2025-04-22', 'daily', 15);
INSERT INTO `target` VALUES (24, 8000.00, '2025-04-01', 'monthly', 15);
INSERT INTO `target` VALUES (25, 500.00, '2025-04-23', 'daily', 15);
INSERT INTO `target` VALUES (26, 500.00, '2025-04-24', 'daily', 15);
INSERT INTO `target` VALUES (27, 3000.00, '2025-05-01', 'monthly', 15);
INSERT INTO `target` VALUES (28, 6000.00, '2025-05-01', 'monthly', 13);
INSERT INTO `target` VALUES (29, 500.00, '2025-05-01', 'monthly', 16);
INSERT INTO `target` VALUES (30, 3333.00, '2025-04-01', 'monthly', 16);
INSERT INTO `target` VALUES (31, 500.00, '2025-05-01', 'daily', 15);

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
) ENGINE = InnoDB AUTO_INCREMENT = 20 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (10, 'tester', 'tester@example.com', '$2y$10$p5uj//Szq3iDEnZRlLXnT.2V5AYwUcNfErW3T1YWUF3fm4bG.Xbvm', '2025-04-20 20:19:24', '2025-04-20 20:19:24');
INSERT INTO `users` VALUES (11, 'Ian', 'ian.admin@easyworks.com', '$2y$10$8guV1j11SGvVzOhU6jwXC.uyNDFiSghfECQfGU/oIAXfTW65mOpLW', '2025-04-20 20:22:04', '2025-04-20 20:22:04');
INSERT INTO `users` VALUES (12, 'Enoch', 'enoch123@gmail.com', '$2y$10$F6atEJYZmVP/uTJ0l5qEgODxUx5NN8cqzV7sR63nEuBPZ2q/3YxpG', '2025-04-21 01:34:08', '2025-04-21 01:34:08');
INSERT INTO `users` VALUES (13, 'evelyn', 'evelynh3ndriks@gmail.com', '$2y$10$yHMup0Q0ElgNHLzH5XSEE.Q6RAka.xEv62PXbQm11MAPdLNsgLXYa', '2025-04-21 01:39:44', '2025-04-21 01:41:44');
INSERT INTO `users` VALUES (15, 'Tania', 'taniapineda.stuart@gmail.com', '$2y$10$F8zL12S88YC9wfm8MREUreCJ5Xr5T7Gkl1jjgFtte9iUeZpfrQN5G', '2025-04-22 17:06:00', '2025-04-22 17:18:20');
INSERT INTO `users` VALUES (16, 'Junhao', '1569631650@qq.com', '$2y$10$Gb5PimJK1SDaNO5loUSXKOH9xsEzNbeOAILUTsACSRX8NuxiAktY2', '2025-04-28 15:59:32', '2025-04-28 15:59:32');
INSERT INTO `users` VALUES (17, 'Ian', 'ian.admin@easywork.com', '$2y$10$l3bb2fVgTs8f39kTtfzboO1uOENkkLqF0F5kLLcclVdT8J7ocJBK6', '2025-04-28 16:07:20', '2025-04-28 16:07:20');
INSERT INTO `users` VALUES (18, 'Jundi Jiang', '569969428@qq.com', '$2y$10$INWH6.ypW9S//ksUBaEJ7uP2TfJZoZySkHt.ZC7.wougHaSLNk/6e', '2025-05-01 09:24:56', '2025-05-01 09:24:56');
INSERT INTO `users` VALUES (19, 'blue', 'blue@qq.com', '$2y$10$AddIsrj1pZM9EAHoD65WZeyB41LtwuLSO0cBUFrJ1Ft8IBB3zhz3K', '2025-05-08 19:31:37', '2025-05-08 19:31:37');

SET FOREIGN_KEY_CHECKS = 1;
