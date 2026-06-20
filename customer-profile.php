<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Agar login nahi hai to redirect kar do
    exit();
}

include 'db_connection.php'; // Database connection include karo

$userId = $_SESSION['user_id']; // Session se user ID lena

// Customer ka data fetch karna
$sql = "SELECT name, email, phone, address FROM customers WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($name, $email, $phone, $address);
$stmt->fetch();
$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Profile - Grains and Pulses Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Include Font Awesome for heart icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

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

        /* Customer Image Styling */
        .customer-image {
            width: 100%; /* Makes it responsive */
            max-width: 600px; /* Keeps it within bounds */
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
        
        /* Style for Order Items and Wishlist */
        .order-item, .wishlist-item {
            background-color: #fff;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
        }

        .order-item img, .wishlist-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }

        .wishlist-item button {
            margin-top: 5px;
        }

        .order-item h5, .wishlist-item h5 {
            color: #2d6a4f;
            font-size: 1.2em;
        }

        .product-buttons button {
            margin-top: 10px;
        }

        
    </style>
</head>
<>
    <header>
        <h1>Customer Menu</h1>
    </header>

    <div class="sidebar">
        <h2>Customer Profile</h2>
        <ul>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#editProfileModal">Edit Profile</a></li>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#myOrdersModal">My Orders</a></li>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#cartModal">Add To Cart</a></li>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#helpCenterModal">Help Center</a></li>

        </ul>
    </div>

    <div class="main-content">
        <div class="dashboard-box">
            <h2>⭐⭐Welcome, Customer!!!⭐⭐</h2>
            <p>Manage your profile and products here.</p>
        </div>
    </div>

    <!-- Customer Image Below Welcome Message -->
    <img src="https://static.vecteezy.com/system/resources/previews/020/088/561/original/shopping-kids-and-family-cartoon-illustration-vector.jpg" 
         alt="customer in Corn Field" 
         class="customer-image">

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
                <form action="update_customer.php" method="POST">
                    
                    <!-- Full Name -->
                    <div class="mb-3">
                        <label class="form-label text-success">Full Name</label>
                        <input type="text" class="form-control rounded-3" id="customerName" name="name" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label text-success">Email</label>
                        <input type="email" class="form-control rounded-3" id="customerEmail" name="email" required>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label class="form-label text-success">Phone</label>
                        <input type="text" class="form-control rounded-3" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($phone); ?>" required>
                    </div>

                    <!-- Address -->
                    <div class="mb-3">
                        <label class="form-label text-success">Address</label>
                        <textarea class="form-control rounded-3" id="address" name="address" required><?php echo htmlspecialchars($address); ?></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success w-100 rounded-3 fw-bold shadow-sm"
                        style="transition: 0.3s; background: linear-gradient(45deg, #28a745, #218838); border: none;">
                        <i class="fas fa-save me-2"></i> Update Profile
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- FontAwesome for Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Check if the profile update was successful or failed
    <?php if(isset($_GET['success']) && $_GET['success'] == '1'): ?>
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: '🎉 Profile Updated!',
                text: 'Your profile has been updated successfully.',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = "customer-profile.php"; // Redirect after popup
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

<!-- Add custom button hover effect using CSS -->
<style>
    .btn-success:hover {
        background-color: #28a745;
        transform: scale(1.05);
    }
</style>

<!-- Add To Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #28a745;">
                <h5 class="modal-title" id="cartModalLabel">🛒 My Cart</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="cartItems" class="text-center">
                    <p class="text-muted">Loading cart...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 Library -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Add product to cart
    function addToCart(productId) {
        fetch("add_to_cart.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                Swal.fire({
                    icon: 'success',
                    title: '🎉 Product Added!',
                    text: 'Your product has been successfully added to the cart.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    loadCart();  // Reload the cart after adding the product
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '❌ Oops!',
                    text: data.message
                });
            }
        })
        .catch(error => {
            console.error("Error:", error);
            Swal.fire({
                icon: 'error',
                title: '⚠️ Server Error!',
                text: 'Something went wrong. Try again!'
            });
        });
    }

    // Load the cart items
    function loadCart() {
        fetch("fetch_cart.php")
        .then(response => response.json())
        .then(data => {
            let cartItemsDiv = document.getElementById("cartItems");
            if (data.status !== "success" || data.cart.length === 0) {
                cartItemsDiv.innerHTML = "<p>No items in cart.</p>";
                return;
            }

            let cartHTML = "";
            data.cart.forEach(item => {
                let imagePath = item.image_url ? item.image_url : "uploads/default.jpg";
                cartHTML += `
                    <div class="order-item d-flex justify-content-between align-items-center mb-3">
                        <img src="${imagePath}" alt="Product Image" width="100" onerror="this.onerror=null; this.src='uploads/default.jpg';">
                        <div class="order-details flex-grow-1 ms-3">
                            <h5>${item.product_name}</h5>
                            <p>Price: ₹${item.price}</p>
                            <p>Quantity: ${item.quantity} Quintal</p>
                            <button class="btn btn-sm btn-danger" onclick="removeFromCart(${item.product_id})">Remove</button>
                            <button class="btn btn-sm btn-primary" onclick="buyNow('${item.product_name}', ${item.price})">Buy Now</button>
                        </div>
                    </div>
                `;
            });

            cartItemsDiv.innerHTML = cartHTML;
        })
        .catch(error => console.error("Error loading cart:", error));
    }

    // Remove product from cart
    function removeFromCart(productId) {
        fetch("remove_from_cart.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                Swal.fire({
                    icon: 'success',
                    title: '🗑️ Removed!',
                    text: 'Product removed from cart.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    loadCart();  // Reload the cart after removal
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '❌ Error!',
                    text: data.message
                });
            }
        })
        .catch(error => {
            console.error("Error removing from cart:", error);
        });
    }

    // Buy now popup and redirect
    function buyNow(itemName, price) {
        Swal.fire({
            icon: 'info',
            title: '🛒 Buy Now',
            text: `You are buying ${itemName} for ₹${price}. Redirecting to checkout...`,
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = "checkout.php"; // Redirect to checkout page
        });
    }

    document.addEventListener("DOMContentLoaded", loadCart);  // Load cart on page load
