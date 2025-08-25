-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 01, 2025 at 10:06 PM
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
-- Database: `accounting`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('Current Asset','Fixed Asset','Current Liability','Non-current Liability','Equity','Revenue','Cost of Revenue','Expense') NOT NULL,
  `code` varchar(255) NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `name`, `type`, `code`, `parent_id`, `created_at`, `updated_at`) VALUES
(13, 'Assets', 'Fixed Asset', '1', NULL, '2024-12-17 15:53:05', '2024-12-17 15:57:31'),
(14, 'Liabilities and Equity', 'Current Asset', '2', NULL, '2024-12-17 15:54:00', '2025-01-01 17:33:19'),
(15, 'revenue', 'Revenue', '4', NULL, '2024-12-17 15:54:41', '2025-01-01 17:42:04'),
(16, 'expense', 'Expense', '5', NULL, '2024-12-17 15:55:27', '2025-01-01 17:41:49'),
(18, 'Current assets', 'Current Asset', '11', 13, '2024-12-17 15:56:54', '2025-01-01 17:24:39'),
(22, 'sales', 'Revenue', '400000', 15, '2024-12-17 16:20:00', '2025-01-01 17:39:58'),
(23, 'costs of sales', 'Cost of Revenue', '500000', 16, '2024-12-17 16:21:10', '2025-01-01 17:43:11'),
(25, 'banks', 'Current Asset', '100100', 18, '2024-12-17 16:59:18', '2025-01-01 15:45:15'),
(28, 'customer', 'Current Asset', '100200', 18, '2024-12-21 15:34:48', '2025-01-01 15:46:42'),
(29, 'Supplier', 'Current Liability', '200000', 34, '2024-12-23 00:52:02', '2025-01-01 17:34:38'),
(31, 'Fixed Assets', 'Fixed Asset', '12', 13, '2025-01-01 16:24:14', '2025-01-01 16:24:14'),
(32, 'Land', 'Fixed Asset', '150100', 31, '2025-01-01 16:29:12', '2025-01-01 17:22:27'),
(33, 'Car', 'Fixed Asset', '160000', 31, '2025-01-01 16:44:51', '2025-01-01 16:44:51'),
(34, 'Current Liablitiies', 'Current Liability', '21', 14, '2025-01-01 16:52:42', '2025-01-01 17:25:20'),
(35, 'Equity', 'Equity', '3', 14, '2025-01-01 17:37:03', '2025-01-01 17:42:11'),
(36, 'Capital', 'Equity', '300000', 35, '2025-01-01 17:38:11', '2025-01-01 17:39:05'),
(37, 'General Expenses', 'Expense', '600000', 16, '2025-01-01 17:44:19', '2025-01-01 17:44:19'),
(38, 'Non-Current liabilities', 'Non-current Liability', '22', 14, '2025-01-01 17:52:58', '2025-01-01 17:52:58'),
(39, 'Loan', 'Non-current Liability', '290000', 38, '2025-01-01 17:54:16', '2025-01-01 17:54:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `accounts_code_unique` (`code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
