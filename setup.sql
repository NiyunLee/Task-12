-- Manual alternative to setup.php (run in phpMyAdmin > SQL tab)
CREATE DATABASE IF NOT EXISTS user_auth;
USE user_auth;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    password_hash VARCHAR(255)
);

-- Generate a hash with hash.php (password_hash("Password123", PASSWORD_DEFAULT)),
-- then paste it below:
INSERT INTO users (username, password_hash) VALUES ('student', 'PASTE_HASH_HERE');
