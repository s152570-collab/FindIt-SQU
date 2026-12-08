-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 06:00 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37
DROP DATABASE IF EXISTS findit;
CREATE DATABASE findit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE findit;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `findit`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `contact_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `date_sent` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`contact_id`, `name`, `email`, `subject`, `message`, `date_sent`) VALUES
(1, 'Ahmed Ali', 'ahmed@example.com', 'Lost phone', 'I need help finding my phone.', '2026-12-03 18:55:07'),
(2, 'Sara Said', 'sara@example.com', 'Found keys', 'I found keys near the library.', '2026-12-03 18:55:07'),
(3, 'Mohammed Salim', 'mohammed@example.com', 'Account issue', 'I cannot access my account.', '2026-12-03 18:55:07'),
(4, 'Fatma Ahmed', 'fatma@example.com', 'Suggestion', 'Please add more item categories.', '2026-12-03 18:55:07'),
(5, 'Ali Hassan', 'ali@example.com', 'General question', 'How can I report a lost item?', '2026-12-03 18:55:07');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL,
  `comments` text DEFAULT NULL,
  `date_submitted` datetime DEFAULT current_timestamp(),
  `phone` varchar(20) DEFAULT NULL,
  `features` varchar(255) DEFAULT NULL,
  `heard` varchar(50) DEFAULT NULL,
  `recommend` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `name`, `email`, `rating`, `comments`, `date_submitted`, `phone`, `features`, `heard`, `recommend`) VALUES
(1, 'Ahmed Ali', 'ahmed@example.com', 5, 'Very useful website.', '2026-12-03 18:54:44', NULL, NULL, NULL, NULL),
(2, 'Sara Said', 'sara@example.com', 4, 'Easy to find lost items.', '2026-12-03 18:54:44', NULL, NULL, NULL, NULL),
(3, 'Mohammed Salim', 'mohammed@example.com', 5, 'I like the search feature.', '2026-12-03 18:54:44', NULL, NULL, NULL, NULL),
(4, 'Fatma Ahmed', 'fatma@example.com', 4, 'Good website design.', '2026-12-03 18:54:44', NULL, NULL, NULL, NULL),
(5, 'Ali Hassan', 'ali@example.com', 3, 'More categories would be helpful.', '2026-12-03 18:54:44', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `item_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `type` varchar(10) NOT NULL,
  `location` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `user_id`, `name`, `category`, `type`, `location`, `date`, `image`, `description`, `status`) VALUES
(1, 1, 'Black smartphone', 'electronics', 'Found', 'Block A', '2026-10-06', 'images/phone.png', 'Black phone found near Block A', 'Open'),
(2, 2, 'White earbuds', 'electronics', 'Lost', 'College of Engineering', '2026-10-05', 'images/earbud.png', 'White wireless earbuds', 'Open'),
(3, 3, 'Keys with red keychain', 'keys', 'Found', 'Library entrance', '2026-10-05', 'images/Key.jpg', 'Three keys with a red keychain', 'Open'),
(4, 4, 'Red Handbag', 'bags', 'Lost', 'E building', '2026-10-06', 'images/redHandBag.png', 'Red handbag lost near classrooms', 'Open'),
(5, 5, 'Gold watch', 'other', 'Found', 'Main Library', '2026-10-07', 'images/Golden watch.jpg', 'Golden watch found on a study table', 'Open');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `date_sent` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `item_id`, `sender_id`, `message`, `date_sent`) VALUES
(1, 1, 2, 'I think this is my phone.', '2026-12-03 18:54:26'),
(2, 2, 3, 'I found white earbuds near the classroom.', '2026-12-03 18:54:26'),
(3, 3, 4, 'These keys might belong to me.', '2026-12-03 18:54:26'),
(4, 4, 5, 'Is the red handbag still missing?', '2026-12-03 18:54:26'),
(5, 5, 1, 'I lost a similar gold watch.', '2026-12-03 18:54:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`) VALUES
(1, 'Ahmed Ali', 'ahmed@example.com', '$2y$12$kV5EmNDPUl//QAly5ViW8eTRyBvqkbDMpyytWqjmLu/xUxALb3fum'),
(2, 'Sara Said', 'sara@example.com', '$2y$12$kV5EmNDPUl//QAly5ViW8eTRyBvqkbDMpyytWqjmLu/xUxALb3fum'),
(3, 'Mohammed Salim', 'mohammed@example.com', '$2y$12$kV5EmNDPUl//QAly5ViW8eTRyBvqkbDMpyytWqjmLu/xUxALb3fum'),
(4, 'Fatma Ahmed', 'fatma@example.com', '$2y$12$kV5EmNDPUl//QAly5ViW8eTRyBvqkbDMpyytWqjmLu/xUxALb3fum'),
(5, 'Ali Hassan', 'ali@example.com', '$2y$12$kV5EmNDPUl//QAly5ViW8eTRyBvqkbDMpyytWqjmLu/xUxALb3fum');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`item_id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
