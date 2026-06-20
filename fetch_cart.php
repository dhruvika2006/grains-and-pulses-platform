<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "❌ User not logged in"]);
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT product_id, product_name, price, quantity, image_url FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];

while ($row = $result->fetch_assoc()) {
    $row['image_url'] = !empty($row['image_url']) ? $row['image_url'] : "default.jpg";
    $cart_items[] = $row;
}

echo json_encode(["status" => "success", "cart" => $cart_items]);
?>
