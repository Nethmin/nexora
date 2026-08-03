-- Nexora Database Schema
-- Run this file to create the nexora database and all required tables.

CREATE DATABASE IF NOT EXISTS nexora;
USE nexora;

-- =====================
-- 1. Users table
-- =====================
CREATE TABLE IF NOT EXISTS `users` (
    registration_no CHAR(10) NOT NULL PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(30) NOT NULL UNIQUE,
    faculty VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- 2. Scholarship Applications table
-- =====================
CREATE TABLE IF NOT EXISTS `scholarship_applications` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_no CHAR(10) NOT NULL,
    scholarship VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    annual_income DECIMAL(12, 2) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_no) REFERENCES users(registration_no) ON DELETE CASCADE
);

-- =====================
-- 3. Health Requests table
-- =====================
CREATE TABLE IF NOT EXISTS `health_requests` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_no CHAR(10) NOT NULL,
    service_type VARCHAR(50) NOT NULL,
    reason TEXT NOT NULL,
    preferred_date DATE NOT NULL,
    preferred_time VARCHAR(20) NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_no) REFERENCES users(registration_no) ON DELETE CASCADE
);

-- =====================
-- 4. Complaints table
-- =====================
CREATE TABLE IF NOT EXISTS `complaints` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_no CHAR(10) NOT NULL,
    complaint TEXT NOT NULL,
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_no) REFERENCES users(registration_no) ON DELETE CASCADE
);

-- =====================
-- Default admin account
-- Password: admin123 (hashed with PASSWORD_DEFAULT)
-- =====================
INSERT INTO `users` (registration_no, full_name, email, faculty, password, role)
VALUES ('ADMIN00001', 'System Admin', 'admin@nexora', 'FOS',
        '$2y$10$aaxf58rsNiRAD66AdwsHs.GYgIYGtP7TVtqDR61OKezOW.R4YO7H.', 'admin')
ON DUPLICATE KEY UPDATE registration_no = registration_no;

-- =====================
-- 5. Resource Hub Tables
-- =====================
CREATE TABLE IF NOT EXISTS `resources` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    icon VARCHAR(10) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `resource_requests` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_no CHAR(10) NOT NULL,
    resource_id INT NOT NULL,
    quantity INT NOT NULL,
    pickup_date DATE NOT NULL,
    pickup_time TIME NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected', 'Collected', 'Returned') DEFAULT 'Pending',
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_no) REFERENCES users(registration_no) ON DELETE CASCADE,
    FOREIGN KEY (resource_id) REFERENCES resources(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `resource_donations` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_no CHAR(10) NOT NULL,
    resource_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    item_condition VARCHAR(20) NOT NULL,
    quantity INT NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected', 'Received') DEFAULT 'Pending',
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_no) REFERENCES users(registration_no) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `resource_lends` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_no CHAR(10) NOT NULL,
    resource_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    available_from DATE NOT NULL,
    available_until DATE NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected', 'Received', 'Returned') DEFAULT 'Pending',
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_no) REFERENCES users(registration_no) ON DELETE CASCADE
);

INSERT INTO `resources` (id, name, category, description, quantity, icon) VALUES
(1, 'Scientific Calculator', 'Calculators', 'A scientific calculator for mathematics and statistics students.', 5, '🧮'),
(2, 'Introduction to Statistics', 'Books', 'A beginner-friendly statistics textbook.', 8, '📚'),
(3, 'Financial Mathematics Book', 'Books', 'A reference book for financial mathematics students.', 4, '📘'),
(4, 'Laptop Charger', 'Electronics', 'A universal laptop charger for temporary use.', 0, '💻'),
(5, 'Lab Coat', 'Equipment', 'A standard white laboratory coat.', 2, '🥼'),
(6, 'Geometry Set', 'Stationery', 'A geometry set with a ruler, compass and protractor.', 7, '📐')
ON DUPLICATE KEY UPDATE name=VALUES(name);