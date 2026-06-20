<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $product_id = $_POST['id'];

    $query = "DELETE FROM add_products WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        echo "<script>alert('Product deleted successfully!'); window.location.href='farmer-profile.php';</script>";
    } else {
        echo "<script>alert('Error deleting product!');</script>";
    }
}
?>