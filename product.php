<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        .navbar-brand, .nav-link {
            color: #f8f7f4 !important;
        }
        .search-container {
            margin: 20px auto;
            max-width: 600px;
        }
        .card img {
            height: 200px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
            filter: brightness(95%);
        }
        .btn-success {
            background-color: #a7c957;
            border: none;
            border-radius: 10px;
            font-weight: bold;
        }
        .btn-success:hover {
            background-color: #88b44e;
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
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="product.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="contacts.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header>
        <h1 class="text-center py-4">Our Fresh Products</h1>
    </header>

    <div class="container search-container">
        <input type="text" id="searchBar" class="form-control" placeholder="Search for products...">
    </div>

    <section class="products-section text-center">
        <div class="container">
            <div class="row" id="productContainer">
                <?php
                include 'db_connection.php';
                $sql = "SELECT product_name, variety, price, image_url, id FROM add_products";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <div class="col-md-4 mb-4 product-item" data-name="<?= strtolower($row['product_name']); ?>">
                        <div class="card">
                            <img src="<?= $row['image_url']; ?>" class="card-img-top">
                            <div class="card-body">
                                <h5 class="card-title"> <?= $row['product_name']; ?> </h5>
                                <p class="card-text"><strong>Variety:</strong> <?= $row['variety']; ?></p>
                                <p class="card-text">₹<?= $row['price']; ?> per Quintal</p>
                                <button class="btn btn-success w-100 addToCart" data-id="<?= $row['id']; ?>">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>


    <footer>
        <p>&copy; 2025 Grains & Pulses. All Rights Reserved.</p>
    </footer>

    <script>
        document.getElementById('searchBar').addEventListener('keyup', function () {
            let filter = this.value.toLowerCase();
            let items = document.querySelectorAll('.product-item');
            
            items.forEach(item => {
                let name = item.getAttribute('data-name');
                if (name.includes(filter)) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });
        });

        $(".addToCart").click(function () {
            let product_id = $(this).data("id");

            $.post("add_to_cart.php", { product_id: product_id }, function (response) {
                if (response.status === "success") {
                    Swal.fire({
                        icon: "success",
                        title: "Added to Cart!",
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: response.message
                    });
                }
            }, "json");
        });
    </script>
</body>
</html>