-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 15, 2026 at 10:09 AM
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
-- Database: `women_safety`
--

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `complaint_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date_filed` date NOT NULL,
  `description` text NOT NULL,
  `anonymous_flag` tinyint(1) DEFAULT 0,
  `status` enum('Pending','Verified','Converted','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`complaint_id`, `user_id`, `date_filed`, `description`, `anonymous_flag`, `status`, `created_at`) VALUES
(1, 1, '2023-07-10', 'Molestation on the bus at night', 0, 'Converted', '2025-11-13 11:21:00'),
(2, 2, '2024-01-05', 'Verbal harassment near workplace', 0, 'Pending', '2025-11-13 11:21:00'),
(3, NULL, '2022-11-12', 'Reported without personal details - public incident', 1, 'Verified', '2025-11-13 11:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_updates`
--

CREATE TABLE `complaint_updates` (
  `update_id` int(11) NOT NULL,
  `complaint_id` int(11) NOT NULL,
  `author` varchar(150) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `new_status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaint_updates_backup`
--

CREATE TABLE `complaint_updates_backup` (
  `update_id` int(11) NOT NULL DEFAULT 0,
  `complaint_id` int(11) NOT NULL,
  `author` varchar(150) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `new_status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `dashboard_stats_view`
-- (See below for the actual view)
--
CREATE TABLE `dashboard_stats_view` (
`total_incidents` bigint(21)
,`present_cases` bigint(21)
,`past_cases` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `evidence`
--

CREATE TABLE `evidence` (
  `evidence_id` int(11) NOT NULL,
  `incident_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `evidence`
--

INSERT INTO `evidence` (`evidence_id`, `incident_id`, `file_path`, `file_type`, `description`, `uploaded_at`) VALUES
(3, 3, 'uploads/evid_park1.jpg', 'image/jpeg', 'park crowd image', '2025-11-13 11:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `incidents`
--

CREATE TABLE `incidents` (
  `incident_id` int(11) NOT NULL,
  `complaint_id` int(11) DEFAULT NULL,
  `reported_by` int(11) DEFAULT NULL,
  `incident_date` date DEFAULT NULL,
  `incident_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `status` enum('Reported','Under Investigation','Closed') DEFAULT 'Reported',
  `severity` enum('Low','Medium','High') DEFAULT 'Medium',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incidents`
--

INSERT INTO `incidents` (`incident_id`, `complaint_id`, `reported_by`, `incident_date`, `incident_time`, `location`, `description`, `status`, `severity`, `created_at`) VALUES
(2, NULL, 2, '2024-01-04', '09:15:00', 'Connaught Place, Delhi', 'accued has been arrested and caught', '', 'Low', '2025-11-13 11:21:00'),
(3, 3, NULL, '2022-11-11', '18:00:00', 'Public Park, Pune', 'Crowd harassment incident witnessed by many', 'Closed', 'Medium', '2025-11-13 11:21:00'),
(4, NULL, NULL, '2025-12-19', '12:12:00', 'vasco', 'sdbjscsc', '', 'Medium', '2025-11-19 14:16:56'),
(5, NULL, NULL, '2025-12-19', '19:50:00', 'vasco', 'case is closed', 'Closed', 'Medium', '2025-11-19 14:20:30'),
(6, NULL, NULL, '2025-11-19', '22:30:00', 'vasco', 'still trying', '', 'Medium', '2025-11-20 07:10:34'),
(10, NULL, NULL, '1995-08-09', '11:30:00', 'vasco', 'happened in day', 'Reported', 'Medium', '2025-11-24 19:23:34'),
(11, NULL, NULL, '1995-08-09', '11:30:00', 'vasco', 'happened in daylight in bus', 'Reported', 'Medium', '2025-11-24 19:30:51'),
(12, NULL, NULL, '2025-11-05', '23:30:00', 'sada', 'we are trying to find the accused', '', 'Medium', '2025-11-24 20:08:48');

-- --------------------------------------------------------

--
-- Table structure for table `incidents_backup`
--

CREATE TABLE `incidents_backup` (
  `incident_id` int(11) NOT NULL DEFAULT 0,
  `complaint_id` int(11) DEFAULT NULL,
  `reported_by` int(11) DEFAULT NULL,
  `incident_date` date DEFAULT NULL,
  `incident_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `status` enum('Reported','Under Investigation','Closed') DEFAULT 'Reported',
  `severity` enum('Low','Medium','High') DEFAULT 'Medium',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incidents_backup`
--

INSERT INTO `incidents_backup` (`incident_id`, `complaint_id`, `reported_by`, `incident_date`, `incident_time`, `location`, `description`, `status`, `severity`, `created_at`) VALUES
(1, 1, 1, '2023-07-09', '22:30:00', 'Andheri East, Mumbai', 'Molestation reported on bus #B12; attacker unknown', 'Closed', 'High', '2025-11-13 11:21:00'),
(2, NULL, 2, '2024-01-04', '09:15:00', 'Connaught Place, Delhi', 'accued has been arrested and caught', '', 'Low', '2025-11-13 11:21:00'),
(3, 3, NULL, '2022-11-11', '18:00:00', 'Public Park, Pune', 'Crowd harassment incident witnessed by many', 'Closed', 'Medium', '2025-11-13 11:21:00'),
(4, NULL, NULL, '2025-12-19', '12:12:00', 'vasco', 'sdbjscsc', '', 'Medium', '2025-11-19 14:16:56'),
(5, NULL, NULL, '2025-12-19', '19:50:00', 'vasco', 'case is closed', 'Closed', 'Medium', '2025-11-19 14:20:30'),
(6, NULL, NULL, '2025-11-19', '22:30:00', 'vasco', 'still trying', '', 'Medium', '2025-11-20 07:10:34'),
(10, NULL, NULL, '1995-08-09', '11:30:00', 'vasco', 'happened in day', 'Reported', 'Medium', '2025-11-24 19:23:34'),
(11, NULL, NULL, '1995-08-09', '11:30:00', 'vasco', 'happened in daylight in bus', 'Reported', 'Medium', '2025-11-24 19:30:51'),
(12, NULL, NULL, '2025-11-05', '23:30:00', 'sada', 'we are trying to find the accused', 'Under Investigation', 'Medium', '2025-11-24 20:08:48');

-- --------------------------------------------------------

--
-- Stand-in structure for view `incidents_with_reporter`
-- (See below for the actual view)
--
CREATE TABLE `incidents_with_reporter` (
`incident_id` int(11)
,`complaint_id` int(11)
,`reported_by` int(11)
,`reporter_name` varchar(150)
,`incident_date` date
,`incident_time` time
,`location` varchar(255)
,`description` text
,`status` enum('Reported','Under Investigation','Closed')
,`severity` enum('Low','Medium','High')
,`created_at` timestamp
);

-- --------------------------------------------------------

--
-- Table structure for table `incident_updates`
--

CREATE TABLE `incident_updates` (
  `update_id` int(11) NOT NULL,
  `incident_id` int(11) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `old_status` varchar(100) DEFAULT NULL,
  `new_status` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incident_updates`
--

INSERT INTO `incident_updates` (`update_id`, `incident_id`, `updated_by`, `old_status`, `new_status`, `notes`, `created_at`) VALUES
(1, 5, 10, 'Reported', 'Under Investigation', 'try to find accused', '2025-11-21 08:59:44'),
(2, 2, 10, 'Reported', 'Resolved', 'accued has been arrested and caught', '2025-11-21 09:00:23'),
(3, 3, 10, 'Under Investigation', 'Closed', '', '2025-11-21 09:00:48'),
(4, 4, 10, 'Reported', 'Resolved', '', '2025-11-21 09:01:09'),
(5, 6, 11, 'Reported', 'Under Investigation', 'matso raav', '2025-11-21 10:59:11'),
(6, 5, 11, 'Under Investigation', 'Closed', 'case is closed', '2025-11-24 12:53:06'),
(7, 6, 11, 'Under Investigation', 'In Progress', 'still trying', '2025-11-24 12:53:45'),
(8, 12, 10, 'Reported', 'Under Investigation', 'we are trying to find the accused', '2025-11-24 20:10:25'),
(11, 12, 11, 'Under Investigation', 'In Progress', '', '2025-11-25 05:38:18');

-- --------------------------------------------------------

--
-- Table structure for table `incident_updates_backup`
--

CREATE TABLE `incident_updates_backup` (
  `update_id` int(11) NOT NULL DEFAULT 0,
  `incident_id` int(11) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `old_status` varchar(100) DEFAULT NULL,
  `new_status` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incident_updates_backup`
--

INSERT INTO `incident_updates_backup` (`update_id`, `incident_id`, `updated_by`, `old_status`, `new_status`, `notes`, `created_at`) VALUES
(1, 5, 10, 'Reported', 'Under Investigation', 'try to find accused', '2025-11-21 08:59:44'),
(2, 2, 10, 'Reported', 'Resolved', 'accued has been arrested and caught', '2025-11-21 09:00:23'),
(3, 3, 10, 'Under Investigation', 'Closed', '', '2025-11-21 09:00:48'),
(4, 4, 10, 'Reported', 'Resolved', '', '2025-11-21 09:01:09'),
(5, 6, 11, 'Reported', 'Under Investigation', 'matso raav', '2025-11-21 10:59:11'),
(6, 5, 11, 'Under Investigation', 'Closed', 'case is closed', '2025-11-24 12:53:06'),
(7, 6, 11, 'Under Investigation', 'In Progress', 'still trying', '2025-11-24 12:53:45'),
(8, 12, 10, 'Reported', 'Under Investigation', 'we are trying to find the accused', '2025-11-24 20:10:25');

-- --------------------------------------------------------

--
-- Table structure for table `investigations`
--

CREATE TABLE `investigations` (
  `investigation_id` int(11) NOT NULL,
  `incident_id` int(11) NOT NULL,
  `officer_id` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `findings` text DEFAULT NULL,
  `status` enum('Ongoing','Completed','Dropped') DEFAULT 'Ongoing',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `investigations`
--

INSERT INTO `investigations` (`investigation_id`, `incident_id`, `officer_id`, `start_date`, `end_date`, `findings`, `status`, `created_at`) VALUES
(1, 3, 3, '2022-11-12', NULL, 'Collecting CCTV & witness statements', 'Ongoing', '2025-11-13 11:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `ngos`
--

CREATE TABLE `ngos` (
  `ngo_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `services` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ngos`
--

INSERT INTO `ngos` (`ngo_id`, `name`, `contact`, `services`, `created_at`) VALUES
(1, 'SafeHome Foundation', '1800-111-222', 'Counselling, shelter, legal aid', '2025-11-13 11:21:00'),
(2, 'WomenHelp', '1800-333-444', 'Helpline, counselling', '2025-11-13 11:21:00');

-- --------------------------------------------------------

--
-- Stand-in structure for view `past_cases_view`
-- (See below for the actual view)
--
CREATE TABLE `past_cases_view` (
`incident_id` int(11)
,`complaint_id` int(11)
,`reported_by` int(11)
,`reporter_name` varchar(150)
,`incident_date` date
,`incident_time` time
,`location` varchar(255)
,`description` text
,`status` enum('Reported','Under Investigation','Closed')
,`severity` enum('Low','Medium','High')
,`created_at` timestamp
);

-- --------------------------------------------------------

--
-- Table structure for table `police_updates`
--

CREATE TABLE `police_updates` (
  `update_id` int(11) NOT NULL,
  `incident_id` int(11) NOT NULL,
  `officer_id` int(11) DEFAULT NULL,
  `status` enum('Pending','Verified','Under Investigation','Completed') NOT NULL DEFAULT 'Pending',
  `update_text` text NOT NULL,
  `internal_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `present_cases_view`
-- (See below for the actual view)
--
CREATE TABLE `present_cases_view` (
`incident_id` int(11)
,`complaint_id` int(11)
,`reported_by` int(11)
,`reporter_name` varchar(150)
,`incident_date` date
,`incident_time` time
,`location` varchar(255)
,`description` text
,`status` enum('Reported','Under Investigation','Closed')
,`severity` enum('Low','Medium','High')
,`created_at` timestamp
);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `gender` enum('M','F','Other') DEFAULT 'Other',
  `age` tinyint(3) UNSIGNED DEFAULT NULL,
  `contact` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `role` enum('victim','police','admin') NOT NULL DEFAULT 'victim',
  `api_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password_hash`, `gender`, `age`, `contact`, `address`, `date_of_birth`, `location`, `mobile_number`, `role`, `api_token`, `created_at`, `password`) VALUES
(1, 'Riya naik', 'riya@example.com', '$2y$10$examplehash1', 'F', 24, '9876543210', 'vasco', NULL, NULL, NULL, 'victim', NULL, '2025-11-13 11:21:00', NULL),
(2, 'Anita Sharma', 'anita@example.com', '$2y$10$examplehash2', 'F', 29, '9123456780', 'Delhi', NULL, NULL, NULL, 'victim', NULL, '2025-11-13 11:21:00', NULL),
(3, 'Inspector Raj', 'raj.police@example.com', '$2y$10$examplehash3', 'M', 35, '9000000000', 'Mumbai', NULL, NULL, NULL, 'police', NULL, '2025-11-13 11:21:00', NULL),
(4, 'Project Admin', 'admin@example.com', '$2y$10$examplehash4', 'Other', 30, '9000000001', 'Pune', NULL, NULL, NULL, 'admin', NULL, '2025-11-13 11:21:00', NULL),
(5, 'vedant', 'dummy@gmail.com', '123456789', 'Other', NULL, NULL, NULL, NULL, NULL, NULL, 'victim', NULL, '2025-11-19 07:13:11', NULL),
(9, 'testpolice', 'testpolice@example.com', '$2y$10$/D2xmLfBjchJPuanHjM4bOlZ.GXf/kGxfkG3GHdymHWzo9D1V7BSS', '', NULL, NULL, '0', '2005-05-09', 'vasco', NULL, 'police', NULL, '2025-11-20 09:09:35', NULL),
(10, 'VEDANT', 'vedantmesta09@gmail.com', '$2y$10$FqJvWbMAnnH1Bp1.ZfCOt.9Y.gZoJtqMq/4VWed6cZ2GfVZAclNOG', 'M', 20, NULL, '0', '2005-05-09', 'vasco', NULL, 'police', NULL, '2025-11-20 09:22:25', NULL),
(11, 'Yash Mandrekar', 'yashmandrekar1407@gmail.com', '$2y$10$22sj1XszU7PLeaLqUU05UOYgL7HfE3NPLCe8u4Y9uFrOH8JMx7dCy', '', 20, NULL, 'headland sada,mormugao,vasco da gama ', '2005-07-14', 'vasco', NULL, 'police', NULL, '2025-11-20 09:23:25', NULL),
(12, 'Sujal Naik', 'sujalnaik05@gmail.com', '$2y$10$7C53ioKnlfrEs4.gZMO5CuTUFyg2exfHUX9O.IluOx0gt6IqG3DV6', 'M', 20, NULL, 'chicolna bogmalo,dabolim goa', '2005-03-07', 'vasco', NULL, 'police', NULL, '2025-11-20 09:24:36', NULL),
(13, 'esha paryekar', 'eshaparyekar@gmail.com', '$2y$10$Qgs8YG5wfaYMX6a91YXES.l.sYfGXZbwEbTr0L2c8lXoRJ4sBl/di', 'Other', 20, '8888888888', '0', '2005-08-26', 'vasco', '8888888888', 'victim', NULL, '2025-11-21 10:45:40', NULL),
(14, 'shreya', 'shreya@example.com', '$2y$10$/RSufRwLTh8g8fyEXTnXGeRe25JN8XGHFjXn8KL6DOuPeuJVsCcXC', '', 20, '8888888888', '0', '2005-08-26', 'vasco', '8888888888', 'victim', NULL, '2025-11-24 18:00:47', NULL),
(15, 'vidhya', 'vidhya@example.com', NULL, 'Other', NULL, '', NULL, NULL, NULL, NULL, 'victim', NULL, '2025-11-24 18:22:39', '$2y$10$97WckROWwORFxBLOXgG86.nmYHSXjCEyj.NlGGD5YJRzKG7zEVPSO'),
(16, 'asha', 'asha@example.com', NULL, 'Other', NULL, '', NULL, NULL, NULL, NULL, 'victim', NULL, '2025-11-24 18:47:53', '$2y$10$fU7VhgMK4Sl8YRv.FBvBOuTXb00q1ROG4qn2FcyUtjBtXHeQ0h.xu'),
(17, 'swati', 'swati@example.com', NULL, 'Other', NULL, '8888888888', NULL, NULL, NULL, NULL, 'victim', NULL, '2025-11-24 20:00:01', '$2y$10$RMWeKkZCLga6cHc1/3s5zOukCjfX.6zOJkCOV9yI5xESg3//jZ0om'),
(18, 'ishita', 'ishita@example.com', NULL, 'Other', NULL, '', NULL, NULL, NULL, NULL, 'victim', NULL, '2025-11-25 06:02:33', '$2y$10$J2I39Qrc4kFr8RtS2jmjAeKx.fHLOW7wPFv2dd79L.2G.4hu.I2P.'),
(19, 'aayushi', 'aayushi@example.com', NULL, 'Other', NULL, '3847585858', NULL, NULL, NULL, NULL, 'victim', NULL, '2025-11-25 06:20:45', '$2y$10$au82bHBtHtJxFDxV8jWkqelHKPVkflRluNau0Kmc/4uQIH4XHHQLu'),
(20, 'urvee', 'urvee@gmail.com', NULL, 'Other', NULL, '', NULL, NULL, NULL, NULL, 'victim', NULL, '2025-11-25 06:30:42', '$2y$10$5s9cFox/doMo14ICMhb10eZNQAbJ0OHdWiTy2VB9NOrC3dpJzpORK'),
(21, 'urvee', 'urvee1@gmail.com', NULL, 'Other', NULL, '', NULL, NULL, NULL, NULL, 'victim', NULL, '2025-11-25 06:31:46', '$2y$10$yMF6SVpN/28akgmfnkOLe.AVpoTawagoztRcTYPlmBMCXgIWttV1m'),
(22, 'gauri', 'gauri@gmail.com', NULL, 'Other', NULL, '', NULL, NULL, NULL, NULL, 'victim', NULL, '2025-11-25 06:46:38', '$2y$10$.k64vBLg6tG2QLNr/8k7/eNvvQGl1VMULbLtdqSixo6dhf8hxEV/C');

-- --------------------------------------------------------

--
-- Table structure for table `user_ngo`
--

CREATE TABLE `user_ngo` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ngo_id` int(11) NOT NULL,
  `help_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_ngo`
--

INSERT INTO `user_ngo` (`id`, `user_id`, `ngo_id`, `help_date`, `notes`) VALUES
(1, 1, 1, '2023-07-11', 'Provided temporary shelter and counselling'),
(2, 2, 2, '2024-01-06', 'Advised on legal options');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_incident_latest`
-- (See below for the actual view)
--
CREATE TABLE `vw_incident_latest` (
`incident_id` int(11)
,`incident_date` date
,`incident_time` time
,`location` varchar(255)
,`incident_description` text
,`incident_status` enum('Reported','Under Investigation','Closed')
,`severity` enum('Low','Medium','High')
,`incident_created_at` timestamp
,`reported_by` int(11)
,`reporter_id` int(11)
,`reporter_name` varchar(150)
,`latest_update` text
,`latest_status` enum('Pending','Verified','Under Investigation','Completed')
,`update_time` timestamp
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_past_cases`
-- (See below for the actual view)
--
CREATE TABLE `vw_past_cases` (
`incident_id` int(11)
,`incident_date` date
,`incident_time` time
,`location` varchar(255)
,`incident_description` text
,`incident_status` enum('Reported','Under Investigation','Closed')
,`severity` enum('Low','Medium','High')
,`incident_created_at` timestamp
,`reporter_id` int(11)
,`reporter_name` varchar(150)
,`latest_update` text
,`latest_status` enum('Pending','Verified','Under Investigation','Completed')
,`update_time` timestamp
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_present_cases`
-- (See below for the actual view)
--
CREATE TABLE `vw_present_cases` (
`incident_id` int(11)
,`incident_date` date
,`incident_time` time
,`location` varchar(255)
,`incident_description` text
,`incident_status` enum('Reported','Under Investigation','Closed')
,`severity` enum('Low','Medium','High')
,`incident_created_at` timestamp
,`reporter_id` int(11)
,`reporter_name` varchar(150)
,`latest_update` text
,`latest_status` enum('Pending','Verified','Under Investigation','Completed')
,`update_time` timestamp
);

-- --------------------------------------------------------

--
-- Structure for view `dashboard_stats_view`
--
DROP TABLE IF EXISTS `dashboard_stats_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `dashboard_stats_view`  AS SELECT (select count(0) from `incidents`) AS `total_incidents`, (select count(0) from `incidents` where `incidents`.`status` in ('Reported','Under Investigation','In Progress','Ongoing')) AS `present_cases`, (select count(0) from `incidents` where `incidents`.`status` in ('Resolved','Closed','Solved')) AS `past_cases` ;

-- --------------------------------------------------------

--
-- Structure for view `incidents_with_reporter`
--
DROP TABLE IF EXISTS `incidents_with_reporter`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `incidents_with_reporter`  AS SELECT `i`.`incident_id` AS `incident_id`, `i`.`complaint_id` AS `complaint_id`, `i`.`reported_by` AS `reported_by`, coalesce(`u`.`name`,'Anonymous') AS `reporter_name`, `i`.`incident_date` AS `incident_date`, `i`.`incident_time` AS `incident_time`, `i`.`location` AS `location`, `i`.`description` AS `description`, `i`.`status` AS `status`, `i`.`severity` AS `severity`, `i`.`created_at` AS `created_at` FROM (`incidents` `i` left join `users` `u` on(`u`.`user_id` = `i`.`reported_by`)) ;

-- --------------------------------------------------------

--
-- Structure for view `past_cases_view`
--
DROP TABLE IF EXISTS `past_cases_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `past_cases_view`  AS SELECT `incidents_with_reporter`.`incident_id` AS `incident_id`, `incidents_with_reporter`.`complaint_id` AS `complaint_id`, `incidents_with_reporter`.`reported_by` AS `reported_by`, `incidents_with_reporter`.`reporter_name` AS `reporter_name`, `incidents_with_reporter`.`incident_date` AS `incident_date`, `incidents_with_reporter`.`incident_time` AS `incident_time`, `incidents_with_reporter`.`location` AS `location`, `incidents_with_reporter`.`description` AS `description`, `incidents_with_reporter`.`status` AS `status`, `incidents_with_reporter`.`severity` AS `severity`, `incidents_with_reporter`.`created_at` AS `created_at` FROM `incidents_with_reporter` WHERE `incidents_with_reporter`.`status` in ('Resolved','Closed','Solved') ;

-- --------------------------------------------------------

--
-- Structure for view `present_cases_view`
--
DROP TABLE IF EXISTS `present_cases_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `present_cases_view`  AS SELECT `incidents_with_reporter`.`incident_id` AS `incident_id`, `incidents_with_reporter`.`complaint_id` AS `complaint_id`, `incidents_with_reporter`.`reported_by` AS `reported_by`, `incidents_with_reporter`.`reporter_name` AS `reporter_name`, `incidents_with_reporter`.`incident_date` AS `incident_date`, `incidents_with_reporter`.`incident_time` AS `incident_time`, `incidents_with_reporter`.`location` AS `location`, `incidents_with_reporter`.`description` AS `description`, `incidents_with_reporter`.`status` AS `status`, `incidents_with_reporter`.`severity` AS `severity`, `incidents_with_reporter`.`created_at` AS `created_at` FROM `incidents_with_reporter` WHERE `incidents_with_reporter`.`status` in ('Reported','Under Investigation','In Progress','Ongoing') ;

-- --------------------------------------------------------

--
-- Structure for view `vw_incident_latest`
--
DROP TABLE IF EXISTS `vw_incident_latest`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_incident_latest`  AS SELECT `i`.`incident_id` AS `incident_id`, `i`.`incident_date` AS `incident_date`, `i`.`incident_time` AS `incident_time`, `i`.`location` AS `location`, `i`.`description` AS `incident_description`, `i`.`status` AS `incident_status`, `i`.`severity` AS `severity`, `i`.`created_at` AS `incident_created_at`, `i`.`reported_by` AS `reported_by`, `u`.`user_id` AS `reporter_id`, `u`.`name` AS `reporter_name`, `latest`.`latest_update` AS `latest_update`, `latest`.`latest_status` AS `latest_status`, `latest`.`update_time` AS `update_time` FROM ((`incidents` `i` left join `users` `u` on(`i`.`reported_by` = `u`.`user_id`)) left join (select `pu1`.`incident_id` AS `incident_id`,`pu1`.`update_text` AS `latest_update`,`pu1`.`status` AS `latest_status`,`pu1`.`created_at` AS `update_time` from (`police_updates` `pu1` join (select `police_updates`.`incident_id` AS `incident_id`,max(`police_updates`.`created_at`) AS `maxdt` from `police_updates` group by `police_updates`.`incident_id`) `pu2` on(`pu1`.`incident_id` = `pu2`.`incident_id` and `pu1`.`created_at` = `pu2`.`maxdt`))) `latest` on(`latest`.`incident_id` = `i`.`incident_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `vw_past_cases`
--
DROP TABLE IF EXISTS `vw_past_cases`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_past_cases`  AS SELECT `vw_incident_latest`.`incident_id` AS `incident_id`, `vw_incident_latest`.`incident_date` AS `incident_date`, `vw_incident_latest`.`incident_time` AS `incident_time`, `vw_incident_latest`.`location` AS `location`, `vw_incident_latest`.`incident_description` AS `incident_description`, `vw_incident_latest`.`incident_status` AS `incident_status`, `vw_incident_latest`.`severity` AS `severity`, `vw_incident_latest`.`incident_created_at` AS `incident_created_at`, `vw_incident_latest`.`reporter_id` AS `reporter_id`, `vw_incident_latest`.`reporter_name` AS `reporter_name`, `vw_incident_latest`.`latest_update` AS `latest_update`, `vw_incident_latest`.`latest_status` AS `latest_status`, `vw_incident_latest`.`update_time` AS `update_time` FROM `vw_incident_latest` WHERE `vw_incident_latest`.`incident_status` = 'Closed' ;

-- --------------------------------------------------------

--
-- Structure for view `vw_present_cases`
--
DROP TABLE IF EXISTS `vw_present_cases`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_present_cases`  AS SELECT `vw_incident_latest`.`incident_id` AS `incident_id`, `vw_incident_latest`.`incident_date` AS `incident_date`, `vw_incident_latest`.`incident_time` AS `incident_time`, `vw_incident_latest`.`location` AS `location`, `vw_incident_latest`.`incident_description` AS `incident_description`, `vw_incident_latest`.`incident_status` AS `incident_status`, `vw_incident_latest`.`severity` AS `severity`, `vw_incident_latest`.`incident_created_at` AS `incident_created_at`, `vw_incident_latest`.`reporter_id` AS `reporter_id`, `vw_incident_latest`.`reporter_name` AS `reporter_name`, `vw_incident_latest`.`latest_update` AS `latest_update`, `vw_incident_latest`.`latest_status` AS `latest_status`, `vw_incident_latest`.`update_time` AS `update_time` FROM `vw_incident_latest` WHERE `vw_incident_latest`.`incident_status` in ('Reported','Under Investigation') ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`complaint_id`),
  ADD KEY `idx_complaints_user` (`user_id`),
  ADD KEY `idx_complaints_status` (`status`);

--
-- Indexes for table `complaint_updates`
--
ALTER TABLE `complaint_updates`
  ADD PRIMARY KEY (`update_id`),
  ADD KEY `complaint_id` (`complaint_id`);

--
-- Indexes for table `evidence`
--
ALTER TABLE `evidence`
  ADD PRIMARY KEY (`evidence_id`),
  ADD KEY `idx_evidence_incident` (`incident_id`);

--
-- Indexes for table `incidents`
--
ALTER TABLE `incidents`
  ADD PRIMARY KEY (`incident_id`),
  ADD KEY `complaint_id` (`complaint_id`),
  ADD KEY `idx_incidents_reported_by` (`reported_by`),
  ADD KEY `idx_incidents_status` (`status`),
  ADD KEY `idx_incidents_date` (`incident_date`);

--
-- Indexes for table `incident_updates`
--
ALTER TABLE `incident_updates`
  ADD PRIMARY KEY (`update_id`),
  ADD KEY `incident_id` (`incident_id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `investigations`
--
ALTER TABLE `investigations`
  ADD PRIMARY KEY (`investigation_id`),
  ADD KEY `incident_id` (`incident_id`),
  ADD KEY `idx_invest_officer` (`officer_id`),
  ADD KEY `idx_invest_status` (`status`);

--
-- Indexes for table `ngos`
--
ALTER TABLE `ngos`
  ADD PRIMARY KEY (`ngo_id`);

--
-- Indexes for table `police_updates`
--
ALTER TABLE `police_updates`
  ADD PRIMARY KEY (`update_id`),
  ADD KEY `idx_police_updates_incident` (`incident_id`),
  ADD KEY `idx_police_updates_officer` (`officer_id`),
  ADD KEY `idx_pu_incident_created` (`incident_id`,`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- Indexes for table `user_ngo`
--
ALTER TABLE `user_ngo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `ngo_id` (`ngo_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `complaint_updates`
--
ALTER TABLE `complaint_updates`
  MODIFY `update_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `evidence`
--
ALTER TABLE `evidence`
  MODIFY `evidence_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `incidents`
--
ALTER TABLE `incidents`
  MODIFY `incident_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `incident_updates`
--
ALTER TABLE `incident_updates`
  MODIFY `update_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `investigations`
--
ALTER TABLE `investigations`
  MODIFY `investigation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ngos`
--
ALTER TABLE `ngos`
  MODIFY `ngo_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `police_updates`
--
ALTER TABLE `police_updates`
  MODIFY `update_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `user_ngo`
--
ALTER TABLE `user_ngo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `complaint_updates`
--
ALTER TABLE `complaint_updates`
  ADD CONSTRAINT `complaint_updates_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`complaint_id`) ON DELETE CASCADE;

--
-- Constraints for table `evidence`
--
ALTER TABLE `evidence`
  ADD CONSTRAINT `evidence_ibfk_1` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`incident_id`) ON DELETE CASCADE;

--
-- Constraints for table `incidents`
--
ALTER TABLE `incidents`
  ADD CONSTRAINT `incidents_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`complaint_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `incidents_ibfk_2` FOREIGN KEY (`reported_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `incident_updates`
--
ALTER TABLE `incident_updates`
  ADD CONSTRAINT `incident_updates_ibfk_1` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`incident_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `incident_updates_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `investigations`
--
ALTER TABLE `investigations`
  ADD CONSTRAINT `investigations_ibfk_1` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`incident_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `investigations_ibfk_2` FOREIGN KEY (`officer_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `police_updates`
--
ALTER TABLE `police_updates`
  ADD CONSTRAINT `fk_police_updates_incident` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`incident_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_police_updates_officer` FOREIGN KEY (`officer_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `user_ngo`
--
ALTER TABLE `user_ngo`
  ADD CONSTRAINT `user_ngo_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_ngo_ibfk_2` FOREIGN KEY (`ngo_id`) REFERENCES `ngos` (`ngo_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
