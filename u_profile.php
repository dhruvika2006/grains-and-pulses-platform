<?php
include 'db_connection.php';
session_start();

$userId = $_SESSION['user_id'];

// Fetch customer details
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
    <title>Update Profile</title>
    <!-- Include SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        // Check if the profile update was successful
        <?php if(isset($_GET['success']) && $_GET['success'] == '1'): ?>
            // Show success popup when update is successful
            Swal.fire({
                icon: 'success',
                title: '🎉 Profile Updated!',
                text: 'Your profile has been updated successfully.',
                showConfirmButton: false,
                timer: 2000
            });
        <?php elseif(isset($_GET['success']) && $_GET['success'] == '0'): ?>
            // Show error popup when update fails
            Swal.fire({
                icon: 'error',
                title: '❌ Error!',
                text: 'There was an error updating your profile. Please try again.',
                showConfirmButton: true
            });
        <?php endif; ?>
    </script>
</body>
</html>
