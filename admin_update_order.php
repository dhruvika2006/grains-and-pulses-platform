<?php
// admin_update_order.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php"); // Redirect if admin not logged in
    exit();
}

include "db_connection.php";

if (isset($_GET['order_id']) && isset($_GET['new_status'])) {
    $order_id = intval($_GET['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_GET['new_status']);
    
    $updateQuery = "UPDATE orders SET order_status = '$new_status' WHERE order_id = '$order_id'";
    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>
                alert('Order status updated successfully to $new_status!');
                window.location.href = 'admin_dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('Failed to update order status. Please try again.');
                window.location.href = 'admin_dashboard.php';
              </script>";
    }
} else {
    header("Location: admin_dashboard.php");
    exit();
}
?>
