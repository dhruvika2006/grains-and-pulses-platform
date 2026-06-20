<?php
include 'db_connection.php';
session_start();
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["status" => "error", "message" => "❌ User not logged in!"]);
        exit();
    }

    $user_id = $_SESSION['user_id'];

    // Fetch product details from products table (make sure this is the correct table)
    $stmt = $conn->prepare("SELECT product_name, price, image_url FROM add_products WHERE id = ?"); // Make sure 'products' is correct
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        $product_name = $product['product_name'];
        $price = $product['price'];
        $image_url = !empty($product['image_url']) ? $product['image_url'] : 'default.jpg';
        $quantity = 1; // You can change this to allow the user to choose quantity

        // Check if product already exists in cart
        $stmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Product already in cart, update quantity
            $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $user_id, $product_id);
        } else {
            // Product not in cart, insert new record
            $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, product_name, price, quantity, image_url) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisdis", $user_id, $product_id, $product_name, $price, $quantity, $image_url);
        }

        // Execute the query
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "✅ Product added to cart"]);
        } else {
            echo json_encode(["status" => "error", "message" => "❌ Database error: " . $stmt->error]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "❌ Product not found"]);
    }
}

exit();
?>
