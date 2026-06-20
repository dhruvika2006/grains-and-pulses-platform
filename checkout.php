<?php
session_start();
include 'db_connection.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$query = "SELECT * FROM cart WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cartItems = [];
while ($row = mysqli_fetch_assoc($result)) {
    $cartItems[] = $row;
}

// Redirect if cart is empty
if (empty($cartItems)) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout</title>
    <link rel="stylesheet" href="styles.css"> 
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e8f5e9;
            margin: 0;
            padding: 0;
        }

        .checkout-container {
            width: 60%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .cart-item {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #ddd;
            padding: 10px;
        }

        .cart-item img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 15px;
        }

        .cart-item h3 {
            margin: 0;
            font-size: 20px;
            color: #2e7d32;
        }

        .cart-item p {
            margin: 5px 0;
            color: #388e3c;
            font-size: 16px;
        }

        .quantity-input {
            width: 60px;
            padding: 5px;
            text-align: center;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-left: 10px;
        }

        .total-amount {
            font-size: 22px;
            font-weight: bold;
            margin-top: 20px;
            color: #1b5e20;
        }

        .form-group {
            margin: 12px 0;
        }

        input, select, button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #2e7d32;
            color: white;
            font-size: 16px;
            cursor: pointer;
            border: none;
        }

        button:hover {
            background: #1b5e20;
        }
    </style>

    <script>
        function updateTotalPrice() {
            let totalPrice = 0;
            document.querySelectorAll('.cart-item').forEach(item => {
                let price = parseFloat(item.dataset.price);
                let quantity = parseFloat(item.querySelector('.quantity-input').value);
                
                if (isNaN(quantity) || quantity <= 0) {
                    quantity = 1;
                    item.querySelector('.quantity-input').value = 1;
                }

                let total = price * quantity;
                item.querySelector('.item-total').textContent = `₹${total.toFixed(2)}`;
                totalPrice += total;
            });

            document.getElementById('totalPrice').textContent = `₹${totalPrice.toFixed(2)}`;
        }
    </script>
</head>
<body>

<div class="checkout-container">
    <h2 style="color: #2e7d32;">🛒 Order Summary</h2>

    <div class="cart-items">
        <?php 
        $totalPrice = 0;
        foreach ($cartItems as $item): 
            $totalPrice += $item['price'] * $item['quantity'];

            $imagePath = (!empty($item['image_url']) && file_exists($item['image_url'])) ? $item['image_url'] : "uploads/default.jpg";
        ?>
            <div class="cart-item" data-price="<?= $item['price'] ?>">
                <img src="<?= htmlspecialchars($imagePath) ?>" alt="Product">
                <div>
                    <h3><?= htmlspecialchars($item['product_name']) ?></h3>
                    <p>Price: ₹<?= number_format($item['price'], 2) ?> per Quintal</p>
                    <p>
                        Quantity: 
                        <input type="number" class="quantity-input" value="<?= (float)$item['quantity'] ?>" step="0.1" min="0.1" onchange="updateTotalPrice()">
                    </p>
                    <p><b>Total: <span class="item-total">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></span></b></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h3 class="total-amount">Total Amount: <span id="totalPrice">₹<?= number_format($totalPrice, 2) ?></span></h3>

    <!-- Address Form -->
    <h2 style="color: #2e7d32;">📍 Delivery Address</h2>
    <form action="place_order.php" method="POST">
        <div class="form-group"><input type="text" name="name" placeholder="Full Name" required></div>
        <div class="form-group"><input type="text" name="address" placeholder="Address" required></div>
        <div class="form-group"><input type="text" name="city" placeholder="City" required></div>
        <div class="form-group"><input type="text" name="pincode" placeholder="Pincode" required></div>
        <div class="form-group"><input type="text" name="phone" placeholder="Phone Number" required></div>
        
        <!-- Payment Methods -->
        <h2 style="color: #2e7d32;">💳 Payment Method</h2>
        <div class="form-group">
            <select name="payment_method" required>
                <option value="cod">Cash on Delivery</option>
                <option value="upi">UPI</option>
                <option value="card">Credit/Debit Card</option>
            </select>
        </div>

        <input type="hidden" name="total_price" id="finalTotalPrice" value="<?= $totalPrice ?>">
        <button type="submit">✅ Confirm Order</button>
    </form>
</div>

</body>
</html>
