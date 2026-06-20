<?php
include 'db_connection.php';
session_start();

$user_id = $_SESSION['user_id']; // Session se user_id le rahe hain

$query = "SELECT * FROM add_products WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>My Products</h2>";

while ($row = $result->fetch_assoc()) {
?>
    <form action="update_product.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">  <!-- User ID ensure karne ke liye -->
        
        <label>Product Name:</label>
        <input type="text" name="name" value="<?= $row['product_name'] ?>">  <!-- Editable -->

        <label>Stock:</label>
        <input type="number" name="stock" value="<?= $row['stock'] ?>" required>

        <label>Price:</label>
        <input type="number" name="price" value="<?= $row['price'] ?>" required>

        <button type="submit" name="update">Update</button>
    </form>

    <!-- Delete Button -->
    <form action="delete_product.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <button type="submit" name="delete">Delete</button>
    </form>
    <hr>
<?php
}
?>