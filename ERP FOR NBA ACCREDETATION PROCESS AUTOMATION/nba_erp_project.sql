-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 03, 2026 at 08:36 AM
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
-- Database: `nba_erp_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `allocations`
--

CREATE TABLE `allocations` (
  `faculty_id` varchar(20) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `batch_year` varchar(20) NOT NULL,
  `academic_year` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `allocations`
--

INSERT INTO `allocations` (`faculty_id`, `subject_code`, `batch_year`, `academic_year`) VALUES
('318CSEF001', '3180023', '2023-2026', '2026-2027'),
('318CSEF001', '3183113', '2023-2026', '2026-2027'),
('318CSEF001', '3183113', '2024-2027', '2026-2027'),
('318CSEF001', '3184121', '2023-2026', '2026-2027'),
('318CSEF001', '3185210', '2023-2026', '2026-2027'),
('318CSEF001', '3185618', '2024-2027', '2026-2027'),
('318CSEF001', '3188123', '2023-2026', '2026-2027'),
('318CSEF001', '3189218', '2023-2026', '2026-2027'),
('318CSEF001', '3189218', '2024-2027', '2026-2027'),
('318CSEF001', '3189810', '2023-2026', '2026-2027'),
('318CSEF002', '3184123', '2023-2026', '2026-2027'),
('318CSEF002', '3188123', '2024-2027', '2026-2027'),
('318CSEF003', '3180124', '2023-2026', '2026-2027'),
('318CSEF003', '3180124', '2024-2027', '2026-2027'),
('318CSEF003', '3181213', '2023-2026', '2026-2027'),
('318CSEF003', '3181213', '2024-2027', '2026-2027'),
('318CSEF003', '3184421', '2023-2026', '2026-2027'),
('318CSEF003', '3184421', '2024-2027', '2026-2027'),
('318CSEF003', '3185218', '2023-2026', '2026-2027'),
('318CSEF004', '3180023', '2024-2027', '2026-2027'),
('318CSEF004', '3180210', '2023-2026', '2026-2027'),
('318CSEF004', '3181121', '2024-2027', '2026-2027'),
('318CSEF004', '3185618', '2023-2026', '2026-2027'),
('318CSEF005', '3184124', '2023-2026', '2026-2027'),
('318CSEF005', '3189810', '2024-2027', '2026-2027'),
('318CSEHOD001', '3180210', '2024-2027', '2026-2027'),
('318CSEHOD001', '3181121', '2023-2026', '2026-2027'),
('318CSEHOD001', '3183124', '2023-2026', '2026-2027'),
('318CSEHOD001', '3183124', '2024-2027', '2026-2027'),
('318CSEHOD001', '3185213', '2023-2026', '2026-2027');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_code` varchar(10) NOT NULL,
  `course_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_code`, `course_name`) VALUES
