<?php
$servername = "localhost";
$username = "root";
$password = ""; 

// 1. Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Create Database
$sql = "CREATE DATABASE IF NOT EXISTS vpms_db";
if ($conn->query($sql) === TRUE) {
    echo "Database 'vpms_db' created successfully<br>";
}

// Select the database
$conn->select_db("vpms_db");

// 3. Create Users Table
// Note: We removed plate_number from here because one user might have multiple cars
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_type ENUM('Student', 'Staff', 'Visitor', 'Admin') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    university_id VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_users) === TRUE) {
    echo "Table 'users' created successfully<br>";
}

// 4. Create Vehicles Table
// This links to the users table via university_id
$sql_vehicles = "CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    plate_number VARCHAR(20) NOT NULL UNIQUE,
    model VARCHAR(100) NOT NULL,
    color VARCHAR(50) NOT NULL,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(university_id) ON DELETE CASCADE
)";

if ($conn->query($sql_vehicles) === TRUE) {
    echo "Table 'vehicles' created successfully<br>";
}

// 5. Create Announcements Table (For your "Public Info" section)
$sql_announcements = "CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    posted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_announcements) === TRUE) {
    echo "Table 'announcements' created successfully<br>";
}

// 6. Optional: Insert a Default Admin Account
// Use password_hash for security
$admin_id = "ADMIN-01";
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$check_admin = "SELECT id FROM users WHERE university_id = '$admin_id'";
$result = $conn->query($check_admin);

if ($result->num_rows == 0) {
    $sql_admin = "INSERT INTO users (user_type, full_name, university_id, password) 
                  VALUES ('Admin', 'System Administrator', '$admin_id', '$admin_pass')";
    $conn->query($sql_admin);
    echo "Default Admin account created (ID: ADMIN-01, Pass: admin123)<br>";
}

$conn->close();
?>