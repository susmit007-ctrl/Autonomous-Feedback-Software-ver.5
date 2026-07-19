-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 19, 2026 at 05:01 PM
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
-- Database: `afms`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_feedback`
--

CREATE TABLE `academic_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `submitted_by` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `curriculum_quality` tinyint(3) UNSIGNED NOT NULL,
  `examination_system` tinyint(3) UNSIGNED NOT NULL,
  `learning_resources` tinyint(3) UNSIGNED NOT NULL,
  `laboratory_facilities` tinyint(3) UNSIGNED NOT NULL,
  `library_services` tinyint(3) UNSIGNED NOT NULL,
  `faculty_performance` tinyint(3) UNSIGNED NOT NULL,
  `overall_rating` tinyint(3) UNSIGNED NOT NULL,
  `suggestions` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `access_level` enum('SuperAdmin','Principal','HOD') NOT NULL DEFAULT 'HOD'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `user_id`, `access_level`) VALUES
(1, 41, 'SuperAdmin'),
(2, 42, 'Principal'),
(3, 43, 'HOD'),
(4, 44, 'HOD'),
(5, 45, 'HOD'),
(6, 46, 'SuperAdmin');

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `alumni_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `passing_year` year(4) DEFAULT NULL,
  `current_organization` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`alumni_id`, `user_id`, `department_id`, `passing_year`, `current_organization`) VALUES
(1, 21, 1, '2023', 'L&T Construction'),
(2, 22, 2, '2018', 'L&T Construction'),
(3, 23, 3, '2018', 'Google'),
(4, 24, 4, '2019', 'IBM'),
(5, 25, 5, '2019', 'Microsoft'),
(6, 26, 1, '2023', 'Accenture'),
(7, 27, 2, '2023', 'Cognizant'),
(8, 28, 3, '2021', 'L&T Construction'),
(9, 29, 4, '2022', 'IBM'),
(10, 30, 5, '2018', 'Wipro');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_feedback`
--

CREATE TABLE `alumni_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `alumni_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `current_organization` varchar(150) DEFAULT NULL,
  `placement_experience` tinyint(3) UNSIGNED NOT NULL,
  `curriculum_quality` tinyint(3) UNSIGNED NOT NULL,
  `overall_rating` tinyint(3) UNSIGNED NOT NULL,
  `suggestions` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `announcement_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('Low','Medium','High') NOT NULL DEFAULT 'Medium',
  `linked_session_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('Draft','Published','Expired') NOT NULL DEFAULT 'Draft',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`announcement_id`, `title`, `description`, `priority`, `linked_session_id`, `status`, `start_date`, `end_date`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Welcome to my website', 'nothing to see', 'High', NULL, 'Expired', '2026-07-18', '0000-00-00', 46, '2026-07-18 13:26:56', '2026-07-19 11:17:39'),
(2, 'test 2', 'nothing', 'High', NULL, 'Expired', '2026-07-19', '0000-00-00', 46, '2026-07-19 11:18:32', '2026-07-19 12:53:23'),
(3, 'test 3', 'pls work', 'High', NULL, 'Published', '2026-07-19', '2026-07-22', 46, '2026-07-19 13:09:12', '2026-07-19 13:09:12');

-- --------------------------------------------------------

--
-- Table structure for table `announcement_audience`
--

CREATE TABLE `announcement_audience` (
  `id` int(10) UNSIGNED NOT NULL,
  `announcement_id` int(10) UNSIGNED NOT NULL,
  `target_role` enum('Student','Faculty','Parent','Alumni','Employee','All') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcement_audience`
--

INSERT INTO `announcement_audience` (`id`, `announcement_id`, `target_role`) VALUES
(1, 1, 'All'),
(3, 2, 'Student'),
(4, 3, 'All');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `action` varchar(200) NOT NULL,
  `table_name` varchar(100) DEFAULT NULL,
  `record_id` int(10) UNSIGNED DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `admin_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `created_at`) VALUES
(1, 46, 'Created Feedback Session', 'feedback_sessions', 1, 'faculty feedback', '::1', '2026-07-18 12:49:24'),
(2, 46, 'Activated Feedback Session', 'feedback_sessions', 1, 'faculty feedback', '::1', '2026-07-18 12:49:30'),
(3, 46, 'Created Question Bank Item', 'question_bank', 1, '', '::1', '2026-07-18 13:00:42'),
(4, 46, 'Closed Feedback Session', 'feedback_sessions', 1, 'faculty feedback', '::1', '2026-07-18 13:02:35'),
(5, 46, 'Deleted Feedback Session', 'feedback_sessions', 1, 'faculty feedback', '::1', '2026-07-18 13:02:38'),
(6, 46, 'Created Announcement', 'announcements', 1, 'Welcome to my website', '::1', '2026-07-18 13:26:56'),
(7, 46, 'Created Announcement', 'announcements', 2, 'test 2', '::1', '2026-07-19 11:18:32'),
(8, 46, 'Created Question Bank Item', 'question_bank', 2, '', '::1', '2026-07-19 12:15:38'),
(9, 46, 'Created Question Bank Item', 'question_bank', 3, '', '::1', '2026-07-19 12:15:47'),
(10, 46, 'Created Question Bank Item', 'question_bank', 4, '', '::1', '2026-07-19 12:16:07'),
(11, 1, 'Unauthorized access attempt to role-restricted area.', 'security', 0, '', '::1', '2026-07-19 12:18:06'),
(12, 1, 'Unauthorized access attempt to role-restricted area.', 'security', 0, '', '::1', '2026-07-19 12:18:19'),
(13, 1, 'Unauthorized access attempt to role-restricted area.', 'security', 0, '', '::1', '2026-07-19 12:18:22'),
(14, 46, 'Created Feedback Session', 'feedback_sessions', 2, 'test 1', '::1', '2026-07-19 12:20:37'),
(15, 46, 'Created Questionnaire', 'questionnaires', 1, 'test 1', '::1', '2026-07-19 12:21:03'),
(16, 46, 'Updated Announcement', 'announcements', 2, 'test 2', '::1', '2026-07-19 12:49:57'),
(17, 46, 'Created Feedback Session', 'feedback_sessions', 3, 'test 2', '::1', '2026-07-19 12:51:05'),
(18, 46, 'Created Questionnaire', 'questionnaires', 2, 'test 2', '::1', '2026-07-19 12:51:31'),
(19, 46, 'Updated Questionnaire', 'questionnaires', 2, 'test 2', '::1', '2026-07-19 13:06:59'),
(20, 46, 'Updated Questionnaire', 'questionnaires', 1, 'test 1', '::1', '2026-07-19 13:07:06'),
(21, 46, 'Created Announcement', 'announcements', 3, 'test 3', '::1', '2026-07-19 13:09:12'),
(22, 1, 'Deleted Question', 'question_bank', 5, '', '', '2026-07-19 13:12:08');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(10) UNSIGNED NOT NULL,
  `course_name` varchar(150) NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `duration_years` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_name`, `department_id`, `duration_years`, `created_at`) VALUES
(1, 'B.Tech', 1, 4, '2020-06-01 03:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `course_feedback`
--

CREATE TABLE `course_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `submitted_by` int(10) UNSIGNED NOT NULL,
  `course_content` tinyint(3) UNSIGNED NOT NULL,
  `practical_sessions` tinyint(3) UNSIGNED NOT NULL,
  `learning_outcomes` tinyint(3) UNSIGNED NOT NULL,
  `overall_rating` tinyint(3) UNSIGNED NOT NULL,
  `suggestions` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `department_id` int(10) UNSIGNED NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `department_code` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `department_name`, `department_code`, `created_at`) VALUES
