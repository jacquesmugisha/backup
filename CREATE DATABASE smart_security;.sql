CREATE DATABASE smart_security;
USE smart_security;

-- USERS
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(255)
);

INSERT INTO users(username,password)
VALUES ('admin', SHA2('admin123',256));

-- ALERTS
CREATE TABLE alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device VARCHAR(100),
    distance INT,
    status VARCHAR(50),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);