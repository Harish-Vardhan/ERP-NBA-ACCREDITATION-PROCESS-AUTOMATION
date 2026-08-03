-- Host: 127.0.0.1
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

 /*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
 /*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
 /*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
 /*!40101 SET NAMES utf8mb4 */;


-- =========================================================
-- TABLE: allocations
-- =========================================================

CREATE TABLE `allocations` (
    `faculty_id` varchar(20) NOT NULL,
    `subject_code` varchar(20) NOT NULL,
    `batch_year` varchar(20) NOT NULL,
    `academic_year` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: courses
-- =========================================================

CREATE TABLE `courses` (
    `course_code` varchar(10) NOT NULL,
    `course_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: faculty
-- =========================================================

CREATE TABLE `faculty` (
    `faculty_id` varchar(20) NOT NULL,
    `name` varchar(100) NOT NULL,
    `password` varchar(50) NOT NULL DEFAULT '12345',
    `course_code` varchar(10) NOT NULL,
    `designation` varchar(100) NOT NULL DEFAULT 'Lecturer',
    `role` enum('HOD','Faculty') NOT NULL DEFAULT 'Faculty'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: nba_assessment_questions
-- =========================================================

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


-- =========================================================
-- TABLE: nba_board_marks
-- =========================================================

CREATE TABLE `nba_board_marks` (
    `reg_no` varchar(20) NOT NULL,
    `subject_code` varchar(20) NOT NULL,
    `batch_year` varchar(20) NOT NULL,
    `grade` varchar(5) DEFAULT NULL,
    `marks_val` int(11) DEFAULT NULL,
    `faculty_id` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: nba_course_targets
-- =========================================================

CREATE TABLE `nba_course_targets` (
    `target_id` varchar(50) NOT NULL,
    `subject_code` varchar(20) NOT NULL,
    `batch_year` varchar(20) NOT NULL,
    `internal_target_percent` decimal(5,2) NOT NULL DEFAULT 40.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: nba_co_po_matrix
-- =========================================================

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


-- =========================================================
-- TABLE: nba_indirect_feedback
-- =========================================================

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


-- =========================================================
-- TABLE: nba_marks_entry
-- =========================================================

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


-- =========================================================
-- TABLE: nba_master_patterns
-- =========================================================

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


-- =========================================================
-- TABLE: nba_pattern_sections
-- =========================================================

CREATE TABLE `nba_pattern_sections` (
    `section_id` varchar(50) NOT NULL,
    `pattern_id` varchar(50) NOT NULL,
    `section_name` varchar(100) NOT NULL,
    `total_questions` int(11) NOT NULL,
    `mandatory_to_answer` int(11) NOT NULL,
    `marks_per_question` decimal(5,2) NOT NULL,
    `is_exercise` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: nba_pattern_versions
-- =========================================================

CREATE TABLE `nba_pattern_versions` (
    `version_id` varchar(50) NOT NULL,
    `version_name` varchar(150) NOT NULL,
    `course_code` varchar(20) NOT NULL,
    `is_active` tinyint(1) DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: nba_subject_exams
-- =========================================================

CREATE TABLE `nba_subject_exams` (
    `subject_code` varchar(20) NOT NULL,
    `exam_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: students
-- =========================================================

CREATE TABLE `students` (
    `reg_no` varchar(20) NOT NULL,
    `name` varchar(100) NOT NULL,
    `course_code` varchar(10) NOT NULL,
    `batch_year` varchar(20) NOT NULL,
    `current_semester` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: student_batches
-- =========================================================

CREATE TABLE `student_batches` (
    `batch_year` varchar(20) NOT NULL,
    `start_year` int(11) NOT NULL DEFAULT 0,
    `end_year` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- TABLE: subjects
-- =========================================================

CREATE TABLE `subjects` (
    `subject_code` varchar(20) NOT NULL,
    `subject_name` varchar(100) NOT NULL,
    `subject_type` enum('Theory','Practical','Practicum','Integrated Test') NOT NULL,
    `course_code` varchar(10) NOT NULL,
    `semester` int(11) NOT NULL DEFAULT 1,
    `regulation` varchar(10) NOT NULL,
    `credits` int(11) NOT NULL DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =========================================================
-- PRIMARY KEYS AND INDEXES
-- =========================================================

ALTER TABLE `allocations`
ADD PRIMARY KEY (`faculty_id`,`subject_code`,`batch_year`),
ADD KEY `subject_code` (`subject_code`),
ADD KEY `batch_year` (`batch_year`);


ALTER TABLE `courses`
ADD PRIMARY KEY (`course_code`);


ALTER TABLE `faculty`
ADD PRIMARY KEY (`faculty_id`),
ADD KEY `course_code` (`course_code`);


ALTER TABLE `nba_assessment_questions`
ADD KEY `pattern_id` (`pattern_id`);


ALTER TABLE `nba_board_marks`
ADD PRIMARY KEY (`reg_no`,`subject_code`,`batch_year`),
ADD KEY `subject_code` (`subject_code`);


ALTER TABLE `nba_course_targets`
ADD PRIMARY KEY (`target_id`),
ADD UNIQUE KEY `unique_target` (`subject_code`,`batch_year`),
ADD KEY `batch_year` (`batch_year`);


ALTER TABLE `nba_co_po_matrix`
ADD PRIMARY KEY (`subject_code`,`regulation`,`co_id`);


ALTER TABLE `nba_indirect_feedback`
ADD PRIMARY KEY (`reg_no`,`subject_code`,`batch`);


ALTER TABLE `nba_marks_entry`
ADD PRIMARY KEY (`reg_no`,`subject_code`,`exam_name`,`section_id`,`question_no`),
ADD KEY `batch_year` (`batch_year`);


ALTER TABLE `nba_master_patterns`
ADD PRIMARY KEY (`pattern_id`),
ADD KEY `version_id` (`version_id`),
ADD KEY `subject_code` (`subject_code`);


ALTER TABLE `nba_pattern_sections`
ADD PRIMARY KEY (`section_id`,`pattern_id`),
ADD KEY `pattern_id` (`pattern_id`);


ALTER TABLE `nba_pattern_versions`
ADD PRIMARY KEY (`version_id`),
ADD KEY `fk_course_version` (`course_code`);


ALTER TABLE `nba_subject_exams`
ADD PRIMARY KEY (`subject_code`,`exam_name`);


ALTER TABLE `students`
ADD PRIMARY KEY (`reg_no`),
ADD KEY `course_code` (`course_code`),
ADD KEY `batch_year` (`batch_year`);


ALTER TABLE `student_batches`
ADD PRIMARY KEY (`batch_year`);


ALTER TABLE `subjects`
ADD PRIMARY KEY (`subject_code`,`regulation`),
ADD KEY `course_code` (`course_code`);


-- =========================================================
-- FOREIGN KEYS
-- =========================================================

ALTER TABLE `allocations`
ADD CONSTRAINT `allocations_ibfk_1`
FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`)
ON DELETE CASCADE,

ADD CONSTRAINT `allocations_ibfk_2`
FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`)
ON DELETE CASCADE,

ADD CONSTRAINT `allocations_ibfk_3`
FOREIGN KEY (`batch_year`) REFERENCES `student_batches` (`batch_year`)
ON DELETE CASCADE;


ALTER TABLE `faculty`
ADD CONSTRAINT `faculty_ibfk_1`
FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`)
ON DELETE CASCADE;


ALTER TABLE `nba_assessment_questions`
ADD CONSTRAINT `nba_assessment_questions_ibfk_1`
FOREIGN KEY (`pattern_id`) REFERENCES `nba_master_patterns` (`pattern_id`)
ON DELETE CASCADE;


ALTER TABLE `nba_board_marks`
ADD CONSTRAINT `nba_board_marks_ibfk_1`
FOREIGN KEY (`reg_no`) REFERENCES `students` (`reg_no`)
ON DELETE CASCADE,

ADD CONSTRAINT `nba_board_marks_ibfk_2`
FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`)
ON DELETE CASCADE;


ALTER TABLE `nba_course_targets`
ADD CONSTRAINT `nba_course_targets_ibfk_1`
FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`)
ON DELETE CASCADE,

ADD CONSTRAINT `nba_course_targets_ibfk_2`
FOREIGN KEY (`batch_year`) REFERENCES `student_batches` (`batch_year`)
ON DELETE CASCADE;


ALTER TABLE `nba_co_po_matrix`
ADD CONSTRAINT `fk_subjects_matrix`
FOREIGN KEY (`subject_code`,`regulation`)
REFERENCES `subjects` (`subject_code`, `regulation`)
ON DELETE CASCADE
ON UPDATE CASCADE;


ALTER TABLE `nba_master_patterns`
ADD CONSTRAINT `nba_master_patterns_ibfk_1`
FOREIGN KEY (`version_id`) REFERENCES `nba_pattern_versions` (`version_id`)
ON DELETE CASCADE,

ADD CONSTRAINT `nba_master_patterns_ibfk_2`
FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`)
ON DELETE CASCADE;


ALTER TABLE `nba_pattern_sections`
ADD CONSTRAINT `nba_pattern_sections_ibfk_1`
FOREIGN KEY (`pattern_id`) REFERENCES `nba_master_patterns` (`pattern_id`)
ON DELETE CASCADE;


ALTER TABLE `nba_pattern_versions`
ADD CONSTRAINT `fk_course_version`
FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`)
ON DELETE CASCADE
ON UPDATE CASCADE;


ALTER TABLE `nba_subject_exams`
ADD CONSTRAINT `fk_exam_subject_link`
FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`)
ON DELETE CASCADE
ON UPDATE CASCADE,

ADD CONSTRAINT `nba_subject_exams_ibfk_1`
FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`)
ON DELETE CASCADE;


ALTER TABLE `students`
ADD CONSTRAINT `students_ibfk_1`
FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`)
ON DELETE CASCADE,

ADD CONSTRAINT `students_ibfk_2`
FOREIGN KEY (`batch_year`) REFERENCES `student_batches` (`batch_year`)
ON DELETE CASCADE;


ALTER TABLE `subjects`
ADD CONSTRAINT `subjects_ibfk_1`
FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`)
ON DELETE CASCADE;


COMMIT;


/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- =========================================================
-- STORED PROCEDURE: AddPatternSection
-- Used to insert sections into an exam pattern
-- =========================================================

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


-- =========================================================
-- STORED PROCEDURE: CreateMasterPattern
-- Used to create master exam pattern with total marks
-- =========================================================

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
