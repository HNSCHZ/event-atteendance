-- SQL script to create a database and users table for the login system

-- 1. create the database (you can run this in phpMyAdmin or mysql CLI)
CREATE DATABASE IF NOT EXISTS eventattendance;
USE eventattendance;

-- 2. create a users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- store hashed passwords
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. insert a sample user (password should be hashed by PHP using password_hash())
-- INSERT INTO users (username, password) VALUES ('admin', 'hashed_password_here');
