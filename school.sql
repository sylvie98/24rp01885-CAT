-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 12:35 PM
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
-- Database: `school`
--

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `id` int(11) NOT NULL,
  `firstname` varchar(30) NOT NULL,
  `lastname` varchar(30) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `email` varchar(30) NOT NULL,
  `department` varchar(30) NOT NULL,
  `gross` decimal(10,3) NOT NULL,
  `net` decimal(10,3) NOT NULL,
  `deduction` decimal(10,3) NOT NULL,
  `degree_certificate` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`id`, `firstname`, `lastname`, `gender`, `phone`, `email`, `department`, `gross`, `net`, `deduction`, `degree_certificate`) VALUES
(1, 'sylvie', 'masengesho', 'female', '0793896810', 'sylviemasengesho5@gmail.com', 'it', 20000.000, 19000.000, 1000.000, NULL),
(3, 'olivie', 'masengesho', 'male', '0793896810', 'sylviemasengesho5@gmail.com', 'finance', 2000.000, 1000.000, 1000.000, NULL),
(4, 'oliva', 'uwiduhaye', 'female', '0793896810', 'deborah@gmail.com', 'it', 0.000, 0.000, 0.000, '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `firstname` varchar(30) NOT NULL,
  `lastname` varchar(30) NOT NULL,
  `profile_picture` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `firstname`, `lastname`, `profile_picture`) VALUES
(1, 'sly-b', '123', 'Masengesho', 'Sylvie', NULL),
(2, 'paul', '1234', 'iradukunda', 'char', NULL),
(3, 'mama', '1234', 'sylvie', 'masengesho', NULL),
(4, 'oliva', '123', 'uwiduhaye', 'esther', '68f789e61d9f6.jpg'),
(5, 'jojo', '1234', 'josian', 'nikuze', '68f89d276c683.jpg'),
(6, 'merci', '123', 'dieu', 'merci', '68f7902a78605.jpeg'),
(7, 'jack', '123', 'jackson', 'BIMENYIMANA', '68f89e8f171b3.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
