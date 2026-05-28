-- Run this in phpMyAdmin if you already imported schema.sql before login was added
USE OnlineShopDB;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL
);

INSERT INTO users (username, password_hash, full_name) VALUES
('admin', '$2y$10$3Tj4WBWOxFL0s5xBNAz/8OSXqAR6zmScAz6Z4eSYHJ4O46QB5iyua', 'Administrator')
ON DUPLICATE KEY UPDATE username = username;
