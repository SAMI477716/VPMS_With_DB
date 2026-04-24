<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vpms_db";

// Create connection using MySQLi Object-Oriented
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>