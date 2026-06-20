<?php
include 'db_connection.php';
session_start();

// Fetching products from the database
$sql = "SELECT * FROM add_products";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grains & Pulses Website</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        .navbar {
            background-color: #2c6e49;
            padding: 1rem;
            border-bottom: 4px solid #a7c957;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.5rem;
            color: #f8f7f4 !important;
        }

        .nav-link {
            color: #f8f7f4 !important;
            font-weight: 500;
            margin: 0 10px;
        }

        .nav-link:hover {
            color: #a7c957 !important;
        }

        .navbar .btn, .btn-success {
            background-color: #a7c957 !important;
            color: white !important;
            font-weight: bold;
            margin-left: 10px;
            border-radius: 10px;
        }

        .navbar .btn:hover, .btn-success:hover {
            background-color: #8fb240 !important;
        }

        header {
            background: url('https://media.istockphoto.com/id/2156174738/photo/corn-grains-in-the-hands-of-a-successful-farmer-in-a-background-green-corn-field.jpg?s=612x612&w=0&k=20&c=oLO2laZtKZmDqnaHmv180xq7rPnH6svwmRyRcWK0odk=') no-repeat center center/cover;
            height: 60vh;
            position: relative;
            color: white;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        header h1 {
            font-size: 3rem;
            font-weight: 700;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.6);
        }

        .features-section {
            background: #ffffff;
            padding: 4rem 0;
        }
        
        
        /* --- Product Cards Fix --- */
        .card {
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-body .btn {
            margin-top: auto;
        }
        footer {
            background-color: #2c6e49;
            color: white;
            padding: 2rem 0;
            text-align: center;
        }
    </style>
</head>

<body>
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Grains & Pulses</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] == 'customer'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="customer-profile.php">Customer Profile</a>
                </li>
                <?php elseif ($_SESSION['user_role'] == 'farmer'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="farmer-profile.php">Farmer Profile</a>
                </li>
                <?php elseif ($_SESSION['user_role'] == 'admin'): ?>
                    <li class="nav-item">
                <a class="nav-link" href="admin.php">Admin Panel</a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                <a class="btn btn-danger" href="logout.php">Logout</a>
                </li>
                <?php else: ?>
                <li class="nav-item"><a class="btn btn-success" href="login.html">Login / Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<header>
    <div class="container">
        <h1>Fresh Grains & Pulses Delivered to You</h1>
        <a href="#products" class="btn btn-success">Shop Now</a>
    </div>
</header>

<section class="features-section text-center" id="products">
    <div class="container">
        <h2 class="mb-4">Our Products</h2>
        <div class="row">        
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?= $row['image_url']; ?>" class="card-img-top">
                        <div class="card-body text-center">
                        <h5 class="card-title"> 
                        <?= $row['product_name']; ?> </h5>
                                <p class="card-text"><strong>Variety:</strong> <?= $row['variety']; ?></p>
                                <p class="card-text">₹<?= $row['price']; ?> per Quintal</p>
                                <form action="add_to_cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $row['id']; ?>">
                                <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <p>&copy; 2025 Grains & Pulses. All Rights Reserved.</p>
        <p>Contact: +91 123-456-7890 | Email: info@grainsandpulses.com</p>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $("form").on("submit", function(e){
            e.preventDefault(); // Page reload hone se roke
            var form = $(this);

            $.ajax({
                type: form.attr("method"),
                url: form.attr("action"),
                data: form.serialize(),
                dataType: "json",
                success: function(response){
                    if(response.status === "success"){
                        Swal.fire({
                            icon: "success",
                            title: "Added to Cart",
                            text: "✅ Product successfully added to cart!",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "Something went wrong!",
                        });
                    }
                }
            });
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
