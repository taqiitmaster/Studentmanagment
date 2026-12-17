-- Student Management System - MySQL database
-- Import this file in phpMyAdmin (Import tab) or run:  mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS student_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_db;

DROP TABLE IF EXISTS students;

CREATE TABLE students (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    roll_no       VARCHAR(20)  NOT NULL UNIQUE,   -- 1
    first_name    VARCHAR(50)  NOT NULL,          -- 2
    last_name     VARCHAR(50)  NOT NULL,          -- 3
    email         VARCHAR(100) NOT NULL UNIQUE,   -- 4
    phone         VARCHAR(20)  NOT NULL,          -- 5
    gender        ENUM('Male','Female','Other') NOT NULL, -- 6
    date_of_birth DATE         NOT NULL,          -- 7
    course        VARCHAR(50)  NOT NULL,          -- 8
    semester      TINYINT      NOT NULL,          -- 9
    city          VARCHAR(50)  NOT NULL,          -- 10
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample data
INSERT INTO students (roll_no, first_name, last_name, email, phone, gender, date_of_birth, course, semester, city) VALUES
('BSCS-001', 'Ali',    'Khan',    'ali.khan@example.com',    '0300-1234567', 'Male',   '2003-04-12', 'Computer Science',       3, 'Karachi'),
('BSCS-002', 'Ayesha', 'Malik',   'ayesha.malik@example.com','0301-2345678', 'Female', '2004-01-25', 'Computer Science',       1, 'Lahore'),
('BSSE-003', 'Hamza',  'Ahmed',   'hamza.ahmed@example.com', '0302-3456789', 'Male',   '2002-09-03', 'Software Engineering',   5, 'Islamabad'),
('BBA-004',  'Fatima', 'Raza',    'fatima.raza@example.com', '0303-4567890', 'Female', '2003-11-18', 'Business Administration',4, 'Faisalabad'),
('BSIT-005', 'Usman',  'Siddiqui','usman.s@example.com',     '0304-5678901', 'Male',   '2001-06-30', 'Information Technology', 7, 'Multan');
