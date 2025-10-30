-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 09:09 AM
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
-- Database: `faculty_ranking_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `area1_responses`
--

CREATE TABLE `area1_responses` (
  `id` int(11) NOT NULL,
  `master_degree` int(11) DEFAULT 0,
  `phd_degree` int(11) DEFAULT 0,
  `advance_training` int(11) DEFAULT 0,
  `research_publication` int(11) DEFAULT 0,
  `professional_affiliation` int(11) DEFAULT 0,
  `honors_recognitions` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `area1_responses`
--

INSERT INTO `area1_responses` (`id`, `master_degree`, `phd_degree`, `advance_training`, `research_publication`, `professional_affiliation`, `honors_recognitions`, `total`, `submitted_at`) VALUES
(1, 25, 25, 9, 25, 10, 5, 99, '2025-10-28 01:07:49'),
(2, 25, 25, 9, 25, 10, 5, 99, '2025-10-28 02:05:37'),
(3, 25, 25, 10, 25, 10, 5, 100, '2025-10-28 02:13:14'),
(4, 25, 25, 10, 25, 10, 5, 100, '2025-10-28 02:31:51'),
(5, 25, 25, 10, 25, 10, 5, 100, '2025-10-29 00:20:44'),
(6, 25, 25, 10, 25, 10, 5, 100, '2025-10-29 00:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `area2_responses`
--

CREATE TABLE `area2_responses` (
  `id` int(11) NOT NULL,
  `instructional_design` int(11) DEFAULT 0,
  `lecture_notes` int(11) DEFAULT 0,
  `evaluation` int(11) DEFAULT 0,
  `informal_teaching_activities` int(11) DEFAULT 0,
  `formal_teaching_activities` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `area2_responses`
--

INSERT INTO `area2_responses` (`id`, `instructional_design`, `lecture_notes`, `evaluation`, `informal_teaching_activities`, `formal_teaching_activities`, `total`, `submitted_at`) VALUES
(1, 0, 10, 15, 10, 40, NULL, '2025-10-28 01:49:52'),
(2, 0, 10, 15, 9, 40, NULL, '2025-10-28 02:05:56'),
(3, 0, 10, 15, 10, 40, NULL, '2025-10-28 02:31:05'),
(4, 25, 0, 0, 10, 40, NULL, '2025-10-28 03:58:22'),
(5, 25, 0, 0, 10, 40, NULL, '2025-10-29 00:20:51');

-- --------------------------------------------------------

--
-- Table structure for table `area3_responses`
--

CREATE TABLE `area3_responses` (
  `id` int(11) NOT NULL,
  `teaching_experience_mother_unit` decimal(5,2) DEFAULT 0.00,
  `teaching_experience_other_units_part_time` decimal(5,2) DEFAULT 0.00,
  `leadership_service_dean` decimal(5,2) DEFAULT 0.00,
  `leadership_service_asst_dean` decimal(5,2) DEFAULT 0.00,
  `leadership_service_department_chair` decimal(5,2) DEFAULT 0.00,
  `leadership_service_section_head` decimal(5,2) DEFAULT 0.00,
  `academic_committees_committee_chairman` decimal(5,2) DEFAULT 0.00,
  `academic_committees_committee_member` decimal(5,2) DEFAULT 0.00,
  `school_activities_faculty_development_participant` decimal(5,2) DEFAULT 0.00,
  `school_activities_faculty_development_organizer` decimal(5,2) DEFAULT 0.00,
  `school_activities_faculty_development_speaker` decimal(5,2) DEFAULT 0.00,
  `school_activities_faculty_meetings` decimal(5,2) DEFAULT 0.00,
  `school_activities_other_official_school_activities` decimal(5,2) DEFAULT 0.00,
  `independent_study` decimal(5,2) DEFAULT 0.00,
  `academic_advising` decimal(5,2) DEFAULT 0.00,
  `community_service` decimal(5,2) DEFAULT 0.00,
  `public_service_extension` decimal(5,2) DEFAULT 0.00,
  `total` decimal(5,2) DEFAULT 0.00,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `area1_responses`
--
ALTER TABLE `area1_responses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `area2_responses`
--
ALTER TABLE `area2_responses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `area3_responses`
--
ALTER TABLE `area3_responses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `area1_responses`
--
ALTER TABLE `area1_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `area2_responses`
--
ALTER TABLE `area2_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `area3_responses`
--
ALTER TABLE `area3_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
