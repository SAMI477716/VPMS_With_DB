<?php
session_start(); // Start a session to remember the user is logged in
include 'db_connect.php'; // Use your existing connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u_id = $_POST['identifier'];
    $u_pass = $_POST['password'];
    $u_type = $_POST['userType'];

    // 1. Check if the user exists
    $sql = "SELECT * FROM users WHERE university_id = '$u_id' AND user_type = '$u_type'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // 2. Verify the hashed password
        if (password_verify($u_pass, $row['password'])) {
            // Success! Set session variables
            $_SESSION['user_id'] = $row['university_id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['role'] = $row['user_type'];

            // Redirect to the dashboard
            header("Location: ../index.php"); 
            exit();
        } else {
            echo "<script>alert('Invalid Password. Please try again.'); window.location.href='../index.php';</script>";
        }
    } else {
        // 3. Deny access if account doesn't exist
        echo "<script>alert('You have no account. Please first create your account.'); window.location.href='../index.php';</script>";
    }
}

$conn->close();
?>