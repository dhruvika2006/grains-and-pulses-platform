<?php
include 'db_connection.php'; // Database connection file

// Fetch Farmers
$sql_farmers = "SELECT * FROM users WHERE role='farmer'";
$result_farmers = mysqli_query($conn, $sql_farmers);

// Fetch Customers
$sql_customers = "SELECT * FROM users WHERE role='customer'";
$result_customers = mysqli_query($conn, $sql_customers);

// Fetch all products grouped by farmers
$sql_products = "SELECT u.user_id, u.name AS farmer_name, p.user_id, p.product_name, p.variety, p.season, p.price, p.stock, p.unit, p.image_url 
                 FROM users u 
                 JOIN add_products p ON u.user_id = p.user_id 
                 WHERE u.role='farmer' 
                 ORDER BY u.user_id";
$result_products = mysqli_query($conn, $sql_products);

// Store products grouped by farmer
$products_by_farmers = [];
while ($row = mysqli_fetch_assoc($result_products)) {
    $farmer_id = $row['user_id'];
    $products_by_farmers[$farmer_id]['farmer_name'] = $row['farmer_name'];
    $products_by_farmers[$farmer_id]['products'][] = $row;
}

// Fetch all orders
$sql_orders = "SELECT o.order_id, u.name AS customer_name, o.total_price, o.order_status, o.order_date 
               FROM orders o
               JOIN users u ON o.user_id = u.user_id
               ORDER BY o.order_date DESC";
$result_orders = mysqli_query($conn, $sql_orders);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f9f4;
        }
        header {
            background-color: #2d6a4f;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #38755b;
            color: white;
            padding-top: 20px;
            text-align: center;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #2d6a4f;
            cursor: pointer;
        }
        .sidebar ul li:hover {
            background-color: #2c6f5b;
        }
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }
        .section {
            display: none;
        }
        .users-container {
            display: flex;
            justify-content: space-between;
        }
        .users-box {
            width: 48%;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 4px 4px 10px rgba(90, 208, 48, 0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background-color: #38755b;
            color: white;
        }
        .button {
            background-color: #2d6a4f;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .button:hover {
            background-color: #66c28f;
        }
        .delete-btn {
            background-color: red;
            color: white;
        }
        .delete-btn:hover {
            background-color: darkred;
        }
        .dashboard-box {
            text-align: center;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 4px 4px 10px rgba(90, 208, 48, 0.2);
        }
        .farmer-image {
            width: 100%;
            max-width: 600px;
            display: block;
            margin: auto;
            margin-top: 20px;
        }
        .farmer-box {
            background: white;
            margin: 20px auto;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 4px 4px 10px rgba(90, 208, 48, 0.2);
            width: 80%;
        }
        .farmer-title {
            background-color: #38755b;
            color: white;
            padding: 10px;
            font-size: 18px;
            border-radius: 5px;
        }
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
    </header>

    <div class="sidebar">
        <h2>Admin Menu</h2>
        <ul>
            <li onclick="showSection('users')">Manage Users</li>
            <li onclick="showSection('products')">Manage Products</li>
            <li onclick="showSection('orders')">Manage Orders</li>
            <li onclick="showSection('reviews')">Manage Reviews</li>
        </ul>
    </div>



    <div class="main-content">
        <div id="welcomeSection">
            <div class="dashboard-box">
                <h2>⭐⭐ Welcome, Admin!!! ⭐⭐</h2>
                <p>Manage the marketplace efficiently from here.</p>
            </div>
            <img src="contact-us-customer-service-for-personal-assistant-service-person-advisor-and-social-media-network-illustration-vector.jpg" 
                alt="Admin Dashboard" class="farmer-image">
        </div>

        <!-- Manage Users Section -->
        <div id="users" class="section">
            <h2>Manage Users</h2>
            
            <div class="users-container">
                <!-- Farmers List -->
                <div class="users-box">
                    <h3>Farmers</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result_farmers)) { ?>
                            <tr>
                                <td><?php echo $row['user_id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td>
                                    <button class="button delete-btn" onclick="deleteUser(<?php echo $row['user_id']; ?>)">Delete</button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Customers List -->
                <div class="users-box">
                    <h3>Customers</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result_customers)) { ?>
                            <tr>
                                <td><?php echo $row['user_id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td>
                                    <button class="button delete-btn" onclick="deleteUser(<?php echo $row['user_id']; ?>)">Delete</button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    <!-- Manage Products Section -->
<div id="products" class="section">
    <h2>Manage Products</h2>

    <?php foreach ($products_by_farmers as $farmer) { ?>
        <div class="farmer-box">
            <div class="farmer-title">Farmer: <?php echo $farmer['farmer_name']; ?></div>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Variety</th>
                        <th>Season</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Unit</th>
                        <th>Image</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($farmer['products'] as $product) { ?>
                        <tr>
                            <td><?php echo $product['product_name']; ?></td>
                            <td><?php echo $product['variety']; ?></td>
                            <td><?php echo $product['season']; ?></td>
                            <td>₹<?php echo $product['price']; ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td><?php echo $product['unit']; ?></td>
                            <td><img class="product-img" src="<?php echo $product['image_url']; ?>" alt="Product Image"></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div> <!-- ✅ Manage Products ka div close ho raha hai -->


        <!-- "Manage Orders" -->
<div id="orders" class="manage-section">
    <h2>Manage Orders</h2>
    <?php
    include "db_connection.php"; // Database connection

    // Query to fetch all orders sorted by order date
    $query = "SELECT o.order_id, o.name AS customer, o.total_price, o.order_status, o.order_date 
              FROM orders o
              ORDER BY o.order_date DESC";
    $result = mysqli_query($conn, $query);
    ?>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['order_id'] ?></td>
                        <td><?= $row['customer'] ?></td>
                        <td>₹<?= number_format($row['total_price'], 2) ?></td>
                        <td><?= $row['order_status'] ?></td>
                        <td><?= $row['order_date'] ?></td>
                        
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No orders found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
            </div>

        <!-- Manage Reviews Section -->
        <div id="reviews" class="section">
            <h2>Manage Reviews</h2>
            <p>Reviews management section content goes here...</p>
        </div>
    </div>

    <script>
         function showSection(sectionId) {
        document.querySelectorAll('.manage-section').forEach(section => section.classList.remove('active'));
        document.getElementById(sectionId).classList.add('active');
        document.getElementById('welcomeSection').style.display = 'none';
    }
        function showSection(sectionId) {
            document.getElementById("welcomeSection").style.display = "none"; // Hide welcome section

            var sections = document.getElementsByClassName("section");
            for (var i = 0; i < sections.length; i++) {
                sections[i].style.display = "none";
            }

            document.getElementById(sectionId).style.display = "block"; // Show selected section
        }

        // Show Welcome Section initially
        document.getElementById("welcomeSection").style.display = "block"; 

        function deleteUser(userId) {
            if (confirm("Are you sure you want to delete this user?")) {
                window.location.href = "delete_user.php?id=" + userId;
            }
        }
       
        function deleteProduct(productId) {
        if (confirm("Are you sure you want to delete this product?")) {
            window.location.href = "delete_product.php?id=" + productId;
        }
    }

    </script>

</body>

</html>