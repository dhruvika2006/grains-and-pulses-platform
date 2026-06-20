<?php
include 'db_connection.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Prepare the SQL query for updating the profile
    $sql = "UPDATE customers SET name=?, email=?, phone=?, address=? WHERE user_id=?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssi", $name, $email, $phone, $address, $userId);
        
        if ($stmt->execute()) {
            // Success
            header("Location: customer-profile.php?success=1");
        } else {
            // Failure
            header("Location: customer-profile.php?success=0");
        }
        $stmt->close();
    } else {
        // SQL error
        header("Location: customer-profile.php?success=0");
    }

    $conn->close();
}
?>