</script>

<!-- My Orders Modal -->
<div class="modal fade" id="myOrdersModal" tabindex="-1" aria-labelledby="myOrdersModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        
            <!-- Modal Header -->
            <div class="modal-header custom-header">
                <h5 class="modal-title" id="myOrdersModalLabel"><strong>📦 My Orders</strong></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body">
                <?php
                include "db_connection.php";
                
                $user_id = $_SESSION['user_id']; // Current logged-in customer ID

                $query = "SELECT oi.order_id, oi.product_name, oi.quantity, oi.price, oi.image_url, o.order_status, o.order_date 
                          FROM order_items oi
                          JOIN orders o ON oi.order_id = o.order_id
                          WHERE o.user_id = $user_id
                          ORDER BY o.order_date DESC";

                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { 
                        // Define action for confirming delivery when order status is "Accepted"
                        $action = "";
                        if (strtolower($row['order_status']) === 'accepted') {
                            $action = "<a href='update_order_status.php?order_id={$row['order_id']}&new_status=Delivered' class='btn btn-lightgreen'>Confirm Delivery</a>";
                        }
                        ?>
                        <div class="order-item d-flex justify-content-between align-items-center mb-3">
                            <img src="<?= $row['image_url'] ?>" alt="Product Image" class="order-item-image">
                            <div class="order-details flex-grow-1 ms-3">
                                <h5><?= $row['product_name'] ?></h5>
                                <p>Quantity: <?= $row['quantity'] ?> kg</p>
                                <p>Price: ₹<?= number_format($row['price'], 2) ?></p>
                                <p>Status: <span class="status-label"><?= $row['order_status'] ?></span></p>
                                <p>Order Date: <?= $row['order_date'] ?></p>
                                <?php if($action != "") { echo "<p>$action</p>"; } ?>
                            </div>
                        </div>
                        <?php 
                    }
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

/* Order Item */
.order-item {
    border-bottom: 1px solid #ddd;
    padding-bottom: 15px;
}

/* Product Image */
.order-item-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 5px;
}

/* Order Details */
.order-details h5 {
    margin: 0;
    font-size: 18px;
    font-weight: bold;
}

.order-details p {
    margin: 6px 0;
    font-size: 16px;
}

/* Status Label */
.status-label {
    padding: 6px 12px;
    font-size: 15px;
    font-weight: bold;
    border-radius: 5px;
    color: black;
    background: #aed581;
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

/* No Orders */
.no-orders {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    color: #777;
    padding: 20px;
}
</style>

       <!-- Help Center Modal -->
<div class="modal fade" id="helpCenterModal" tabindex="-1" aria-labelledby="helpCenterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="helpCenterModalLabel">Help Center</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4>Frequently Asked Questions (FAQs)</h4>
                <ul>
                    <li><strong>How do I place an order?</strong> <br>Simply browse products, select the items, and click "Add to Cart". Follow the checkout process.</li>
                    <li><strong>What payment methods are accepted?</strong> <br>We accept Credit/Debit cards, PayPal, and bank transfers.</li>
                    <li><strong>How can I contact customer support?</strong> <br>You can contact support via our <a href="#">Contact Form</a> or call at 123-456-7890.</li>
                </ul>
                <hr>
                <h4>Contact Support</h4>
                <form action="save_contact.php" method="POST">
                    <div class="mb-3">
                        <label for="contactName" class="form-label">Your Name</label>
                        <input type="text" name="contact_name" class="form-control">
                    
                    </div>
                    <div class="mb-3">
                        <label for="contactEmail" class="form-label">Your Email</label>
                        <input type="email" name="contact_email" class="form-control" >
                    </div>
                    <div class="mb-3">
                        <label for="contactMessage" class="form-label">Your Message</label>
                        <textarea class="form-control" id="contactMessage" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
   
                

                <script>
                    document.getElementById("logoutButton").addEventListener("click", function() {
                        // Example: Clearing session storage or local storage
                        sessionStorage.clear();  // If you're using sessionStorage
                        localStorage.clear();    // If you're using localStorage
                
                        // Redirecting to the login page after logout
                        window.location.href = "login.html";  // Or wherever your login page is
                    });
                </script>
                
            </div>
        </div>
    </div>
</div>

<!-- Yeh tumhare page ka end hai -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        fetch("fetch_customer.php")
            .then(response => response.json())
            .then(data => {
                if (!data.error) {
                    document.getElementById("customerName").value = data.name;
                    document.getElementById("customerEmail").value = data.email;
                    document.getElementById("customerPhone").value = data.phone;
                    document.getElementById("customerAddress").value = data.address;
                }
            });
    });
    </script>
    

</body>
</html>
