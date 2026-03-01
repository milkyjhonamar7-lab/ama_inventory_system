-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 01, 2026 at 06:49 AM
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
-- Database: `ama_inventory_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `birthdate` date NOT NULL,
  `role` varchar(20) NOT NULL,
  `date_access` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `firstname`, `lastname`, `birthdate`, `role`, `date_access`) VALUES
(2, 'hello1', '$2y$10$nARNl6ustz8dmeMayBtNE.KwvaRdrzzNGrE1Sq21q/UvQZJcyaRoe', 'hello1', 'world', '2020-02-11', 'admin', '2026-02-08'),
(3, 'secret', '$2y$10$qpd05pjHfbOmmR/wBrZL9uOOrwnC4rMGCLMHJNjYEuAfSOAXLtsWu', 'Milky', 'Jhon', '2026-02-20', 'encoder', '2026-02-08'),
(4, 'dad', '$2y$10$TCC/cZmvTDCo0nQDD69pquS75GbL0VL/jIs1JOeVrPZds9lrGf4ou', 'dad', 'ada', '2026-02-05', 'encoder', '2026-02-08'),
(9, 'de', '$2y$10$SuGIQdxXfTcAKICXlPKouezitLPKx5bznQkHo5xhLyUA55TuAYf0C', 'de', 'de', '2026-02-06', 'admin', '2026-02-08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
