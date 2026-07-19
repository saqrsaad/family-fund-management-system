-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 18 يوليو 2026 الساعة 00:07
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `family_funds`
--

-- --------------------------------------------------------

--
-- بنية الجدول `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(200) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','reviewer','finance','support') DEFAULT 'reviewer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `admins`
--

--
-- بنية الجدول `application_files`
--

CREATE TABLE `application_files` (
  `id` int(11) NOT NULL,
  `application_id` int(11) NOT NULL,
  `file_type` enum('id_card','passport','other') NOT NULL,
  `file_path` varchar(100) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `approved_members`
--

CREATE TABLE `approved_members` (
  `id` int(11) NOT NULL,
  `member_number` varchar(30) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `birth_date` date NOT NULL,
  `national` varchar(100) NOT NULL,
  `national_id` varchar(30) NOT NULL,
  `marital_status` varchar(50) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `phone_primary` varchar(20) NOT NULL,
  `phone_secondary` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `education_level` varchar(100) DEFAULT NULL,
  `employment_status` varchar(100) DEFAULT NULL,
  `monthly_income` varchar(50) DEFAULT NULL,
  `id_file` varchar(255) DEFAULT NULL,
  `other_files` text DEFAULT NULL,
  `generated_password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `temp_password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
--

-- بنية الجدول `attachments`
--

CREATE TABLE `attachments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `loan_request_id` int(11) DEFAULT NULL,
  `file_type` enum('id_card','document','bank_receipt','other') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- --------------------------------------------------------

--
-- بنية الجدول `loan_requests`
--

CREATE TABLE `loan_requests` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `term_months` int(11) NOT NULL,
  `purpose` text NOT NULL,
  `status` enum('pending','under_review','approved','rejected') DEFAULT 'pending',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_at` datetime DEFAULT NULL,
  `review_notes` text DEFAULT NULL,
  `request_type` enum('loan','grant') DEFAULT 'loan',
  `admin_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- --------------------------------------------------------

--
-- بنية الجدول `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `birth_date` date NOT NULL,
  `national` varchar(20) NOT NULL,
  `national_id` varchar(50) DEFAULT NULL,
  `marital_status` enum('single','married','divorced','widowed') NOT NULL,
  `street` varchar(255) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `phone_primary` varchar(20) NOT NULL,
  `phone_secondary` varchar(20) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `education_level` enum('primary','secondary','university','postgraduate') DEFAULT NULL,
  `employment_status` enum('government','private','business_owner','job_seeker','retired','student') DEFAULT NULL,
  `employer_name` varchar(50) DEFAULT NULL,
  `monthly_income` decimal(10,0) DEFAULT NULL,
  `declaration_accepted` tinyint(1) DEFAULT 1,
  `submission_date` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('pending','under_review','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `membership_applications`
--

CREATE TABLE `membership_applications` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `application_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `admin_id` int(11) DEFAULT NULL,
  `review_notes` text DEFAULT NULL,
  `expected_completion` date DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `membership_applications`
--

-- --------------------------------------------------------

--
-- بنية الجدول `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `link` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `notifications`
--
-----------------------------------------

--
-- بنية الجدول `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `member_id` varchar(20) NOT NULL,
  `depositor_name` varchar(255) NOT NULL,
  `bank_ref_no` varchar(100) DEFAULT NULL,
  `bank_account_no` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_type` enum('subscription','loan_payment','deposit') NOT NULL,
  `method` enum('bank_transfer','cash','online') NOT NULL,
  `receipt_attachment_id` int(11) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- --------------------------------------------------------

--
-- Stand-in structure for view `payments_view`
-- (See below for the actual view)
--
CREATE TABLE `payments_view` (
`id` int(11)
,`user_id` int(11)
,`user_name` varchar(255)
,`member_id` varchar(20)
,`depositor_name` varchar(255)
,`bank_ref_no` varchar(100)
,`bank_account_no` varchar(100)
,`amount` decimal(10,2)
,`payment_type` enum('subscription','loan_payment','deposit')
,`method` enum('bank_transfer','cash','online')
,`status` enum('pending','approved','rejected')
,`notes` text
,`created_at` timestamp
,`attachment` varchar(255)
);

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `member_id` varchar(20) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `must_change_password` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Stand-in structure for view `v_approved_members`
-- (See below for the actual view)
--
CREATE TABLE `v_approved_members` (
`member_id` int(11)
,`full_name` varchar(255)
,`national_id` varchar(50)
,`email` varchar(50)
,`phone_primary` varchar(20)
,`application_status` enum('pending','approved','rejected')
,`submission_date` timestamp
,`reviewed_at` datetime
,`member_code` varchar(30)
,`user_id` int(11)
,`username` varchar(200)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_loan_requests`
-- (See below for the actual view)
--
CREATE TABLE `v_loan_requests` (
`loan_id` int(11)
,`member_id` int(11)
,`full_name` varchar(200)
,`member_number` varchar(30)
,`phone_primary` varchar(20)
,`email` varchar(150)
,`request_type` enum('loan','grant')
,`amount` decimal(10,2)
,`term_months` int(11)
,`purpose` text
,`status` enum('pending','under_review','approved','rejected')
,`submitted_at` timestamp
,`reviewed_at` datetime
,`review_notes` text
);

