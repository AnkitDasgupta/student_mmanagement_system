-- =========================================================
-- Student Management System - Database Schema
-- =========================================================

CREATE DATABASE IF NOT EXISTS student_management_system;
USE student_management_system;

-- ---------------------------------------------------------
-- Table: admin_users (Admin login)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin login:
--   username: admintyx
--   password: ad1234
-- The hash below is a genuine bcrypt hash of 'ad1234', verified to work with
-- PHP's password_verify() (PHP accepts $2a$/$2b$/$2y$ bcrypt hashes interchangeably).
INSERT INTO admin_users (username, password, full_name) VALUES
('admintyx', '$2b$12$fMgcnt7tN1Pe609bCk2GsOzaNYH85VyQTRlDMRe54k4bI57GDPIV.', 'System Administrator');

-- ---------------------------------------------------------
-- Table: students
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    dob DATE,
    gender ENUM('Male','Female','Other') DEFAULT 'Male',
    address VARCHAR(255),
    enrollment_date DATE NOT NULL,
    status ENUM('Active','Inactive','Graduated') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table: courses
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(150) NOT NULL,
    credit_hours INT NOT NULL DEFAULT 3,
    instructor VARCHAR(100),
    description VARCHAR(255),
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table: enrollments
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE NOT NULL,
    semester VARCHAR(30) NOT NULL,
    status ENUM('Enrolled','Completed','Dropped') DEFAULT 'Enrolled',
    grade VARCHAR(5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id, semester)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table: attendance
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present','Absent','Late','Excused') NOT NULL DEFAULT 'Present',
    remarks VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (enrollment_id, attendance_date)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Sample data (optional - for quick testing)
-- ---------------------------------------------------------
INSERT INTO students (student_code, full_name, email, phone, dob, gender, address, enrollment_date, status) VALUES
('STU001', 'Ethan Walker', 'ethan.walker@example.com', '+1-555-0301', '2003-04-12', 'Male', '14 Maple St, Denver, CO', '2024-09-01', 'Active'),
('STU002', 'Grace Kim', 'grace.kim@example.com', '+1-555-0302', '2004-01-25', 'Female', '77 Birch Ave, Portland, OR', '2024-09-01', 'Active'),
('STU003', 'Noah Patel', 'noah.patel@example.com', '+1-555-0303', '2002-11-08', 'Male', '5 Cedar Ln, Phoenix, AZ', '2023-09-01', 'Active'),
('STU004', 'Mia Torres', 'mia.torres@example.com', '+1-555-0304', '2003-07-19', 'Female', '210 Elm Ct, Miami, FL', '2023-09-01', 'Active'),
('STU005', 'Lucas Meyer', 'lucas.meyer@example.com', '+1-555-0305', '2001-09-30', 'Male', '39 Pine Rd, Austin, TX', '2022-09-01', 'Graduated');

INSERT INTO courses (course_code, course_name, credit_hours, instructor, description, status) VALUES
('CS101', 'Introduction to Computer Science', 3, 'Dr. Alan Reyes', 'Fundamentals of programming and computational thinking', 'Active'),
('MATH201', 'Calculus II', 4, 'Dr. Priya Sharma', 'Integral calculus, sequences, and series', 'Active'),
('ENG105', 'Academic Writing', 3, 'Prof. Laura Bennett', 'Composition and argumentative writing skills', 'Active'),
('BIO110', 'General Biology', 4, 'Dr. Marcus Webb', 'Introduction to cellular and molecular biology', 'Active'),
('HIST150', 'World History', 3, 'Prof. Daniel Cho', 'Survey of major world historical developments', 'Inactive');

INSERT INTO enrollments (student_id, course_id, enrollment_date, semester, status, grade) VALUES
(1, 1, '2024-09-05', 'Fall 2024', 'Enrolled', NULL),
(1, 2, '2024-09-05', 'Fall 2024', 'Enrolled', NULL),
(2, 1, '2024-09-06', 'Fall 2024', 'Enrolled', NULL),
(2, 3, '2024-09-06', 'Fall 2024', 'Enrolled', NULL),
(3, 4, '2023-09-04', 'Fall 2023', 'Completed', 'A-'),
(4, 3, '2023-09-04', 'Fall 2023', 'Completed', 'B+'),
(5, 1, '2022-09-03', 'Fall 2022', 'Completed', 'A');

INSERT INTO attendance (enrollment_id, attendance_date, status, remarks) VALUES
(1, '2026-07-01', 'Present', ''),
(1, '2026-07-03', 'Present', ''),
(2, '2026-07-01', 'Late', 'Arrived 10 minutes late'),
(3, '2026-07-01', 'Present', ''),
(3, '2026-07-03', 'Absent', 'No notice given'),
(4, '2026-07-02', 'Present', '');
