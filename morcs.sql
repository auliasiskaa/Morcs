-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 09, 2025 at 02:31 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `morcs`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2025_03_14_091738_create_tambah_masalah_table', 1),
(4, '2025_05_14_164730_create_users_table', 1),
(5, '2025_06_04_113627_create_sessions_table', 2),
(6, '2025_06_05_133356_add_profile_image_to_users_table', 3),
(7, '2025_06_06_043800_add_status_to_tambahmasalah_table', 4),
(8, '2025_06_06_142428_add_user_id_to_tambahmasalah_table', 5),
(9, '2025_06_07_071241_create_notifications_table', 6),
(10, '2025_06_07_092012_create_notifications_table', 7),
(12, '2025_06_07_094020_create_notifications_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `data` varchar(255) NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `notifiable_type`, `notifiable_id`, `type`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 3, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Bug\' telah diubah menjadi \'Diproses\'.\"}', '2025-06-07 08:12:56', '2025-06-07 05:41:26', '2025-06-07 08:12:56'),
(2, 'App\\Models\\User', 3, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Bug\' telah diubah menjadi \'Selesai\'.\"}', '2025-06-07 08:12:56', '2025-06-07 05:42:26', '2025-06-07 08:12:56'),
(3, 'App\\Models\\User', 3, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Bug\' telah diubah menjadi \'Diproses\'.\"}', '2025-06-07 08:12:56', '2025-06-07 06:07:44', '2025-06-07 08:12:56'),
(4, 'App\\Models\\User', 3, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Bug\' telah diubah menjadi \'Selesai\'.\"}', '2025-06-07 08:12:56', '2025-06-07 06:13:03', '2025-06-07 08:12:56'),
(5, 'App\\Models\\User', 3, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Revisi\' telah diubah menjadi \'Diproses\'.\"}', '2025-06-07 08:12:56', '2025-06-07 07:48:12', '2025-06-07 08:12:56'),
(6, 'App\\Models\\User', 3, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Bug\' telah diubah menjadi \'Diproses\'.\"}', '2025-06-07 08:12:56', '2025-06-07 08:06:38', '2025-06-07 08:12:56'),
(7, 'App\\Models\\User', 3, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Revisi\' telah diubah menjadi \'Diproses\'.\"}', '2025-06-08 03:08:33', '2025-06-08 00:25:08', '2025-06-08 03:08:33'),
(8, 'App\\Models\\User', 1, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Masalah baru ditambahkan: Revisi\"}', '2025-06-08 03:03:46', '2025-06-08 03:01:52', '2025-06-08 03:03:46'),
(9, 'App\\Models\\User', 3, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Revisi\' telah diubah menjadi \'Selesai\'.\"}', '2025-06-08 03:08:33', '2025-06-08 03:04:15', '2025-06-08 03:08:33'),
(10, 'App\\Models\\User', 1, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Masalah baru ditambahkan: Revisi\"}', '2025-06-08 03:47:07', '2025-06-08 03:11:52', '2025-06-08 03:47:07'),
(11, 'App\\Models\\User', 4, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Revisi\' telah diubah menjadi \'Diproses\'.\"}', '2025-06-08 03:46:56', '2025-06-08 03:23:56', '2025-06-08 03:46:56'),
(12, 'App\\Models\\User', 1, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Masalah baru ditambahkan: Revisi\"}', '2025-06-08 23:22:46', '2025-06-08 21:36:13', '2025-06-08 23:22:46'),
(13, 'App\\Models\\User', 3, 'App\\Notifications\\AdminUpdateNotification', '{\"message\":\"Masalah \'Revisi\' telah diupdate oleh admin. Status: Belum selesai\",\"start_date\":\"2025-06-10\",\"due_date\":\"2025-06-15\",\"status\":\"Belum selesai\"}', NULL, '2025-06-08 21:55:31', '2025-06-08 21:55:31'),
(14, 'App\\Models\\User', 3, 'App\\Notifications\\AdminUpdateNotification', '{\"message\":\"Masalah \'Revisi\' telah diupdate oleh admin. Status: Diproses\",\"start_date\":\"2025-06-10\",\"due_date\":\"2025-06-15\",\"status\":\"Diproses\"}', NULL, '2025-06-08 21:56:14', '2025-06-08 21:56:14'),
(15, 'App\\Models\\User', 3, 'App\\Notifications\\StatusUpdateNotification', '{\"message\":\"Status masalah \'Revisi\' telah diubah menjadi \'Selesai\'.\"}', NULL, '2025-06-08 21:58:28', '2025-06-08 21:58:28'),
(16, 'App\\Models\\User', 1, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Masalah baru ditambahkan: Revisi\"}', '2025-06-08 23:22:46', '2025-06-08 22:20:37', '2025-06-08 23:22:46'),
(17, 'App\\Models\\User', 3, 'App\\Notifications\\AdminUpdateNotification', '{\"message\":\"Masalah \'Revisi\' telah diupdate oleh admin. Status: Selesai\",\"start_date\":\"2025-06-09\",\"due_date\":\"2025-06-09\",\"status\":\"Selesai\"}', NULL, '2025-06-08 22:21:39', '2025-06-08 22:21:39'),
(18, 'App\\Models\\User', 3, 'App\\Notifications\\AdminUpdateNotification', '{\"message\":\"Masalah \'Bug\' telah diupdate oleh admin. Status: Diproses\",\"start_date\":\"2025-06-08\",\"due_date\":\"2025-06-12\",\"status\":\"Diproses\"}', NULL, '2025-06-08 22:22:59', '2025-06-08 22:22:59'),
(19, 'App\\Models\\User', 1, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Masalah baru ditambahkan: Revisi\"}', '2025-06-08 23:22:46', '2025-06-08 22:51:37', '2025-06-08 23:22:46'),
(20, 'App\\Models\\User', 3, 'App\\Notifications\\AdminUpdateNotification', '{\"message\":\"Masalah \'Revisi\' telah diupdate oleh admin. Status: Belum selesai\",\"start_date\":\"2025-06-10\",\"due_date\":\"2025-06-12\",\"status\":\"Belum selesai\"}', NULL, '2025-06-08 22:52:26', '2025-06-08 22:52:26'),
(21, 'App\\Models\\User', 1, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Masalah baru ditambahkan: Revisi\"}', '2025-06-08 23:22:46', '2025-06-08 22:57:25', '2025-06-08 23:22:46'),
(22, 'App\\Models\\User', 3, 'App\\Notifications\\AdminUpdateNotification', '{\"message\":\"Masalah \'Revisi\' telah diupdate oleh admin. Status: Belum selesai\",\"start_date\":\"2025-06-10\",\"due_date\":\"2025-06-13\",\"status\":\"Belum selesai\"}', NULL, '2025-06-08 22:59:22', '2025-06-08 22:59:22'),
(23, 'App\\Models\\User', 1, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Masalah baru ditambahkan: Bug\"}', '2025-06-08 23:22:46', '2025-06-08 23:02:40', '2025-06-08 23:22:46'),
(24, 'App\\Models\\User', 3, 'App\\Notifications\\AdminUpdateNotification', '{\"message\":\"Masalah \'Bug\' telah diupdate oleh admin. Status: Belum selesai\",\"start_date\":\"2025-06-12\",\"due_date\":\"2025-06-14\",\"status\":\"Belum selesai\"}', NULL, '2025-06-08 23:03:17', '2025-06-08 23:03:17'),
(25, 'App\\Models\\User', 3, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Tanggal mulai untuk masalah \'Bug\' telah ditetapkan pada 12\\/06\\/2025.\"}', NULL, '2025-06-08 23:03:17', '2025-06-08 23:03:17'),
(26, 'App\\Models\\User', 3, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Tanggal selesai untuk masalah \'Bug\' telah ditetapkan pada 14\\/06\\/2025.\"}', NULL, '2025-06-08 23:03:17', '2025-06-08 23:03:17'),
(27, 'App\\Models\\User', 1, 'App\\Notifications\\NewIssueNotification', '{\"message\":\"Proyek \'sarkowii\' - Masalah baru ditambahkan: Bug\"}', NULL, '2025-06-08 23:23:42', '2025-06-08 23:23:42');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('mv8j8eiorbvxFIQItZpwLGBHiGnkINGfiXctvH7i', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQmVxRFhRV1VBWjdMOEY3THR1QVBRa3pUUzAwYXFhcHFqRmNPU2hIOSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mzt9', 1749478722),
('quyC7lfNk9BNBVXoHlu57jighmc2U7amgwFYZnzJ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMG1DY04yUWIyMXlhOEM1RlhzdklyVDk4blQ1MjR4UlM3Wlk3NzJxdiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3Byb2pla2FkbWluIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9qZWthZG1pbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1749476580);

-- --------------------------------------------------------

--
-- Table structure for table `tambahmasalah`
--

CREATE TABLE `tambahmasalah` (
  `id` bigint UNSIGNED NOT NULL,
  `project` varchar(255) NOT NULL,
  `tracker` varchar(255) NOT NULL,
  `submission_date` date DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `description` longtext,
  `images` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Belum selesai',
  `user_id` bigint UNSIGNED NOT NULL,
  `prioritas` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tambahmasalah`
--

INSERT INTO `tambahmasalah` (`id`, `project`, `tracker`, `submission_date`, `start_date`, `due_date`, `description`, `images`, `created_at`, `updated_at`, `status`, `user_id`, `prioritas`) VALUES
(19, 'sarkowii', 'Revisi', '2025-06-09', '2025-06-10', '2025-06-15', '<p>mkdmdnsmd baryu</p>', '[\"uploads/pZVlaNJj1bg7nZghxr3MzuwDHSlQoHZGTv3v5MP5.jpg\", \"uploads/lQi5B3HZoXPN1a3G9hodlHXCoGqV5aSqvjdKJqCk.png\"]', '2025-06-08 21:36:13', '2025-06-08 21:58:28', 'Selesai', 3, NULL),
(20, 'sarkowii', 'Revisi', '2025-06-09', '2025-06-09', '2025-06-09', '<p>dbnsdbsndbsnd</p>', '[\"uploads/ho0evURGWNyet8nKtHglH1QvltpOffcCsA0FFOYQ.png\"]', '2025-06-08 22:20:37', '2025-06-08 22:21:39', 'Selesai', 3, NULL),
(21, 'sarkowii', 'Revisi', '2025-06-09', '2025-06-10', '2025-06-12', '<p>cdcxc</p>', '[\"uploads/2JpELOm8zCdGcJEWKVkwMldZ8ZJiVRBjWvwU4YPD.png\"]', '2025-06-08 22:51:37', '2025-06-08 22:52:26', 'Belum selesai', 3, NULL),
(22, 'sarkowii', 'Revisi', '2025-06-09', '2025-06-10', '2025-06-13', '<p>dsdsds</p>', '[\"uploads/fi8QaNb711t2MEuEaHZPqb77orjlVv1bRK0wTvOX.png\"]', '2025-06-08 22:57:25', '2025-06-08 22:59:22', 'Belum selesai', 3, NULL),
(23, 'sarkowii', 'Bug', '2025-06-09', '2025-06-12', '2025-06-14', '<p>mdfndfdmfn</p>', '[\"uploads/HJHWsH3RhBxn4S5Dl3js8XcHDs3sjDMyk1Zp0I03.png\"]', '2025-06-08 23:02:40', '2025-06-08 23:03:17', 'Belum selesai', 3, NULL),
(24, 'sarkowii', 'Bug', '2025-06-09', NULL, NULL, '<p>koojfoj</p>', '[\"uploads/DfWMqPNyG5ZIg9pZo63lcm96yaxlMl4f5UzzBr9c.png\"]', '2025-06-08 23:23:42', '2025-06-08 23:23:42', 'Belum selesai', 3, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'admin',
  `profile_image` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `profile_image`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin123@gmail.com', '$2y$12$JEIjP5TfoLvruOFEJ2Xk4OkWrkL7E1UIvE0G5cmPCcVuwos07aP6C', 'admin', '1749182056_1.png', NULL, '2025-06-04 04:38:01', '2025-06-08 03:21:41'),
(3, 'sarkowii', 'owi@gmail.com', '$2y$12$7y66ePXvijY5iiako8fMsudkNXhOZwn99G9/p0YtadLSmd1XxlyIS', 'user', '1749131852_3.jpg', NULL, '2025-06-04 04:42:11', '2025-06-08 03:16:59'),
(4, 'nopall', 'nopal@gmail.com', '$2y$12$GJzJGBR26B3ANDMjYsCsoeV/ioJhPsNl9xBQcuz2fhJpHwL.i.E.K', 'user', NULL, NULL, '2025-06-05 22:21:18', '2025-06-05 22:24:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tambahmasalah`
--
ALTER TABLE `tambahmasalah`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tambahmasalah_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tambahmasalah`
--
ALTER TABLE `tambahmasalah`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tambahmasalah`
--
ALTER TABLE `tambahmasalah`
  ADD CONSTRAINT `tambahmasalah_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
