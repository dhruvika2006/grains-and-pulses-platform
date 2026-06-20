
<?php
include 'db_connection.php';
session_start();

$userId = $_SESSION['user_id']; // Session se user ID lena
$sql = "SELECT name, email, phone, address FROM customers WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($name, $email, $phone, $address);
$stmt->fetch();
$stmt->close();
$conn->close();

// Data ko array mein store karke return karo
$customerData = [
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'address' => $address
];

echo json_encode($customerData); // JSON format mein response
?>