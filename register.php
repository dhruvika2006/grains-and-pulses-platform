<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Password hashing
    $role = $_POST['role'];

    // Check if email already exists
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "Email already registered. Try another!";
    } else {
        $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";

        if ($conn->query($sql) === TRUE) {
            $user_id = $conn->insert_id; // Get last inserted user ID
            
            // Insert into respective role-based table
            if ($role == 'customer') {
                $sql2 = "INSERT INTO customers (user_id, name, email) VALUES ('$user_id', '$name', '$email')";
            } elseif ($role == 'farmer') {
                $sql2 = "INSERT INTO farmers (user_id, name, email) VALUES ('$user_id', '$name', '$email')";
            } elseif ($role == 'admin') {
                $sql2 = "INSERT INTO admins (user_id, name, email) VALUES ('$user_id', '$name', '$email')";
            }

            if ($conn->query($sql2) === TRUE) {
                echo "Registration successful! <a href='login.html'>Login here</a>";
            } else {
                echo "Error in role-based table: " . $conn->error;
            }
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

$conn->close();
?>