(1, 'Computer Science and Engineering', 'CSE', '2020-06-01 03:30:00'),
(2, 'Information Technology', 'IT', '2020-06-01 03:30:00'),
(3, 'Civil Engineering', 'CE', '2020-06-01 03:30:00'),
(4, 'Mechanical Engineering', 'ME', '2020-06-01 03:30:00'),
(5, 'Electronics and Communication Engineering', 'ECE', '2020-06-01 03:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `designation` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_feedback`
--

CREATE TABLE `employee_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `employee_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `work_environment` tinyint(3) UNSIGNED NOT NULL,
  `facilities` tinyint(3) UNSIGNED NOT NULL,
  `administration_support` tinyint(3) UNSIGNED NOT NULL,
  `job_satisfaction` tinyint(3) UNSIGNED NOT NULL,
  `overall_rating` tinyint(3) UNSIGNED NOT NULL,
  `suggestions` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `faculty_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `designation` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`faculty_id`, `user_id`, `department_id`, `designation`) VALUES
(1, 11, 1, 'Professor'),
(2, 12, 2, 'Professor'),
(3, 13, 3, 'Assistant Professor'),
(4, 14, 4, 'Assistant Professor'),
(5, 15, 5, 'Professor'),
(6, 16, 1, 'Assistant Professor'),
(7, 17, 2, 'Associate Professor'),
(8, 18, 3, 'Assistant Professor'),
(9, 19, 4, 'Assistant Professor'),
(10, 20, 5, 'Professor');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_feedback`
--

CREATE TABLE `faculty_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `faculty_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `teaching_resources` tinyint(3) UNSIGNED NOT NULL,
  `work_environment` tinyint(3) UNSIGNED NOT NULL,
  `administration_support` tinyint(3) UNSIGNED NOT NULL,
  `infrastructure` tinyint(3) UNSIGNED NOT NULL,
  `overall_rating` tinyint(3) UNSIGNED NOT NULL,
  `suggestions` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `faculty_subject_assignments`
--

CREATE TABLE `faculty_subject_assignments` (
  `assignment_id` int(10) UNSIGNED NOT NULL,
  `faculty_id` int(10) UNSIGNED NOT NULL,
  `subject_id` int(10) UNSIGNED NOT NULL,
  `academic_year` varchar(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty_subject_assignments`
--

INSERT INTO `faculty_subject_assignments` (`assignment_id`, `faculty_id`, `subject_id`, `academic_year`) VALUES
(2, 1, 1, '2025-2026'),
(1, 1, 2, '2025-2026'),
(4, 2, 8, '2025-2026'),
(3, 2, 9, '2025-2026'),
(6, 3, 13, '2025-2026'),
(5, 3, 14, '2025-2026'),
(7, 4, 17, '2025-2026'),
(8, 4, 18, '2025-2026'),
(10, 5, 22, '2025-2026'),
(9, 5, 23, '2025-2026'),
(12, 6, 1, '2025-2026'),
(11, 6, 3, '2025-2026'),
(14, 7, 7, '2025-2026'),
(13, 7, 10, '2025-2026'),
(16, 8, 12, '2025-2026'),
(15, 8, 15, '2025-2026'),
(17, 9, 17, '2025-2026'),
(18, 9, 19, '2025-2026'),
(20, 10, 23, '2025-2026'),
(19, 10, 24, '2025-2026');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_sessions`
--

CREATE TABLE `feedback_sessions` (
  `session_id` int(10) UNSIGNED NOT NULL,
  `session_title` varchar(150) NOT NULL,
  `feedback_type` enum('Student','Faculty','Alumni','Parent','Employee','Course','Subject','Infrastructure','Academic') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Draft','Published','Active','Closed','Archived') NOT NULL DEFAULT 'Draft',
  `academic_year` varchar(9) DEFAULT NULL,
  `semester` tinyint(3) UNSIGNED DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `max_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `result_visibility` enum('Private','Published','Archived') NOT NULL DEFAULT 'Private',
  `published_at` timestamp NULL DEFAULT NULL,
  `archived_at` timestamp NULL DEFAULT NULL,
  `published_by` int(10) UNSIGNED DEFAULT NULL,
  `archived_by` int(10) UNSIGNED DEFAULT NULL
) ;

--
-- Dumping data for table `feedback_sessions`
--

INSERT INTO `feedback_sessions` (`session_id`, `session_title`, `feedback_type`, `start_date`, `end_date`, `is_active`, `created_by`, `created_at`, `status`, `academic_year`, `semester`, `start_time`, `end_time`, `instructions`, `max_attempts`, `result_visibility`, `published_at`, `archived_at`, `published_by`, `archived_by`) VALUES
(2, 'test 1', 'Student', '0000-00-00', '2026-07-22', 1, 46, '2026-07-19 12:20:37', 'Active', '2025-2026', 5, '17:49:00', '18:50:00', '', 1, 'Private', NULL, NULL, NULL, NULL),
(3, 'test 2', 'Student', '0000-00-00', '2026-07-24', 1, 46, '2026-07-19 12:51:05', 'Active', '2025-2026', 5, '18:20:00', '18:20:00', '', 1, 'Private', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `feedback_submissions`
--

CREATE TABLE `feedback_submissions` (
  `submission_id` int(10) UNSIGNED NOT NULL,
  `questionnaire_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `submission_hash` varchar(64) NOT NULL COMMENT 'SHA-256 salt hash — never linked to a user_id',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback_submissions`
--

INSERT INTO `feedback_submissions` (`submission_id`, `questionnaire_id`, `session_id`, `submission_hash`, `submitted_at`) VALUES
(1, 1, 2, '61ef5879e462d1457fc66479d0f0dc506fd8bb8138d1bb93258773d57528c226', '2026-07-19 12:27:25'),
(2, 2, 3, '2727c81ce4d2e952496ecc761eaacf4a9f98498453964283db8e7a2b9604f4b6', '2026-07-19 12:52:15');

-- --------------------------------------------------------

--
-- Table structure for table `infrastructure_feedback`
--

CREATE TABLE `infrastructure_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `submitted_by` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `library` tinyint(3) UNSIGNED NOT NULL,
  `laboratory` tinyint(3) UNSIGNED NOT NULL,
  `classrooms` tinyint(3) UNSIGNED NOT NULL,
  `internet_wifi` tinyint(3) UNSIGNED NOT NULL,
  `cleanliness` tinyint(3) UNSIGNED NOT NULL,
  `canteen` tinyint(3) UNSIGNED NOT NULL,
  `sports_facilities` tinyint(3) UNSIGNED NOT NULL,
  `safety_security` tinyint(3) UNSIGNED NOT NULL,
  `extra_curricular` tinyint(3) UNSIGNED NOT NULL,
  `overall_rating` tinyint(3) UNSIGNED NOT NULL,
  `suggestions` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `type` enum('Info','Reminder','Warning','Success') NOT NULL DEFAULT 'Info',
  `title` varchar(200) NOT NULL,
  `body` text DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `parent_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`parent_id`, `user_id`, `student_id`) VALUES
(1, 31, 1),
(2, 32, 2),
(3, 33, 3),
(4, 34, 4),
(5, 35, 5),
(6, 36, 6),
(7, 37, 7),
(8, 38, 8),
(9, 39, 9),
(10, 40, 10);

-- --------------------------------------------------------

--
-- Table structure for table `parent_feedback`
--

CREATE TABLE `parent_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `parent_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `academic_performance` tinyint(3) UNSIGNED NOT NULL,
  `faculty_support` tinyint(3) UNSIGNED NOT NULL,
  `infrastructure` tinyint(3) UNSIGNED NOT NULL,
  `communication` tinyint(3) UNSIGNED NOT NULL,
  `overall_rating` tinyint(3) UNSIGNED NOT NULL,
  `suggestions` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `questionnaires`
--

CREATE TABLE `questionnaires` (
  `questionnaire_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `status` enum('Draft','Active','Closed') NOT NULL DEFAULT 'Draft',
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questionnaires`
--

INSERT INTO `questionnaires` (`questionnaire_id`, `title`, `description`, `session_id`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'test 1', '', 2, 'Active', 46, '2026-07-19 12:21:03', '2026-07-19 12:21:03'),
(2, 'test 2', '', 3, 'Draft', 46, '2026-07-19 12:51:31', '2026-07-19 12:51:31');

-- --------------------------------------------------------

--
-- Table structure for table `questionnaire_questions`
--

CREATE TABLE `questionnaire_questions` (
  `qq_id` int(10) UNSIGNED NOT NULL,
  `questionnaire_id` int(10) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `display_order` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `is_required` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questionnaire_questions`
--

INSERT INTO `questionnaire_questions` (`qq_id`, `questionnaire_id`, `question_id`, `display_order`, `is_required`) VALUES
(9, 2, 1, 1, 1),
(10, 2, 2, 2, 1),
(11, 2, 3, 3, 1),
(12, 1, 1, 1, 1),
(13, 1, 2, 2, 1),
(14, 1, 3, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `question_bank`
--

CREATE TABLE `question_bank` (
  `question_id` int(10) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('rating','mcq') NOT NULL DEFAULT 'rating',
  `category` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_bank`
--

INSERT INTO `question_bank` (`question_id`, `question_text`, `question_type`, `category`, `is_active`, `created_by`, `created_at`) VALUES
(1, 'how fun is the course', 'rating', 'course delivery', 1, 46, '2026-07-18 13:00:42'),
(2, 'How is the website', 'rating', 'course delivery', 1, 46, '2026-07-19 12:15:38'),
(3, 'IDK', 'rating', 'course delivery', 1, 46, '2026-07-19 12:15:47'),
(4, 'Add your opinion', 'mcq', 'course delivery', 1, 46, '2026-07-19 12:16:07');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(10) UNSIGNED NOT NULL,
  `report_title` varchar(200) NOT NULL,
  `report_type` enum('Department-wise','Course-wise','Subject-wise','Infrastructure','Academic','Consolidated') NOT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
  `subject_id` int(10) UNSIGNED DEFAULT NULL,
  `date_from` date NOT NULL,
  `date_to` date NOT NULL,
  `export_format` enum('PDF','Excel') NOT NULL DEFAULT 'PDF',
  `file_path` varchar(255) DEFAULT NULL,
  `generated_by` int(10) UNSIGNED NOT NULL,
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `session_target_roles`
--

CREATE TABLE `session_target_roles` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `target_role` enum('Student','Faculty','Parent','Alumni','Employee') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `session_target_roles`
--

INSERT INTO `session_target_roles` (`role_id`, `session_id`, `target_role`) VALUES
(2, 2, 'Student'),
(3, 3, 'Student');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `roll_number` varchar(30) NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
  `semester` tinyint(3) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `user_id`, `roll_number`, `department_id`, `course_id`, `semester`) VALUES
(1, 1, 'CSE2023001', 1, 1, 5),
(2, 2, 'IT2023002', 2, 1, 3),
(3, 3, 'CE2023003', 3, 1, 2),
(4, 4, 'ME2023004', 4, 1, 1),
(5, 5, 'ECE2023005', 5, 1, 4),
(6, 6, 'CSE2023006', 1, 1, 1),
(7, 7, 'IT2023007', 2, 1, 7),
(8, 8, 'CE2023008', 3, 1, 5),
(9, 9, 'ME2023009', 4, 1, 7),
(10, 10, 'ECE2023010', 5, 1, 3),
(11, 49, '125UIT1055', 3, 1, 2),
(12, 53, '2027ME056', 4, 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `student_feedback`
--

CREATE TABLE `student_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `semester` tinyint(3) UNSIGNED DEFAULT NULL,
  `subject_id` int(10) UNSIGNED NOT NULL,
  `faculty_id` int(10) UNSIGNED NOT NULL,
  `teaching_quality` tinyint(3) UNSIGNED NOT NULL,
  `communication_skills` tinyint(3) UNSIGNED NOT NULL,
  `subject_knowledge` tinyint(3) UNSIGNED NOT NULL,
  `punctuality` tinyint(3) UNSIGNED NOT NULL,
  `overall_rating` tinyint(3) UNSIGNED NOT NULL,
  `suggestions` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `subject_id` int(10) UNSIGNED NOT NULL,
  `subject_name` varchar(150) NOT NULL,
  `subject_code` varchar(20) DEFAULT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `semester` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`subject_id`, `subject_name`, `subject_code`, `course_id`, `department_id`, `semester`, `created_at`) VALUES
(1, 'Engineering Mathematics', 'CSE101', 1, 1, 1, '2020-06-01 03:30:00'),
(2, 'Professional Communication', 'CSE102', 1, 1, 2, '2020-06-01 03:30:00'),
(3, 'Environmental Science', 'CSE103', 1, 1, 5, '2020-06-01 03:30:00'),
(4, 'Data Structures & Algorithms', 'CSE104', 1, 1, 3, '2020-06-01 03:30:00'),
(5, 'Database Management Systems', 'CSE105', 1, 1, 4, '2020-06-01 03:30:00'),
(6, 'Engineering Mathematics', 'IT101', 1, 2, 1, '2020-06-01 03:30:00'),
(7, 'Professional Communication', 'IT102', 1, 2, 2, '2020-06-01 03:30:00'),
(8, 'Environmental Science', 'IT103', 1, 2, 5, '2020-06-01 03:30:00'),
(9, 'Web Technologies', 'IT104', 1, 2, 3, '2020-06-01 03:30:00'),
(10, 'Computer Networks', 'IT105', 1, 2, 4, '2020-06-01 03:30:00'),
(11, 'Engineering Mathematics', 'CE101', 1, 3, 1, '2020-06-01 03:30:00'),
(12, 'Professional Communication', 'CE102', 1, 3, 2, '2020-06-01 03:30:00'),
(13, 'Environmental Science', 'CE103', 1, 3, 5, '2020-06-01 03:30:00'),
(14, 'Structural Analysis', 'CE104', 1, 3, 3, '2020-06-01 03:30:00'),
(15, 'Surveying', 'CE105', 1, 3, 4, '2020-06-01 03:30:00'),
(16, 'Engineering Mathematics', 'ME101', 1, 4, 1, '2020-06-01 03:30:00'),
(17, 'Professional Communication', 'ME102', 1, 4, 2, '2020-06-01 03:30:00'),
(18, 'Environmental Science', 'ME103', 1, 4, 5, '2020-06-01 03:30:00'),
(19, 'Thermodynamics', 'ME104', 1, 4, 3, '2020-06-01 03:30:00'),
(20, 'Machine Design', 'ME105', 1, 4, 4, '2020-06-01 03:30:00'),
(21, 'Engineering Mathematics', 'ECE101', 1, 5, 1, '2020-06-01 03:30:00'),
(22, 'Professional Communication', 'ECE102', 1, 5, 2, '2020-06-01 03:30:00'),
(23, 'Environmental Science', 'ECE103', 1, 5, 5, '2020-06-01 03:30:00'),
(24, 'Digital Electronics', 'ECE104', 1, 5, 3, '2020-06-01 03:30:00'),
(25, 'Signals and Systems', 'ECE105', 1, 5, 4, '2020-06-01 03:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `subject_feedback`
--

CREATE TABLE `subject_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `subject_id` int(10) UNSIGNED NOT NULL,
  `faculty_id` int(10) UNSIGNED NOT NULL,
  `submitted_by` int(10) UNSIGNED NOT NULL,
  `subject_knowledge` tinyint(3) UNSIGNED NOT NULL,
  `teaching_method` tinyint(3) UNSIGNED NOT NULL,
  `practical_knowledge` tinyint(3) UNSIGNED NOT NULL,
  `learning_materials` tinyint(3) UNSIGNED NOT NULL,
  `overall_rating` tinyint(3) UNSIGNED NOT NULL,
  `suggestions` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `submission_comments`
--

CREATE TABLE `submission_comments` (
  `comment_id` int(10) UNSIGNED NOT NULL,
  `submission_id` int(10) UNSIGNED NOT NULL,
  `comment_text` text NOT NULL,
  `is_hidden` tinyint(1) NOT NULL DEFAULT 0,
  `hidden_by` int(10) UNSIGNED DEFAULT NULL,
  `hidden_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `submission_comments`
--

INSERT INTO `submission_comments` (`comment_id`, `submission_id`, `comment_text`, `is_hidden`, `hidden_by`, `hidden_at`, `created_at`) VALUES
(1, 1, 'i love it', 0, NULL, NULL, '2026-07-19 12:27:25'),
(2, 2, 'test 2 success', 0, NULL, NULL, '2026-07-19 12:52:15');

-- --------------------------------------------------------

--
-- Table structure for table `submission_responses`
--

CREATE TABLE `submission_responses` (
  `response_id` int(10) UNSIGNED NOT NULL,
  `submission_id` int(10) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `rating_value` tinyint(3) UNSIGNED NOT NULL
) ;

--
-- Dumping data for table `submission_responses`
--

INSERT INTO `submission_responses` (`response_id`, `submission_id`, `question_id`, `rating_value`) VALUES
(1, 1, 1, 4),
(2, 1, 2, 5),
(3, 1, 3, 4),
(4, 1, 4, 4),
(5, 2, 1, 1),
(6, 2, 2, 5),
(7, 2, 3, 1),
(8, 2, 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `submission_tokens`
--

CREATE TABLE `submission_tokens` (
  `token_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Used ONLY for duplicate-submission prevention. Never joined to feedback_submissions.';

--
-- Dumping data for table `submission_tokens`
--

INSERT INTO `submission_tokens` (`token_id`, `user_id`, `session_id`, `submitted_at`) VALUES
(1, 1, 2, '2026-07-19 12:27:25'),
(2, 1, 3, '2026-07-19 12:52:15');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`setting_id`, `setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES
(1, 'institution_name', 'Autonomous College', NULL, '2026-07-18 12:39:47'),
(2, 'institution_logo', '', NULL, '2026-07-18 12:39:47'),
(3, 'app_name', 'Autonomous Feedback Management System', NULL, '2026-07-18 12:39:47'),
(4, 'academic_year', '2025-2026', NULL, '2026-07-18 12:39:47'),
(5, 'current_semester', '1', NULL, '2026-07-18 12:39:47'),
(6, 'default_scale', '5', NULL, '2026-07-18 12:39:47'),
(7, 'session_timeout', '1800', NULL, '2026-07-18 12:39:47'),
(8, 'timezone', 'Asia/Kolkata', NULL, '2026-07-18 12:39:47'),
(9, 'theme', 'light', NULL, '2026-07-18 12:39:47');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `login_id` varchar(50) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `department_id` int(10) UNSIGNED DEFAULT NULL,
  `user_type` enum('Principal','HOD','Faculty','Student','Alumni','Parent','Employee','Admin') NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `login_id`, `full_name`, `email`, `mobile_number`, `department_id`, `user_type`, `password_hash`, `status`, `created_at`, `updated_at`, `last_login_at`) VALUES
(1, 'STU001', 'Lionel Messi', 'arjun.sharma1@afms.edu.in', '9700000000', 1, 'Student', '$2y$10$un6xGLHjpy0QTsDcfx1v/eLj1rlrXb1OArEod6OOAqyybfwRQjlaW', 'Active', '2024-07-01 03:30:00', '2026-07-19 13:13:00', '2024-07-31 03:30:00'),
(2, 'STU002', 'Deepak Singh', 'deepak.singh2@afms.edu.in', '9700000001', 2, 'Student', '$2b$12$dummyHashStudent002', 'Active', '2024-07-02 03:30:00', '2024-07-02 03:30:00', '2024-08-01 03:30:00'),
(3, 'STU003', 'Nikhil Bose', 'nikhil.bose3@afms.edu.in', '9700000002', 3, 'Student', '$2b$12$dummyHashStudent003', 'Active', '2024-07-03 03:30:00', '2024-07-03 03:30:00', '2024-08-02 03:30:00'),
(4, 'STU004', 'Suman Chatterjee', 'suman.chatterjee4@afms.edu.in', '9700000003', 4, 'Student', '$2b$12$dummyHashStudent004', 'Active', '2024-07-04 03:30:00', '2024-07-04 03:30:00', '2024-08-03 03:30:00'),
(5, 'STU005', 'Vivaan Patel', 'vivaan.patel5@afms.edu.in', '9700000004', 5, 'Student', '$2b$12$dummyHashStudent005', 'Active', '2024-07-05 03:30:00', '2024-07-05 03:30:00', '2024-08-04 03:30:00'),
(6, 'STU006', 'Sanjay Agarwal', 'sanjay.agarwal6@afms.edu.in', '9700000005', 1, 'Student', '$2b$12$dummyHashStudent006', 'Active', '2024-07-06 03:30:00', '2024-07-06 03:30:00', '2024-08-05 03:30:00'),
(7, 'STU007', 'Swati Nair', 'swati.nair7@afms.edu.in', '9700000006', 2, 'Student', '$2b$12$dummyHashStudent007', 'Active', '2024-07-07 03:30:00', '2024-07-07 03:30:00', '2024-08-06 03:30:00'),
(8, 'STU008', 'Sanjay Menon', 'sanjay.menon8@afms.edu.in', '9700000007', 3, 'Student', '$2b$12$dummyHashStudent008', 'Active', '2024-07-08 03:30:00', '2024-07-08 03:30:00', '2024-08-07 03:30:00'),
(9, 'STU009', 'Aarav Iyert', 'aarav.iyer9@afms.edu.in', '9700000008', 4, 'Student', '$2b$12$dummyHashStudent009', 'Active', '2024-07-09 03:30:00', '2026-07-18 08:42:58', '2024-08-08 03:30:00'),
(10, 'STU010', 'Diya Rao', 'diya.rao10@afms.edu.in', '9700000009', 5, 'Student', '$2b$12$dummyHashStudent010', 'Active', '2024-07-10 03:30:00', '2024-07-10 03:30:00', '2024-08-09 03:30:00'),
(11, 'FAC001', 'Vikram Kulkarni', 'vikram.kulkarni1@afms.edu.in', '9700000010', 1, 'Faculty', '$2b$12$dummyHashFaculty001', 'Active', '2024-07-01 03:30:00', '2024-07-01 03:30:00', '2024-07-21 03:30:00'),
(12, 'FAC002', 'Siddharth Desai', 'siddharth.desai2@afms.edu.in', '9700000011', 2, 'Faculty', '$2b$12$dummyHashFaculty002', 'Active', '2024-07-02 03:30:00', '2024-07-02 03:30:00', '2024-07-22 03:30:00'),
(13, 'FAC003', 'Ishita Joshi', 'ishita.joshi3@afms.edu.in', '9700000012', 3, 'Faculty', '$2b$12$dummyHashFaculty003', 'Active', '2024-07-03 03:30:00', '2024-07-03 03:30:00', '2024-07-23 03:30:00'),
(14, 'FAC004', 'Gaurav Verma', 'gaurav.verma4@afms.edu.in', '9700000013', 4, 'Faculty', '$2b$12$dummyHashFaculty004', 'Active', '2024-07-04 03:30:00', '2024-07-04 03:30:00', '2024-07-24 03:30:00'),
(15, 'FAC005', 'Meera Bose', 'meera.bose5@afms.edu.in', '9700000014', 5, 'Faculty', '$2b$12$dummyHashFaculty005', 'Active', '2024-07-05 03:30:00', '2024-07-05 03:30:00', '2024-07-25 03:30:00'),
(16, 'FAC006', 'Sneha Patel', 'sneha.patel6@afms.edu.in', '9700000015', 1, 'Faculty', '$2b$12$dummyHashFaculty006', 'Active', '2024-07-06 03:30:00', '2024-07-06 03:30:00', '2024-07-26 03:30:00'),
(17, 'FAC007', 'Yash Malhotra', 'yash.malhotra7@afms.edu.in', '9700000016', 2, 'Faculty', '$2b$12$dummyHashFaculty007', 'Active', '2024-07-07 03:30:00', '2024-07-07 03:30:00', '2024-07-27 03:30:00'),
(18, 'FAC008', 'Rekha Nair', 'rekha.nair8@afms.edu.in', '9700000017', 3, 'Faculty', '$2b$12$dummyHashFaculty008', 'Active', '2024-07-08 03:30:00', '2024-07-08 03:30:00', '2024-07-28 03:30:00'),
(19, 'FAC009', 'Aditya Verma', 'aditya.verma9@afms.edu.in', '9700000018', 4, 'Faculty', '$2b$12$dummyHashFaculty009', 'Active', '2024-07-09 03:30:00', '2024-07-09 03:30:00', '2024-07-29 03:30:00'),
(20, 'FAC010', 'Sanjay Mehta', 'sanjay.mehta10@afms.edu.in', '9700000019', 5, 'Faculty', '$2b$12$dummyHashFaculty010', 'Active', '2024-07-10 03:30:00', '2024-07-10 03:30:00', '2024-07-30 03:30:00'),
(21, 'ALM001', 'Swati Singh', 'swati.singh1@afms.edu.in', '9700000020', 1, 'Alumni', '$2b$12$dummyHashAlumni001', 'Active', '2024-07-01 03:30:00', '2024-07-01 03:30:00', '2024-07-11 03:30:00'),
(22, 'ALM002', 'Karan Singh', 'karan.singh2@afms.edu.in', '9700000021', 2, 'Alumni', '$2b$12$dummyHashAlumni002', 'Active', '2024-07-02 03:30:00', '2024-07-02 03:30:00', '2024-07-12 03:30:00'),
(23, 'ALM003', 'Kavya Rao', 'kavya.rao3@afms.edu.in', '9700000022', 3, 'Alumni', '$2b$12$dummyHashAlumni003', 'Active', '2024-07-03 03:30:00', '2024-07-03 03:30:00', '2024-07-13 03:30:00'),
(24, 'ALM004', 'Rekha Kulkarni', 'rekha.kulkarni4@afms.edu.in', '9700000023', 4, 'Alumni', '$2b$12$dummyHashAlumni004', 'Active', '2024-07-04 03:30:00', '2024-07-04 03:30:00', '2024-07-14 03:30:00'),
(25, 'ALM005', 'Kavya Menon', 'kavya.menon5@afms.edu.in', '9700000024', 5, 'Alumni', '$2b$12$dummyHashAlumni005', 'Active', '2024-07-05 03:30:00', '2024-07-05 03:30:00', '2024-07-15 03:30:00'),
(26, 'ALM006', 'Rahul Singh', 'rahul.singh6@afms.edu.in', '9700000025', 1, 'Alumni', '$2b$12$dummyHashAlumni006', 'Active', '2024-07-06 03:30:00', '2024-07-06 03:30:00', '2024-07-16 03:30:00'),
(27, 'ALM007', 'Kirti Rao', 'kirti.rao7@afms.edu.in', '9700000026', 2, 'Alumni', '$2b$12$dummyHashAlumni007', 'Active', '2024-07-07 03:30:00', '2024-07-07 03:30:00', '2024-07-17 03:30:00'),
(28, 'ALM008', 'Neha Kapoor', 'neha.kapoor8@afms.edu.in', '9700000027', 3, 'Alumni', '$2b$12$dummyHashAlumni008', 'Active', '2024-07-08 03:30:00', '2024-07-08 03:30:00', '2024-07-18 03:30:00'),
(29, 'ALM009', 'Sanjay Reddy', 'sanjay.reddy9@afms.edu.in', '9700000028', 4, 'Alumni', '$2b$12$dummyHashAlumni009', 'Active', '2024-07-09 03:30:00', '2024-07-09 03:30:00', '2024-07-19 03:30:00'),
(30, 'ALM010', 'Siddharth Verma', 'siddharth.verma10@afms.edu.in', '9700000029', 5, 'Alumni', '$2b$12$dummyHashAlumni010', 'Active', '2024-07-10 03:30:00', '2024-07-10 03:30:00', '2024-07-20 03:30:00'),
(31, 'PAR001', 'Suresh Chatterjee', 'suresh.chatterjee1@afms.edu.in', '9700000030', 1, 'Parent', '$2b$12$dummyHashParent001', 'Active', '2024-07-01 03:30:00', '2024-07-01 03:30:00', '2024-07-06 03:30:00'),
(32, 'PAR002', 'Lata Patel', 'lata.patel2@afms.edu.in', '9700000031', 2, 'Parent', '$2b$12$dummyHashParent002', 'Active', '2024-07-02 03:30:00', '2024-07-02 03:30:00', '2024-07-07 03:30:00'),
(33, 'PAR003', 'Sneha Desai', 'sneha.desai3@afms.edu.in', '9700000032', 3, 'Parent', '$2b$12$dummyHashParent003', 'Active', '2024-07-03 03:30:00', '2024-07-03 03:30:00', '2024-07-08 03:30:00'),
(34, 'PAR004', 'Lata Menon', 'lata.menon4@afms.edu.in', '9700000033', 4, 'Parent', '$2b$12$dummyHashParent004', 'Active', '2024-07-04 03:30:00', '2024-07-04 03:30:00', '2024-07-09 03:30:00'),
(35, 'PAR005', 'Nisha Rao', 'nisha.rao5@afms.edu.in', '9700000034', 5, 'Parent', '$2b$12$dummyHashParent005', 'Active', '2024-07-05 03:30:00', '2024-07-05 03:30:00', '2024-07-10 03:30:00'),
(36, 'PAR006', 'Swati Sharma', 'swati.sharma6@afms.edu.in', '9700000035', 1, 'Parent', '$2b$12$dummyHashParent006', 'Active', '2024-07-06 03:30:00', '2024-07-06 03:30:00', '2024-07-11 03:30:00'),
(37, 'PAR007', 'Arjun Bose', 'arjun.bose7@afms.edu.in', '9700000036', 2, 'Parent', '$2b$12$dummyHashParent007', 'Active', '2024-07-07 03:30:00', '2024-07-07 03:30:00', '2024-07-12 03:30:00'),
(38, 'PAR008', 'Harish Kulkarni', 'harish.kulkarni8@afms.edu.in', '9700000037', 3, 'Parent', '$2b$12$dummyHashParent008', 'Active', '2024-07-08 03:30:00', '2024-07-08 03:30:00', '2024-07-13 03:30:00'),
(39, 'PAR009', 'Arjun Mehta', 'arjun.mehta9@afms.edu.in', '9700000038', 4, 'Parent', '$2b$12$dummyHashParent009', 'Active', '2024-07-09 03:30:00', '2024-07-09 03:30:00', '2024-07-14 03:30:00'),
(40, 'PAR010', 'Neha Iyer', 'neha.iyer10@afms.edu.in', '9700000039', 5, 'Parent', '$2b$12$dummyHashParent010', 'Active', '2024-07-10 03:30:00', '2024-07-10 03:30:00', '2024-07-15 03:30:00'),
(41, 'ADM001', 'Meera Sharma', 'meera.sharma1@afms.edu.in', '9700000040', NULL, 'Admin', '$2b$12$dummyHashAdmin001', 'Active', '2024-07-01 03:30:00', '2024-07-01 03:30:00', '2024-07-02 03:30:00'),
(42, 'ADM002', 'Gaurav Agarwal', 'gaurav.agarwal2@afms.edu.in', '9700000041', NULL, 'Admin', '$2b$12$dummyHashAdmin002', 'Active', '2024-07-02 03:30:00', '2024-07-02 03:30:00', '2024-07-03 03:30:00'),
(43, 'ADM003', 'Ramesh Agarwal', 'ramesh.agarwal3@afms.edu.in', '9700000042', 1, 'Admin', '$2b$12$dummyHashAdmin003', 'Active', '2024-07-03 03:30:00', '2024-07-03 03:30:00', '2024-07-04 03:30:00'),
(44, 'ADM004', 'Nikhil Mehta', 'nikhil.mehta4@afms.edu.in', '9700000043', 3, 'Admin', '$2b$12$dummyHashAdmin004', 'Active', '2024-07-04 03:30:00', '2024-07-04 03:30:00', '2024-07-05 03:30:00'),
(45, 'ADM005', 'Shreya Malhotra', 'shreya.malhotra5@afms.edu.in', '9700000044', 5, 'Admin', '$2b$12$dummyHashAdmin005', 'Active', '2024-07-05 03:30:00', '2024-07-05 03:30:00', '2024-07-06 03:30:00'),
(46, 'ADMIN001', 'System Administrator', 'admin@afms.edu', '0000000000', NULL, 'Admin', '$2y$10$t2PduxFcd6iNzp8p65gr4euutf2J2YHD8k/WO511i73Zp06dCcsgO', 'Active', '2026-07-18 08:23:24', '2026-07-18 08:23:24', NULL),
(49, 'ABC0069', 'Ghost', 'ghost69brz@gmail.com', '1234567891', 3, 'Student', '$2y$10$HjF.37lErjXmum8gBc9ELO7IgtPVPB0zWrJeQUCdNIbP8CyDGTKrS', 'Active', '2026-07-18 08:37:44', '2026-07-18 08:37:44', NULL),
(53, 'STU788', 'john doe', 'john@gmail.com', '9456754690', 4, 'Student', '$2y$10$lHK3V6i7Jy2GTOUFPIsR4u3063.wXFJLnbh36n5WVG2h31fF4F92G', 'Active', '2026-07-18 11:35:59', '2026-07-18 11:35:59', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_feedback`
--
ALTER TABLE `academic_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_acf_session` (`session_id`),
  ADD KEY `fk_acf_submitter` (`submitted_by`),
  ADD KEY `fk_acf_department` (`department_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `uq_admin_user` (`user_id`);

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`alumni_id`),
  ADD UNIQUE KEY `uq_alumni_user` (`user_id`),
  ADD KEY `fk_alumni_department` (`department_id`);

--
-- Indexes for table `alumni_feedback`
--
ALTER TABLE `alumni_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD UNIQUE KEY `uq_af_once_per_session` (`session_id`,`alumni_id`),
  ADD KEY `fk_af_alumni` (`alumni_id`),
  ADD KEY `idx_af_dept` (`department_id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`),
  ADD KEY `fk_ann_session` (`linked_session_id`),
  ADD KEY `fk_ann_creator` (`created_by`),
  ADD KEY `idx_ann_status` (`status`),
  ADD KEY `idx_ann_dates` (`start_date`,`end_date`);

--
-- Indexes for table `announcement_audience`
--
ALTER TABLE `announcement_audience`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_aa` (`announcement_id`,`target_role`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_al_admin` (`admin_id`),
  ADD KEY `idx_al_created` (`created_at`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `uq_course_per_dept` (`course_name`,`department_id`),
  ADD KEY `fk_courses_department` (`department_id`);

--
-- Indexes for table `course_feedback`
--
ALTER TABLE `course_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_cf_session` (`session_id`),
  ADD KEY `fk_cf_department` (`department_id`),
  ADD KEY `fk_cf_submitter` (`submitted_by`),
  ADD KEY `idx_cf_course` (`course_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `uq_department_name` (`department_name`),
  ADD UNIQUE KEY `uq_department_code` (`department_code`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`),
  ADD UNIQUE KEY `uq_employee_user` (`user_id`),
  ADD KEY `fk_employees_department` (`department_id`);

--
-- Indexes for table `employee_feedback`
--
ALTER TABLE `employee_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD UNIQUE KEY `uq_ef_once_per_session` (`session_id`,`employee_id`),
  ADD KEY `fk_ef_employee` (`employee_id`),
  ADD KEY `idx_ef_dept` (`department_id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`faculty_id`),
  ADD UNIQUE KEY `uq_faculty_user` (`user_id`),
  ADD KEY `fk_faculty_department` (`department_id`);

--
-- Indexes for table `faculty_feedback`
--
ALTER TABLE `faculty_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD UNIQUE KEY `uq_ff_once_per_session` (`session_id`,`faculty_id`),
  ADD KEY `fk_ff_faculty` (`faculty_id`),
  ADD KEY `idx_ff_dept` (`department_id`);

--
-- Indexes for table `faculty_subject_assignments`
--
ALTER TABLE `faculty_subject_assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD UNIQUE KEY `uq_faculty_subject_year` (`faculty_id`,`subject_id`,`academic_year`),
  ADD KEY `fk_fsa_subject` (`subject_id`);

--
-- Indexes for table `feedback_sessions`
--
ALTER TABLE `feedback_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `fk_session_creator` (`created_by`),
  ADD KEY `idx_session_type_active` (`feedback_type`,`is_active`);

--
-- Indexes for table `feedback_submissions`
--
ALTER TABLE `feedback_submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `idx_fsub_session` (`session_id`),
  ADD KEY `idx_fsub_q` (`questionnaire_id`);

--
-- Indexes for table `infrastructure_feedback`
--
ALTER TABLE `infrastructure_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_inf_session` (`session_id`),
  ADD KEY `fk_inf_submitter` (`submitted_by`),
  ADD KEY `fk_inf_department` (`department_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notif_user` (`user_id`),
  ADD KEY `idx_notif_unread` (`user_id`,`is_read`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`parent_id`),
  ADD UNIQUE KEY `uq_parent_user` (`user_id`),
  ADD KEY `fk_parents_student` (`student_id`);

--
-- Indexes for table `parent_feedback`
--
ALTER TABLE `parent_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD UNIQUE KEY `uq_pf_once_per_session` (`session_id`,`parent_id`,`student_id`),
  ADD KEY `fk_pf_parent` (`parent_id`),
  ADD KEY `fk_pf_student` (`student_id`),
  ADD KEY `idx_pf_dept` (`department_id`);

--
-- Indexes for table `questionnaires`
--
ALTER TABLE `questionnaires`
  ADD PRIMARY KEY (`questionnaire_id`),
  ADD KEY `fk_q_creator` (`created_by`),
  ADD KEY `idx_q_session` (`session_id`),
  ADD KEY `idx_q_status` (`status`);

--
-- Indexes for table `questionnaire_questions`
--
ALTER TABLE `questionnaire_questions`
  ADD PRIMARY KEY (`qq_id`),
  ADD UNIQUE KEY `uq_qq` (`questionnaire_id`,`question_id`),
  ADD KEY `fk_qq_question` (`question_id`),
  ADD KEY `idx_qq_q` (`questionnaire_id`);

--
-- Indexes for table `question_bank`
--
ALTER TABLE `question_bank`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `fk_qb_creator` (`created_by`),
  ADD KEY `idx_qb_active` (`is_active`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `fk_reports_department` (`department_id`),
  ADD KEY `fk_reports_course` (`course_id`),
  ADD KEY `fk_reports_subject` (`subject_id`),
  ADD KEY `fk_reports_admin` (`generated_by`);

--
-- Indexes for table `session_target_roles`
--
ALTER TABLE `session_target_roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `uq_session_role` (`session_id`,`target_role`),
  ADD KEY `idx_str_session` (`session_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `uq_student_user` (`user_id`),
  ADD UNIQUE KEY `uq_roll_number` (`roll_number`),
  ADD KEY `fk_students_department` (`department_id`),
  ADD KEY `fk_students_course` (`course_id`);

--
-- Indexes for table `student_feedback`
--
ALTER TABLE `student_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD UNIQUE KEY `uq_sf_once_per_session` (`session_id`,`student_id`,`subject_id`),
  ADD KEY `fk_sf_student` (`student_id`),
  ADD KEY `fk_sf_subject` (`subject_id`),
  ADD KEY `fk_sf_faculty` (`faculty_id`),
  ADD KEY `idx_sf_dept_subject` (`department_id`,`subject_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`subject_id`),
  ADD KEY `fk_subjects_course` (`course_id`),
  ADD KEY `fk_subjects_department` (`department_id`);

--
-- Indexes for table `subject_feedback`
--
ALTER TABLE `subject_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_subf_session` (`session_id`),
  ADD KEY `fk_subf_faculty` (`faculty_id`),
  ADD KEY `fk_subf_submitter` (`submitted_by`),
  ADD KEY `idx_subf_subject` (`subject_id`);

--
-- Indexes for table `submission_comments`
--
ALTER TABLE `submission_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `fk_sc_moderator` (`hidden_by`),
  ADD KEY `idx_sc_sub` (`submission_id`);

--
-- Indexes for table `submission_responses`
--
ALTER TABLE `submission_responses`
  ADD PRIMARY KEY (`response_id`),
  ADD KEY `idx_sr_sub` (`submission_id`),
  ADD KEY `idx_sr_q` (`question_id`);

--
-- Indexes for table `submission_tokens`
--
ALTER TABLE `submission_tokens`
  ADD PRIMARY KEY (`token_id`),
  ADD UNIQUE KEY `uq_st_user_session` (`user_id`,`session_id`),
  ADD KEY `fk_st_session` (`session_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `uq_setting_key` (`setting_key`),
  ADD KEY `fk_ss_updater` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_login_id` (`login_id`),
  ADD UNIQUE KEY `uq_email` (`email`),
  ADD KEY `fk_users_department` (`department_id`),
  ADD KEY `idx_user_type` (`user_type`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_feedback`
--
ALTER TABLE `academic_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `alumni`
--
ALTER TABLE `alumni`
  MODIFY `alumni_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `alumni_feedback`
--
ALTER TABLE `alumni_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `announcement_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `announcement_audience`
--
ALTER TABLE `announcement_audience`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `course_feedback`
--
ALTER TABLE `course_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_feedback`
--
ALTER TABLE `employee_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `faculty_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `faculty_feedback`
--
ALTER TABLE `faculty_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faculty_subject_assignments`
--
ALTER TABLE `faculty_subject_assignments`
  MODIFY `assignment_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `feedback_sessions`
--
ALTER TABLE `feedback_sessions`
  MODIFY `session_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback_submissions`
--
ALTER TABLE `feedback_submissions`
  MODIFY `submission_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `infrastructure_feedback`
--
ALTER TABLE `infrastructure_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parents`
--
ALTER TABLE `parents`
  MODIFY `parent_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `parent_feedback`
--
ALTER TABLE `parent_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questionnaires`
--
ALTER TABLE `questionnaires`
  MODIFY `questionnaire_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `questionnaire_questions`
--
ALTER TABLE `questionnaire_questions`
  MODIFY `qq_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `question_bank`
--
ALTER TABLE `question_bank`
  MODIFY `question_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `session_target_roles`
--
ALTER TABLE `session_target_roles`
  MODIFY `role_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `student_feedback`
--
ALTER TABLE `student_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `subject_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `subject_feedback`
--
ALTER TABLE `subject_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `submission_comments`
--
ALTER TABLE `submission_comments`
  MODIFY `comment_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `submission_responses`
--
ALTER TABLE `submission_responses`
  MODIFY `response_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `submission_tokens`
--
ALTER TABLE `submission_tokens`
  MODIFY `token_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `setting_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `academic_feedback`
--
ALTER TABLE `academic_feedback`
  ADD CONSTRAINT `fk_acf_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_acf_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_acf_submitter` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `fk_admins_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `alumni`
--
ALTER TABLE `alumni`
  ADD CONSTRAINT `fk_alumni_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alumni_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `alumni_feedback`
--
ALTER TABLE `alumni_feedback`
  ADD CONSTRAINT `fk_af_alumni` FOREIGN KEY (`alumni_id`) REFERENCES `alumni` (`alumni_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_af_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_af_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE;

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `fk_ann_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_ann_session` FOREIGN KEY (`linked_session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE SET NULL;

--
-- Constraints for table `announcement_audience`
--
ALTER TABLE `announcement_audience`
  ADD CONSTRAINT `fk_aa_announcement` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`announcement_id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_al_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE CASCADE;

--
-- Constraints for table `course_feedback`
--
ALTER TABLE `course_feedback`
  ADD CONSTRAINT `fk_cf_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`),
  ADD CONSTRAINT `fk_cf_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_cf_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cf_submitter` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `fk_employees_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_employees_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `employee_feedback`
--
ALTER TABLE `employee_feedback`
  ADD CONSTRAINT `fk_ef_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_ef_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ef_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE;

--
-- Constraints for table `faculty`
--
ALTER TABLE `faculty`
  ADD CONSTRAINT `fk_faculty_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_faculty_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `faculty_feedback`
--
ALTER TABLE `faculty_feedback`
  ADD CONSTRAINT `fk_ff_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_ff_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ff_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE;

--
-- Constraints for table `faculty_subject_assignments`
--
ALTER TABLE `faculty_subject_assignments`
  ADD CONSTRAINT `fk_fsa_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_fsa_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `feedback_sessions`
--
ALTER TABLE `feedback_sessions`
  ADD CONSTRAINT `fk_session_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `feedback_submissions`
--
ALTER TABLE `feedback_submissions`
  ADD CONSTRAINT `fk_fsub_questionnaire` FOREIGN KEY (`questionnaire_id`) REFERENCES `questionnaires` (`questionnaire_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_fsub_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE;

--
-- Constraints for table `infrastructure_feedback`
--
ALTER TABLE `infrastructure_feedback`
  ADD CONSTRAINT `fk_inf_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_inf_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_inf_submitter` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `parents`
--
ALTER TABLE `parents`
  ADD CONSTRAINT `fk_parents_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_parents_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `parent_feedback`
--
ALTER TABLE `parent_feedback`
  ADD CONSTRAINT `fk_pf_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_pf_parent` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`parent_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pf_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pf_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`);

--
-- Constraints for table `questionnaires`
--
ALTER TABLE `questionnaires`
  ADD CONSTRAINT `fk_q_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_q_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE;

--
-- Constraints for table `questionnaire_questions`
--
ALTER TABLE `questionnaire_questions`
  ADD CONSTRAINT `fk_qq_question` FOREIGN KEY (`question_id`) REFERENCES `question_bank` (`question_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_qq_questionnaire` FOREIGN KEY (`questionnaire_id`) REFERENCES `questionnaires` (`questionnaire_id`) ON DELETE CASCADE;

--
-- Constraints for table `question_bank`
--
ALTER TABLE `question_bank`
  ADD CONSTRAINT `fk_qb_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `fk_reports_admin` FOREIGN KEY (`generated_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_reports_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`),
  ADD CONSTRAINT `fk_reports_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_reports_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`);

--
-- Constraints for table `session_target_roles`
--
ALTER TABLE `session_target_roles`
  ADD CONSTRAINT `fk_str_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_students_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `student_feedback`
--
ALTER TABLE `student_feedback`
  ADD CONSTRAINT `fk_sf_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`),
  ADD CONSTRAINT `fk_sf_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`),
  ADD CONSTRAINT `fk_sf_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sf_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sf_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`);

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `fk_subjects_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_subjects_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON UPDATE CASCADE;

--
-- Constraints for table `subject_feedback`
--
ALTER TABLE `subject_feedback`
  ADD CONSTRAINT `fk_subf_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`),
  ADD CONSTRAINT `fk_subf_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_subf_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`),
  ADD CONSTRAINT `fk_subf_submitter` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `submission_comments`
--
ALTER TABLE `submission_comments`
  ADD CONSTRAINT `fk_sc_moderator` FOREIGN KEY (`hidden_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_sc_submission` FOREIGN KEY (`submission_id`) REFERENCES `feedback_submissions` (`submission_id`) ON DELETE CASCADE;

--
-- Constraints for table `submission_responses`
--
ALTER TABLE `submission_responses`
  ADD CONSTRAINT `fk_sr_question` FOREIGN KEY (`question_id`) REFERENCES `question_bank` (`question_id`),
  ADD CONSTRAINT `fk_sr_submission` FOREIGN KEY (`submission_id`) REFERENCES `feedback_submissions` (`submission_id`) ON DELETE CASCADE;

--
-- Constraints for table `submission_tokens`
--
ALTER TABLE `submission_tokens`
  ADD CONSTRAINT `fk_st_session` FOREIGN KEY (`session_id`) REFERENCES `feedback_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_st_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `fk_ss_updater` FOREIGN KEY (`updated_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
