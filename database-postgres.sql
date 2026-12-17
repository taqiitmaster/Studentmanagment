-- Student Management System - PostgreSQL version (for Neon on Vercel)
-- Paste this into Neon's SQL Editor and click Run.

DROP TABLE IF EXISTS students;

CREATE TABLE students (
    id            SERIAL PRIMARY KEY,
    roll_no       VARCHAR(20)  NOT NULL UNIQUE,
    first_name    VARCHAR(50)  NOT NULL,
    last_name     VARCHAR(50)  NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    phone         VARCHAR(20)  NOT NULL,
    gender        VARCHAR(10)  NOT NULL CHECK (gender IN ('Male','Female','Other')),
    date_of_birth DATE         NOT NULL,
    course        VARCHAR(50)  NOT NULL,
    semester      SMALLINT     NOT NULL CHECK (semester BETWEEN 1 AND 8),
    city          VARCHAR(50)  NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (roll_no, first_name, last_name, email, phone, gender, date_of_birth, course, semester, city) VALUES
('BSCS-001', 'Ali',    'Khan',    'ali.khan@example.com',    '0300-1234567', 'Male',   '2003-04-12', 'Computer Science',        3, 'Karachi'),
('BSCS-002', 'Ayesha', 'Malik',   'ayesha.malik@example.com','0301-2345678', 'Female', '2004-01-25', 'Computer Science',        1, 'Lahore'),
('BSSE-003', 'Hamza',  'Ahmed',   'hamza.ahmed@example.com', '0302-3456789', 'Male',   '2002-09-03', 'Software Engineering',    5, 'Islamabad'),
('BBA-004',  'Fatima', 'Raza',    'fatima.raza@example.com', '0303-4567890', 'Female', '2003-11-18', 'Business Administration', 4, 'Faisalabad'),
('BSIT-005', 'Usman',  'Siddiqui','usman.s@example.com',     '0304-5678901', 'Male',   '2001-06-30', 'Information Technology',  7, 'Multan');
