<?php
// Include the connection file
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data from the form using the 'name' attributes
    $user_type = $_POST['userType'];
    $full_name = $_POST['full_name'];
    $uni_id    = $_POST['identifier'];
    $plate     = $_POST['plate_number'];
    
    // Advanced standard: Hash the password before saving
    $plain_password = $_POST['password'];
    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

    // Object-Oriented Insert Query
    $sql = "INSERT INTO users (user_type, full_name, university_id, plate_number, password) 
            VALUES ('$user_type', '$full_name', '$uni_id', '$plate', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration successful!'); window.location.href='../index.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>