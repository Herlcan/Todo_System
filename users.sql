-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 16, 2026 at 03:52 AM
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
-- Database: `todo_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'Rhanz Aurea', 'rhanz@gmail.com', '$2y$10$1IztFgedAsCThFr.KFA/6uOwGoX5LqcnMnpgdBd3A0MUF32r3qe2G', '2026-01-15 14:04:04'),
(2, 'Rhanzki', 'rhanzki@gmail.com', '$2y$10$atEXPvT7gKMrtHjnaSNy5eu4kZiO1cv/zHsO.gNeWrzHmLDOZ0tfi', '2026-01-16 01:21:24'),
(3, 'Rhancel', 'rhancel@gmail.com', '12345678', '2026-01-16 01:39:03'),
(4, 'Evelyn', 'evelyn@gmail.com', '$2y$10$.ZLF0Qwacqf7MEtCrzvfdObiDmwpdIP/KafVy8bhUREXhasGbFupq', '2026-01-16 02:43:42'),
(5, 'Aubrey', 'aubrey@gmail.com', '$2y$10$L9DjeCtA5wq1XhdicahLnO3lXEmyL56qdf4Bv5BHVj45NLtH1OlF2', '2026-01-16 02:48:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
