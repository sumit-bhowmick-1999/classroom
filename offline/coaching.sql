-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 17, 2026 at 01:24 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coaching`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` enum('P','A') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `date`, `status`) VALUES
(15, 5, '2026-03-17', 'P'),
(17, 3, '2026-03-17', 'P'),
(18, 4, '2026-03-17', 'P'),
(20, 2, '2026-03-17', 'P'),
(21, 1, '2026-03-17', 'P'),
(22, 5, '2026-03-18', 'A'),
(23, 2, '2026-03-18', 'A'),
(24, 3, '2026-03-18', 'A'),
(25, 4, '2026-03-18', 'A'),
(26, 1, '2026-03-18', 'A'),
(27, 5, '2026-03-19', 'P'),
(28, 1, '2026-03-19', 'A'),
(29, 3, '2026-03-19', 'P'),
(31, 4, '2026-03-19', 'P'),
(32, 5, '2026-03-16', 'P'),
(33, 1, '2026-03-16', 'P'),
(34, 3, '2026-03-16', 'A'),
(35, 2, '2026-03-16', 'P'),
(36, 4, '2026-03-16', 'P');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `created_at`) VALUES
(1, '7', '2026-03-16 06:00:31'),
(2, '8', '2026-03-16 06:00:44'),
(3, '9', '2026-03-16 06:38:34'),
(4, '10', '2026-03-16 08:01:06'),
(5, 'matH', '2026-03-17 07:14:16'),
(6, 'english', '2026-03-17 07:24:41'),
(7, 'history', '2026-03-17 12:17:12');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `month` char(7) NOT NULL,
  `status` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `student_id`, `month`, `status`) VALUES
(10, 2, '2026-03', 0),
(11, 4, '2026-03', 1),
(12, 5, '2026-02', 1),
(13, 1, '2026-02', 1),
(14, 4, '2026-02', 1),
(15, 3, '2026-02', 1),
(16, 2, '2026-02', 1),
(17, 5, '2026-03', 0),
(18, 1, '2026-03', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `class_id` int(11) DEFAULT NULL,
  `section_name` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `class_id`, `section_name`, `created_at`) VALUES
(1, 2, 'a', '2026-03-16 06:04:05'),
(2, 2, 'b', '2026-03-16 06:04:14'),
(3, 1, 'c', '2026-03-16 06:04:51'),
(4, 1, 'd', '2026-03-16 06:04:56'),
(5, 1, 'a', '2026-03-16 06:35:04'),
(6, 1, 'b', '2026-03-16 06:37:08'),
(11, 2, 'c', '2026-03-17 06:46:12'),
(15, 3, 'a', '2026-03-17 07:09:35'),
(16, 5, 'morning', '2026-03-17 07:15:39'),
(17, 7, 'morning', '2026-03-17 12:17:22'),
(18, 7, 'evening', '2026-03-17 12:17:28');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `guardian_name` varchar(100) DEFAULT NULL,
  `guardian_phone` varchar(20) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `phone`, `guardian_name`, `guardian_phone`, `class_id`, `section_id`, `created_at`) VALUES
(1, 'dipjoy das', '08902072138', 'yuvuraj singh', '7998082902', 2, 2, '2026-03-16 06:07:39'),
(2, 'Nibedita Mukherjee', '08902071234', 'chandi ganguly', '23421', 2, 2, '2026-03-17 07:34:40'),
(3, 'dsqw', '8902072138', 'weqrd', 'werf', 2, 2, '2026-03-17 07:40:06'),
(4, 'subrata bhuia', '7902072138', 'debashis bhuia', 'qwe', 2, 2, '2026-03-17 08:13:50'),
(5, 'basir', '7998082905', 'rakip', '7998082902', 2, 2, '2026-03-17 08:23:51'),
(6, 'tony', '7998082901', 'aro', '7998082903', 5, 16, '2026-03-17 08:31:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`student_id`,`date`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_name` (`class_name`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_month` (`student_id`,`month`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_section` (`class_id`,`section_name`),
  ADD UNIQUE KEY `class_id` (`class_id`,`section_name`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fees`
--
ALTER TABLE `fees`
  ADD CONSTRAINT `fees_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
