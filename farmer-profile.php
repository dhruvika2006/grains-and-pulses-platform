<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in.";
    exit;
}

$user_id = $_SESSION['user_id']; // Fetching by user_id

$query = "SELECT * FROM add_products WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>


<?php

include 'db_connection.php'; // Database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Error: User not logged in!");
}

$user_id = $_SESSION['user_id'];

// Fetch Farmer Data Securely
$sql = "SELECT * FROM farmers WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $farmer = $result->fetch_assoc();
} else {
    die("Error:Successful!");
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Profile - Grains and Pulses Marketplace</title>
    <link rel="stylesheet" href="styles.css"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .back-button {
            position: absolute;
            left: 20px;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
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

        .sidebar h2 {
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #2d6a4f;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
        }

        .sidebar ul li:hover {
            background-color: #2c6f5b;
        }
        .main-content {
            margin-left: 270px;
            padding: 20px;
        }
        
        /* Farmer Image Styling */
            .farmer-image {
            width: 100%; /* Makes it responsive */
            max-width: 700px; /* Keeps it within bounds */
            display: block;
            margin: 10px auto; /* Centers it */
            border-radius: 5px; /* Smooth edges */
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2); /* Adds depth */
        }

        .dashboard-box {
            background-color: #66c28f;
            padding: 15px;
            border-radius: 19px;
            color: white;
            text-align: center;
            font-size: 17px;
            margin-bottom: 10px;
            box-shadow: 4px 4px 10px rgba(90, 208, 48, 0.2); /* Adds depth */
        }
        .table th, .table td {
            text-align: center;
        }

        .table th {
            background-color: #2d6a4f;
            color: white;
        }

        .table td {
            background-color: #f9f9f9;
        }

        .table td button {
            background-color: #2d6a4f;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        .table td button:hover {
            background-color: #38755b;
        }

    </style>
</head>

<body>
    <header>
        <h1>Farmer Profile</h1>
    </header>

    <div class="sidebar">
        <h2>Farmer Menu</h2>
        <ul>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#editProfileModal">Edit Profile</a></li>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#addProductModal">Add Product</a></li>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#myProductModal">My Product</a></li>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#ordersModal">Orders</a></li>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#reviewsModal">Manage Reviews</a></li>

        </ul>
    </div>

    <div class="main-content">
        <div class="dashboard-box">
            <h2>⭐⭐Welcome, Farmer!!!⭐⭐</h2>
            <p>Manage your profile and products here.</p>
        </div>
    </div>
    
    <!-- Farmer Image Below Welcome Message -->
    <img src="https://static.vecteezy.com/system/resources/previews/046/513/394/non_2x/farmer-in-corn-field-vector.jpg" 
         alt="Farmer in Corn Field" 
         class="farmer-image">
    
    
  <!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content shadow-lg border-0 rounded-4">
            
            <!-- Header -->
            <div class="modal-header text-white" style="background: #28a745;">
                <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i> Edit Profile</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body bg-light p-4">
                <form method="POST" action="edit_profile.php">
                    
                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label text-success">Full Name</label>
                        <input type="text" name="farmer_name" class="form-control rounded-3" value="<?= htmlspecialchars($farmer['name']); ?>" required>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label class="form-label text-success">Phone</label>
                        <input type="text" name="phone" class="form-control rounded-3" value="<?= htmlspecialchars($farmer['phone'] ?? ''); ?>" required>
                    </div>

                    <!-- Address -->
                    <div class="mb-3">
                        <label class="form-label text-success">Address</label>
                        <input type="text" name="address" class="form-control rounded-3" value="<?= htmlspecialchars($farmer['address'] ?? ''); ?>" required>
                    </div>

                    <!-- Village & Taluka (Side by Side) -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-success">Village</label>
                            <input type="text" name="village" class="form-control rounded-3" value="<?= htmlspecialchars($farmer['village'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-success">Taluka</label>
                            <input type="text" name="taluka" class="form-control rounded-3" value="<?= htmlspecialchars($farmer['taluka'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" name="update_full" class="btn btn-success w-100 rounded-3">
                        <i class="fas fa-save me-2"></i> Update Profile
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- FontAwesome for Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<!-- Show SweetAlert after successful profile update -->
<script>
    // Check if the profile update was successful
    <?php if(isset($_GET['success']) && $_GET['success'] == '1'): ?>
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: '🎉 Profile Updated!',
                text: 'Your profile has been updated successfully.',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = "farmer-profile.php"; // Redirect to farmer profile page
            });
        };
    <?php elseif(isset($_GET['success']) && $_GET['success'] == '0'): ?>
        window.onload = function() {
            Swal.fire({
                icon: 'error',
                title: '❌ Error!',
                text: 'There was an error updating your profile. Please try again.',
                showConfirmButton: true
            });
        };
    <?php endif; ?>
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
if (isset($_GET['product_added']) && $_GET['product_added'] == "success") {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '🎉 Product Added!',
                text: 'Your product has been successfully added.',
                icon: 'success',
                confirmButtonColor: '#28a745',
                timer: 2500
            });
        });
    </script>";
}
?>

    <!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content shadow-lg border-0 rounded-4">
            
            <!-- Header -->
            <div class="modal-header text-white" style="background: #28a745;">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Add New Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body bg-light p-4">
                <form id="productForm" action="add_product.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="farmer_name" value="<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : ''; ?>">

                    <!-- City -->
                    <div class="mb-3">
                        <label class="form-label text-success">City</label>
                        <select class="form-select rounded-3" id="citySelect" name="city">
                            <option value="Dhule">Dhule</option>
                            <option value="Sakri">Sakri</option>
                            <option value="Shirpur">Shirpur</option>
                            <option value="Shindakheda">Shindakheda</option>
                        </select>
                    </div>

                    <!-- Season -->
                    <div class="mb-3">
                        <label class="form-label text-success">Season</label>
                        <select class="form-select rounded-3" id="seasonSelect" name="season">
                            <option value="Kharif">Kharif</option>
                            <option value="Rabi">Rabi</option>
                            <option value="Zaid">Zaid</option>
                        </select>
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label text-success">Category</label>
                        <select class="form-select rounded-3" id="category" name="Category">
                            <option value="grains">Grains</option>
                            <option value="pulses">Pulses</option>
                        </select>
                    </div>

                    <!-- Product Name -->
                    <div class="mb-3">
                        <label class="form-label text-success">Product Name</label>
                        <select class="form-select rounded-3" id="productName" name="product_name"></select>
                    </div>

                    <!-- Variety -->
                    <div class="mb-3">
                        <label class="form-label text-success">Variety</label>
                        <select class="form-select rounded-3" id="varietySelect" name="variety"></select>
                    </div>

                    <!-- Stock Quantity -->
                    <div class="mb-3">
                        <label class="form-label text-success">Stock Quantity</label>
                        <input type="number" class="form-control rounded-3" id="productStock" name="stock" required>
                    </div>

                    <!-- Unit -->
                    <div class="mb-3">
                        <label class="form-label text-success">Unit of Measurement</label>
                        <select class="form-select rounded-3" id="productUnit" name="unit">
                            <option value="kg">Kilograms (kg)</option>
                            <option value="quintal">Quintals</option>
                        </select>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <label class="form-label text-success">Price (per unit)</label>
                        <input type="number" class="form-control rounded-3" id="productPrice" name="price" required>
                    </div>

                    <!-- Product Image Upload -->
                    <div class="mb-3">
                        <label class="form-label text-success">Upload Product Image</label>
                        <input type="file" class="form-control rounded-3" id="productImage" name="image_url" accept="image/*">
                        <img id="imagePreview" src="" alt="Product Image Preview" class="rounded-3 shadow-sm mt-2" 
                             style="display:none; width: 100px; height: auto;">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success w-100 rounded-3 fw-bold shadow-sm"
                        style="transition: 0.3s; background: linear-gradient(45deg, #28a745, #218838); border: none;">
                        <i class="fas fa-upload me-2"></i> Add Product
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- FontAwesome for Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<!-- JavaScript for Dynamic Dropdowns -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const products = {
            Kharif: { grains: ['Rice', 'Bajra', 'Maize'], pulses: ['Mung', 'Tur', 'Udid'] },
            Rabi: { grains: ['Wheat', 'Jawar', 'Barley', 'Paddy'], pulses: ['Gram (Chana)', 'Masoor (Lentil)'] },
            Zaid: { grains: ['Bajra', 'Maize'], pulses: ['Mung'] }
        };

        const varieties = {
            'Wheat': ['Lokwan', 'Chandoshi', 'Sorbati'],
            'Rice': ['Kolam', 'Sonamasuri', 'Indrayani', 'Basmati'],
            'Maize': ['Popcorn', 'Sweet corn', 'Field corn', 'Hybrid', 'Desi'],
            'Gram (Chana)': ['Desi', 'Kabuli'],
            'Mung': ['Green', 'Yellow']
        };

        const seasonSelect = document.getElementById("seasonSelect");
        const categorySelect = document.getElementById("category");
        const productName = document.getElementById("productName");
        const varietySelect = document.getElementById("varietySelect");

        function updateProductList() {
            productName.innerHTML = '<option value="">Select a product</option>';
            varietySelect.innerHTML = '<option value="">Select a variety</option>';

            let selectedSeason = seasonSelect.value;
            let selectedCategory = categorySelect.value;

            if (selectedSeason && selectedCategory && products[selectedSeason]?.[selectedCategory]) {
                products[selectedSeason][selectedCategory].forEach(product => {
                    let option = document.createElement("option");
                    option.value = product;
                    option.textContent = product;
                    productName.appendChild(option);
                });
            }
        }

        function updateVarietyList() {
            varietySelect.innerHTML = '<option value="">Select a variety</option>';
            let selectedProduct = productName.value;

            if (varieties[selectedProduct]) {
                varieties[selectedProduct].forEach(variety => {
                    let option = document.createElement("option");
                    option.value = variety;
                    option.textContent = variety;
                    varietySelect.appendChild(option);
                });
            } else {
                varietySelect.innerHTML = '<option value="">No varieties available</option>';
            }
        }

        seasonSelect.addEventListener("change", updateProductList);
        categorySelect.addEventListener("change", updateProductList);
        productName.addEventListener("change", updateVarietyList);

        updateProductList();
    });

    document.getElementById("productImage").addEventListener("change", function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById("imagePreview").src = e.target.result;
                document.getElementById("imagePreview").style.display = "block";
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<?php

include 'db_connection.php';

// Retrieve the logged-in user ID
$user_id = $_SESSION['user_id'];
?>
<!-- My Product Modal -->
<div class="modal fade" id="myProductModal" tabindex="-1" aria-labelledby="myProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
            
            <!-- Modal Header with Green Gradient -->
            <div class="modal-header" style="background: linear-gradient(45deg, #28a745, #218838); color: #fff;">
                <h5 class="modal-title" id="myProductModalLabel">My Products</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Modal Body with Light Greenish Background -->
            <div class="modal-body" style="background: #f4f9f4;">
                <div class="row">
                    <?php 
                    // Fetch products
                    $query = "SELECT * FROM add_products WHERE user_id = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($row = $result->fetch_assoc()): 
                        // Check image path
                        $image_path = !empty($row['image_url']) ? $row['image_url'] : "uploads/default.png";
                        if (!file_exists($image_path)) {
                            $image_path = "uploads/default.png"; // Default image if file not found
                        }
                    ?>
                        <div class="col-md-4">
                            <!-- Product Card -->
                            <div class="card mb-3 product-card shadow-sm" style="border-radius: 8px;">
                                <img src="<?= htmlspecialchars($image_path) ?>" 
                                     class="card-img-top product-img" 
                                     alt="Product Image"
                                     style="height: 200px; object-fit: cover;">
                                <div class="card-body" style="background: #fff;">
                                    <h5 class="card-title"><?= htmlspecialchars($row['product_name']) ?></h5>
                                    <p class="card-text">Variety: <?= htmlspecialchars($row['variety']) ?></p>
                                    
                                    <!-- Update Product Form -->
                                    <form action="update_product.php" method="POST">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="user_id" value="<?= $user_id ?>">  

                                        <div class="mb-3">
                                            <label class="form-label">Product Name:</label>
                                            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['product_name']) ?>">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Stock:</label>
                                            <input type="number" class="form-control" name="stock" value="<?= $row['stock'] ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Price:</label>
                                            <input type="number" class="form-control" name="price" value="<?= $row['price'] ?>" required>
                                        </div>

                                        <button type="submit" class="btn update-btn w-100" name="update">Update Product</button>
                                    </form>

                                    <hr>

                                    <!-- Delete Button -->
                                    <form action="delete_product.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <button type="submit" class="btn delete-btn w-100" name="delete">Delete Product</button>
                                    </form>

                                </div><!-- card-body -->
                            </div><!-- card -->
                        </div><!-- col-md-4 -->
                    <?php endwhile; ?>
                </div><!-- row -->
            </div><!-- modal-body -->
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->

