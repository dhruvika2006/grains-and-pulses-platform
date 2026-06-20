<?php
// Database configuration
$host = "localhost"; // Database host
$username = "root";  // Database username
$password = "";      // Database password
$database = "grains_pulses"; // Database name

// Create a database connection
$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize user inputs
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Prepare an SQL statement to insert the data into the "contact" table
    $sql = "INSERT INTO contact (name, email, message) VALUES (?, ?, ?)";

    // Use a prepared statement to avoid SQL injection
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sss", $name, $email, $message);

        // Execute the statement and check if the data was inserted successfully
        if ($stmt->execute()) {
            echo "Thank you, $name! Your message has been received.";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>
