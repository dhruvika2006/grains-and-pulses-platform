<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $product_id = $_POST['id'];
    $user_id = $_POST['user_id']; // Ensure user is updating their own product
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    $query = "UPDATE add_products SET stock = ?, price = ? WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ddii", $stock, $price, $product_id, $user_id);

    if ($stmt->execute()) {
        echo "Product updated successfully! ";
    } else {
        echo "<script>alert('Error updating product!');</script>";
    }
}
?>