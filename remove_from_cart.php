<?php
// remove_from_cart.php
session_start();
include('db_connection.php'); // Include DB connection

if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $user_id = $_SESSION['user_id']; // Get the user ID from the session

    // Query to remove the product from the cart
    $query = "DELETE FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    if (mysqli_query($conn, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Product removed from cart.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to remove product from cart.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Product ID not provided.']);
}
?>
