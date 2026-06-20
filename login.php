<?php
session_start();
include('db_connection.php'); // Database connection include

$_SESSION['username'] = $username;  // Store farmer's username after successful login

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $role = $_POST['role'];

    $sql = "SELECT * FROM users WHERE email = '$email' AND role = '$role'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Check password (Modify this based on how password is stored)
        if (password_verify($password, $user['password'])) { // If password is hashed
        // if ($password == $user['password']) { // If password is stored as plain text (not recommended)
            
            // ✅ Set session variables properly
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['name'];

            // ✅ Check if session is set properly
            var_dump($_SESSION);  // Debugging purpose, remove after testing

           

            // Redirect based on the user's role
            if ($role == 'farmer') {
                header("Location: index.php");
            } elseif ($role == 'customer') {
                header("Location: index.php");
            } elseif ($role == 'admin') {
                header("Location: index.php");
            }
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "No user found with that email and role.";
    }

    // Close the connection
    $conn->close();
}
?>