<?php
session_start();
include 'db_connection.php'; // Database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Error: User not logged in!");
}

$user_id = $_SESSION['user_id'];

// Handle Full Profile Update (Name, Phone, Address, Taluka, Village)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_full'])) {
    $name = trim($_POST['farmer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $taluka = trim($_POST['taluka'] ?? '');
    $village = trim($_POST['village'] ?? '');

    $update_sql = "UPDATE farmers SET name = ?, phone = ?, address = ?, taluka = ?, village = ? WHERE user_id = ?";
    $stmt = $conn->prepare($update_sql);

    if ($stmt) {
        $stmt->bind_param("sssssi", $name, $phone, $address, $taluka, $village, $user_id);
        if ($stmt->execute()) {
            // Redirect to farmer-profile.php with success parameter
            header("Location: farmer-profile.php?success=1");
            exit(); // Make sure to exit after redirect
        } else {
            // If execution failed
            echo "Error updating profile: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error in SQL statement: " . $conn->error;
    }
}

$conn->close();
?>
