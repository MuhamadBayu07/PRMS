-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 13 Des 2026 pada 05.42
-- Versi server: 8.0.30
-- Versi PHP: 8.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `prms_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `downtime_categories`
--

CREATE TABLE `downtime_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `category_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `downtime_categories`
--

INSERT INTO `downtime_categories` (`id`, `category_type`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(2, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(3, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(4, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(5, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(6, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(7, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(8, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(9, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(10, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(11, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(12, 'WTP', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(13, 'PLANNED', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(14, 'PLANNED', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(15, 'PLANNED', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(16, 'PLANNED', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(17, 'PLANNED', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(18, 'PLANNED', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(19, 'PLANNED', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(20, 'PLANNED', 1, '2026-11-19 10:30:25', '2026-11-19 10:30:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `downtime_category_versions`
--

CREATE TABLE `downtime_category_versions` (
  `id` bigint UNSIGNED NOT NULL,
  `downtime_category_id` bigint UNSIGNED NOT NULL,
  `version_number` int UNSIGNED NOT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'min',
  `effective_at` datetime NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `downtime_category_versions`
--

INSERT INTO `downtime_category_versions` (`id`, `downtime_category_id`, `version_number`, `code`, `name`, `unit`, `effective_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'E1', 'SPD', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(2, 2, 1, 'E2', 'QCC', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(3, 3, 1, 'E3', 'Training', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(4, 4, 1, 'E4', 'STO', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(5, 5, 1, 'E5', 'Project', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(6, 6, 1, 'E6', 'No Kanban/ i no kanban', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(7, 7, 1, 'E7', 'Brifing tambahan/ mendadak', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(8, 8, 1, 'E8', 'Fire Drill', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(9, 9, 1, 'E9', 'Improvement', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(10, 10, 1, 'E10', 'Mati Listrik', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(11, 11, 1, 'E11', 'PM/Repair terencana', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(12, 12, 1, 'E12', 'Other (antistatic, 5S special, SP)', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(13, 13, 1, 'k1', '5S + 5 min talk', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(14, 14, 1, 'k2', 'QC CHECK', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(15, 15, 1, 'k3', 'Dandori (Change Over)', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(16, 16, 1, 'k4', 'Set up', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(17, 17, 1, 'k5', 'Machine Problem', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(18, 18, 1, 'k6', 'Quality Problem', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(19, 19, 1, 'k7', 'Material Problem', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25'),
(20, 20, 1, 'k8', 'Others', 'min', '2026-11-19 17:30:25', NULL, '2026-11-19 10:30:25', '2026-11-19 10:30:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `lines`
--

CREATE TABLE `lines` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `lines`
--

INSERT INTO `lines` (`id`, `code`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'AS-100', 'Assembly Line 100', 1, '2026-11-18 08:12:48', '2026-11-22 02:43:53'),
(2, 'AS-101', 'Assembly Line 101', 1, '2026-11-18 08:12:48', '2026-11-22 02:43:53'),
(3, 'AS-102', 'Assembly Line 102', 1, '2026-11-18 08:12:48', '2026-11-22 02:43:53'),
(4, 'AS-103', 'Assembly Line 103', 1, '2026-11-18 08:12:48', '2026-11-22 02:43:53'),
(5, 'AS-200', 'Assembly Line 200', 1, '2026-11-22 02:43:53', '2026-11-22 02:43:53'),
(6, 'AS-201', 'Assembly Line 201', 1, '2026-11-22 02:43:53', '2026-11-22 02:43:53'),
(7, 'AS-020', 'Assembly Line 020', 1, '2026-11-22 02:43:53', '2026-11-22 02:43:53'),
(8, 'AS-021', 'Assembly Line 021', 1, '2026-11-22 02:43:53', '2026-11-22 02:43:53'),
(9, 'AS-030', 'Assembly Line 030', 1, '2026-11-22 02:43:53', '2026-11-22 02:43:53'),
(10, 'CL-11', 'CL 11', 1, '2026-11-22 02:43:53', '2026-11-22 02:43:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_18_150100_create_lines_table', 2),
(5, '2026_11_18_151506_add_role_to_users_table', 3),
(6, '2026_11_19_110756_create_production_groups_table', 4),
(8, '2026_11_19_111741_create_production_months_table', 5),
(9, '2026_11_19_113704_create_production_month_versions_table', 6),
(10, '2026_11_19_114511_create_production_reports_table', 7),
(11, '2026_11_19_114858_create_downtime_categories_table', 8),
(12, '2026_11_19_115237_create_downtime_category_versions_table', 9),
(13, '2026_11_19_125534_create_production_report_downtimes_table', 10),
(14, '2026_11_20_142358_create_production_month_downtime_versions_table', 11),
(15, '2026_11_21_165245_update_production_reports_unique_shift_constraint', 12),
(16, '2026_11_22_122911_add_is_active_to_users_table', 13),
(17, '2026_11_22_123003_create_operator_permissions_table', 13);

-- --------------------------------------------------------

--
-- Struktur dari tabel `operator_permissions`
--

CREATE TABLE `operator_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `feature` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `operator_permissions`
--

INSERT INTO `operator_permissions` (`id`, `feature`, `is_enabled`, `created_at`, `updated_at`) VALUES
(1, 'dashboard', 1, '2026-11-22 05:31:58', '2026-12-12 22:28:00'),
(2, 'reports', 1, '2026-11-22 05:31:58', '2026-11-22 05:31:58'),
(3, 'history', 0, '2026-11-22 05:31:58', '2026-12-12 22:28:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `production_groups`
--

CREATE TABLE `production_groups` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `production_groups`
--

INSERT INTO `production_groups` (`id`, `code`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'A', 'Group A', 1, '2026-11-19 06:47:12', '2026-11-19 06:47:12'),
(2, 'B', 'Group B', 1, '2026-11-19 06:47:12', '2026-11-19 06:47:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `production_months`
--

CREATE TABLE `production_months` (
  `id` bigint UNSIGNED NOT NULL,
  `line_id` bigint UNSIGNED NOT NULL,
  `production_group_id` bigint UNSIGNED NOT NULL,
  `month` tinyint UNSIGNED NOT NULL,
  `year` smallint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `production_months`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `production_month_downtime_versions`
--

CREATE TABLE `production_month_downtime_versions` (
  `id` bigint UNSIGNED NOT NULL,
  `production_month_id` bigint UNSIGNED NOT NULL,
  `downtime_category_id` bigint UNSIGNED NOT NULL,
  `downtime_category_version_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `production_month_downtime_versions`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `production_month_versions`
--

CREATE TABLE `production_month_versions` (
  `id` bigint UNSIGNED NOT NULL,
  `production_month_id` bigint UNSIGNED NOT NULL,
  `version_number` int UNSIGNED NOT NULL,
  `previous_efficiency` decimal(8,4) DEFAULT NULL,
  `target_efficiency` decimal(8,4) NOT NULL,
  `cycle_time` decimal(10,2) NOT NULL,
  `effective_at` datetime NOT NULL,
  `change_reason` text COLLATE utf8mb4_unicode_ci,
  `is_current` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `production_month_versions`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `production_reports`
--

CREATE TABLE `production_reports` (
  `id` bigint UNSIGNED NOT NULL,
  `production_month_id` bigint UNSIGNED NOT NULL,
  `production_month_version_id` bigint UNSIGNED NOT NULL,
  `report_date` date NOT NULL,
  `shift` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `operator_count` int UNSIGNED NOT NULL,
  `actual_production` int UNSIGNED NOT NULL,
  `normal_work_hours` decimal(8,2) NOT NULL,
  `overtime_hours` decimal(8,2) NOT NULL,
  `bridging_hours` decimal(8,2) NOT NULL,
  `jp_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ldr_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spv_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `production_report_downtimes`
--

CREATE TABLE `production_report_downtimes` (
  `id` bigint UNSIGNED NOT NULL,
  `production_report_id` bigint UNSIGNED NOT NULL,
  `downtime_category_version_id` bigint UNSIGNED NOT NULL,
  `duration_minutes` decimal(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.0.1 Mobile/15E148 Safari/604.1', 'eyJfdG9rZW4iOiJIY0o1bzdtbzlHazNoekp3WExvWTVNZmNrMGZBYzJJbWk4SXRUbW1vIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9vZmZpY2Vycy1yZXNlbGxlci1leGFtaW5hdGlvbnMtdGFuay50cnljbG91ZGZsYXJlLmNvbVwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796480905),
('of2sEFS6L0v6qzPGwk3T3Flqnyi5ctvDlI6icOIG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIwRFdsdXdKU1liNEVxOE5xOE93YmNOckJQWEFIdkpTeHZENTVUNFlvIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1796483362),
('qYtxundMAiwLTH4FvV3gnNYS3XXTrSSAoryEwAfd', NULL, '2400:9800:179:3b68:55db:96cf:a6e6:a8af', 'WhatsApp/2.23.20.0', 'eyJfdG9rZW4iOiJaS0Y3ZzAzSENHZkg5NnVRcnFQdDkwRmtpajdMVXNKdVpaZ0F5VGE3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC92YXJpYXRpb24tbWFuYWdlcnMtY2lyY3VpdC1jaG9zZW4udHJ5Y2xvdWRmbGFyZS5jb21cL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1796483413),
('RfQVkvXEER7601xvDhSiDqc1lw1v9BBuXiUSm8od', NULL, '140.213.13.84', 'WhatsApp/2.23.20.0', 'eyJfdG9rZW4iOiJyM3pyWE03U0lmQ2xObEN1QUlvYmJ2a204bFhyY29WMVgwbk1NVVQyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9vZmZpY2Vycy1yZXNlbGxlci1leGFtaW5hdGlvbnMtdGFuay50cnljbG91ZGZsYXJlLmNvbVwvP3V0bV9zb3VyY2U9Y2hhdGdwdC5jb20iLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796480901),
('RKVg768IKKWqNnlr53qejsKvLw748KQCERfwVaza', NULL, '140.213.13.84', 'WhatsApp/2.23.20.0', 'eyJfdG9rZW4iOiI4S2VLb04zRTdaeGNzWVpqYWRPdDVDUk84RGdCcTRqYUxtRm8yWlRlIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9vZmZpY2Vycy1yZXNlbGxlci1leGFtaW5hdGlvbnMtdGFuay50cnljbG91ZGZsYXJlLmNvbVwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796480903),
('tHQKeTqjJNns3VjRDsGn34qwFMFWk1PkxGVEEtqk', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJyMm1LTHczUk1DaFBNb2VKOWJYT0dBeWI1Nno0VkpGaUNYQndGVnh4IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoyLCJwYXNzd29yZF9oYXNoX3dlYiI6IjVlNWNiMDZmNzM4ODQ0ZWNjNTI1MGI2YzlmYTk4MzA3Y2Q3ZGNhODY4OWZmYjJiZTMwNDU5N2NmNTY1NzhlMTMifQ==', 1797139744),
('y7OGxlvcZlK51kUkxgOCHLQ8Or2iMY5A3M09ClMs', 1, '2400:9800:10c:cad1:38fe:fc80:2013:7fa6', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.0.1 Mobile/15E148 Safari/604.1', 'eyJfdG9rZW4iOiJVWXhHZzRHNU5GbGpKNTV0WW9iZDVTNHVLcnoyVmxaeW5yN3FqVVVBIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC92YXJpYXRpb24tbWFuYWdlcnMtY2lyY3VpdC1jaG9zZW4udHJ5Y2xvdWRmbGFyZS5jb21cL3NldHRpbmdzIiwicm91dGUiOiJzZXR0aW5ncy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImQ5ZThhNjZlZTJlZGUwZDJmZjU4YWQ3MjNhNWNhMzIyMDhmYjczYzFkYTAyOGI3ODgwNTlkMWU1MTRiMWY1MWYifQ==', 1796484378);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'leader',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `downtime_categories`
--
ALTER TABLE `downtime_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `downtime_category_versions`
--
ALTER TABLE `downtime_category_versions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dcv_category_version_unique` (`downtime_category_id`,`version_number`),
  ADD KEY `downtime_category_versions_created_by_foreign` (`created_by`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lines`
--
ALTER TABLE `lines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lines_code_unique` (`code`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `operator_permissions`
--
ALTER TABLE `operator_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `operator_permissions_feature_unique` (`feature`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `production_groups`
--
ALTER TABLE `production_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_groups_code_unique` (`code`);

--
-- Indeks untuk tabel `production_months`
--
ALTER TABLE `production_months`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_months_period_unique` (`line_id`,`production_group_id`,`month`,`year`),
  ADD KEY `production_months_production_group_id_foreign` (`production_group_id`);

--
-- Indeks untuk tabel `production_month_downtime_versions`
--
ALTER TABLE `production_month_downtime_versions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pmdv_month_category_unique` (`production_month_id`,`downtime_category_id`),
  ADD KEY `production_month_downtime_versions_downtime_category_id_foreign` (`downtime_category_id`),
  ADD KEY `pmdv_category_version_fk` (`downtime_category_version_id`);

--
-- Indeks untuk tabel `production_month_versions`
--
ALTER TABLE `production_month_versions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_month_versions_number_unique` (`production_month_id`,`version_number`),
  ADD KEY `production_month_versions_created_by_foreign` (`created_by`);

--
-- Indeks untuk tabel `production_reports`
--
ALTER TABLE `production_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_reports_month_date_shift_unique` (`production_month_id`,`report_date`,`shift`),
  ADD KEY `production_reports_production_month_version_id_foreign` (`production_month_version_id`);

--
-- Indeks untuk tabel `production_report_downtimes`
--
ALTER TABLE `production_report_downtimes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `prd_report_category_unique` (`production_report_id`,`downtime_category_version_id`),
  ADD KEY `production_report_downtimes_downtime_category_version_id_foreign` (`downtime_category_version_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `downtime_categories`
--
ALTER TABLE `downtime_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `downtime_category_versions`
--
ALTER TABLE `downtime_category_versions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `lines`
--
ALTER TABLE `lines`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `operator_permissions`
--
ALTER TABLE `operator_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `production_groups`
--
ALTER TABLE `production_groups`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `production_months`
--
ALTER TABLE `production_months`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `production_month_downtime_versions`
--
ALTER TABLE `production_month_downtime_versions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT untuk tabel `production_month_versions`
--
ALTER TABLE `production_month_versions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `production_reports`
--
ALTER TABLE `production_reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT untuk tabel `production_report_downtimes`
--
ALTER TABLE `production_report_downtimes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=353;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `downtime_category_versions`
--
ALTER TABLE `downtime_category_versions`
  ADD CONSTRAINT `downtime_category_versions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `downtime_category_versions_downtime_category_id_foreign` FOREIGN KEY (`downtime_category_id`) REFERENCES `downtime_categories` (`id`) ON DELETE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `production_months`
--
ALTER TABLE `production_months`
  ADD CONSTRAINT `production_months_line_id_foreign` FOREIGN KEY (`line_id`) REFERENCES `lines` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `production_months_production_group_id_foreign` FOREIGN KEY (`production_group_id`) REFERENCES `production_groups` (`id`) ON DELETE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `production_month_downtime_versions`
--
ALTER TABLE `production_month_downtime_versions`
  ADD CONSTRAINT `pmdv_category_version_fk` FOREIGN KEY (`downtime_category_version_id`) REFERENCES `downtime_category_versions` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `production_month_downtime_versions_downtime_category_id_foreign` FOREIGN KEY (`downtime_category_id`) REFERENCES `downtime_categories` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `production_month_downtime_versions_production_month_id_foreign` FOREIGN KEY (`production_month_id`) REFERENCES `production_months` (`id`) ON DELETE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `production_month_versions`
--
ALTER TABLE `production_month_versions`
  ADD CONSTRAINT `production_month_versions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `production_month_versions_production_month_id_foreign` FOREIGN KEY (`production_month_id`) REFERENCES `production_months` (`id`) ON DELETE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `production_reports`
--
ALTER TABLE `production_reports`
  ADD CONSTRAINT `production_reports_production_month_id_foreign` FOREIGN KEY (`production_month_id`) REFERENCES `production_months` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `production_reports_production_month_version_id_foreign` FOREIGN KEY (`production_month_version_id`) REFERENCES `production_month_versions` (`id`) ON DELETE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `production_report_downtimes`
--
ALTER TABLE `production_report_downtimes`
  ADD CONSTRAINT `production_report_downtimes_downtime_category_version_id_foreign` FOREIGN KEY (`downtime_category_version_id`) REFERENCES `downtime_category_versions` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `production_report_downtimes_production_report_id_foreign` FOREIGN KEY (`production_report_id`) REFERENCES `production_reports` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
