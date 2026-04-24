<?php
session_start();
include 'db_connect.php'; 

// 1. SESSION GUARD: Check if the user is actually logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Session expired. Please login again.'); window.location.href='../index.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u_id = $_SESSION['user_id']; 
    
    // 2. SANITIZE EVERYTHING AT ONCE
    $plate = mysqli_real_escape_string($conn, $_POST['plate_number']);
    $type  = mysqli_real_escape_string($conn, $_POST['vehicle_type']);
    $model = mysqli_real_escape_string($conn, $_POST['model']);
    $color = mysqli_real_escape_string($conn, $_POST['vehicle_color']); 

    // 3. DUPLICATE CHECK
    $checkQuery = "SELECT id FROM vehicles WHERE plate_number = '$plate'";
    $result = $conn->query($checkQuery);

    if ($result && $result->num_rows > 0) {
        echo "<script>alert('Error: Plate $plate is already registered.'); window.history.back();</script>";
    } else {
        // 4. INSERT (Ensure column names match your DB exactly)
        $sql = "INSERT INTO vehicles (user_id, plate_number, vehicle_type, model, color) 
                VALUES ('$u_id', '$plate', '$type', '$model', '$color')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Vehicle Registered Successfully!'); window.location.href='../index.php?page=user-dash';</script>";
        } else {
            // This will help you catch column name typos
            echo "Database Error: " . $conn->error; 
        }
    }
}
$conn->close();
?>