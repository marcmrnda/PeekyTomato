-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2025 at 08:02 AM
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
-- Database: `finale`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `created_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `imagePost` varchar(255) NOT NULL,
  `post_desc` varchar(255) NOT NULL,
  `created_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `user_id`, `imagePost`, `post_desc`, `created_time`) VALUES
(1, 1, 'uploads/6831b74eddc785.52752143.png', 'may sakit to! guys gagii!!', '2025-05-24 20:10:54'),
(2, 1, 'uploads/6831b77abde829.36556799.png', 'malala na to guys! huhu', '2025-05-24 20:11:38'),
(4, 1, 'uploads/6831b7de45d357.47996780.png', 'anlala', '2025-05-24 20:13:18');

-- --------------------------------------------------------

--
-- Table structure for table `prediction`
--

CREATE TABLE `prediction` (
  `prediction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `prediction` varchar(255) NOT NULL,
  `confidence` varchar(255) NOT NULL,
  `loss` varchar(255) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prediction`
--

INSERT INTO `prediction` (`prediction_id`, `user_id`, `image`, `prediction`, `confidence`, `loss`, `created_date`) VALUES
(1, 1, 'uploads/68301f619e3033.95716679.jpg', 'Not Pineapple', '98.39 %', '1.61 %', '2025-05-23 15:10:25'),
(2, 1, 'uploads/68301fe48ca033.22240844.png', 'Not Pineapple', '99.10 %', '0.90 %', '2025-05-23 15:12:36'),
(3, 1, 'uploads/68302006b94f68.22056289.png', 'Not Pineapple', '98.95 %', '1.05 %', '2025-05-23 15:13:10'),
(4, 1, 'uploads/6830206380f9c4.28046762.png', 'Not Pineapple', '94.35 %', '5.65 %', '2025-05-23 15:14:43'),
(5, 1, 'uploads/6830207b24ed96.67927623.png', 'Not Pineapple', '94.35 %', '5.65 %', '2025-05-23 15:15:07'),
(6, 1, 'uploads/683020b125f402.34832335.png', 'Not Pineapple', '94.35 %', '5.65 %', '2025-05-23 15:16:01'),
(7, 1, 'uploads/68318fe6e3f843.33372000.png', 'Not Pineapple', '94.35 %', '5.65 %', '2025-05-24 17:22:46'),
(8, 1, 'uploads/6831936218f939.83519443.png', 'undefined', 'NaN %', 'NaN %', '2025-05-24 17:37:38'),
(9, 1, 'uploads/683193847d0908.56354350.png', 'undefined', 'NaN %', 'NaN %', '2025-05-24 17:38:12'),
(10, 1, 'uploads/683194460051e2.64268834.png', 'undefined', 'NaN %', 'NaN %', '2025-05-24 17:41:26'),
(11, 1, 'uploads/683195a1259249.86523414.png', 'Not Pineapple', '94.35 %', '5.65 %', '2025-05-24 17:47:13'),
(12, 1, 'uploads/6831a12424b408.51683901.png', 'undefined', 'NaN %', 'NaN %', '2025-05-24 18:36:20'),
(13, 1, 'uploads/6831a1a5124c51.56942945.png', 'undefined', 'NaN %', 'NaN %', '2025-05-24 18:38:29'),
(14, 1, 'uploads/6831a1ab647693.30476939.png', 'undefined', 'NaN %', 'NaN %', '2025-05-24 18:38:35'),
(15, 1, 'uploads/6831a2b33656f8.79607973.png', 'undefined', 'NaN %', 'NaN %', '2025-05-24 18:42:59'),
(16, 1, 'uploads/6831aa64d17a81.56667991.png', 'Not Pineapple', '98.95 %', '1.05 %', '2025-05-24 19:15:48'),
(17, 1, 'uploads/6831ab6a12b8c6.88298349.png', 'Not Pineapple', '98.95 %', '1.05 %', '2025-05-24 19:20:10'),
(18, 1, 'uploads/6831ae29352748.50943100.png', 'undefined', 'NaN %', 'NaN %', '2025-05-24 19:31:53'),
(19, 1, 'uploads/6831af622e2866.19418936.png', 'Not Pineapple', '94.35 %', 'undefined', '2025-05-24 19:37:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) NOT NULL DEFAULT './uploads/pfp.jpg',
  `account_type` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `profile_pic`, `account_type`) VALUES
(1, 'marcmrnda', 'marcmrnda@gmail.com', '$2y$10$LcOIUCdtsJm6J8asnwCAxOCb2HzcpTkwUOf3JyHy8sP4uTTO7yf5C', './uploads/pfp.jpg', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `prediction`
--
ALTER TABLE `prediction`
  ADD PRIMARY KEY (`prediction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `prediction`
--
ALTER TABLE `prediction`
  MODIFY `prediction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `post` (`post_id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `prediction`
--
ALTER TABLE `prediction`
  ADD CONSTRAINT `prediction_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `prediction` (`prediction_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
