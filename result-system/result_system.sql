-- Create Database
CREATE DATABASE IF NOT EXISTS result_system;
USE result_system;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','lecturer','student') NOT NULL
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    course_title VARCHAR(100) NOT NULL
);

-- Results Table
CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    score INT NOT NULL,
    grade VARCHAR(2) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Sample Users
INSERT INTO users (name, email, password, role) VALUES
('Admin User','admin@example.com', 
 '$2y$10$eB0DpJv8y5lB2yIF7bY5P.W3OLg6aGqRZhAqvTn0b2JsmqA70kPhe', 'admin'),
('John Lecturer','lecturer@example.com', 
 '$2y$10$eB0DpJv8y5lB2yIF7bY5P.W3OLg6aGqRZhAqvTn0b2JsmqA70kPhe', 'lecturer'),
('Alice Student','student@example.com', 
 '$2y$10$eB0DpJv8y5lB2yIF7bY5P.W3OLg6aGqRZhAqvTn0b2JsmqA70kPhe', 'student');

-- Sample Courses
INSERT INTO courses (course_code, course_title) VALUES
('CSC101','Introduction to Computer Science'),
('MAT101','Calculus I'),
('PHY101','Physics I');

-- Sample Results
INSERT INTO results (student_id, course_id, score, grade) VALUES
(3,1,85,'A'),
(3,2,78,'B'),
(3,3,92,'A');
