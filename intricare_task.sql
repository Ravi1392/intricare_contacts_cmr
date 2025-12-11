-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 06:16 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `intricare_task`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `profile_file` varchar(255) DEFAULT NULL,
  `additional_file` varchar(255) DEFAULT NULL,
  `is_merged` tinyint(1) NOT NULL DEFAULT 0,
  `merged_to_contact_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `gender`, `profile_file`, `additional_file`, `is_merged`, `merged_to_contact_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Ravindra', 'male', '1765387806_6939ae1e0e893.webp', '1765387806_6939ae1e17168.pdf', 1, 3, '2025-12-10 12:00:06', '2025-12-10 12:05:53', NULL),
(2, 'Shital', 'female', NULL, NULL, 1, 1, '2025-12-10 12:01:43', '2025-12-10 12:03:49', NULL),
(3, 'Suresh', 'male', NULL, NULL, 1, 5, '2025-12-10 12:03:22', '2025-12-10 13:44:15', NULL),
(4, 'haresh', 'male', NULL, NULL, 1, 3, '2025-12-10 12:21:09', '2025-12-10 12:22:05', NULL),
(5, 'kajal', 'female', NULL, NULL, 0, NULL, '2025-12-10 13:39:33', '2025-12-10 13:45:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_emails`
--

CREATE TABLE `contact_emails` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `contact_id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_emails`
--

INSERT INTO `contact_emails` (`id`, `contact_id`, `email`, `is_primary`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'xyz@gmail.com', 1, '2025-12-10 12:00:07', '2025-12-10 12:05:53', '2025-12-10 12:05:53'),
(2, 2, 'xyz@gmail.com', 1, '2025-12-10 12:01:43', '2025-12-10 12:03:49', '2025-12-10 12:03:49'),
(3, 5, 'xyz@gmail.com', 0, '2025-12-10 12:03:22', '2025-12-10 13:45:03', NULL),
(4, 5, 'pravis1392@gmail.com', 0, '2025-12-10 12:21:09', '2025-12-10 13:45:03', NULL),
(5, 5, 'xx@xx.com', 1, '2025-12-10 13:39:33', '2025-12-10 13:45:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_phones`
--

CREATE TABLE `contact_phones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `contact_id` bigint(20) UNSIGNED NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_phones`
--

INSERT INTO `contact_phones` (`id`, `contact_id`, `phone_number`, `is_primary`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '7770073120', 1, '2025-12-10 12:00:07', '2025-12-10 12:05:53', '2025-12-10 12:05:53'),
(2, 2, '7770073120', 1, '2025-12-10 12:01:43', '2025-12-10 12:03:49', '2025-12-10 12:03:49'),
(3, 3, '7770073120', 1, '2025-12-10 12:03:22', '2025-12-10 13:44:14', '2025-12-10 13:44:14'),
(4, 5, '7770073121', 0, '2025-12-10 12:21:09', '2025-12-10 13:45:03', NULL),
(5, 5, '7770073120', 1, '2025-12-10 13:39:34', '2025-12-10 13:45:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `custom_fields`
--

CREATE TABLE `custom_fields` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `field_name` varchar(255) NOT NULL,
  `field_name_slug` varchar(255) NOT NULL,
  `field_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `custom_fields`
--

INSERT INTO `custom_fields` (`id`, `field_name`, `field_name_slug`, `field_type`, `created_at`, `updated_at`, `deleted_at`) VALUES
(21, 'Company Name 1', 'company_name_1_text', 'text', '2025-12-10 12:00:07', '2025-12-10 12:00:07', NULL),
(22, 'Birthdate', 'birthdate_date', 'date', '2025-12-10 12:00:07', '2025-12-10 12:00:07', NULL),
(23, 'Company Name', 'company_name_text', 'text', '2025-12-10 12:01:44', '2025-12-10 12:01:44', NULL),
(24, 'Chirag', 'chirag_text', 'text', '2025-12-10 12:01:44', '2025-12-10 12:01:44', NULL),
(25, 'Birthdate', 'birthdate_text', 'text', '2025-12-10 12:03:23', '2025-12-10 12:03:23', NULL),
(26, 'Company Name 1', 'company_name_1_date', 'date', '2025-12-10 12:03:23', '2025-12-10 12:03:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `custom_field_values`
--

CREATE TABLE `custom_field_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `contact_id` bigint(20) UNSIGNED NOT NULL,
  `custom_field_id` bigint(20) UNSIGNED NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `custom_field_values`
--

INSERT INTO `custom_field_values` (`id`, `contact_id`, `custom_field_id`, `value`, `created_at`, `updated_at`, `deleted_at`) VALUES
(21, 5, 21, 'good morning1', '2025-12-10 12:00:07', '2025-12-10 13:45:03', NULL),
(22, 5, 22, '2025-12-01', '2025-12-10 12:00:07', '2025-12-10 13:45:03', NULL),
(23, 2, 21, 'good morning1', '2025-12-10 12:01:44', '2025-12-10 12:03:48', '2025-12-10 12:03:48'),
(24, 2, 22, '2025-12-01', '2025-12-10 12:01:44', '2025-12-10 12:03:48', '2025-12-10 12:03:48'),
(25, 3, 23, 'Gm', '2025-12-10 12:01:44', '2025-12-10 13:44:14', '2025-12-10 13:44:14'),
(26, 5, 24, 'Intricare', '2025-12-10 12:01:44', '2025-12-10 13:45:03', NULL),
(27, 5, 25, 'Gm', '2025-12-10 12:03:23', '2025-12-10 13:45:03', NULL),
(28, 5, 26, '2025-12-01', '2025-12-10 12:03:23', '2025-12-10 13:45:03', NULL),
(29, 4, 22, '2025-12-07', '2025-12-10 12:21:09', '2025-12-10 12:22:05', '2025-12-10 12:22:05'),
(30, 5, 23, 'Kajal', '2025-12-10 13:39:34', '2025-12-10 13:45:03', NULL);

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
-- Table structure for table `merged_contacts`
--

CREATE TABLE `merged_contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `master_contact_id` bigint(20) UNSIGNED NOT NULL,
  `merged_contact_id` bigint(20) UNSIGNED NOT NULL,
  `secondary_data_retained` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Secondary contact data that was overridden or preserved for history.' CHECK (json_valid(`secondary_data_retained`)),
  `merged_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `merged_contacts`
--

INSERT INTO `merged_contacts` (`id`, `master_contact_id`, `merged_contact_id`, `secondary_data_retained`, `merged_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, '{\"standard_fields_before_merge\":{\"id\":2,\"name\":\"Shital\",\"gender\":\"female\",\"profile_file\":null,\"additional_file\":null,\"is_merged\":0,\"merged_to_contact_id\":null,\"created_at\":\"2025-12-10T17:31:43.000000Z\",\"updated_at\":\"2025-12-10T17:31:43.000000Z\",\"deleted_at\":null,\"emails\":[{\"id\":2,\"contact_id\":2,\"email\":\"xyz@gmail.com\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:31:43.000000Z\",\"updated_at\":\"2025-12-10T17:31:43.000000Z\",\"deleted_at\":null}],\"phones\":[{\"id\":2,\"contact_id\":2,\"phone_number\":\"7770073120\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:31:43.000000Z\",\"updated_at\":\"2025-12-10T17:31:43.000000Z\",\"deleted_at\":null}],\"custom_fields\":[{\"id\":21,\"field_name\":\"Company Name 1\",\"field_name_slug\":\"company_name_1_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":2},{\"id\":22,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":2},{\"id\":23,\"field_name\":\"Company Name\",\"field_name_slug\":\"company_name_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":2},{\"id\":24,\"field_name\":\"Chirag\",\"field_name_slug\":\"chirag_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":2}]},\"emails_before_merge\":[{\"id\":2,\"contact_id\":2,\"email\":\"xyz@gmail.com\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:31:43.000000Z\",\"updated_at\":\"2025-12-10T17:31:43.000000Z\",\"deleted_at\":null}],\"phones_before_merge\":[{\"id\":2,\"contact_id\":2,\"phone_number\":\"7770073120\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:31:43.000000Z\",\"updated_at\":\"2025-12-10T17:31:43.000000Z\",\"deleted_at\":null}],\"custom_fields_before_merge\":[{\"id\":21,\"field_name\":\"Company Name 1\",\"field_name_slug\":\"company_name_1_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":2},{\"id\":22,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":2},{\"id\":23,\"field_name\":\"Company Name\",\"field_name_slug\":\"company_name_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":2},{\"id\":24,\"field_name\":\"Chirag\",\"field_name_slug\":\"chirag_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":2}]}', '2025-12-10 17:33:49', '2025-12-10 12:03:49', '2025-12-10 12:03:49', NULL),
(2, 3, 1, '{\"standard_fields_before_merge\":{\"id\":1,\"name\":\"Ravindra\",\"gender\":\"male\",\"profile_file\":\"1765387806_6939ae1e0e893.webp\",\"additional_file\":\"1765387806_6939ae1e17168.pdf\",\"is_merged\":0,\"merged_to_contact_id\":null,\"created_at\":\"2025-12-10T17:30:06.000000Z\",\"updated_at\":\"2025-12-10T17:30:06.000000Z\",\"deleted_at\":null,\"emails\":[{\"id\":1,\"contact_id\":1,\"email\":\"xyz@gmail.com\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null}],\"phones\":[{\"id\":1,\"contact_id\":1,\"phone_number\":\"7770073120\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null}],\"custom_fields\":[{\"id\":21,\"field_name\":\"Company Name 1\",\"field_name_slug\":\"company_name_1_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":1},{\"id\":22,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":1},{\"id\":23,\"field_name\":\"Company Name\",\"field_name_slug\":\"company_name_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":1},{\"id\":24,\"field_name\":\"Chirag\",\"field_name_slug\":\"chirag_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":1}]},\"emails_before_merge\":[{\"id\":1,\"contact_id\":1,\"email\":\"xyz@gmail.com\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null}],\"phones_before_merge\":[{\"id\":1,\"contact_id\":1,\"phone_number\":\"7770073120\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null}],\"custom_fields_before_merge\":[{\"id\":21,\"field_name\":\"Company Name 1\",\"field_name_slug\":\"company_name_1_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":1},{\"id\":22,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":1},{\"id\":23,\"field_name\":\"Company Name\",\"field_name_slug\":\"company_name_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":1},{\"id\":24,\"field_name\":\"Chirag\",\"field_name_slug\":\"chirag_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":1}]}', '2025-12-10 17:35:53', '2025-12-10 12:05:53', '2025-12-10 12:05:53', NULL),
(3, 3, 4, '{\"standard_fields_before_merge\":{\"id\":4,\"name\":\"haresh\",\"gender\":\"male\",\"profile_file\":null,\"additional_file\":null,\"is_merged\":0,\"merged_to_contact_id\":null,\"created_at\":\"2025-12-10T17:51:09.000000Z\",\"updated_at\":\"2025-12-10T17:51:09.000000Z\",\"deleted_at\":null,\"emails\":[{\"id\":4,\"contact_id\":4,\"email\":\"pravis1392@gmail.com\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:51:09.000000Z\",\"updated_at\":\"2025-12-10T17:51:09.000000Z\",\"deleted_at\":null}],\"phones\":[{\"id\":4,\"contact_id\":4,\"phone_number\":\"7770073121\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:51:09.000000Z\",\"updated_at\":\"2025-12-10T17:51:09.000000Z\",\"deleted_at\":null}],\"custom_fields\":[{\"id\":22,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":4}]},\"emails_before_merge\":[{\"id\":4,\"contact_id\":4,\"email\":\"pravis1392@gmail.com\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:51:09.000000Z\",\"updated_at\":\"2025-12-10T17:51:09.000000Z\",\"deleted_at\":null}],\"phones_before_merge\":[{\"id\":4,\"contact_id\":4,\"phone_number\":\"7770073121\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:51:09.000000Z\",\"updated_at\":\"2025-12-10T17:51:09.000000Z\",\"deleted_at\":null}],\"custom_fields_before_merge\":[{\"id\":22,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":4}]}', '2025-12-10 17:52:05', '2025-12-10 12:22:05', '2025-12-10 12:22:05', NULL),
(4, 5, 3, '{\"standard_fields_before_merge\":{\"id\":3,\"name\":\"Suresh\",\"gender\":\"male\",\"profile_file\":null,\"additional_file\":null,\"is_merged\":0,\"merged_to_contact_id\":null,\"created_at\":\"2025-12-10T17:33:22.000000Z\",\"updated_at\":\"2025-12-10T17:33:22.000000Z\",\"deleted_at\":null,\"emails\":[{\"id\":3,\"contact_id\":3,\"email\":\"xyz@gmail.com\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:33:22.000000Z\",\"updated_at\":\"2025-12-10T17:33:22.000000Z\",\"deleted_at\":null},{\"id\":4,\"contact_id\":3,\"email\":\"pravis1392@gmail.com\",\"is_primary\":0,\"created_at\":\"2025-12-10T17:51:09.000000Z\",\"updated_at\":\"2025-12-10T17:52:05.000000Z\",\"deleted_at\":null}],\"phones\":[{\"id\":3,\"contact_id\":3,\"phone_number\":\"7770073120\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:33:22.000000Z\",\"updated_at\":\"2025-12-10T17:33:22.000000Z\",\"deleted_at\":null},{\"id\":4,\"contact_id\":3,\"phone_number\":\"7770073121\",\"is_primary\":0,\"created_at\":\"2025-12-10T17:51:09.000000Z\",\"updated_at\":\"2025-12-10T17:52:05.000000Z\",\"deleted_at\":null}],\"custom_fields\":[{\"id\":21,\"field_name\":\"Company Name 1\",\"field_name_slug\":\"company_name_1_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":22,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":23,\"field_name\":\"Company Name\",\"field_name_slug\":\"company_name_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":24,\"field_name\":\"Chirag\",\"field_name_slug\":\"chirag_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":25,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:33:23.000000Z\",\"updated_at\":\"2025-12-10T17:33:23.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":26,\"field_name\":\"Company Name 1\",\"field_name_slug\":\"company_name_1_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:33:23.000000Z\",\"updated_at\":\"2025-12-10T17:33:23.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3}]},\"emails_before_merge\":[{\"id\":3,\"contact_id\":3,\"email\":\"xyz@gmail.com\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:33:22.000000Z\",\"updated_at\":\"2025-12-10T17:33:22.000000Z\",\"deleted_at\":null},{\"id\":4,\"contact_id\":3,\"email\":\"pravis1392@gmail.com\",\"is_primary\":0,\"created_at\":\"2025-12-10T17:51:09.000000Z\",\"updated_at\":\"2025-12-10T17:52:05.000000Z\",\"deleted_at\":null}],\"phones_before_merge\":[{\"id\":3,\"contact_id\":3,\"phone_number\":\"7770073120\",\"is_primary\":1,\"created_at\":\"2025-12-10T17:33:22.000000Z\",\"updated_at\":\"2025-12-10T17:33:22.000000Z\",\"deleted_at\":null},{\"id\":4,\"contact_id\":3,\"phone_number\":\"7770073121\",\"is_primary\":0,\"created_at\":\"2025-12-10T17:51:09.000000Z\",\"updated_at\":\"2025-12-10T17:52:05.000000Z\",\"deleted_at\":null}],\"custom_fields_before_merge\":[{\"id\":21,\"field_name\":\"Company Name 1\",\"field_name_slug\":\"company_name_1_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":22,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:30:07.000000Z\",\"updated_at\":\"2025-12-10T17:30:07.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":23,\"field_name\":\"Company Name\",\"field_name_slug\":\"company_name_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":24,\"field_name\":\"Chirag\",\"field_name_slug\":\"chirag_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:31:44.000000Z\",\"updated_at\":\"2025-12-10T17:31:44.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":25,\"field_name\":\"Birthdate\",\"field_name_slug\":\"birthdate_text\",\"field_type\":\"text\",\"created_at\":\"2025-12-10T17:33:23.000000Z\",\"updated_at\":\"2025-12-10T17:33:23.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3},{\"id\":26,\"field_name\":\"Company Name 1\",\"field_name_slug\":\"company_name_1_date\",\"field_type\":\"date\",\"created_at\":\"2025-12-10T17:33:23.000000Z\",\"updated_at\":\"2025-12-10T17:33:23.000000Z\",\"deleted_at\":null,\"laravel_through_key\":3}]}', '2025-12-10 19:14:14', '2025-12-10 13:44:14', '2025-12-10 13:44:14', NULL);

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_12_09_154313_create_contacts_table', 1),
(6, '2025_12_09_154341_create_contact_emails_table', 1),
(7, '2025_12_09_154402_create_contact_phones_table', 1),
(8, '2025_12_09_154523_create_custom_fields_table', 1),
(9, '2025_12_09_154545_create_custom_field_values_table', 1),
(10, '2025_12_09_154605_create_merged_contacts_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_merged_to_contact_id_foreign` (`merged_to_contact_id`);

--
-- Indexes for table `contact_emails`
--
ALTER TABLE `contact_emails`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_emails_contact_id_foreign` (`contact_id`);

--
-- Indexes for table `contact_phones`
--
ALTER TABLE `contact_phones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_phones_contact_id_foreign` (`contact_id`);

--
-- Indexes for table `custom_fields`
--
ALTER TABLE `custom_fields`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `custom_fields_field_name_slug_unique` (`field_name_slug`);

--
-- Indexes for table `custom_field_values`
--
ALTER TABLE `custom_field_values`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `custom_field_values_contact_id_custom_field_id_unique` (`contact_id`,`custom_field_id`),
  ADD KEY `custom_field_values_custom_field_id_foreign` (`custom_field_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `merged_contacts`
--
ALTER TABLE `merged_contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `merged_contacts_merged_contact_id_unique` (`merged_contact_id`),
  ADD KEY `merged_contacts_master_contact_id_foreign` (`master_contact_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_emails`
--
ALTER TABLE `contact_emails`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_phones`
--
ALTER TABLE `contact_phones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `custom_fields`
--
ALTER TABLE `custom_fields`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `custom_field_values`
--
ALTER TABLE `custom_field_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `merged_contacts`
--
ALTER TABLE `merged_contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_merged_to_contact_id_foreign` FOREIGN KEY (`merged_to_contact_id`) REFERENCES `contacts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contact_emails`
--
ALTER TABLE `contact_emails`
  ADD CONSTRAINT `contact_emails_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_phones`
--
ALTER TABLE `contact_phones`
  ADD CONSTRAINT `contact_phones_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `custom_field_values`
--
ALTER TABLE `custom_field_values`
  ADD CONSTRAINT `custom_field_values_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `custom_field_values_custom_field_id_foreign` FOREIGN KEY (`custom_field_id`) REFERENCES `custom_fields` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `merged_contacts`
--
ALTER TABLE `merged_contacts`
  ADD CONSTRAINT `merged_contacts_master_contact_id_foreign` FOREIGN KEY (`master_contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `merged_contacts_merged_contact_id_foreign` FOREIGN KEY (`merged_contact_id`) REFERENCES `contacts` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
