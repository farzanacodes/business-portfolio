<?php
// Start the session
session_start();

// Establish database connection
require_once 'database/db.php';

// Check if the form is submitted
if (isset($_POST['login'])) {
    $username_or_email = $_POST['username_or_email'];
    $password = $_POST['password'];

    // Query to check if the user exists with the provided username or email
    $query = "SELECT * FROM user WHERE username = '$username_or_email' OR email = '$username_or_email'";
    $result = $link1->query($query);

    if ($result->num_rows == 1) {
        // User found, verify password
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Password is correct, set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            // Redirect to a dashboard or home page
            header("Location: Home");
            exit();
        } else {
            // Incorrect password
            $_SESSION['login_error'] = "Incorrect password. Please try again.";
            header("Location: Login");
            exit();
        }
    } else {
        // User not found
        $_SESSION['login_error'] = "User not found. Please check your username or email.";
        header("Location: Login");
        exit();
    }

}

$link1->close();
?>
