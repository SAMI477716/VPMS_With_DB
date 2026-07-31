<?php
// Docker database connection settings
$servername = "db";          // Docker service name
$username   = "vpms_user";
$password   = "vpms_pass";
$dbname     = "vpms_db";

// Create connection using MySQLi Object-Oriented
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8mb4");
?>