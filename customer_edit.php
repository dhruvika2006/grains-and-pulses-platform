edit_farmer.php
<?php
include 'db_connection.php'; // Database connection include

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if 'id' is set to avoid undefined array key error
    $farmer_id = isset($_POST['farmer_id']) ? $_POST['farmer_id'] : null;
    $name = isset($_POST['farmer_name']) ? $_POST['farmer_name'] : '';
    $district = isset($_POST['district']) ? $_POST['district'] : '';
    $taluka = isset($_POST['taluka']) ? $_POST['taluka'] : '';
    $village = isset($_POST['village']) ? $_POST['village'] : '';
    $profile_image = isset($_POST['profile_image']) ? $_POST['profile_image'] : '';

    // If ID is missing, show an error and stop execution
    if ($id === null) {
        die("Error: Farmer ID is missing!");
    }

    // Farmer Profile Update Query
    $sql = "UPDATE farmers SET name='$name', district='$district', taluka='$taluka', village='$village', profile_image='$profile_image' WHERE farmer_id='$farmer_id'";

    if ($conn->query($sql) === TRUE) {
        echo "Profile updated successfully!";
    } else {
        echo "Error updating profile: " . $conn->error;
    }

    $conn->close();
}
?>