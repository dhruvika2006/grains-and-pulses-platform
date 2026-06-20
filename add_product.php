<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('You must be logged in to add a product.');
        window.location.href = 'login.php';
    </script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$query = "SELECT user_id, name FROM users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $user_name = $row['name'];
} else {
    echo "<script>
        alert('User not found!');
        window.history.back();
    </script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city = mysqli_real_escape_string($conn, $_POST["city"]);
    $season = mysqli_real_escape_string($conn, $_POST["season"]);
    $product_name = mysqli_real_escape_string($conn, $_POST["product_name"]);
    $variety = mysqli_real_escape_string($conn, $_POST["variety"]);
    $price = isset($_POST["price"]) ? mysqli_real_escape_string($conn, $_POST["price"]) : 0;
    $stock = mysqli_real_escape_string($conn, $_POST["stock"]);
    $unit = mysqli_real_escape_string($conn, $_POST["unit"]);

    // Fetch MSP from database
    $msp_query = "SELECT msp_price FROM msp_prices WHERE crop_name = ? ORDER BY year DESC LIMIT 1";
    $stmt = $conn->prepare($msp_query);
    $stmt->bind_param("s", $product_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $msp_price = $row['msp_price'];
        $suggested_price = round($msp_price * 1.05, 2);

        if ($price < $msp_price) {
            echo "<script>
                alert('Warning: MSP for $product_name is ₹$msp_price. Please set price at least ₹$msp_price or ₹$suggested_price (MSP + 5%).');
                window.history.back();
            </script>";
            exit;
        }
    } else {
        echo "<script>
            alert('Error: MSP data not found for this product. Please check again.');
            window.history.back();
        </script>";
        exit;
    }

    // Handle Image Upload
    $image_url = "";
    $target_dir = "uploads/";

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (isset($_FILES["image_url"]) && $_FILES["image_url"]["error"] == 0) {
        $image_name = time() . "_" . basename($_FILES["image_url"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ["jpg", "jpeg", "png", "gif"];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image_url"]["tmp_name"], $target_file)) {
                $image_url = $target_file;
            } else {
                echo "<script>
                    alert('Image upload failed!');
                    window.history.back();
                </script>";
                exit;
            }
        } else {
            echo "<script>
                alert('Only JPG, JPEG, PNG & GIF files are allowed!');
                window.history.back();
            </script>";
            exit;
        }
    }

    // Insert Product
    $sql = "INSERT INTO add_products (user_id, user_name, city, season, product_name, variety, price, stock, unit, image_url) 
            VALUES ('$user_id', '$user_name', '$city', '$season', '$product_name', '$variety', '$price', '$stock', '$unit', '$image_url')";

    if (mysqli_query($conn, $sql)) {
        $success = true;
    } else {
        $success = false;
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Add Status</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
    <?php if (isset($success) && $success) { ?>
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: '🎉 Product Added!',
                text: 'Your product has been added successfully.',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = "farmer-profile.php"; // Redirect to farmer profile page
            });
        };
        
    <?php } else if (isset($success) && !$success) { ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: 'Something went wrong while adding the product!',
            confirmButtonText: 'Try Again'
        }).then(() => {
            window.history.back();
        });
    <?php } ?>
</script>

</body>
</html>
