-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 26, 2024 at 06:00 PM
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
  `masteral_units` int(11) DEFAULT 0,
  `phd_degree` int(11) DEFAULT 0,
  `doctoral_units` int(11) DEFAULT 0,
  `advance_training` int(11) DEFAULT 0,
  `research_publication` int(11) DEFAULT 0,
  `professional_affiliation` int(11) DEFAULT 0,
  `honors_recognitions` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `area2_responses`
--

CREATE TABLE `area2_responses` (
  `id` int(11) NOT NULL,
  `teaching_experience_dmsf_full_time` int(11) DEFAULT 0,
  `teaching_experience_dmsf_part_time` int(11) DEFAULT 0,
  `teaching_experience_other_units` int(11) DEFAULT 0,
  `administrative_service_dean` int(11) DEFAULT 0,
  `administrative_service_asst_dean` int(11) DEFAULT 0,
  `administrative_service_dept_chair` int(11) DEFAULT 0,
  `administrative_service_section_head` int(11) DEFAULT 0,
  `academic_committees_chairman` int(11) DEFAULT 0,
  `academic_committees_member` int(11) DEFAULT 0,
  `faculty_development_participant` int(11) DEFAULT 0,
  `faculty_development_organizer` int(11) DEFAULT 0,
  `faculty_development_speaker` int(11) DEFAULT 0,
  `faculty_meetings` int(11) DEFAULT 0,
  `other_school_activities` int(11) DEFAULT 0,
  `independent_study` int(11) DEFAULT 0,
  `academic_advising` int(11) DEFAULT 0,
  `public_service_extension` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `area3_responses`
--

CREATE TABLE `area3_responses` (
  `id` int(11) NOT NULL,
  `teaching_experience_dmsf_full_time` int(11) DEFAULT 0,
  `teaching_experience_dmsf_part_time` int(11) DEFAULT 0,
  `teaching_experience_other_units` int(11) DEFAULT 0,
  `administrative_service_dean` int(11) DEFAULT 0,
  `administrative_service_asst_dean` int(11) DEFAULT 0,
  `administrative_service_dept_chair` int(11) DEFAULT 0,
  `administrative_service_section_head` int(11) DEFAULT 0,
  `academic_committees_chairman` int(11) DEFAULT 0,
  `academic_committees_member` int(11) DEFAULT 0,
  `faculty_development_participant` int(11) DEFAULT 0,
  `faculty_development_organizer` int(11) DEFAULT 0,
  `faculty_development_speaker` int(11) DEFAULT 0,
  `faculty_meetings` int(11) DEFAULT 0,
  `other_school_activities` int(11) DEFAULT 0,
  `independent_study` int(11) DEFAULT 0,
  `academic_advising` int(11) DEFAULT 0,
  `public_service_extension` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `area1_responses`
--
ALTER TABLE `area1_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `area2_responses`
--
ALTER TABLE `area2_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `area3_responses`
--
ALTER TABLE `area3_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;