<?php
session_start();

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login_register.php");
    exit();
}

echo "Welcome, " . $_SESSION['full_name'] . "!";
?>

<h1>Admin Panel</h1>
<!-- Your admin panel content goes here -->
