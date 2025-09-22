-- Database schema for PHP Blog Application

CREATE DATABASE IF NOT EXISTS blog_app;
USE blog_app;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'blogger', 'client') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Blogs table
CREATE TABLE blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    author_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Comments table (optional, for future expansion)
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    blog_id INT NOT NULL,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (blog_id) REFERENCES blogs(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample data
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$examplehashedpassword', 'admin'),
('blogger1', 'blogger@example.com', '$2y$10$examplehashedpassword', 'blogger'),
('client1', 'client@example.com', '$2y$10$examplehashedpassword', 'client');

INSERT INTO blogs (title, content, author_id) VALUES
('Welcome to Our Blog', 'This is the first blog post...', 2),
('Tech Trends 2023', 'Exploring latest technology trends...', 2),
('Client Success Story', 'How our client achieved success...', 2),
('Future of Web Development', 'Discussing upcoming trends...', 2);