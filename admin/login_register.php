<?php
session_start();
include('connection.php');

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to the admin page if already logged in
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        // Handle login
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        // Query to check user credentials
        $stmt = $conn->prepare("SELECT * FROM users WHERE full_name = :full_name AND email = :email AND password = :password AND role = :role");
        $stmt->execute(['full_name' => $full_name, 'email' => $email, 'password' => $password, 'role' => $role]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // User found, set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit();
        } else {
            echo "Invalid credentials.";
        }
    } elseif (isset($_POST['register'])) {
        // Handle registration
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        // Query to insert a new user
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (:full_name, :email, :password, :role)");
        $stmt->execute(['full_name' => $full_name, 'email' => $email, 'password' => $password, 'role' => $role]);

        echo "Registration successful. You can now login.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login/Register</title>
</head>
<body>

<h2>Login</h2>
<form method="POST">
    <label for="full_name">Full Name:</label>
    <input type="text" id="full_name" name="full_name" required><br><br>
    
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required><br><br>
    
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br><br>
    
    <label for="role">Role:</label>
    <input type="text" id="role" name="role" required><br><br>
    
    <input type="submit" name="login" value="Login">
</form>

<h2>Register</h2>
<form method="POST">
    <label for="full_name">Full Name:</label>
    <input type="text" id="full_name" name="full_name" required><br><br>
    
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required><br><br>
    
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br><br>
    
    <label for="role">Role:</label>
    <input type="text" id="role" name="role" required><br><br>
    
    <input type="submit" name="register" value="Register">
</form>

</body>
</html>
