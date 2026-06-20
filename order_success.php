<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Placed</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .success-container {
            text-align: center;
            padding: 50px;
        }
        .success-container h1 {
            color: green;
        }
        .success-container a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="success-container">
    <h1>🎉 Order Placed Successfully!</h1>
    <p>Thank you for shopping with us. Your order will be delivered soon. 🚚</p>
    <a href="index.php">Continue Shopping</a>
</div>

</body>
</html>
