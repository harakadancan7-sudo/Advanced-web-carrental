<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "car rental db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$imageColumnCheck = $conn->query("SHOW COLUMNS FROM cars LIKE 'image_path'");
if ($imageColumnCheck && $imageColumnCheck->num_rows === 0) {
    $conn->query("ALTER TABLE cars ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER status");
}

$usersTableSql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$conn->query($usersTableSql);

?>