<!-- INLINE CSS FOR MY PRODUCTS MODAL (Green Theme) -->
<style>
  /* Product Card Hover & Style */
  .product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
  }

  /* Update Button: Green Gradient */
  .update-btn {
    background: linear-gradient(45deg, #28a745, #218838);
    border: none;
    color: #fff;
    font-weight: bold;
    transition: background 0.3s ease;
  }
  .update-btn:hover {
    background: linear-gradient(45deg, #218838, #1e7e34);
  }

  /* Delete Button: Red Gradient */
  .delete-btn {
    background: linear-gradient(45deg, #dc3545, #c82333);
    border: none;
    color: #fff;
    font-weight: bold;
    transition: background 0.3s ease;
  }
  .delete-btn:hover {
    background: linear-gradient(45deg, #c82333, #bd2130);
  }
</style>

<?php
// Start the session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Retrieve the logged-in farmer's user ID
$farmer_id = $_SESSION['user_id'];

include "db_connection.php"; // Include your database connection file
?>

<?php
// Ensure session is started only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$farmer_id = $_SESSION['user_id'];
include "db_connection.php";
?>
<?php
// farmer-profile.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$farmer_id = $_SESSION['user_id'];
include "db_connection.php";
?>
<!-- Orders Modal -->
<div class="modal fade" id="ordersModal" tabindex="-1" aria-labelledby="ordersModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
    
      <!-- Modal Header -->
      <div class="modal-header custom-header">
        <h5 class="modal-title"><strong>📦 My Orders</strong></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <!-- Modal Body -->
      <div class="modal-body">
         <?php
         include 'db_connection.php';        
         $farmer_id = $_SESSION['user_id']; 
         
         $query = "SELECT 
                       o.order_id, 
                       o.order_status, 
                       o.order_date, 
                       o.name AS customer_name,
                       oi.product_name, 
                       oi.quantity, 
                       oi.price AS item_price
                   FROM order_items oi
                   JOIN orders o ON oi.order_id = o.order_id
                   JOIN add_products ap ON oi.product_id = ap.id
                   WHERE ap.user_id = ?
                   ORDER BY o.order_date DESC";
                   
         $stmt = $conn->prepare($query);
         $stmt->bind_param("i", $farmer_id);
         $stmt->execute();
         $result = $stmt->get_result();
         
         if ($result->num_rows > 0) {
             echo '<table class="table cute-table">
                     <thead>
                         <tr>
                             <th>Order ID</th>
                             <th>Customer</th>
                             <th>Product</th>
                             <th>Qty</th>
                             <th>Price</th>
                             <th>Status</th>
                             <th>Date</th>
                             <th>Action</th>
                         </tr>
                     </thead>
                     <tbody>';
             while ($row = $result->fetch_assoc()) {
                 $action = "";
                 $status = strtolower($row['order_status']);
                 
                 if ($status == 'pending') {
                     $action = "<a href='update_order_status.php?order_id={$row['order_id']}&new_status=Accepted' class='btn btn-lightgreen'>Accept</a>";
                 } elseif ($status == 'delivered') {
                     $action = "<a href='update_order_status.php?order_id={$row['order_id']}&new_status=Completed' class='btn btn-lightgreen'>Complete</a>";
                 }
                 
                 echo "<tr>
                         <td><strong>#{$row['order_id']}</strong></td>
                         <td>{$row['customer_name']}</td>
                         <td>{$row['product_name']}</td>
                         <td>{$row['quantity']}</td>
                         <td>₹" . number_format($row['item_price'], 2) . "</td>
                         <td><span class='status-label'>$row[order_status]</span></td>
                         <td>{$row['order_date']}</td>
                         <td>$action</td>
                       </tr>";
             }
             echo '</tbody></table>';
         } else {
             echo "<p class='no-orders'>No orders found.</p>";
         }
         ?>
      </div>
      
    </div>
  </div>
</div>

<!-- Green Themed CSS -->
<style>
/* Green Header */
.custom-header {
    background: #2E7D32; /* Dark Green */
    color: white;
    font-size: 20px;
    padding: 15px;
}

/* Modal Body */
.modal-body {
    background: #fefefe;
    padding: 20px;
}

/* Table */
.cute-table {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 10px;
}

.cute-table th {
    background: #4CAF50;
    color: white;
    padding: 12px;
    text-align: center;
    font-size: 18px;
}

.cute-table td {
    text-align: center;
    padding: 10px;
    font-size: 16px;
}

.cute-table tbody tr:nth-child(even) {
    background-color: #e8f5e9;
}

.cute-table tbody tr:hover {
    background-color: #c8e6c9;
    transition: 0.3s;
}

/* Buttons */
.btn {
    padding: 10px 14px;
    font-size: 15px;
    font-weight: bold;
    border-radius: 20px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.btn-lightgreen {
    background: #66bb6a;
    color: white;
}

.btn-lightgreen:hover {
    background: #388E3C;
}

/* Status Labels */
.status-label {
    padding: 6px 12px;
    font-size: 15px;
    font-weight: bold;
    border-radius: 5px;
    color: black;
    background: #aed581;
}

/* No Orders */
.no-orders {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    color: #777;
    padding: 20px;
}
</style>

    <!-- Manage Reviews Modal -->
    <div class="modal fade" id="reviewsModal" tabindex="-1" aria-labelledby="reviewsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reviewsModalLabel">Manage Reviews</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped table-green">
                        <thead>
                            <tr>
                                <th>Review ID</th>
                                <th>Customer Name</th>
                                <th>Product</th>
                                <th>Rating</th>
                                <th>Comment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>201</td>
                                <td>Amit Verma</td>
                                <td>Rice</td>
                                <td>⭐⭐⭐⭐</td>
                                <td>Good quality product.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>