<?php
// update_order_status.php
session_start();
include "db_connection.php";

if (isset($_GET['order_id']) && isset($_GET['new_status'])) {
    $order_id = intval($_GET['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_GET['new_status']);
    
    $updateQuery = "UPDATE orders SET order_status = '$new_status' WHERE order_id = '$order_id'";
    if (mysqli_query($conn, $updateQuery)) {
        // Yahan purana alert hata diya
        // Instead, hum ek query parameter ke saath redirect kar rahe hain
        header("Location: farmer-profile.php?status=updated&new_status={$new_status}");
        exit();
    } else {
        header("Location: farmer-profile.php?status=error");
        exit();
    }
} else {
    header("Location: farmer-profile.php?status=invalid");
    exit();
}
?>