('1020', 'Diploma in Mechanical Engineering'),
('1025', 'Diploma in Electronics and Communication Engineering'),
('1034', 'Diploma in Civil Engineering'),
('1052', 'Diploma in Computer Engineering'),
('1067', 'Diploma in Electrical and Electronics Engineering'),
('1089', 'Diploma in Automobile Engineering');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `faculty_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL DEFAULT '12345',
  `course_code` varchar(10) NOT NULL,
  `designation` varchar(100) NOT NULL DEFAULT 'Lecturer',
  `role` enum('HOD','Faculty') NOT NULL DEFAULT 'Faculty'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`faculty_id`, `name`, `password`, `course_code`, `designation`, `role`) VALUES
('318CSEF001', 'Ms.S.Monika', 'moni@123', '1052', 'Lecturer', 'Faculty'),
('318CSEF002', 'Mrs.R.Kavipriya', 'kavi@123', '1052', 'Lecturer', 'Faculty'),
('318CSEF003', 'Mrs.R.Padmakalishwari', 'padma@123', '1052', 'Senior Lecturer', 'Faculty'),
('318CSEF004', 'Ms.S.Nivetha', 'nive@123', '1052', 'Lecturer', 'Faculty'),
('318CSEF005', 'Ms.S.B.Subaranjani', 'suba@123', '1052', 'Lecturer', 'Faculty'),
('318CSEHOD001', 'Mrs.P.Karpagam', 'hod@123', '1052', 'Head of the Department', 'HOD');

-- --------------------------------------------------------

--
-- Table structure for table `nba_assessment_questions`
--

CREATE TABLE `nba_assessment_questions` (
  `pattern_id` varchar(50) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `batch_year` varchar(10) NOT NULL,
  `exam_name` varchar(100) NOT NULL,
  `section_id` varchar(50) NOT NULL,
  `question_no` int(11) NOT NULL,
  `sub_question_no` varchar(10) DEFAULT NULL,
  `co_level` varchar(10) NOT NULL,
  `po_level` varchar(10) NOT NULL,
  `blooms_level` varchar(10) NOT NULL,
  `faculty_id` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nba_board_marks`
--

