-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2025 at 01:09 PM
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
-- Database: `g-trackerdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `added_students`
--

CREATE TABLE `added_students` (
  `id` int(11) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `school_id` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `added_students`
--

INSERT INTO `added_students` (`id`, `company_name`, `school_id`, `created_at`) VALUES
(36, 'GCT', '123', '2025-09-24 10:54:53'),
(37, 'GCT', '1234', '2025-09-24 10:54:54');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `school_id` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `login_time` time DEFAULT NULL,
  `logout_time` time DEFAULT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` int(11) NOT NULL,
  `school_id` varchar(50) NOT NULL,
  `supervisor_id` int(11) NOT NULL,
  `attendance` tinyint(4) NOT NULL CHECK (`attendance` between 1 and 10),
  `performance` tinyint(4) NOT NULL CHECK (`performance` between 1 and 10),
  `teamwork` tinyint(4) NOT NULL CHECK (`teamwork` between 1 and 10),
  `comments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `school` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `usertype` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `course` varchar(100) NOT NULL,
  `year` varchar(20) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `ojt_adviser` varchar(255) NOT NULL,
  `required_hours` int(11) NOT NULL,
  `school_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `school`, `password`, `usertype`, `email`, `course`, `year`, `company_name`, `ojt_adviser`, `required_hours`, `school_id`) VALUES
(224, 'qqq', 'qqq', '$2y$10$ZYwQ2Plm2xn5JLGV6AYN/eHx5UxrHsYww2PkDBywg4/J8pO3EVlci', 'supervisor', 'qqq@gmail.com', 'qqq', '1st Year', 'GCT', 'Nejar', 111, '111'),
(225, 'Christian Oberio', 'Garcia College of Technology', '$2y$10$bsLoCh4sR0r3OkFIF1MYE.gcJBWN13JRfePUqNjxUhoQFMhxKIORa', 'student', 'christianoberio123@gmail.com', 'BSIT', '4th Year', 'GCT', 'Kalbo Nejar', 100, '123'),
(226, 'Gracel Cawaling', 'GCT', '$2y$10$BZXivtlmND3.n5gQN6u9q.0mIovp3/uFaBS9zOI7OHGgRyBTZ/kTm', 'student', 'gracelcawaling@gmail.com', 'BSCS', '4th Year', 'Milagrosa Cemetery', 'Ma&#039;am Ruby', 6969, '1234'),
(227, 'qqq', 'qqq', '$2y$10$ZYwQ2Plm2xn5JLGV6AYN/eHx5UxrHsYww2PkDBywg4/J8pO3EVlci', 'admin', 'qqq@gmail.com', 'qqq', '1st Year', 'GCT', 'Nejar', 111, '112');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `added_students`
--
ALTER TABLE `added_students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_school_date` (`school_id`,`date`);

--
-- Indexes for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `school_id` (`school_id`),
  ADD KEY `supervisor_id` (`supervisor_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `school_id` (`school_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `added_students`
--
ALTER TABLE `added_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=228;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `evaluations_ibfk_1` FOREIGN KEY (`school_id`) REFERENCES `users` (`school_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluations_ibfk_2` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
