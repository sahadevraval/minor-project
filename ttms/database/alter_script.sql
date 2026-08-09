-- =====================================================
-- TTMS Database Alter Script
-- Apply this to an existing ttms_db from phpMyAdmin.
-- This script preserves records and guards repeat ALTERs.
-- =====================================================

USE `ttms_db`;

SET FOREIGN_KEY_CHECKS = 0;

-- TERMS: remove year_level, convert term_type, and add unique key.
SET @sql = (
    SELECT IF(COUNT(*) > 0,
        'ALTER TABLE `terms` DROP COLUMN `year_level`',
        'SELECT ''terms.year_level already removed''')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'terms' AND COLUMN_NAME = 'year_level'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

ALTER TABLE `terms` MODIFY COLUMN `term_type` VARCHAR(50);
UPDATE `terms` SET `term_type` = 'Odd' WHERE `term_type` LIKE '%First%' OR `term_type` LIKE '%1st%' OR `term_type` IS NULL OR `term_type` = '';
UPDATE `terms` SET `term_type` = 'Even' WHERE `term_type` LIKE '%Second%' OR `term_type` LIKE '%2nd%';
UPDATE `terms` SET `term_type` = 'Odd' WHERE `term_type` NOT IN ('Odd', 'Even');
ALTER TABLE `terms` MODIFY COLUMN `term_type` ENUM('Odd', 'Even') NOT NULL DEFAULT 'Odd';

UPDATE `terms` t1
JOIN `terms` t2 ON t1.term_id > t2.term_id
    AND t1.term_name = t2.term_name
    AND t1.term_type = t2.term_type
SET t1.term_name = LEFT(CONCAT(t1.term_name, '-', t1.term_id), 50);

SET @sql = (
    SELECT IF(COUNT(*) = 0,
        'ALTER TABLE `terms` ADD CONSTRAINT `uq_terms_name_type` UNIQUE (`term_name`, `term_type`)',
        'SELECT ''uq_terms_name_type already exists''')
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'terms' AND CONSTRAINT_NAME = 'uq_terms_name_type'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- CLASS, LAB, AND TUTORIAL MANAGEMENT TABLES.
CREATE TABLE IF NOT EXISTS `classes` (
    `class_id` INT AUTO_INCREMENT PRIMARY KEY,
    `term_id` INT NOT NULL,
    `semester` INT NOT NULL,
    `class_name` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `uq_class_term_sem_name` UNIQUE (`term_id`, `semester`, `class_name`),
    CONSTRAINT `fk_classes_term` FOREIGN KEY (`term_id`) REFERENCES `terms`(`term_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `labs` (
    `lab_id` INT AUTO_INCREMENT PRIMARY KEY,
    `class_id` INT NOT NULL,
    `lab_name` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `uq_lab_class_name` UNIQUE (`class_id`, `lab_name`),
    CONSTRAINT `fk_labs_class` FOREIGN KEY (`class_id`) REFERENCES `classes`(`class_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `tutorials` (
    `tutorial_id` INT AUTO_INCREMENT PRIMARY KEY,
    `class_id` INT NOT NULL,
    `tutorial_name` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `uq_tutorial_class_name` UNIQUE (`class_id`, `tutorial_name`),
    CONSTRAINT `fk_tutorials_class` FOREIGN KEY (`class_id`) REFERENCES `classes`(`class_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- BRANCHES: codes, short names, and unique constraints.
ALTER TABLE `branches` MODIFY COLUMN `branch_code` VARCHAR(10) NOT NULL;

SET @sql = (
    SELECT IF(COUNT(*) = 0,
        'ALTER TABLE `branches` ADD COLUMN `branch_short_name` VARCHAR(10) DEFAULT NULL AFTER `branch_name`',
        'SELECT ''branches.branch_short_name already exists''')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'branches' AND COLUMN_NAME = 'branch_short_name'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

UPDATE `branches` SET `branch_code` = '07', `branch_short_name` = 'CO' WHERE `branch_name` LIKE '%Computer%';
UPDATE `branches` SET `branch_code` = '19', `branch_short_name` = 'ME' WHERE `branch_name` LIKE '%Mechanical%';
UPDATE `branches` SET `branch_code` = '06', `branch_short_name` = 'CE' WHERE `branch_name` LIKE '%Civil%';
UPDATE `branches` SET `branch_code` = '09', `branch_short_name` = 'EE' WHERE `branch_name` LIKE '%Electrical%';
UPDATE `branches` SET `branch_short_name` = UPPER(LEFT(REPLACE(`branch_name`, ' ', ''), 10)) WHERE `branch_short_name` IS NULL OR `branch_short_name` = '';

UPDATE `branches` b1 JOIN `branches` b2 ON b1.branch_id > b2.branch_id AND b1.branch_name = b2.branch_name
SET b1.branch_name = LEFT(CONCAT(b1.branch_name, '-', b1.branch_id), 100);
UPDATE `branches` b1 JOIN `branches` b2 ON b1.branch_id > b2.branch_id AND b1.branch_code = b2.branch_code
SET b1.branch_code = LEFT(CONCAT(b1.branch_code, b1.branch_id), 10);
UPDATE `branches` b1 JOIN `branches` b2 ON b1.branch_id > b2.branch_id AND b1.branch_short_name = b2.branch_short_name
SET b1.branch_short_name = LEFT(CONCAT(b1.branch_short_name, b1.branch_id), 10);

ALTER TABLE `branches` MODIFY COLUMN `branch_short_name` VARCHAR(10) NOT NULL;

SET @sql = (
    SELECT IF(COUNT(*) = 0, 'ALTER TABLE `branches` ADD CONSTRAINT `uq_branch_name` UNIQUE (`branch_name`)', 'SELECT ''uq_branch_name already exists''')
    FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'branches' AND CONSTRAINT_NAME = 'uq_branch_name'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (
    SELECT IF(COUNT(*) = 0, 'ALTER TABLE `branches` ADD CONSTRAINT `uq_branch_code` UNIQUE (`branch_code`)', 'SELECT ''uq_branch_code already exists''')
    FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'branches' AND CONSTRAINT_NAME = 'uq_branch_code'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (
    SELECT IF(COUNT(*) = 0, 'ALTER TABLE `branches` ADD CONSTRAINT `uq_branch_short_name` UNIQUE (`branch_short_name`)', 'SELECT ''uq_branch_short_name already exists''')
    FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'branches' AND CONSTRAINT_NAME = 'uq_branch_short_name'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- FACULTIES: rename faculty_code to faculty_initial and add unique key.
SET @sql = (
    SELECT IF(
        (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'faculties' AND COLUMN_NAME = 'faculty_code') > 0
        AND (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'faculties' AND COLUMN_NAME = 'faculty_initial') = 0,
        'ALTER TABLE `faculties` CHANGE COLUMN `faculty_code` `faculty_initial` VARCHAR(10) NOT NULL',
        'SELECT ''faculties.faculty_initial already ready''')
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

UPDATE `faculties` f1 JOIN `faculties` f2 ON f1.faculty_id > f2.faculty_id AND f1.faculty_initial = f2.faculty_initial
SET f1.faculty_initial = LEFT(CONCAT(f1.faculty_initial, f1.faculty_id), 10);

SET @sql = (
    SELECT IF(COUNT(*) = 0, 'ALTER TABLE `faculties` ADD CONSTRAINT `uq_faculty_initial` UNIQUE (`faculty_initial`)', 'SELECT ''uq_faculty_initial already exists''')
    FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'faculties' AND CONSTRAINT_NAME = 'uq_faculty_initial'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- SUBJECTS: subject_initial and branch+term scoped unique keys.
SET @sql = (
    SELECT IF(COUNT(*) = 0,
        'ALTER TABLE `subjects` ADD COLUMN `subject_initial` VARCHAR(20) DEFAULT NULL AFTER `subject_code`',
        'SELECT ''subjects.subject_initial already exists''')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'subjects' AND COLUMN_NAME = 'subject_initial'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

UPDATE `subjects` SET `subject_initial` = UPPER(LEFT(`subject_code`, 20)) WHERE `subject_initial` IS NULL OR `subject_initial` = '';

UPDATE `subjects` s1 JOIN `subjects` s2
    ON s1.subject_id > s2.subject_id
    AND s1.branch_id = s2.branch_id
    AND s1.term_id = s2.term_id
    AND s1.subject_code = s2.subject_code
SET s1.subject_code = LEFT(CONCAT(s1.subject_code, '-', s1.subject_id), 20);

UPDATE `subjects` s1 JOIN `subjects` s2
    ON s1.subject_id > s2.subject_id
    AND s1.branch_id = s2.branch_id
    AND s1.term_id = s2.term_id
    AND s1.subject_initial = s2.subject_initial
SET s1.subject_initial = LEFT(CONCAT(s1.subject_initial, s1.subject_id), 20);

ALTER TABLE `subjects` MODIFY COLUMN `subject_initial` VARCHAR(20) NOT NULL;

SET @sql = (
    SELECT IF(COUNT(*) = 0, 'ALTER TABLE `subjects` ADD CONSTRAINT `uq_subject_code_branch_term` UNIQUE (`branch_id`, `term_id`, `subject_code`)', 'SELECT ''uq_subject_code_branch_term already exists''')
    FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'subjects' AND CONSTRAINT_NAME = 'uq_subject_code_branch_term'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (
    SELECT IF(COUNT(*) = 0, 'ALTER TABLE `subjects` ADD CONSTRAINT `uq_subject_initial_branch_term` UNIQUE (`branch_id`, `term_id`, `subject_initial`)', 'SELECT ''uq_subject_initial_branch_term already exists''')
    FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'subjects' AND CONSTRAINT_NAME = 'uq_subject_initial_branch_term'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- RESOURCES: unique resource_name without deleting records.
UPDATE `resources` r1 JOIN `resources` r2 ON r1.resource_id > r2.resource_id AND r1.resource_name = r2.resource_name
SET r1.resource_name = LEFT(CONCAT(r1.resource_name, '-', r1.resource_id), 100);

SET @sql = (
    SELECT IF(COUNT(*) = 0, 'ALTER TABLE `resources` ADD CONSTRAINT `uq_resource_name` UNIQUE (`resource_name`)', 'SELECT ''uq_resource_name already exists''')
    FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'resources' AND CONSTRAINT_NAME = 'uq_resource_name'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET FOREIGN_KEY_CHECKS = 1;
