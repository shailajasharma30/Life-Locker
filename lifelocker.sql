-- LifeLocker Database Schema
-- Import this file in phpMyAdmin after creating the 'lifelocker' database

CREATE DATABASE IF NOT EXISTS lifelocker;
USE lifelocker;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Entries table
CREATE TABLE IF NOT EXISTS entries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category ENUM('Documents','Finance','Notes','Contacts') NOT NULL,
    tags VARCHAR(300),
    file_path VARCHAR(300),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample demo user (password: demo123)
INSERT INTO users (name, email, password) VALUES
('Demo User', 'demo@life.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample entries for demo user
INSERT INTO entries (user_id, title, description, category, tags, file_path) VALUES
(1, 'Aadhar Card', 'Government issued identity document', 'Documents', 'important,personal,id', NULL),
(1, 'SBI Bank Statement', 'Q1 2026 account statement', 'Finance', 'finance,2026,bank', NULL),
(1, 'College Admission Letter', 'VTU admission confirmation letter', 'Documents', 'college,important,2026', NULL),
(1, 'Semester Study Notes', 'Web Technologies (23CSE404) notes', 'Notes', 'college,notes,2026', NULL),
(1, 'Emergency Contact - Dr. Ramesh', 'Dr. Ramesh Kumar - 9900112233', 'Contacts', 'personal,emergency,important', NULL);
