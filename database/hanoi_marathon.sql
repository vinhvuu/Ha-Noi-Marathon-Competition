DROP DATABASE IF EXISTS hanoi_marathon;
CREATE DATABASE hanoi_marathon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hanoi_marathon;

-- USERS
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100),
    age INT,
    job VARCHAR(100),
    address VARCHAR(255),
    role ENUM('user','admin') DEFAULT 'user'
);

-- RACES
CREATE TABLE races (
    id INT AUTO_INCREMENT PRIMARY KEY,
    race_name VARCHAR(100),
    location VARCHAR(100),
    race_date DATE,
    start_time TIME,
    end_time TIME,
    status ENUM('upcoming','completed')
);

-- REGISTRATIONS
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    race_id INT,
    register_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(user_id, race_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (race_id) REFERENCES races(id) ON DELETE CASCADE
);

-- ADMIN
INSERT INTO users(username,password,fullname,role)
VALUES ('admin',MD5('123'),'Administrator','admin');

-- SAMPLE RACES (PAST + UPCOMING)
INSERT INTO races VALUES
(NULL,'Hanoi Marathon 5KM','Hồ Gươm','2025-01-10','06:00','08:00','completed'),
(NULL,'Hanoi Marathon 10KM','Mỹ Đình','2025-03-15','05:30','09:00','completed'),
(NULL,'Hanoi Marathon 21KM','Tây Hồ','2026-01-20','05:00','10:00','upcoming');
