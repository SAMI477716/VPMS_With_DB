<?php
session_start();
include 'db_connect.php'; 

if (isset($_GET['plate']) && isset($_SESSION['user_id'])) {
    $plate = mysqli_real_escape_string($conn, $_GET['plate']);
    $user_id = $_SESSION['user_id'];

    // Delete query
    $sql = "DELETE FROM vehicles WHERE plate_number = '$plate' AND user_id = '$user_id'";

    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo "<script>alert('Vehicle removed and taken successfully.'); window.location.href='../index.php?page=user-dash';</script>";
        } else {
            echo "<script>alert('Access denied try again message.'); window.history.back();</script>";
        }
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>