CREATE TABLE `nba_board_marks` (
  `reg_no` varchar(20) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `batch_year` varchar(20) NOT NULL,
  `grade` varchar(5) DEFAULT NULL,
  `marks_val` int(11) DEFAULT NULL,
  `faculty_id` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nba_course_targets`
--

CREATE TABLE `nba_course_targets` (
  `target_id` varchar(50) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `batch_year` varchar(20) NOT NULL,
  `internal_target_percent` decimal(5,2) NOT NULL DEFAULT 40.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nba_co_po_matrix`
--

CREATE TABLE `nba_co_po_matrix` (
  `subject_code` varchar(20) NOT NULL,
  `regulation` varchar(10) NOT NULL,
  `co_id` varchar(10) NOT NULL,
  `po1` int(11) DEFAULT 0,
  `po2` int(11) DEFAULT 0,
  `po3` int(11) DEFAULT 0,
  `po4` int(11) DEFAULT 0,
  `po5` int(11) DEFAULT 0,
  `po6` int(11) DEFAULT 0,
  `po7` int(11) DEFAULT 0,
  `po8` int(11) DEFAULT 0,
  `po9` int(11) DEFAULT 0,
  `po10` int(11) DEFAULT 0,
  `po11` int(11) DEFAULT 0,
  `po12` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nba_co_po_matrix`
--

INSERT INTO `nba_co_po_matrix` (`subject_code`, `regulation`, `co_id`, `po1`, `po2`, `po3`, `po4`, `po5`, `po6`, `po7`, `po8`, `po9`, `po10`, `po11`, `po12`, `created_at`, `updated_at`) VALUES
('3183124', 'R-2023', 'CO1', 3, 3, 3, 3, 0, 0, 0, 0, 0, 0, 0, 0, '2026-03-25 08:48:31', '2026-03-25 08:48:31'),
('3183124', 'R-2023', 'CO2', 3, 2, 2, 1, 0, 0, 0, 0, 0, 0, 0, 0, '2026-03-25 08:48:31', '2026-03-25 08:48:31'),
('3183124', 'R-2023', 'CO3', 3, 3, 3, 2, 0, 0, 0, 0, 0, 0, 0, 0, '2026-03-25 08:48:31', '2026-03-25 08:48:31'),
('3183124', 'R-2023', 'CO4', 3, 3, 3, 2, 0, 0, 0, 0, 0, 0, 0, 0, '2026-03-25 08:48:31', '2026-03-25 08:48:31'),
('3183124', 'R-2023', 'CO5', 3, 3, 2, 2, 0, 0, 0, 0, 0, 0, 0, 0, '2026-03-25 08:48:31', '2026-03-25 08:48:31');

-- --------------------------------------------------------

--
-- Table structure for table `nba_indirect_feedback`
--

CREATE TABLE `nba_indirect_feedback` (
  `reg_no` varchar(20) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `batch` varchar(20) NOT NULL,
  `co1` int(11) DEFAULT NULL,
  `co2` int(11) DEFAULT NULL,
  `co3` int(11) DEFAULT NULL,
  `co4` int(11) DEFAULT NULL,
  `co5` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nba_indirect_feedback`
--

INSERT INTO `nba_indirect_feedback` (`reg_no`, `subject_code`, `batch`, `co1`, `co2`, `co3`, `co4`, `co5`) VALUES
('24502726', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502425', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502427', '3183124', '2023-2026', 2, 3, 2, 3, 2),
('25502429', '3183124', '2023-2026', 3, 2, 3, 2, 3),
('25502431', '3183124', '2023-2026', 2, 2, 2, 2, 3),
('25502432', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502433', '3183124', '2023-2026', 3, 3, 2, 3, 2),
('25502434', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502435', '3183124', '2023-2026', 2, 2, 3, 2, 2),
('25502436', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502437', '3183124', '2023-2026', 3, 2, 3, 3, 3),
('25502438', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502441', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502442', '3183124', '2023-2026', 2, 2, 2, 2, 1),
('25502443', '3183124', '2023-2026', 2, 2, 3, 2, 2),
('25502444', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502445', '3183124', '2023-2026', 3, 2, 2, 3, 2),
('25502446', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502449', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502451', '3183124', '2023-2026', 2, 3, 2, 2, 2),
('25502452', '3183124', '2023-2026', 2, 2, 3, 2, 2),
('25502453', '3183124', '2023-2026', 3, 2, 3, 3, 3),
('25502455', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502456', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502458', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502459', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502461', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502465', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502467', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502469', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502474', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502475', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502476', '3183124', '2023-2026', 2, 2, 2, 2, 2),
('25502478', '3183124', '2023-2026', 3, 3, 3, 3, 3),
('25502481', '3183124', '2023-2026', 2, 3, 2, 3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `nba_marks_entry`
--

CREATE TABLE `nba_marks_entry` (
  `reg_no` varchar(20) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `batch_year` varchar(10) NOT NULL,
  `exam_name` varchar(100) NOT NULL,
  `pattern_id` varchar(50) NOT NULL,
  `section_id` varchar(50) NOT NULL,
  `question_no` int(11) NOT NULL,
  `sub_question_no` varchar(10) DEFAULT NULL,
  `marks_obtained` decimal(5,2) NOT NULL,
  `faculty_id` varchar(50) NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nba_marks_entry`
--

INSERT INTO `nba_marks_entry` (`reg_no`, `subject_code`, `batch_year`, `exam_name`, `pattern_id`, `section_id`, `question_no`, `sub_question_no`, `marks_obtained`, `faculty_id`, `submitted_at`) VALUES
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 1, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 2, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 3, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 4, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 5, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 6, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 7, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 8, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 9, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECA', 10, NULL, 1.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECB', 1, NULL, 2.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECB', 2, NULL, 2.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECB', 3, NULL, 2.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECB', 4, NULL, 2.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECCP1', 1, NULL, 3.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECCP1', 2, NULL, 3.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECCP2', 1, NULL, 3.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECCP2', 2, NULL, 3.00, '318CSEHOD001', '2026-03-25 07:47:56'),
('23502736', '3183124', '2023-2026', 'Continuous Internal Assessment Test I', '', 'SECD', 1, NULL, 20.00, '318CSEHOD001', '2026-03-25 07:47:56');

-- --------------------------------------------------------

--
-- Table structure for table `nba_master_patterns`
--

CREATE TABLE `nba_master_patterns` (
  `pattern_id` varchar(50) NOT NULL,
  `version_id` varchar(50) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `exam_name` varchar(100) NOT NULL,
  `pattern_name` varchar(150) NOT NULL,
  `total_marks` int(11) NOT NULL,
  `created_by` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nba_master_patterns`
--

INSERT INTO `nba_master_patterns` (`pattern_id`, `version_id`, `subject_code`, `exam_name`, `pattern_name`, `total_marks`, `created_by`, `created_at`) VALUES
('1052DSPCA1V1', '3181052PVER1', '3183124', 'Continuous Internal Assessment Test I', 'CAT1VER1', 50, '318CSEHOD001', '2026-04-01 10:39:41');

-- --------------------------------------------------------

--
-- Table structure for table `nba_pattern_sections`
--

CREATE TABLE `nba_pattern_sections` (
  `section_id` varchar(50) NOT NULL,
  `pattern_id` varchar(50) NOT NULL,
  `section_name` varchar(100) NOT NULL,
  `total_questions` int(11) NOT NULL,
  `mandatory_to_answer` int(11) NOT NULL,
  `marks_per_question` decimal(5,2) NOT NULL,
  `is_exercise` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nba_pattern_sections`
--

INSERT INTO `nba_pattern_sections` (`section_id`, `pattern_id`, `section_name`, `total_questions`, `mandatory_to_answer`, `marks_per_question`, `is_exercise`) VALUES
('SECA', '1052DSPCA1V1', 'PART A', 10, 10, 1.00, 0),
('SECB', '1052DSPCA1V1', 'PART B', 4, 4, 2.00, 0),
('SECCP1', '1052DSPCA1V1', 'PART C', 4, 2, 3.00, 0),
('SECCP2', '1052DSPCA1V1', 'PART C', 4, 2, 3.00, 0),
('SECD', '1052DSPCA1V1', 'PART D', 2, 1, 20.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `nba_pattern_versions`
--

CREATE TABLE `nba_pattern_versions` (
  `version_id` varchar(50) NOT NULL,
  `version_name` varchar(150) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `is_active` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nba_pattern_versions`
--

INSERT INTO `nba_pattern_versions` (`version_id`, `version_name`, `course_code`, `is_active`, `created_at`) VALUES
('3181052PVER1', 'PATTERNVERSION1', '1052', 1, '2026-03-15 12:46:28');

-- --------------------------------------------------------

--
-- Table structure for table `nba_subject_exams`
--

CREATE TABLE `nba_subject_exams` (
  `subject_code` varchar(20) NOT NULL,
  `exam_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nba_subject_exams`
--

INSERT INTO `nba_subject_exams` (`subject_code`, `exam_name`) VALUES
('3183113', 'Continuous Internal Assessment Test I'),
('3183113', 'Continuous Internal Assessment Test II'),
('3183113', 'Continuous Internal Assessment Test III'),
('3183124', 'Continuous Internal Assessment Test I'),
('3183124', 'Continuous Internal Assessment Test II'),
('3183124', 'Continuous Internal Assessment Test III');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `reg_no` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `course_code` varchar(10) NOT NULL,
  `batch_year` varchar(20) NOT NULL,
  `current_semester` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`reg_no`, `name`, `course_code`, `batch_year`, `current_semester`) VALUES
('23502736', 'Kavya Sree B', '1052', '2023-2026', 6),
('23502745', 'Mohith R B', '1052', '2023-2026', 6),
('24502701', 'Alexander.V', '1052', '2023-2026', 6),
('24502702', 'Anantha Kumar.K', '1052', '2023-2026', 6),
('24502703', 'Andrew.J', '1052', '2023-2026', 6),
('24502704', 'Aniksha.K', '1052', '2023-2026', 6),
('24502706', 'Bharath.A', '1052', '2023-2026', 6),
('24502707', 'BHAVANA SRI M', '1052', '2024-2027', 1),
('24502708', 'Deepak.C', '1052', '2023-2026', 6),
('24502710', 'Ezilarasan.K', '1052', '2023-2026', 6),
('24502712', 'Harish.M', '1052', '2023-2026', 6),
('24502713', 'Harish Vardhan.V.K', '1052', '2023-2026', 6),
('24502714', 'Harsith.S', '1052', '2023-2026', 6),
('24502717', 'KEERTHANA.S', '1052', '2023-2026', 6),
('24502718', 'Kirthin raj P', '1052', '2023-2026', 6),
('24502719', 'S.B.Lalithkumar', '1052', '2023-2026', 6),
('24502721', 'Madhuvanth K N', '1052', '2023-2026', 6),
('24502722', 'Malini S', '1052', '2023-2026', 6),
('24502723', 'Miruthula.E', '1052', '2023-2026', 6),
('24502724', 'Monish Prasad.M', '1052', '2023-2026', 6),
('24502725', 'Nathish.T', '1052', '2023-2026', 6),
('24502726', 'NIRMAL PRASATH B', '1052', '2024-2027', 1),
('24502730', 'Radhakrishnan.S', '1052', '2023-2026', 6),
('24502731', 'Ranjith.N', '1052', '2023-2026', 6),
('24502732', 'Rithish.R', '1052', '2023-2026', 6),
('24502733', 'Rojasree.V', '1052', '2023-2026', 6),
('24502734', 'Roshan.A', '1052', '2023-2026', 6),
('24502735', 'Scott Joshva.S', '1052', '2023-2026', 6),
('24502736', 'Selvaraj.R', '1052', '2023-2026', 6),
('24502737', 'Shakana R', '1052', '2023-2026', 6),
('24502739', 'SowndariaRajan.Y.M', '1052', '2023-2026', 6),
('24502740', 'Srividhya.K', '1052', '2023-2026', 6),
('24502741', 'STEPHYGRACE.P', '1052', '2023-2026', 6),
('24502742', 'Suja.G', '1052', '2023-2026', 6),
('24502744', 'Udhayakumar.R', '1052', '2023-2026', 6),
('24502745', 'Yageshwar.P.K', '1052', '2023-2026', 6),
('24590893', 'Dhilip R', '1052', '2023-2026', 6),
('24590894', 'Santhosh P', '1052', '2023-2026', 6),
('24590895', 'Sriram R', '1052', '2023-2026', 6),
('25502425', 'ADESHVARUN M', '1052', '2024-2027', 1),
('25502427', 'DHAKSHINA R', '1052', '2024-2027', 1),
('25502429', 'DHARNISH S R', '1052', '2024-2027', 1),
('25502431', 'DHIVAGAR Y', '1052', '2024-2027', 1),
('25502432', 'DIWAHAR C', '1052', '2024-2027', 1),
('25502433', 'DIWAKER S', '1052', '2024-2027', 1),
('25502434', 'GOKILA A', '1052', '2024-2027', 1),
('25502435', 'GOKUL CHANDRU G', '1052', '2024-2027', 1),
('25502436', 'GOKULRAJ P', '1052', '2024-2027', 1),
('25502437', 'GURU M', '1052', '2024-2027', 1),
('25502438', 'GURU VIGNESH N', '1052', '2024-2027', 1),
('25502441', 'JEEVIKA S', '1052', '2024-2027', 1),
('25502442', 'JITHESH M', '1052', '2024-2027', 1),
('25502443', 'KISHORE N', '1052', '2024-2027', 1),
('25502444', 'LAVANYA M', '1052', '2024-2027', 1),
('25502445', 'MADESWARAN S', '1052', '2024-2027', 1),
('25502446', 'MADHU SRI R', '1052', '2024-2027', 1),
('25502449', 'MITHILESH S', '1052', '2024-2027', 1),
('25502451', 'MONISHA R', '1052', '2024-2027', 1),
('25502452', 'MYTHERESH R', '1052', '2024-2027', 1),
('25502453', 'NADHUNITHA SRI K', '1052', '2024-2027', 1),
('25502455', 'PREETHI S', '1052', '2024-2027', 1),
('25502456', 'RAGAVI R', '1052', '2024-2027', 1),
('25502458', 'RISHITHA M', '1052', '2024-2027', 1),
('25502459', 'RITHIC C', '1052', '2024-2027', 1),
('25502461', 'ROHITH KUMAR A', '1052', '2024-2027', 1),
('25502465', 'SANJEETH U', '1052', '2024-2027', 1),
('25502467', 'SANTHOSH N T', '1052', '2024-2027', 1),
('25502469', 'SHANKARGANESH R', '1052', '2024-2027', 1),
('25502474', 'SRIMITHA S', '1052', '2024-2027', 1),
('25502475', 'SRISHALINI E', '1052', '2024-2027', 1),
('25502476', 'SUBIKSHA M', '1052', '2024-2027', 1),
('25502478', 'THARUN KUMAR J', '1052', '2024-2027', 1),
('25502481', 'VISVA', '1052', '2024-2027', 1),
('25502482', 'YOGESWARI M', '1052', '2024-2027', 1),
('25504403', 'SRIMAN P', '1052', '2024-2027', 1),
('25581359', 'AKILAN S', '1052', '2024-2027', 1),
('25581360', 'SATHIYA J', '1052', '2024-2027', 1),
('25581361', 'SOUNDHARYA L', '1052', '2024-2027', 1);

-- --------------------------------------------------------

--
-- Table structure for table `student_batches`
--

CREATE TABLE `student_batches` (
  `batch_year` varchar(20) NOT NULL,
  `start_year` int(11) NOT NULL DEFAULT 0,
  `end_year` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_batches`
--

INSERT INTO `student_batches` (`batch_year`, `start_year`, `end_year`) VALUES
('2023-2026', 2023, 2026),
('2024-2027', 2024, 2027);

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `subject_code` varchar(20) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `subject_type` enum('Theory','Practical','Practicum','Integrated Test') NOT NULL,
  `course_code` varchar(10) NOT NULL,
  `semester` int(11) NOT NULL DEFAULT 1,
  `regulation` varchar(10) NOT NULL,
  `credits` int(11) NOT NULL DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`subject_code`, `subject_name`, `subject_type`, `course_code`, `semester`, `regulation`, `credits`) VALUES
('3180023', 'Java Programming', 'Practicum', '1052', 4, 'R-2023', 3),
('3180124', 'Digital Logic Design(Lab)', 'Practical', '1052', 3, 'R-2023', 3),
('3180210', 'Web Designing', 'Practicum', '1052', 3, 'R-2023', 3),
('3181121', 'Operating System', 'Practicum', '1052', 3, 'R-2023', 3),
('3181213', 'Digital Logic Design', 'Theory', '1052', 3, 'R-2023', 3),
('3183113', 'Computer Network and Security', 'Integrated Test', '1052', 4, 'R-2023', 3),
('3183124', 'Data Structure Using Python', 'Integrated Test', '1052', 4, 'R-2023', 3),
('3184121', 'Innovation and Startups', 'Practicum', '1052', 5, 'R-2023', 3),
('3184123', 'Computer Hardware and Networking', 'Practicum', '1052', 5, 'R-2023', 3),
('3184124', 'Data Warehouse and Data Mining', 'Theory', '1052', 5, 'R-2023', 3),
('3184421', 'Scripting Lab', 'Practical', '1052', 4, 'R-2023', 3),
('3185210', 'Data Analytics', 'Practicum', '1052', 5, 'R-2023', 3),
('3185213', 'Cloud Computing', 'Integrated Test', '1052', 5, 'R-2023', 3),
('3185218', 'Internet Of Things and Digital Twins', 'Practical', '1052', 5, 'R-2023', 3),
('3185618', 'Python Programming', 'Practicum', '1052', 4, 'R-2023', 3),
('3188123', 'C Programming', 'Practicum', '1052', 3, 'R-2023', 3),
('3189218', 'Relational Database Management System', 'Integrated Test', '1052', 3, 'R-2023', 3),
('3189810', 'E Publishing Tools', 'Practicum', '1052', 4, 'R-2023', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `allocations`
--
ALTER TABLE `allocations`
  ADD PRIMARY KEY (`faculty_id`,`subject_code`,`batch_year`),
  ADD KEY `subject_code` (`subject_code`),
  ADD KEY `batch_year` (`batch_year`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_code`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`faculty_id`),
  ADD KEY `course_code` (`course_code`);

--
-- Indexes for table `nba_assessment_questions`
--
ALTER TABLE `nba_assessment_questions`
  ADD KEY `pattern_id` (`pattern_id`);

--
-- Indexes for table `nba_board_marks`
--
ALTER TABLE `nba_board_marks`
  ADD PRIMARY KEY (`reg_no`,`subject_code`,`batch_year`),
  ADD KEY `subject_code` (`subject_code`);

--
-- Indexes for table `nba_course_targets`
--
ALTER TABLE `nba_course_targets`
  ADD PRIMARY KEY (`target_id`),
  ADD UNIQUE KEY `unique_target` (`subject_code`,`batch_year`),
  ADD KEY `batch_year` (`batch_year`);

--
-- Indexes for table `nba_co_po_matrix`
--
ALTER TABLE `nba_co_po_matrix`
  ADD PRIMARY KEY (`subject_code`,`regulation`,`co_id`);

--
-- Indexes for table `nba_indirect_feedback`
--
ALTER TABLE `nba_indirect_feedback`
  ADD PRIMARY KEY (`reg_no`,`subject_code`,`batch`);

--
-- Indexes for table `nba_marks_entry`
--
ALTER TABLE `nba_marks_entry`
  ADD PRIMARY KEY (`reg_no`,`subject_code`,`exam_name`,`section_id`,`question_no`),
  ADD KEY `batch_year` (`batch_year`);

--
-- Indexes for table `nba_master_patterns`
--
ALTER TABLE `nba_master_patterns`
  ADD PRIMARY KEY (`pattern_id`),
  ADD KEY `version_id` (`version_id`),
  ADD KEY `subject_code` (`subject_code`);

--
-- Indexes for table `nba_pattern_sections`
--
ALTER TABLE `nba_pattern_sections`
  ADD PRIMARY KEY (`section_id`,`pattern_id`),
  ADD KEY `pattern_id` (`pattern_id`);

--
-- Indexes for table `nba_pattern_versions`
--
ALTER TABLE `nba_pattern_versions`
  ADD PRIMARY KEY (`version_id`),
  ADD KEY `fk_course_version` (`course_code`);

--
-- Indexes for table `nba_subject_exams`
--
ALTER TABLE `nba_subject_exams`
  ADD PRIMARY KEY (`subject_code`,`exam_name`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`reg_no`),
  ADD KEY `course_code` (`course_code`),
  ADD KEY `batch_year` (`batch_year`);

--
-- Indexes for table `student_batches`
--
ALTER TABLE `student_batches`
  ADD PRIMARY KEY (`batch_year`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`subject_code`,`regulation`),
  ADD KEY `course_code` (`course_code`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `allocations`
--
ALTER TABLE `allocations`
  ADD CONSTRAINT `allocations_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `allocations_ibfk_2` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE,
  ADD CONSTRAINT `allocations_ibfk_3` FOREIGN KEY (`batch_year`) REFERENCES `student_batches` (`batch_year`) ON DELETE CASCADE;

--
-- Constraints for table `faculty`
--
ALTER TABLE `faculty`
  ADD CONSTRAINT `faculty_ibfk_1` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON DELETE CASCADE;

--
-- Constraints for table `nba_assessment_questions`
--
ALTER TABLE `nba_assessment_questions`
  ADD CONSTRAINT `nba_assessment_questions_ibfk_1` FOREIGN KEY (`pattern_id`) REFERENCES `nba_master_patterns` (`pattern_id`) ON DELETE CASCADE;

--
-- Constraints for table `nba_board_marks`
--
ALTER TABLE `nba_board_marks`
  ADD CONSTRAINT `nba_board_marks_ibfk_1` FOREIGN KEY (`reg_no`) REFERENCES `students` (`reg_no`) ON DELETE CASCADE,
  ADD CONSTRAINT `nba_board_marks_ibfk_2` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE;

--
-- Constraints for table `nba_course_targets`
--
ALTER TABLE `nba_course_targets`
  ADD CONSTRAINT `nba_course_targets_ibfk_1` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE,
  ADD CONSTRAINT `nba_course_targets_ibfk_2` FOREIGN KEY (`batch_year`) REFERENCES `student_batches` (`batch_year`) ON DELETE CASCADE;

--
-- Constraints for table `nba_co_po_matrix`
--
ALTER TABLE `nba_co_po_matrix`
  ADD CONSTRAINT `fk_subjects_matrix` FOREIGN KEY (`subject_code`,`regulation`) REFERENCES `subjects` (`subject_code`, `regulation`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `nba_master_patterns`
--
ALTER TABLE `nba_master_patterns`
  ADD CONSTRAINT `nba_master_patterns_ibfk_1` FOREIGN KEY (`version_id`) REFERENCES `nba_pattern_versions` (`version_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nba_master_patterns_ibfk_2` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE;

--
-- Constraints for table `nba_pattern_sections`
--
ALTER TABLE `nba_pattern_sections`
  ADD CONSTRAINT `nba_pattern_sections_ibfk_1` FOREIGN KEY (`pattern_id`) REFERENCES `nba_master_patterns` (`pattern_id`) ON DELETE CASCADE;

--
-- Constraints for table `nba_pattern_versions`
--
ALTER TABLE `nba_pattern_versions`
  ADD CONSTRAINT `fk_course_version` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `nba_subject_exams`
--
ALTER TABLE `nba_subject_exams`
  ADD CONSTRAINT `fk_exam_subject_link` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `nba_subject_exams_ibfk_1` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`batch_year`) REFERENCES `student_batches` (`batch_year`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- Stored Procedures:
-- i) AddPatternSection → Used to insert sections (Part A, B, C, D) into pattern
DELIMITER $$
CREATE PROCEDURE AddPatternSection (
    IN p_section_id VARCHAR(50),
    IN p_pattern_id VARCHAR(50),
    IN p_section_name VARCHAR(50),
    IN p_total_questions INT,
    IN p_mandatory_to_answer INT,
    IN p_marks_per_question DECIMAL(5,2)
)
BEGIN
    INSERT INTO nba_pattern_sections (
        section_id, 
        pattern_id, 
        section_name, 
        total_questions, 
        mandatory_to_answer, 
        marks_per_question
    )
    VALUES (
        p_section_id, 
        p_pattern_id, 
        p_section_name, 
        p_total_questions, 
        p_mandatory_to_answer, 
        p_marks_per_question
    );
END $$
DELIMITER ;

-- ii)CreateMasterPattern → Used to create master exam pattern with total marks 

DELIMITER $$

CREATE PROCEDURE CreateMasterPattern (
    IN p_pattern_id VARCHAR(50),
    IN p_pattern_name VARCHAR(150),
    IN p_total_marks INT,
    IN p_created_by VARCHAR(20)
)
BEGIN
    INSERT INTO nba_master_patterns (
        pattern_id, 
        pattern_name, 
        total_marks, 
        created_by
    )
    VALUES (
        p_pattern_id, 
        p_pattern_name, 
        p_total_marks, 
        p_created_by
    );
END $$

DELIMITER ;
