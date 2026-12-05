CREATE DATABASE IF NOT EXISTS lab10_profile;
USE lab10_profile;

CREATE TABLE IF NOT EXISTS user (
    username VARCHAR(100) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO user (username, password, email)
VALUES ('Phuong Nguyen', '106393049', 'i_love_web_development@swinburne.com')
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    email = VALUES(email);
