-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 02:44 AM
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
-- Database: `game_kripto`
--

-- --------------------------------------------------------

--
-- Table structure for table `progress_game`
--

CREATE TABLE `progress_game` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `level` int(11) DEFAULT 1,
  `score` int(11) DEFAULT 0,
  `hint_used` tinyint(1) DEFAULT 0,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress_game`
--

INSERT INTO `progress_game` (`id`, `user_id`, `level`, `score`, `hint_used`, `updated_at`) VALUES
(1, 1, 1, 0, 0, '2025-10-20 08:58:50'),
(2, 2, 1, 0, 0, '2025-10-20 09:25:51'),
(3, 3, 1, 0, 0, '2025-10-20 09:56:38'),
(4, 4, 1, 0, 0, '2025-10-20 10:09:40'),
(5, 5, 1, 0, 0, '2025-10-20 10:14:07'),
(6, 6, 1, 0, 0, '2025-10-20 10:18:54'),
(7, 7, 1, 0, 0, '2025-10-21 19:02:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$gcd1.rVts0yPehvW5o5LyeWjN2T3H1EGok2Pz4dskqOn4L9J9K6S6', '2025-10-20 08:58:50'),
(2, 'bima', '$2y$10$Y2VikLXNtsKZ1JziBS5M/e304/BdZ6bsA5KRL3rpRhDU/l1C..cM.', '2025-10-20 09:25:51'),
(3, 'ghani', '$2y$10$j2b9xwF1LsZw/f7sdepkUen.zv8s2ylBA9FwWgywkPN3TaVAtmhbC', '2025-10-20 09:56:38'),
(4, 'bobo', '$2y$10$pRQGulASGObqOjPppxk0zO8sdkVs6iRU48TW0g/psPaGmPkv3EgJ.', '2025-10-20 10:09:40'),
(5, 'lala', '$2y$10$HVPd8vIrx/3w6AegaMPySeYRhGe4E9YdPCCzk6K1VD1tw1j.mpGZG', '2025-10-20 10:14:07'),
(6, 'midi', '$2y$10$LCy/niNOnF4SEyxbXTQaDOAyT1lexWvy53MobDx1RbuddkT9fMqbG', '2025-10-20 10:18:54'),
(7, 'bayu', '$2y$10$cTJuwGMJoxHaTVMaBkBeMu6ImBw5KH6hod.H1doTVgPTsuYrnO16S', '2025-10-21 18:11:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `progress_game`
--
ALTER TABLE `progress_game`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `progress_game`
--
ALTER TABLE `progress_game`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `progress_game`
--
ALTER TABLE `progress_game`
  ADD CONSTRAINT `progress_game_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
