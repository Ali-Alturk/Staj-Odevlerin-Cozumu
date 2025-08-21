-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Aug 21, 2025 at 07:45 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_19_063107_create_students_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('CdO4VMg6IlKKkECqNPputRyl0FW5Fo0mjpcaMFx0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNWNyb1JTb2gwNnl1cU5nRzdiVEgzNWk3VE1QZTVnbUI0UDA1VGZ6RSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdHVkZW50cz9wYWdlPTEiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1755754892);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `sid` int(10) UNSIGNED NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `birthplace` varchar(100) NOT NULL,
  `birthDate` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`sid`, `fname`, `lname`, `birthplace`, `birthDate`, `created_at`, `updated_at`) VALUES
(1, 'Emir', 'Polat', 'Istanbul', '1995-03-15', NULL, NULL),
(3, 'Ahmet', 'Yılmaz', 'İzmir', '1994-11-01', NULL, NULL),
(4, 'Selin', 'Çelik', 'Bursa', '1997-01-28', NULL, NULL),
(5, 'Mert', 'Demir', 'Antalya', '1998-05-10', NULL, NULL),
(6, 'Gizem', 'Şahin', 'Adana', '1993-09-03', NULL, NULL),
(7, 'Oğuz', 'Arslan', 'Konya', '1999-02-19', NULL, NULL),
(8, 'İrem', 'Aydın', 'Gaziantep', '1995-06-07', NULL, NULL),
(9, 'Deniz', 'Yıldırım', 'Mersin', '1996-10-25', NULL, NULL),
(10, 'Kerem', 'Öztürk', 'Kocaeli', '1997-04-12', NULL, NULL),
(11, 'Ece', 'Güler', 'Diyarbakır', '1994-08-30', NULL, NULL),
(12, 'Can', 'Kılıç', 'Samsun', '1998-12-05', NULL, NULL),
(13, 'Pınar', 'Aksoy', 'Kayseri', '1993-03-18', NULL, NULL),
(14, 'Fatih', 'Can', 'Eskişehir', '1999-07-01', NULL, NULL),
(15, 'Burcu', 'Yalçın', 'Denizli', '1995-11-14', NULL, NULL),
(16, 'Mehmet', 'Koç', 'Sakarya', '1996-02-28', NULL, NULL),
(17, 'Ayşe', 'Tunç', 'Tekirdağ', '1997-06-09', NULL, NULL),
(18, 'Ali', 'Avcı', 'Muğla', '1998-10-17', NULL, NULL),
(19, 'Hande', 'Kurt', 'Trabzon', '1994-01-23', NULL, NULL),
(20, 'Zeynep', 'Erdem', 'Ordu', '1999-05-08', NULL, NULL),
(21, 'Eren', 'Şimşek', 'Malatya', '1995-09-20', NULL, NULL),
(22, 'Yağmur', 'Demirel', 'Van', '1996-01-04', NULL, NULL),
(23, 'Cem', 'Özdemir', 'Erzurum', '1997-04-29', NULL, NULL),
(24, 'Nazlı', 'Yılmazer', 'Sivas', '1998-08-11', NULL, NULL),
(25, 'Utku', 'Kara', 'Giresun', '1994-12-26', NULL, NULL),
(26, 'Derya', 'Uysal', 'Amasya', '1999-03-02', NULL, NULL),
(27, 'Büşra', 'Akgül', 'Bolu', '1995-07-16', NULL, NULL),
(28, 'Kağan', 'Sönmez', 'Çorum', '1996-11-24', NULL, NULL),
(29, 'Meltem', 'Kaplan', 'Manisa', '1997-02-06', NULL, NULL),
(30, 'Hakan', 'Çoban', 'Afyonkarahisar', '1998-06-13', NULL, NULL),
(31, 'Naz', 'Aktaş', 'Kütahya', '1994-10-09', NULL, NULL),
(32, 'Caner', 'Ateş', 'Yozgat', '1999-02-25', NULL, NULL),
(33, 'Özlem', 'Yıldız', 'Edirne', '1995-06-01', NULL, NULL),
(34, 'Tolga', 'Güven', 'Çanakkale', '1996-09-18', NULL, NULL),
(35, 'Eylül', 'Öymen', 'Balıkesir', '1997-01-03', NULL, NULL),
(36, 'Koray', 'Deniz', 'Hatay', '1998-05-21', NULL, NULL),
(37, 'Damla', 'Parlak', 'Şanlıurfa', '1994-09-13', NULL, NULL),
(38, 'Umut', 'Demirci', 'Zonguldak', '1999-01-30', NULL, NULL),
(39, 'Seda', 'Aksu', 'Mardin', '1995-04-05', NULL, NULL),
(40, 'Arda', 'Çakır', 'Kars', '1996-08-23', NULL, NULL),
(41, 'Barış', 'Gökçe', 'Rize', '1997-12-09', NULL, NULL),
(42, 'Bahar', 'Polat', 'Bingöl', '1998-04-15', NULL, NULL),
(43, 'Tayfun', 'Ekinci', 'Ağrı', '1994-07-02', NULL, NULL),
(44, 'Fulya', 'Özkan', 'Siirt', '1999-11-28', NULL, NULL),
(45, 'Gürkan', 'Erdoğan', 'Bitlis', '1995-03-10', NULL, NULL),
(46, 'Melek', 'Korkmaz', 'Niğde', '1996-07-05', NULL, NULL),
(47, 'Onur', 'Şen', 'Kırşehir', '1997-11-22', NULL, NULL),
(48, 'Batu', 'Yüksel', 'Aksaray', '1998-03-08', NULL, NULL),
(49, 'Ege', 'Manav', 'Karaman', '1994-06-19', NULL, NULL),
(50, 'İrem', 'Korkmaz', 'Nevşehir', '1999-10-04', NULL, NULL),
(51, 'Mert', 'Yılmaz', 'İstanbul', '1995-03-15', NULL, NULL),
(52, 'Selin', 'Kaya', 'Ankara', '1996-07-22', NULL, NULL),
(53, 'Ahmet', 'Çelik', 'İzmir', '1994-11-01', NULL, NULL),
(54, 'Emir', 'Demir', 'Bursa', '1997-01-28', NULL, NULL),
(55, 'Aslı', 'Şahin', 'Antalya', '1998-05-10', NULL, NULL),
(56, 'Gizem', 'Arslan', 'Adana', '1993-09-03', NULL, NULL),
(57, 'Oğuz', 'Aydın', 'Konya', '1999-02-19', NULL, NULL),
(58, 'İrem', 'Yıldırım', 'Gaziantep', '1995-06-07', NULL, NULL),
(59, 'Deniz', 'Öztürk', 'Mersin', '1996-10-25', NULL, NULL),
(60, 'Kerem', 'Güler', 'Kocaeli', '1997-04-12', NULL, NULL),
(61, 'Ece', 'Kılıç', 'Diyarbakır', '1994-08-30', NULL, NULL),
(62, 'Can', 'Aksoy', 'Samsun', '1998-12-05', NULL, NULL),
(63, 'Pınar', 'Can', 'Kayseri', '1993-03-18', NULL, NULL),
(64, 'Fatih', 'Yalçın', 'Eskişehir', '1999-07-01', NULL, NULL),
(65, 'Burcu', 'Koç', 'Denizli', '1995-11-14', NULL, NULL),
(66, 'Mehmet', 'Tunç', 'Sakarya', '1996-02-28', NULL, NULL),
(67, 'Ayşe', 'Avcı', 'Tekirdağ', '1997-06-09', NULL, NULL),
(68, 'Ali', 'Kurt', 'Muğla', '1998-10-17', NULL, NULL),
(69, 'Hande', 'Erdem', 'Trabzon', '1994-01-23', NULL, NULL),
(70, 'Zeynep', 'Şimşek', 'Ordu', '1999-05-08', NULL, NULL),
(71, 'Eren', 'Demirel', 'Malatya', '1995-09-20', NULL, NULL),
(72, 'Yağmur', 'Özdemir', 'Van', '1996-01-04', NULL, NULL),
(73, 'Cem', 'Yılmazer', 'Erzurum', '1997-04-29', NULL, NULL),
(74, 'Nazlı', 'Kara', 'Sivas', '1998-08-11', NULL, NULL),
(75, 'Utku', 'Uysal', 'Giresun', '1994-12-26', NULL, NULL),
(76, 'Derya', 'Akgül', 'Amasya', '1999-03-02', NULL, NULL),
(77, 'Büşra', 'Sönmez', 'Bolu', '1995-07-16', NULL, NULL),
(78, 'Kağan', 'Kaplan', 'Çorum', '1996-11-24', NULL, NULL),
(79, 'Meltem', 'Çoban', 'Manisa', '1997-02-06', NULL, NULL),
(80, 'Hakan', 'Aktaş', 'Afyonkarahisar', '1998-06-13', NULL, NULL),
(81, 'Naz', 'Ateş', 'Kütahya', '1994-10-09', NULL, NULL),
(82, 'Caner', 'Yıldız', 'Yozgat', '1999-02-25', NULL, NULL),
(83, 'Özlem', 'Güven', 'Edirne', '1995-06-01', NULL, NULL),
(84, 'Tolga', 'Öymen', 'Çanakkale', '1996-09-18', NULL, NULL),
(85, 'Eylül', 'Deniz', 'Balıkesir', '1997-01-03', NULL, NULL),
(86, 'Koray', 'Parlak', 'Hatay', '1998-05-21', NULL, NULL),
(87, 'Damla', 'Demirci', 'Şanlıurfa', '1994-09-13', NULL, NULL),
(88, 'Umut', 'Aksu', 'Zonguldak', '1999-01-30', NULL, NULL),
(89, 'Seda', 'Çakır', 'Mardin', '1995-04-05', NULL, NULL),
(90, 'Arda', 'Gökçe', 'Kars', '1996-08-23', NULL, NULL),
(91, 'Barış', 'Ekinci', 'Rize', '1997-12-09', NULL, NULL),
(92, 'Bahar', 'Özkan', 'Bingöl', '1998-04-15', NULL, NULL),
(93, 'Tayfun', 'Erdoğan', 'Ağrı', '1994-07-02', NULL, NULL),
(94, 'Fulya', 'Korkmaz', 'Siirt', '1999-11-28', NULL, NULL),
(95, 'Gürkan', 'Şen', 'Bitlis', '1995-03-10', NULL, NULL),
(96, 'Melek', 'Yüksel', 'Niğde', '1996-07-05', NULL, NULL),
(97, 'Onur', 'Manav', 'Kırşehir', '1997-11-22', NULL, NULL),
(98, 'Batu', 'Korkmaz', 'Aksaray', '1998-03-08', NULL, NULL),
(99, 'Ege', 'Kaya', 'Karaman', '1994-06-19', NULL, NULL),
(100, 'İrem', 'Yılmaz', 'Nevşehir', '1999-10-04', NULL, NULL),
(102, 'Ali', 'Demir', 'Şam', '2012-12-12', '2025-08-21 02:32:05', '2025-08-21 02:34:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`sid`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `sid` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
