<?php
session_start();
include 'db_connection.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $total_price = $_POST['total_price'];

    // Fetch cart items
    $cartQuery = "SELECT * FROM cart WHERE user_id = '$user_id'";
    $cartResult = mysqli_query($conn, $cartQuery);

    if (mysqli_num_rows($cartResult) > 0) {
        // Insert into orders table
        $orderQuery = "INSERT INTO orders (user_id, name, address, city, pincode, phone, payment_method, total_price, order_status, order_date) 
                       VALUES ('$user_id', '$name', '$address', '$city', '$pincode', '$phone', '$payment_method', '$total_price', 'Pending', NOW())";
        mysqli_query($conn, $orderQuery);
        $order_id = mysqli_insert_id($conn); // Get last inserted order ID

        // Insert ordered products
        while ($row = mysqli_fetch_assoc($cartResult)) {
            $product_id = $row['product_id'];
            $product_name = $row['product_name'];
            $quantity = $row['quantity'];
            $price = $row['price'];
            $image_url = $row['image_url']; // ✅ Fetching image from cart table

            $orderItemsQuery = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price, image_url) 
                                VALUES ('$order_id', '$product_id', '$product_name', '$quantity', '$price', '$image_url')";
            mysqli_query($conn, $orderItemsQuery);
        }

        // Clear cart after order placed
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

        // Order placed successfully
        echo "<script>
                alert('🎉 Order Placed Successfully!');
                window.location.href = 'order_success.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Your cart is empty!');
                window.location.href = 'cart.php';
              </script>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
