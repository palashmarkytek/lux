-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 04, 2025 at 08:32 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lux`
--

-- --------------------------------------------------------

--
-- Table structure for table `ad_review_comment`
--

DROP TABLE IF EXISTS `ad_review_comment`;
CREATE TABLE `ad_review_comment` (
  `id` int(11) NOT NULL,
  `ad_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `admin_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `campaign_tracking`
--

DROP TABLE IF EXISTS `campaign_tracking`;
CREATE TABLE `campaign_tracking` (
  `id` int(11) NOT NULL,
  `adid` int(11) NOT NULL,
  `uuid` varchar(100) DEFAULT NULL,
  `campaign_id` int(11) NOT NULL,
  `type` enum('click','impression') NOT NULL,
  `postback` tinyint(1) NOT NULL DEFAULT 0,
  `utm_campaign` varchar(100) DEFAULT NULL,
  `utm_source` varchar(100) DEFAULT NULL,
  `s1` varchar(100) DEFAULT NULL,
  `s2` varchar(100) DEFAULT NULL,
  `ip` varchar(10) DEFAULT NULL,
  `added_date` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `ci_ad`
--

DROP TABLE IF EXISTS `ci_ad`;
CREATE TABLE `ci_ad` (
  `id` int(11) NOT NULL,
  `display_id` varchar(255) NOT NULL,
  `campaign_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `ad_posted_url` varchar(255) NOT NULL,
  `value_propsition_1` text NOT NULL,
  `value_propsition_2` text NOT NULL,
  `value_propsition_3` text NOT NULL,
  `product_service_desc_1` text NOT NULL,
  `product_service_desc_2` text NOT NULL,
  `final_url` varchar(255) NOT NULL,
  `call_to_action_id` varchar(255) NOT NULL,
  `is_active` int(1) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `template_id` int(11) NOT NULL,
  `is_review` int(1) NOT NULL,
  `is_submit_for_review` int(1) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `edited_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `ci_admin`
--

DROP TABLE IF EXISTS `ci_admin`;
CREATE TABLE `ci_admin` (
  `admin_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `admin_role_id` int(11) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `last_login` datetime NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 0,
  `password_reset_code` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ci_admin`
--

INSERT INTO `ci_admin` (`admin_id`, `vendor_id`, `admin_role_id`, `firstname`, `lastname`, `email`, `phone`, `password`, `last_login`, `is_active`, `password_reset_code`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 0, 1, 'Philip\r\n', 'Cozens', 'phil@lux.com', '8296022833', '$2y$10$5nM0Ob32YtuWG2MwmxCQh.kHEPD2sPQPorbrh.NQXqwt5MU6AV5dC', '2025-04-01 23:17:42', 1, '', '2025-04-01 23:17:42', '2025-04-01 23:17:42', NULL),
(2, 1, 2, 'Vendor1', 'Admin', 'admin@lux.com', '12345678', '$2y$10$n/yN/ZWteh80u9dJgW/tMuai.3cdFCe/wFeBdH8YXnunah.lgXZF6', '0000-00-00 00:00:00', 1, '', '2025-04-01 00:00:00', '2025-04-01 00:00:00', NULL),
(4, 1, 4, 'Vendor1', 'Buyer', 'buyer@lux.com', '23456789', '$2y$10$n/yN/ZWteh80u9dJgW/tMuai.3cdFCe/wFeBdH8YXnunah.lgXZF6', '0000-00-00 00:00:00', 1, '', '2025-04-01 00:00:00', '2025-04-01 00:00:00', NULL),
(3, 1, 3, 'Vendor1', 'Seller', 'seller@lux.com', '1234567890', '$2y$10$rsMnQPwJelWQP1Teb6VJtuWAlb7T.f6oOvE5bZWVaah3AtU5dsHFe', '0000-00-00 00:00:00', 1, '', '2025-04-01 00:00:00', '2025-04-01 00:00:00', NULL),
(5, 1, 5, 'Vendor1', 'Both', 'both@lux.com', '123456789', '$2y$10$7wQgJArVlJkmtRTs8/7FaeVj17HJQfzgacXhHV3K4MmCcKKh9NqR6', '0000-00-00 00:00:00', 1, '', '2025-04-01 00:00:00', '2025-04-01 00:00:00', NULL),
(6, 2, 2, 'Vendor2', 'Admin', 'admin2@lux.com', '123456789', '$2y$10$Oeh5O7rHs0mwh3EABiXGhuMmMG1OPE1HssReCbvp2UG2RCTCsED5m', '0000-00-00 00:00:00', 1, '', '2025-04-01 00:00:00', '2025-04-01 00:00:00', NULL),
(7, 1, 5, 'Vendor1', 'both2', 'both2@lux.com', '23456789', '$2y$10$wvQFKhzeIwpbIJ8ieX/F1u6G6tPFehmcpXYrTTrTxIDvuQWeTHZwG', '0000-00-00 00:00:00', 1, '', '2025-04-01 00:00:00', '2025-04-01 00:00:00', NULL),
(8, 1, 4, 'Palash', 'Roy', 'palash@lux.com', '1234', '$2y$10$lB5WO839ennmlwenrL67hu6ffwU/NEckUGRwP/GLXkdaEGFnkkJlq', '0000-00-00 00:00:00', 1, '', '2025-04-02 00:00:00', '2025-04-02 00:00:00', NULL),
(9, 1, 4, 'Raju', 'Pal', 'raju@lux.com', '1234', '$2y$10$cBf2zNyub5VaQRWZVIA2BeGL63WMfzVzwY4QU18gjOIzhDn23z5SS', '0000-00-00 00:00:00', 1, '', '2025-04-02 00:00:00', '2025-04-02 00:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ci_admin_roles`
--

