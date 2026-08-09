-- =====================================================
-- TTMS (Time Table Management System) — Database Schema
-- K.D. Polytechnic, Patan
-- =====================================================
-- HOW TO USE:
-- 1. Open phpMyAdmin in XAMPP (http://localhost/phpmyadmin)
-- 2. Click "Import" tab at the top
-- 3. Choose this file and click "Go"
-- This will create the database, all tables, and insert sample data.
-- =====================================================

-- Create database (if not exists) and use it
CREATE DATABASE IF NOT EXISTS `ttms_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ttms_db`;

-- Make the import repeatable during development/testing.
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `tutorials`;
DROP TABLE IF EXISTS `labs`;
DROP TABLE IF EXISTS `classes`;
DROP TABLE IF EXISTS `subjects`;
DROP TABLE IF EXISTS `parents`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `faculties`;
DROP TABLE IF EXISTS `resources`;
DROP TABLE IF EXISTS `terms`;
DROP TABLE IF EXISTS `branches`;
DROP TABLE IF EXISTS `admin_users`;
SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- TABLE 1: admin_users (for login authentication)
-- =====================================================
CREATE TABLE IF NOT EXISTS `admin_users` (
    `admin_id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,          -- Stores bcrypt hashed password
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 2: terms (Semester / Term Management)
-- =====================================================
CREATE TABLE IF NOT EXISTS `terms` (
    `term_id` INT AUTO_INCREMENT PRIMARY KEY,
    `term_name` VARCHAR(50) NOT NULL,           -- e.g., "261", "262"
    `term_type` ENUM('Odd', 'Even') NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `uq_terms_name_type` UNIQUE (`term_name`, `term_type`)
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 3: classes (Class Management under Term)
-- =====================================================
CREATE TABLE IF NOT EXISTS `classes` (
    `class_id` INT AUTO_INCREMENT PRIMARY KEY,
    `term_id` INT NOT NULL,
    `semester` INT NOT NULL,                    -- 1 to 6
    `class_name` VARCHAR(50) NOT NULL,          -- e.g., 'A', 'B', 'C'
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `uq_class_term_sem_name` UNIQUE (`term_id`, `semester`, `class_name`),
    CONSTRAINT `fk_classes_term` FOREIGN KEY (`term_id`) REFERENCES `terms`(`term_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 4: labs (Lab Management under Class)
-- =====================================================
CREATE TABLE IF NOT EXISTS `labs` (
    `lab_id` INT AUTO_INCREMENT PRIMARY KEY,
    `class_id` INT NOT NULL,
    `lab_name` VARCHAR(50) NOT NULL,            -- e.g., 'Lab 1', 'Lab 2'
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `uq_lab_class_name` UNIQUE (`class_id`, `lab_name`),
    CONSTRAINT `fk_labs_class` FOREIGN KEY (`class_id`) REFERENCES `classes`(`class_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 5: tutorials (Tutorial Management under Class)
-- =====================================================
CREATE TABLE IF NOT EXISTS `tutorials` (
    `tutorial_id` INT AUTO_INCREMENT PRIMARY KEY,
    `class_id` INT NOT NULL,
    `tutorial_name` VARCHAR(50) NOT NULL,       -- e.g., 'Tut 1', 'Tut 2'
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `uq_tutorial_class_name` UNIQUE (`class_id`, `tutorial_name`),
    CONSTRAINT `fk_tutorials_class` FOREIGN KEY (`class_id`) REFERENCES `classes`(`class_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 6: resources (Classroom, Lab, PC Management)
-- =====================================================
CREATE TABLE IF NOT EXISTS `resources` (
    `resource_id` INT AUTO_INCREMENT PRIMARY KEY,
    `resource_name` VARCHAR(100) NOT NULL UNIQUE, -- e.g., "Classroom A1"
    `resource_type` ENUM('Classroom', 'Lab', 'PC', 'Other') NOT NULL,
    `capacity` INT DEFAULT NULL,                -- Number of seats/stations
    `status` ENUM('Available', 'Unavailable') DEFAULT 'Available',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 7: branches (Department / Branch Management)
-- =====================================================
CREATE TABLE IF NOT EXISTS `branches` (
    `branch_id` INT AUTO_INCREMENT PRIMARY KEY,
    `branch_name` VARCHAR(100) NOT NULL UNIQUE, -- e.g., "Computer Engineering"
    `branch_code` VARCHAR(10) NOT NULL UNIQUE,  -- e.g., "07", "19", "06", "09"
    `branch_short_name` VARCHAR(10) NOT NULL UNIQUE, -- e.g., "CO", "ME", "CE", "EE"
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 8: faculties (Faculty / Teacher Management)
-- =====================================================
CREATE TABLE IF NOT EXISTS `faculties` (
    `faculty_id` INT AUTO_INCREMENT PRIMARY KEY,
    `faculty_initial` VARCHAR(10) NOT NULL UNIQUE, -- e.g., "KMM", "MCT"
    `faculty_name` VARCHAR(100) NOT NULL,       -- Full name
    `branch_id` INT NOT NULL,                   -- Which branch they belong to
    `email` VARCHAR(100) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `username` VARCHAR(50) DEFAULT NULL UNIQUE,
    `password` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`branch_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 9: students (Student Login)
-- =====================================================
CREATE TABLE IF NOT EXISTS `students` (
    `student_id` INT AUTO_INCREMENT PRIMARY KEY,
    `enrollment_no` VARCHAR(30) NOT NULL UNIQUE,
    `student_name` VARCHAR(100) NOT NULL,
    `branch_id` INT NOT NULL,
    `term_id` INT NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`branch_id`) ON DELETE CASCADE,
    FOREIGN KEY (`term_id`) REFERENCES `terms`(`term_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 10: parents (Parent Login)
-- =====================================================
CREATE TABLE IF NOT EXISTS `parents` (
    `parent_id` INT AUTO_INCREMENT PRIMARY KEY,
    `parent_name` VARCHAR(100) NOT NULL,
    `student_id` INT NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`student_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABLE 11: subjects (Subject Management)
-- =====================================================
CREATE TABLE IF NOT EXISTS `subjects` (
    `subject_id` INT AUTO_INCREMENT PRIMARY KEY,
    `subject_name` VARCHAR(100) NOT NULL,
    `subject_code` VARCHAR(20) NOT NULL,
    `subject_initial` VARCHAR(20) NOT NULL,     -- e.g., "WD", "DBMS", "DS"
    `branch_id` INT NOT NULL,                   -- Which branch this subject belongs to
    `term_id` INT NOT NULL,                     -- Which term/semester
    `faculty_id` INT DEFAULT NULL,              -- Assigned teacher (nullable)
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `uq_subject_code_branch_term` UNIQUE (`branch_id`, `term_id`, `subject_code`),
    CONSTRAINT `uq_subject_initial_branch_term` UNIQUE (`branch_id`, `term_id`, `subject_initial`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`branch_id`) ON DELETE CASCADE,
    FOREIGN KEY (`term_id`) REFERENCES `terms`(`term_id`) ON DELETE CASCADE,
    FOREIGN KEY (`faculty_id`) REFERENCES `faculties`(`faculty_id`) ON DELETE SET NULL
) ENGINE=InnoDB;


-- =====================================================
-- SEED DATA — Sample records for testing/demo
-- =====================================================

-- Default Admin User
-- Username: admin | Password: admin123
INSERT INTO `admin_users` (`username`, `password`) VALUES
('admin', '$2y$10$S6LfqryBY5r9Gtt8TOYzge6IJaOXqMshEtT1e0gq3l2cKlwLLmGXi');

-- 4 Branches of K.D. Polytechnic with fixed codes & short names
INSERT INTO `branches` (`branch_name`, `branch_code`, `branch_short_name`) VALUES
('Computer Engineering', '07', 'CO'),
('Mechanical Engineering', '19', 'ME'),
('Civil Engineering', '06', 'CE'),
('Electrical Engineering', '09', 'EE');

-- 3 Sample Terms with Odd/Even term_type
INSERT INTO `terms` (`term_name`, `term_type`) VALUES
('261', 'Odd'),
('262', 'Even'),
('251', 'Odd');

-- Sample Classes
INSERT INTO `classes` (`term_id`, `semester`, `class_name`) VALUES
(1, 5, 'A'),
(1, 5, 'B'),
(2, 6, 'A');

-- Sample Labs
INSERT INTO `labs` (`class_id`, `lab_name`) VALUES
(1, 'Lab 1'),
(1, 'Lab 2'),
(2, 'Lab 1');

-- Sample Tutorials
INSERT INTO `tutorials` (`class_id`, `tutorial_name`) VALUES
(1, 'Tut 1'),
(2, 'Tut 1');

-- 4 Sample Resources
INSERT INTO `resources` (`resource_name`, `resource_type`, `capacity`, `status`) VALUES
('Classroom A1', 'Classroom', 60, 'Available'),
('Classroom A2', 'Classroom', 60, 'Available'),
('Computer Lab 1', 'Lab', 30, 'Available'),
('Computer Lab 2', 'Lab', 30, 'Unavailable');

-- 6 Faculty Members (all assigned to Computer Engineering branch_id=1)
INSERT INTO `faculties` (`faculty_initial`, `faculty_name`, `branch_id`, `email`, `phone`, `username`, `password`) VALUES
('KMM', 'Prof. K.M. Mehta', 1, 'kmm@kdpoly.ac.in', '9876543210', 'faculty1', '$2y$10$YnobQ5Ofbq2lRxzJ7eD1f.JSKuHYIm/HOsw/Cr5jEeC1FvRD6K7Wq'),
('MCT', 'Prof. M.C. Trivedi', 1, 'mct@kdpoly.ac.in', '9876543211', NULL, NULL),
('NAP', 'Prof. N.A. Patel', 1, 'nap@kdpoly.ac.in', '9876543212', NULL, NULL),
('MRT', 'Prof. M.R. Thakkar', 1, 'mrt@kdpoly.ac.in', '9876543213', NULL, NULL),
('YRP', 'Prof. Y.R. Parmar', 1, 'yrp@kdpoly.ac.in', '9876543214', NULL, NULL),
('PMP', 'Prof. P.M. Prajapati', 1, 'pmp@kdpoly.ac.in', '9876543215', NULL, NULL);

-- Student login sample: username student1 | password student123
INSERT INTO `students` (`enrollment_no`, `student_name`, `branch_id`, `term_id`, `username`, `password`) VALUES
('230010107001', 'Student One', 1, 1, 'student1', '$2y$10$f/CKL5iSgbkNKcsyM12tEeyqvHaZ/E/aJ3CxXqWWrNhG7FhCC2TH.');

-- Parent login sample: username parent1 | password parent123
INSERT INTO `parents` (`parent_name`, `student_id`, `email`, `phone`, `username`, `password`) VALUES
('Parent One', 1, 'parent1@example.com', '9876500001', 'parent1', '$2y$10$Ol.0zlLgvtQNGJvgnOiXAuW2X7MWFVpZHt/MTGuTjHaL3n3jnwCAi');

-- 3 Sample Subjects with subject_initial
INSERT INTO `subjects` (`subject_name`, `subject_code`, `subject_initial`, `branch_id`, `term_id`, `faculty_id`) VALUES
('Web Development', 'CO261', 'WD', 1, 1, 1),
('Database Management System', 'CO262', 'DBMS', 1, 1, 2),
('Data Structures', 'CO251', 'DS', 1, 3, 3);
