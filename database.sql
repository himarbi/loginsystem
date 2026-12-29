-- STEP 1: Create the database and users table
CREATE DATABASE IF NOT EXISTS ca236_login;
USE ca236_login;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
);

-- Promote an existing account to admin when needed:
-- UPDATE users SET role = 'admin' WHERE username = 'your_username';

-- View the table indexes:
-- SHOW INDEX FROM users;