-- --------------------------------------------------------

--
-- Structure for view `payments_view`
--
DROP TABLE IF EXISTS `payments_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `payments_view`  AS SELECT `p`.`id` AS `id`, `p`.`user_id` AS `user_id`, `u`.`full_name` AS `user_name`, `u`.`member_id` AS `member_id`, `p`.`depositor_name` AS `depositor_name`, `p`.`bank_ref_no` AS `bank_ref_no`, `p`.`bank_account_no` AS `bank_account_no`, `p`.`amount` AS `amount`, `p`.`payment_type` AS `payment_type`, `p`.`method` AS `method`, `p`.`status` AS `status`, `p`.`notes` AS `notes`, `p`.`created_at` AS `created_at`, `a`.`file_path` AS `attachment` FROM ((`payments` `p` left join `users` `u` on(`p`.`user_id` = `u`.`id`)) left join `attachments` `a` on(`p`.`receipt_attachment_id` = `a`.`id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_approved_members`
--
DROP TABLE IF EXISTS `v_approved_members`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_approved_members`  AS SELECT `m`.`id` AS `member_id`, `m`.`full_name` AS `full_name`, `m`.`national_id` AS `national_id`, `m`.`email` AS `email`, `m`.`phone_primary` AS `phone_primary`, `app`.`application_status` AS `application_status`, `app`.`submitted_at` AS `submission_date`, `app`.`reviewed_at` AS `reviewed_at`, `am`.`member_number` AS `member_code`, `u`.`id` AS `user_id`, `u`.`email` AS `username` FROM (((`members` `m` left join `membership_applications` `app` on(`app`.`member_id` = `m`.`id`)) left join `approved_members` `am` on(`am`.`id` = `m`.`id`)) left join `users` `u` on(`u`.`member_id` = `am`.`member_number`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_loan_requests`
--
DROP TABLE IF EXISTS `v_loan_requests`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_loan_requests`  AS SELECT `l`.`id` AS `loan_id`, `l`.`member_id` AS `member_id`, `am`.`full_name` AS `full_name`, `am`.`member_number` AS `member_number`, `am`.`phone_primary` AS `phone_primary`, `am`.`email` AS `email`, `l`.`request_type` AS `request_type`, `l`.`amount` AS `amount`, `l`.`term_months` AS `term_months`, `l`.`purpose` AS `purpose`, `l`.`status` AS `status`, `l`.`submitted_at` AS `submitted_at`, `l`.`reviewed_at` AS `reviewed_at`, `l`.`review_notes` AS `review_notes` FROM (`loan_requests` `l` left join `approved_members` `am` on(`am`.`id` = `l`.`member_id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `application_files`
--
ALTER TABLE `application_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_id` (`application_id`);

--
-- Indexes for table `approved_members`
--
ALTER TABLE `approved_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `member_number` (`member_number`),
  ADD KEY `idx_member_number` (`member_number`);

--
-- Indexes for table `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `loan_request_id` (`loan_request_id`);

--
-- Indexes for table `loan_requests`
--
ALTER TABLE `loan_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_loan_member_id` (`member_id`),
  ADD KEY `idx_loan_status` (`status`),
  ADD KEY `idx_loan_request_type` (`request_type`),
  ADD KEY `fk_loan_admin` (`admin_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_member_name` (`full_name`),
  ADD KEY `idx_member_national_id` (`national_id`),
  ADD KEY `idx_member_email` (`email`);

--
-- Indexes for table `membership_applications`
--
ALTER TABLE `membership_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `idx_application_status` (`application_status`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notifications_member` (`member_id`),
  ADD KEY `fk_notifications_admin` (`admin_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `receipt_attachment_id` (`receipt_attachment_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1007;

--
-- AUTO_INCREMENT for table `application_files`
--
ALTER TABLE `application_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approved_members`
--
ALTER TABLE `approved_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `loan_requests`
--
ALTER TABLE `loan_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=159;

--
-- AUTO_INCREMENT for table `membership_applications`
--
ALTER TABLE `membership_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `application_files`
--
ALTER TABLE `application_files`
  ADD CONSTRAINT `application_files_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `membership_applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `attachments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attachments_ibfk_2` FOREIGN KEY (`loan_request_id`) REFERENCES `loan_requests` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `loan_requests`
--
ALTER TABLE `loan_requests`
  ADD CONSTRAINT `fk_loan_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `loan_requests_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `approved_members` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `membership_applications`
--
ALTER TABLE `membership_applications`
  ADD CONSTRAINT `membership_applications_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `membership_applications_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- قيود الجداول `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_notifications_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`receipt_attachment_id`) REFERENCES `attachments` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
