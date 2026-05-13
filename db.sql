-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 13, 2020 at 09:08 AM
-- Server version: 5.7.23
-- PHP Version: 7.2.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

--
-- Database: `proc_main_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `status` enum('active','not active') NOT NULL DEFAULT 'active',
  `expiry_date` date DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `no_of_licences` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `name`, `phone_number`, `email_address`, `status`, `expiry_date`, `company_name`, `no_of_licences`, `updated_at`, `created_at`) VALUES
(31, 'Emmanuel Jabez', '0720482575', 'e.jabez@centum.co.ke', 'active', '2020-12-12', NULL, 15, '2019-12-13 10:56:21', '2019-12-13 10:56:21');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `id` int(10) NOT NULL,
  `database_name` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `account_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`id`, `database_name`, `name`, `account_id`) VALUES
(26, 'proc_centum_plc', 'Centum plc', 31),
(32, 'proc_two_rivers_lifestyle_center20200107042255', 'Two Rivers Lifestyle Center', 31);

-- --------------------------------------------------------

--
-- Table structure for table `login_audits`
--

CREATE TABLE `login_audits` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `geotag` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `session_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'inactive',
  `login_details` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time_of_exit` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_audits`
--

INSERT INTO `login_audits` (`id`, `user_id`, `geotag`, `ip_address`, `session_id`, `status`, `login_details`, `time_of_exit`, `created_at`, `updated_at`) VALUES
(13, 5, NULL, '127.0.0.1', 'sGOcbcz5VbJxfsrusDvNoNsX8GreuQquVbfZ4meH', 'active', 'incorrect', '2019-12-13 10:54:46', '2019-12-13 10:54:46', '2019-12-13 10:54:46'),
(14, 27, NULL, '127.0.0.1', 'lcmtZlFh3wpka1NuiwZdo8uTDrQ2P8gBdLm5S8z7', 'active', 'cOlrVL1W', NULL, '2019-12-13 10:57:07', '2019-12-13 10:57:07'),
(15, 27, NULL, '127.0.0.1', 'FF8uwN3dJSTEezgY5xXxai6GUyYDYjTS95BuOCEu', 'active', 'cOlrVL1W', NULL, '2019-12-13 15:06:14', '2019-12-13 15:06:14'),
(16, 27, NULL, '127.0.0.1', 'A8FpnT1yBYI9P5IUZh4zw4X38Kd4YKOrd71meN4C', 'active', 'cOlrVL1W', NULL, '2019-12-14 06:25:13', '2019-12-14 06:25:13'),
(17, 27, NULL, '127.0.0.1', 'QG5HaHbiuRVQjhxDVUsMWJVy6rGjBVZNJJVw3JDC', 'active', 'cOlrVL1W', NULL, '2019-12-14 11:05:55', '2019-12-14 11:05:55'),
(18, 27, NULL, '127.0.0.1', 'C9fWeVkSVSKxV8DOyklm3BQD6MYGMTATyMpS50uR', 'active', 'cOlrVL1W', NULL, '2019-12-14 15:04:32', '2019-12-14 15:04:32'),
(19, 27, NULL, '127.0.0.1', '6gPXzp06anDL6M1HSQ8VYPxKuZ1gaCmoA9c8tcMn', 'active', 'cOlrVL1W', NULL, '2019-12-17 10:45:43', '2019-12-17 10:45:43'),
(20, 27, NULL, '127.0.0.1', 'HTQaFu2NQ0VQpB4j1NfOyBSXyMM7oDE83oAvUDtZ', 'active', 'cOlrVL1W', NULL, '2019-12-18 07:53:39', '2019-12-18 07:53:39'),
(21, 27, NULL, '127.0.0.1', 'qMEBVytGM8WoiILUaHJosuaLOWCRZAjIs7XywWXM', 'active', 'cOlrVL1W', NULL, '2019-12-18 11:06:21', '2019-12-18 11:06:21'),
(22, 27, NULL, '127.0.0.1', 'Mai6XvuBZoWNwFUlMsNuSKKQoqSo9GVfVqBAo4J8', 'active', 'cOlrVL1W', NULL, '2019-12-19 04:09:38', '2019-12-19 04:09:38'),
(23, 27, NULL, '127.0.0.1', 'vN4bRzld6ojd2Gycb0kTqeyuL5qIAGCII1LjSXPT', 'active', 'cOlrVL1W', NULL, '2019-12-20 04:48:07', '2019-12-20 04:48:07'),
(24, 27, NULL, '127.0.0.1', 'tSqXKFZpI1iAh1TDSaJ6NJBI0MVDSY7w57GjFYTp', 'active', 'cOlrVL1W', NULL, '2019-12-21 07:57:04', '2019-12-21 07:57:04'),
(25, 27, NULL, '127.0.0.1', 'mSwRt3MqitGXjv7Xp1LKIsjpsLDBaUmihAe8Nnrf', 'active', 'cOlrVL1W', NULL, '2019-12-22 10:02:56', '2019-12-22 10:02:56'),
(26, 27, NULL, '127.0.0.1', 'Nv6TltS5c5LhccfkEywKFS6p7u3inOnQmrToU13M', 'active', 'cOlrVL1W', NULL, '2019-12-23 03:03:34', '2019-12-23 03:03:34'),
(27, 27, NULL, '127.0.0.1', 'NvwEwBmwlbuVHmcOFtLrLJBGCUKJp8lGo7GK94mM', 'active', 'cOlrVL1W', NULL, '2019-12-23 11:02:52', '2019-12-23 11:02:52'),
(28, 27, NULL, '127.0.0.1', '8fg6seG7KXzFr56xDX2E9d0lMsHctyuLLQw7vyrG', 'active', 'cOlrVL1W', NULL, '2019-12-23 23:15:22', '2019-12-23 23:15:22'),
(29, 27, NULL, '127.0.0.1', 'YvlKKK80P9dZdNw0FMMSdmNbFZw8unAuxuRM6XwJ', 'active', 'cOlrVL1W', NULL, '2019-12-24 02:58:18', '2019-12-24 02:58:18'),
(30, 27, NULL, '127.0.0.1', 'zGqYqRJjN26s0HxLzEl4LyeBwihKEfLXvF8zM1lu', 'active', 'cOlrVL1W', NULL, '2019-12-24 07:11:11', '2019-12-24 07:11:11'),
(31, 27, NULL, '127.0.0.1', 'xd66uQn3abDA3Gc4Av4MQwYoShH2ZsuJQyMkE4IW', 'active', 'incorrect', NULL, '2019-12-25 02:07:26', '2019-12-25 02:07:26'),
(32, 27, NULL, '127.0.0.1', 'v0B14GB2L0VNAMOH9NwxuFP3ytphsqbDBwXAGmi3', 'active', 'incorrect', NULL, '2019-12-25 07:47:40', '2019-12-25 07:47:40'),
(33, 27, NULL, '127.0.0.1', 'TPVIsPcYuN2fyWLwMoh4jViccJjCxnHCPWYM7ua3', 'active', 'incorrect', NULL, '2019-12-25 11:59:10', '2019-12-25 11:59:10'),
(34, 27, NULL, '127.0.0.1', 'Q7mWEfqgdF2MGyPA7tlJYkJeWVxL8xvS8O6Ic4DK', 'active', 'incorrect', NULL, '2019-12-27 02:09:44', '2019-12-27 02:09:44'),
(35, 27, NULL, '127.0.0.1', 'JZysv8SR5vTYHdcDs6huFvcPBsCDIjrwplWRQXjd', 'active', 'incorrect', NULL, '2019-12-27 09:08:48', '2019-12-27 09:08:48'),
(36, 27, NULL, '127.0.0.1', '0T5eD1e3E4O92rL75uZgL1xJzT2TPZk9yeonpJHs', 'active', 'incorrect', NULL, '2019-12-27 11:54:09', '2019-12-27 11:54:09'),
(37, 27, NULL, '127.0.0.1', 'e4vHgWexxylJ1jF0UeZnyU9IOmYu0cMP6G4AU1vs', 'active', 'incorrect', NULL, '2019-12-30 02:42:55', '2019-12-30 02:42:55'),
(38, 27, NULL, '127.0.0.1', 'M1GOxwoIPcxDgOJ1FQPzsfsJvf8Fs74L3OSHo9cJ', 'active', 'incorrect', NULL, '2019-12-30 09:16:26', '2019-12-30 09:16:26'),
(39, 27, NULL, '127.0.0.1', 'FgaZ2aUGsEivm8ccBjcbxYoCU1boR3UL7KA33Kkh', 'active', 'incorrect', NULL, '2020-01-02 19:07:58', '2020-01-02 19:07:58'),
(40, 42, NULL, '127.0.0.1', 'UoDiPUiztuKh3YuNN5ss3sqrwhErnpKhua50LMLM', 'active', 'incorrect', NULL, '2020-01-02 20:14:20', '2020-01-02 20:14:20'),
(41, 27, NULL, '127.0.0.1', 'bx9psmKgvdTPVq8GyCeV2EDab9SWFRffGRJKzlTL', 'active', 'incorrect', NULL, '2020-01-02 21:12:45', '2020-01-02 21:12:45'),
(42, 27, NULL, '127.0.0.1', 'C2XCLZ24ml0OhxXMyaZvBPIDhD2rrJTUUy6rLdIN', 'active', 'incorrect', NULL, '2020-01-03 01:53:23', '2020-01-03 01:53:23'),
(43, 27, NULL, '127.0.0.1', 'HxhIp06rj7qnHGvAR6C9aCodkhJqBD460jZiT5Xu', 'active', 'incorrect', NULL, '2020-01-03 06:49:08', '2020-01-03 06:49:08'),
(44, 42, NULL, '127.0.0.1', '9Fs0si8vlqCd1V2dGDwdqMnQjItvB8kPzJRfdfyH', 'active', 'incorrect', NULL, '2020-01-03 07:01:03', '2020-01-03 07:01:03'),
(45, 27, NULL, '127.0.0.1', 'UwO4IeJqyQX3G0XrRE5JE3AhGiLPo7ySTR2KzZvu', 'active', 'incorrect', NULL, '2020-01-03 07:06:52', '2020-01-03 07:06:52'),
(46, 27, NULL, '127.0.0.1', 'P6ycEqsFIzcdPEeRcdBe9KaRlSplfmOpdOtXR99x', 'active', 'incorrect', NULL, '2020-01-03 14:40:07', '2020-01-03 14:40:07'),
(47, 27, NULL, '127.0.0.1', 'OfPmcOOBIZRm5iQ4nqMAKsgxW3WqzgrNzzV1pWwd', 'active', 'incorrect', NULL, '2020-01-04 01:26:44', '2020-01-04 01:26:44'),
(48, 42, NULL, '127.0.0.1', 'n3n3kBp5xUeKexlF0KRmUgWOGMU5Bi8J91uDWdfl', 'active', 'incorrect', NULL, '2020-01-04 02:49:26', '2020-01-04 02:49:26'),
(49, 27, NULL, '127.0.0.1', 'vNtTedLKejHra3CQKA3WXlGaV5DPXb1oA73gUd36', 'active', 'incorrect', NULL, '2020-01-04 04:16:50', '2020-01-04 04:16:50'),
(50, 42, NULL, '127.0.0.1', 'YZwszdiFryhyOUyauDQzd55S1O0tVaYZHGHjP5u8', 'active', 'incorrect', NULL, '2020-01-04 04:17:46', '2020-01-04 04:17:46'),
(51, 27, NULL, '127.0.0.1', '8vVGQazm1WTTDw1NsgqL0n6UUn7IqnjODaOiRKm4', 'active', 'incorrect', NULL, '2020-01-04 04:58:49', '2020-01-04 04:58:49'),
(52, 27, NULL, '127.0.0.1', '3USNP2KmIKb6BIp6LVyescYhpKdh5meQUo9hjeJO', 'active', 'incorrect', NULL, '2020-01-05 00:02:45', '2020-01-05 00:02:45'),
(53, 27, NULL, '127.0.0.1', 'fTyTEOlNywxd1rRcR5SuPSXF2a7m4nj9jRqRsVIi', 'active', 'incorrect', NULL, '2020-01-06 06:52:49', '2020-01-06 06:52:49'),
(54, 27, NULL, '127.0.0.1', 'GzWgF5d1w1TdbPD5xg19UitX9POr8Ft64JKhfTUQ', 'active', 'incorrect', NULL, '2020-01-07 03:12:29', '2020-01-07 03:12:29'),
(55, 5, NULL, '127.0.0.1', 'Da1gOtqkj21g5qNfqAOtdvu2ljgUip88PvIeMTb9', 'active', 'incorrect', '2020-01-07 08:41:16', '2020-01-07 08:41:16', '2020-01-07 08:41:16'),
(56, 27, NULL, '127.0.0.1', 'Qn390eDEjwfXsAvEJgd3T38Hodb7vOpuKNhCoXHk', 'active', 'incorrect', NULL, '2020-01-07 08:47:58', '2020-01-07 08:47:58'),
(57, 27, NULL, '127.0.0.1', 'sS8Y9tQ0GuVRta8j5ZIusuqQddKKYmug9Q0PAscY', 'active', 'incorrect', NULL, '2020-01-10 06:03:46', '2020-01-10 06:03:46');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `enable_2fa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_type` enum('email','sms','otp') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sms',
  `password` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_type` enum('admin','normal','company admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `current_database` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_token` text COLLATE utf8mb4_unicode_ci,
  `v_code` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `enable_2fa`, `verification_type`, `password`, `user_type`, `current_database`, `status`, `remember_token`, `otp_token`, `v_code`, `created_at`, `deleted_at`, `updated_at`) VALUES
