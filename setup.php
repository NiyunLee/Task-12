<?php
// ONE-TIME SETUP: creates the database, table, and test user.
// Visit http://localhost/login_project/setup.php once, then DELETE this file.
require_once "db.php";

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS);
if (!$conn) die("Connection failed: " . mysqli_connect_error());

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$DB_NAME`");
mysqli_select_db($conn, $DB_NAME);
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    password_hash VARCHAR(255)
)");

$user = "student";
$hash = password_hash("Password123", PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn,
    "INSERT INTO users (username, password_hash) VALUES (?, ?)
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)");
mysqli_stmt_bind_param($stmt, "ss", $user, $hash);
mysqli_stmt_execute($stmt);

echo "Setup complete. Test user: student / Password123. Now delete setup.php!";
