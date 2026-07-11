-- Create Database
CREATE DATABASE IF NOT EXISTS blog;
USE blog;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Posts Table
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample User
-- Username: admin
-- Password: admin123
INSERT INTO users (username, password)
VALUES (
'admin',
'$2y$10$0B3A0zQY0m0N3H8R2J6j9eQz9mR6f7vV5nM4D8L0qJ2N8QbQvKQ8C'
);

-- Sample Posts
INSERT INTO posts (title, content) VALUES
('Welcome to My Blog',
'This is the first blog post.'),
('PHP CRUD Application',
'This project demonstrates CRUD operations using PHP and MySQL.'),
('Bootstrap Design',
'Bootstrap makes websites responsive and professional.');