(5, 'Admin Tier Data', 'admin@tierdata.co.ke', '0720482575', '1', 'sms', '$2y$10$kUGVmNsmPRy.XlgRv0seTuaPL/8smF2.RDe322fQlMJh52F3KcMKG', 'admin', 'cascadia_apartments_crm', 'active', '4NRvkd1NveS5XR9izwoVV4EOj1xG83eNpUbFLByuWPNkB7TaqNRbKmpyBk0K', 'eyJpdiI6IkJINndUdWorZ005SVZSNDdHZGVNcmc9PSIsInZhbHVlIjoiRFZCaWRFUnlEYlpPME02NkdreHhoRzBzMEJjYWZGOHJNckVwYm5kMVk3QT0iLCJtYWMiOiJkYzFlNTE2MzRjYjM1ZWVhNjE4OWI5NGRiODkwZGNjMTFjOWExMjNlMGUwN2U5NmY3MzA2ODcwNGQ5MGQ3NDVjIn0=', 7485, NULL, NULL, '2019-01-01 03:13:57');

-- --------------------------------------------------------

--
-- Table structure for table `user_accounts`
--

CREATE TABLE `user_accounts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_id` bigint(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_accounts`
--

INSERT INTO `user_accounts` (`id`, `user_id`, `company_id`) VALUES
(1, 27, 26),
(2, 42, 26),
(8, 27, 32);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_audits`
--
ALTER TABLE `login_audits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_accounts`
--
ALTER TABLE `user_accounts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `login_audits`
--
ALTER TABLE `login_audits`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