DROP TABLE IF EXISTS `ci_admin_roles`;
CREATE TABLE `ci_admin_roles` (
  `admin_role_id` int(11) NOT NULL,
  `admin_role_title` varchar(30) CHARACTER SET utf8 NOT NULL,
  `status` int(11) NOT NULL,
  `admin_role_created_by` int(1) NOT NULL,
  `admin_role_created_on` datetime NOT NULL,
  `admin_role_modified_by` int(11) NOT NULL,
  `admin_role_modified_on` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ci_admin_roles`
--

INSERT INTO `ci_admin_roles` (`admin_role_id`, `admin_role_title`, `status`, `admin_role_created_by`, `admin_role_created_on`, `admin_role_modified_by`, `admin_role_modified_on`) VALUES
(1, 'Super Admin', 1, 0, '2018-03-15 12:48:04', 0, '2018-03-17 12:53:16'),
(2, 'Vendor Admin', 1, 0, '2018-03-15 12:53:19', 0, '2019-01-26 08:27:34'),
(3, 'Seller', 1, 0, '2018-03-15 01:46:54', 0, '2019-01-26 02:17:38'),
(4, 'Buyer', 1, 0, '2018-03-16 05:52:45', 0, '2019-01-26 02:17:52'),
(5, 'Buyer & Seller', 1, 1, '2025-04-01 23:28:30', 1, '2025-04-01 23:28:30');

-- --------------------------------------------------------

--
-- Table structure for table `ci_buying_model`
--

DROP TABLE IF EXISTS `ci_buying_model`;
CREATE TABLE `ci_buying_model` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `is_active` int(1) NOT NULL,
  `created_at` datetime NOT NULL,
  `edited_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ci_buying_model`
--

INSERT INTO `ci_buying_model` (`id`, `name`, `is_active`, `created_at`, `edited_at`, `deleted_at`) VALUES
(1, 'Cost Per Click (CPC)', 1, '2024-07-28 16:58:14', '2024-07-28 16:58:14', NULL),
(2, 'Cost Per Lead (CPL)', 1, '2024-07-28 16:58:43', '2024-07-28 16:58:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ci_call_to_action`
--

DROP TABLE IF EXISTS `ci_call_to_action`;
CREATE TABLE `ci_call_to_action` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `is_active` int(1) NOT NULL,
  `created_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ci_call_to_action`
--

INSERT INTO `ci_call_to_action` (`id`, `name`, `is_active`, `created_at`, `deleted_at`) VALUES
(1, 'Learn More', 1, '2024-07-28 16:57:06', NULL),
(2, 'Submit', 1, '2024-07-28 16:57:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ci_campaign`
--

DROP TABLE IF EXISTS `ci_campaign`;
CREATE TABLE `ci_campaign` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `daily_budget` int(11) NOT NULL,
  `buying_model_id` int(11) NOT NULL,
  `min_bid` int(11) NOT NULL,
  `is_active` int(1) NOT NULL,
  `impressions` int(11) NOT NULL DEFAULT 0,
  `clicks` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `edited_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `ci_email_templates`
--

DROP TABLE IF EXISTS `ci_email_templates`;
CREATE TABLE `ci_email_templates` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `last_update` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ci_email_templates`
--

INSERT INTO `ci_email_templates` (`id`, `name`, `slug`, `subject`, `body`, `last_update`) VALUES
(1, 'Email Verification', 'email-verification', 'Activate Your Account', '<p></p>\n\n<p>Hi  <b>{FULLNAME}</b>,<br><br></p><p>Welcome to LightAdmin!<br>Active your account with the link above and start your Career.</p><p>To verify your email, please click the link below:<br> {VERIFICATION_LINK}</p><p>\n\n</p><div><b>Regards,</b></div><div><b>Team</b></div>\n\n<p></p>', '2019-11-26 18:06:39'),
(2, 'Forget Password', 'forget-password', 'Recover your password', '<p>\n\n</p><p>Hi  <b>{FULLNAME}</b>,<br><br></p><p>Welcome to LightAdmin!<br></p><p>We have received a request to reset your password. If you did not initiate this request, you can simply ignore this message and no action will be taken.</p><p><br>To reset your password, please click the link below:<br> {RESET_LINK}</p>\n\n<p></p>', '2019-11-26 17:44:41'),
(3, 'General Notification', '', 'aaaaa', '<p>asdfasdfasdfasd </p>', '2019-08-26 02:42:47');

-- --------------------------------------------------------

--
-- Table structure for table `ci_email_template_variables`
--

DROP TABLE IF EXISTS `ci_email_template_variables`;
CREATE TABLE `ci_email_template_variables` (
  `id` int(11) NOT NULL,
  `template_id` int(11) NOT NULL,
  `variable_name` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ci_email_template_variables`
--

INSERT INTO `ci_email_template_variables` (`id`, `template_id`, `variable_name`) VALUES
(1, 1, '{FULLNAME}'),
(2, 1, '{VERIFICATION_LINK}'),
(3, 2, '{RESET_LINK}'),
(4, 2, '{FULLNAME}');

-- --------------------------------------------------------

--
-- Table structure for table `ci_general_settings`
--

DROP TABLE IF EXISTS `ci_general_settings`;
CREATE TABLE `ci_general_settings` (
  `id` int(11) NOT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `application_name` varchar(255) DEFAULT NULL,
  `timezone` varchar(255) DEFAULT NULL,
  `currency` varchar(100) DEFAULT NULL,
  `default_language` int(11) NOT NULL,
  `copyright` tinytext DEFAULT NULL,
  `email_from` varchar(100) NOT NULL,
  `smtp_host` varchar(255) DEFAULT NULL,
  `smtp_port` int(11) DEFAULT NULL,
  `smtp_user` varchar(50) DEFAULT NULL,
  `smtp_pass` varchar(50) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `google_link` varchar(255) DEFAULT NULL,
  `youtube_link` varchar(255) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `instagram_link` varchar(255) DEFAULT NULL,
  `recaptcha_secret_key` varchar(255) DEFAULT NULL,
  `recaptcha_site_key` varchar(255) DEFAULT NULL,
  `recaptcha_lang` varchar(50) DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `ci_general_settings`
--

INSERT INTO `ci_general_settings` (`id`, `favicon`, `logo`, `application_name`, `timezone`, `currency`, `default_language`, `copyright`, `email_from`, `smtp_host`, `smtp_port`, `smtp_user`, `smtp_pass`, `facebook_link`, `twitter_link`, `google_link`, `youtube_link`, `linkedin_link`, `instagram_link`, `recaptcha_secret_key`, `recaptcha_site_key`, `recaptcha_lang`, `created_date`, `updated_date`) VALUES
(1, 'assets/img/0388cce5b41817b8c24298cea08dbb0a.png', 'assets/img/9d560d8da40a9b05281f3ff5b752ca68.png', 'LUX Dashboard', 'America/Los_Angeles', NULL, 2, '© 2025 All Rights Reserved.', 'developer.pappu@gmail.com', 'ssl://smtp.googlemail.com', 587, 'developer.pappu@gmail.com', 'Kolkata@1234#', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-31 00:00:00', '2025-03-31 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `ci_language`
--

DROP TABLE IF EXISTS `ci_language`;
CREATE TABLE `ci_language` (
  `id` int(11) NOT NULL,
  `name` varchar(225) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `short_name` varchar(15) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ci_language`
--

INSERT INTO `ci_language` (`id`, `name`, `short_name`, `status`, `created_at`) VALUES
(2, 'English', 'en', 1, '2019-09-16 01:13:17'),
(3, 'French', 'fr', 1, '2019-09-16 08:11:08');

-- --------------------------------------------------------

--
-- Table structure for table `ci_offer`
--

DROP TABLE IF EXISTS `ci_offer`;
CREATE TABLE `ci_offer` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `weekly_traffic_estimate` int(11) NOT NULL,
  `is_review` int(1) NOT NULL,
  `is_active` int(1) NOT NULL,
  `created_at` datetime NOT NULL,
  `edited_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `ci_offer_campaign_map`
--

DROP TABLE IF EXISTS `ci_offer_campaign_map`;
CREATE TABLE `ci_offer_campaign_map` (
  `id` int(11) NOT NULL,
  `offer_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `campaign_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `edited_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `ci_offer_tactic_map`
--

DROP TABLE IF EXISTS `ci_offer_tactic_map`;
CREATE TABLE `ci_offer_tactic_map` (
  `id` int(11) NOT NULL,
  `offer_id` int(11) NOT NULL,
  `tactic_id` int(11) NOT NULL,
  `campaign_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `edited_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `ci_tactic`
--

DROP TABLE IF EXISTS `ci_tactic`;
CREATE TABLE `ci_tactic` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `is_active` int(1) NOT NULL,
  `created_at` datetime NOT NULL,
  `edited_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ci_tactic`
--

INSERT INTO `ci_tactic` (`id`, `vendor_id`, `name`, `is_active`, `created_at`, `edited_at`, `deleted_at`) VALUES
(1, 1, 'Social', 1, '2024-07-28 16:55:56', '2024-07-28 16:55:56', NULL),
(2, 1, 'PPC Search', 1, '2024-07-28 16:56:19', '2024-07-28 16:56:19', NULL),
(3, 1, 'Email', 1, '2024-07-28 16:56:40', '2024-07-28 16:56:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ci_vendor`
--

DROP TABLE IF EXISTS `ci_vendor`;
CREATE TABLE `ci_vendor` (
  `vendor_id` int(11) NOT NULL,
  `vendor_name` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1,
  `created_on` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ci_vendor`
--

INSERT INTO `ci_vendor` (`vendor_id`, `vendor_name`, `address`, `is_active`, `created_on`) VALUES
(1, 'Sample Vendor', '1234', 1, '2025-03-29 00:00:00'),
(2, 'Sample vendor 2', 'test address', 1, '2025-03-29 00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ad_review_comment`
--
ALTER TABLE `ad_review_comment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `campaign_tracking`
--
ALTER TABLE `campaign_tracking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `campaign_id` (`campaign_id`),
  ADD KEY `utm_campaign` (`utm_campaign`),
  ADD KEY `utm_source` (`utm_source`);

--
-- Indexes for table `ci_ad`
--
ALTER TABLE `ci_ad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`),
  ADD KEY `campaign_id` (`campaign_id`);

--
-- Indexes for table `ci_admin`
--
ALTER TABLE `ci_admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `ci_admin_roles`
--
ALTER TABLE `ci_admin_roles`
  ADD PRIMARY KEY (`admin_role_id`);

--
-- Indexes for table `ci_buying_model`
--
ALTER TABLE `ci_buying_model`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `ci_call_to_action`
--
ALTER TABLE `ci_call_to_action`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `ci_campaign`
--
ALTER TABLE `ci_campaign`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `ci_email_templates`
--
ALTER TABLE `ci_email_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ci_email_template_variables`
--
ALTER TABLE `ci_email_template_variables`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ci_general_settings`
--
ALTER TABLE `ci_general_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ci_language`
--
ALTER TABLE `ci_language`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ci_offer`
--
ALTER TABLE `ci_offer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `ci_offer_campaign_map`
--
ALTER TABLE `ci_offer_campaign_map`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `ci_offer_tactic_map`
--
ALTER TABLE `ci_offer_tactic_map`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `ci_tactic`
--
ALTER TABLE `ci_tactic`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `ci_vendor`
--
ALTER TABLE `ci_vendor`
  ADD PRIMARY KEY (`vendor_id`),
  ADD KEY `vendor_id` (`vendor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ad_review_comment`
--
ALTER TABLE `ad_review_comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `campaign_tracking`
--
ALTER TABLE `campaign_tracking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ci_ad`
--
ALTER TABLE `ci_ad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ci_admin`
--
ALTER TABLE `ci_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ci_admin_roles`
--
ALTER TABLE `ci_admin_roles`
  MODIFY `admin_role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ci_buying_model`
--
ALTER TABLE `ci_buying_model`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ci_call_to_action`
--
ALTER TABLE `ci_call_to_action`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ci_campaign`
--
ALTER TABLE `ci_campaign`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ci_email_templates`
--
ALTER TABLE `ci_email_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ci_email_template_variables`
--
ALTER TABLE `ci_email_template_variables`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ci_general_settings`
--
ALTER TABLE `ci_general_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ci_language`
--
ALTER TABLE `ci_language`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ci_offer`
--
ALTER TABLE `ci_offer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ci_offer_campaign_map`
--
ALTER TABLE `ci_offer_campaign_map`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ci_offer_tactic_map`
--
ALTER TABLE `ci_offer_tactic_map`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ci_tactic`
--
ALTER TABLE `ci_tactic`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ci_vendor`
--
ALTER TABLE `ci_vendor`
  MODIFY `vendor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
