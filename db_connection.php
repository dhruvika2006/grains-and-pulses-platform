<?php
$servername = "localhost";  // Hostname of your database
$username = "root";         // Database username (default is "root")
$password = "";             // Database password (leave empty for localhost)
$dbname = "grains_pulses";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
