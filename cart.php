<pre>
<?php print_r($_SESSION['cart']); ?>
</pre>
<?php
include 'db_connection.php';

// Debugging ke liye print POST data
echo "<pre>";
print_r($_POST);
echo "</pre>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'] ?? null;
    $product_name = $_POST['product_name'] ?? null;
    $price = $_POST['price'] ?? null;

    if (!$product_name || !$price) {
        die("Error: Product Name or Price is missing!");
    }

    // Database mein insert karo
    $sql = "INSERT INTO cart (product_id, product_name, price) VALUES ('$product_id', '$product_name', '$price')";
    if (mysqli_query($conn, $sql)) {
        echo "✅ Product added to cart!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">Grains & Pulses Store</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Your Shopping Cart</h2>

        <?php if (empty($cart)) { ?>
            <p class="text-center">Your cart is empty!</p>
        <?php } else { ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($cart as $product_id => $quantity) {
                        $query = "SELECT * FROM add_products WHERE id = $product_id";
                        $result = mysqli_query($conn, $query);
                        $product = mysqli_fetch_assoc($result);
                        echo "<tr>";
                        echo "<td>" . $product['product_name'] . "</td>";
                        echo "<td>" . $quantity . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
        <?php } ?>
    </div>

</body>
</html>
