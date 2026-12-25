-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2026 at 08:26 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cmo_tracking_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `agreements`
--

CREATE TABLE `agreements` (
  `id` int(11) NOT NULL,
  `agreements` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `date_signed` varchar(255) NOT NULL,
  `comments` varchar(255) NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appropriation`
--

CREATE TABLE `appropriation` (
  `id` int(11) NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `date_received` varchar(255) NOT NULL,
  `particular` mediumtext NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `comments` varchar(255) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `communication`
--

CREATE TABLE `communication` (
  `id` int(11) NOT NULL,
  `date_created` varchar(255) NOT NULL,
  `receiver` varchar(255) NOT NULL,
  `reference_code` varchar(255) NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `office` varchar(255) NOT NULL,
  `particular` mediumtext NOT NULL,
  `file_copy` tinyint(1) NOT NULL DEFAULT 0,
  `comment` varchar(255) NOT NULL,
  `action_taken` varchar(255) NOT NULL,
  `user` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `communication_files`
--

CREATE TABLE `communication_files` (
  `id` int(11) NOT NULL,
  `communication_id` int(11) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `stored_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint(20) NOT NULL DEFAULT 0,
  `file_type` varchar(100) NOT NULL,
  `file_extension` varchar(20) NOT NULL,
  `uploaded_by` varchar(255) NOT NULL,
  `uploaded_by_id` int(11) NOT NULL,
  `uploaded_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `communication_receiver_options`
--

CREATE TABLE `communication_receiver_options` (
  `id` int(11) NOT NULL,
  `receiver_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `endorsement_to_sp`
--

CREATE TABLE `endorsement_to_sp` (
  `id` int(11) NOT NULL,
  `date` varchar(255) NOT NULL,
  `date_received` varchar(255) NOT NULL,
  `particular` mediumtext NOT NULL,
  `remarks` varchar(255) NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `executive_orders`
--

CREATE TABLE `executive_orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `date_signed` varchar(255) NOT NULL,
  `particular` mediumtext NOT NULL,
  `action_taken` varchar(255) NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `comment` mediumtext NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `general`
--

CREATE TABLE `general` (
  `id` int(11) NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `date_received` varchar(255) NOT NULL,
  `particular` mediumtext NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `comments` varchar(255) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `date_processed` varchar(255) NOT NULL,
  `processing_time` varchar(255) NOT NULL,
  `received_by` varchar(255) NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `reference_code` varchar(255) NOT NULL,
  `office` varchar(255) NOT NULL,
  `action_taken` varchar(255) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `time_processed` varchar(255) NOT NULL,
  `user` varchar(255) NOT NULL,
  `communication_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `incoming_received_documents`
--

CREATE TABLE `incoming_received_documents` (
  `id` int(11) NOT NULL,
  `date_received` varchar(255) NOT NULL,
  `reference_code_incoming` varchar(255) NOT NULL,
  `reference_code_outgoing` varchar(255) NOT NULL,
  `office` varchar(255) NOT NULL,
  `subject` mediumtext NOT NULL,
  `action_taken` varchar(255) NOT NULL,
  `remarks` varchar(255) NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `user` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `incoming_received_documents_history`
--

CREATE TABLE `incoming_received_documents_history` (
  `id` int(11) NOT NULL,
  `date_processed` varchar(255) NOT NULL,
  `reference_code_incoming` varchar(255) NOT NULL,
  `office` varchar(255) NOT NULL,
  `subject` mediumtext NOT NULL,
  `action_taken` varchar(255) NOT NULL,
  `reference_code_outgoing` varchar(255) NOT NULL,
  `remarks` varchar(255) NOT NULL,
  `modified_by` varchar(255) NOT NULL,
  `document_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `office_orders`
--

CREATE TABLE `office_orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `office` varchar(255) NOT NULL,
  `date_signed` varchar(255) NOT NULL,
  `particular` mediumtext NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `comment` mediumtext NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `outgoing_documents`
--

CREATE TABLE `outgoing_documents` (
  `id` int(11) NOT NULL,
  `date` varchar(255) NOT NULL,
  `addressee` varchar(255) NOT NULL,
  `office` varchar(255) NOT NULL,
  `iso_number` varchar(255) NOT NULL,
  `particular` mediumtext NOT NULL,
  `cmo_personnel` varchar(255) NOT NULL,
  `action_updates` varchar(255) NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `comment` mediumtext NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resolutions`
--

CREATE TABLE `resolutions` (
  `id` int(11) NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `date_received` varchar(255) NOT NULL,
  `particular` mediumtext NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `comments` varchar(255) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tax`
--

CREATE TABLE `tax` (
  `id` int(11) NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `date_received` varchar(255) NOT NULL,
  `particular` mediumtext NOT NULL,
  `document_file` varchar(255) NOT NULL,
  `comments` varchar(255) NOT NULL,
  `is_deleted` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `last_activity` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `password`, `is_admin`, `last_activity`, `is_active`) VALUES
(1, 'Test', 'User', 'test', '$2y$10$jPvgWt/eACDcTKnQK1NPLetLp6XAttuW/07.qvMJgPIH8nnEPg/3O', 1, '2026-12-25 16:25:47', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agreements`
--
ALTER TABLE `agreements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appropriation`
--
ALTER TABLE `appropriation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `communication`
--
ALTER TABLE `communication`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `communication_files`
--
ALTER TABLE `communication_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `communication_id` (`communication_id`),
  ADD KEY `uploaded_by_id` (`uploaded_by_id`);

--
-- Indexes for table `communication_receiver_options`
--
ALTER TABLE `communication_receiver_options`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receiver_name` (`receiver_name`);

--
-- Indexes for table `endorsement_to_sp`
--
ALTER TABLE `endorsement_to_sp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `executive_orders`
--
ALTER TABLE `executive_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general`
--
ALTER TABLE `general`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comm_id` (`communication_id`);

--
-- Indexes for table `incoming_received_documents`
--
ALTER TABLE `incoming_received_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `incoming_received_documents_history`
--
ALTER TABLE `incoming_received_documents_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_id` (`document_id`);

--
-- Indexes for table `office_orders`
--
ALTER TABLE `office_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `outgoing_documents`
--
ALTER TABLE `outgoing_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resolutions`
--
ALTER TABLE `resolutions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tax`
--
ALTER TABLE `tax`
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
-- AUTO_INCREMENT for table `agreements`
--
ALTER TABLE `agreements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appropriation`
--
ALTER TABLE `appropriation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `communication`
--
ALTER TABLE `communication`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `communication_files`
--
ALTER TABLE `communication_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `communication_receiver_options`
--
ALTER TABLE `communication_receiver_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `endorsement_to_sp`
--
ALTER TABLE `endorsement_to_sp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `executive_orders`
--
ALTER TABLE `executive_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `general`
--
ALTER TABLE `general`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incoming_received_documents`
--
ALTER TABLE `incoming_received_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incoming_received_documents_history`
--
ALTER TABLE `incoming_received_documents_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `office_orders`
--
ALTER TABLE `office_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `outgoing_documents`
--
ALTER TABLE `outgoing_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resolutions`
--
ALTER TABLE `resolutions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tax`
--
ALTER TABLE `tax`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `communication`
--
ALTER TABLE `communication`
  ADD CONSTRAINT `communication_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `communication_files`
--
ALTER TABLE `communication_files`
  ADD CONSTRAINT `communication_files_ibfk_1` FOREIGN KEY (`communication_id`) REFERENCES `communication` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `communication_files_ibfk_2` FOREIGN KEY (`uploaded_by_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `history`
--
ALTER TABLE `history`
  ADD CONSTRAINT `comm_id` FOREIGN KEY (`communication_id`) REFERENCES `communication` (`id`);

--
-- Constraints for table `incoming_received_documents_history`
--
ALTER TABLE `incoming_received_documents_history`
  ADD CONSTRAINT `incoming_received_documents_history_ibfk_1` FOREIGN KEY (`document_id`) REFERENCES `incoming_received_documents` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
