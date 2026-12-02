-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 06:33 AM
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
-- Database: `restaurant_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `dish_name` varchar(150) DEFAULT NULL,
  `category` varchar(150) DEFAULT NULL,
  `food_type` varchar(150) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `available_date` date DEFAULT NULL,
  `description` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `dish_name`, `category`, `food_type`, `price`, `available_date`, `description`) VALUES
(1, 'Pizaarr', 'Fast-Food', 'Vegetarian', 120.00, '2026-12-15', 'Food'),
(2, 'Pav-Bhaji', 'Food', 'Vegetarian', 50.00, '2026-11-10', 'Food'),
(3, 'Roti', 'Food', 'Vegetarian', 10.00, '2026-08-05', 'Food'),
(4, 'Dal', 'Food', 'Vegetarian', 300.00, '2026-06-18', 'Food'),
(12, 'Rajma Chawal', 'Food', 'Vegetarian', 120.00, '2026-12-11', 'Food'),
(13, 'Roti', 'Food', 'Vegetarian', 120.00, '2026-12-11', 'Food'),
(14, 'Chawal', 'Food', 'Vegetarian', 120.00, '2026-12-11', 'Food'),
(15, 'Pizaa', 'Food', 'Vegetarian', 120.00, '2026-12-11', 'Food');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `mobile` int(11) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `Foodpreference` enum('Vegetarian','Non-vegetarian') DEFAULT NULL,
  `city` enum('Mumbai','Pune','Nashik') DEFAULT NULL,
  `address` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `mobile`, `dob`, `Foodpreference`, `city`, `address`) VALUES
(1, 'Tom', 'tom@gmail.com', '$2y$10$BCGZxNWAdDqUnD2YALyIfe1XNmK1AEmtCgeKGDqg.uuZMSMlKlITa', 123456789, '2026-12-02', 'Vegetarian', 'Mumbai', 'Kandivali');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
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
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
