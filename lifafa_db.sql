CREATE DATABASE IF NOT EXISTS lifafa_db;
USE lifafa_db;
CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(150) UNIQUE,
 password VARCHAR(255),
 role ENUM('user','creator','admin') DEFAULT 'user'
);
CREATE TABLE IF NOT EXISTS campaigns(
 id INT AUTO_INCREMENT PRIMARY KEY,
 creator_id INT,
 title VARCHAR(150),
 reward DECIMAL(10,2),
 total_budget DECIMAL(10,2),
 max_users INT,
 campaign_code VARCHAR(10)
);
CREATE TABLE IF NOT EXISTS campaign_participants(
 id INT AUTO_INCREMENT PRIMARY KEY,
 campaign_id INT,
 user_id INT,
 status VARCHAR(20),
 reward_given TINYINT
);
INSERT INTO users(name,email,password,role) VALUES
('Admin','admin@lifafa.com','240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9','admin'),
('Creator','creator@lifafa.com','240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9','creator'),
('User','user@lifafa.com','240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9','user');
