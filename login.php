<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Database connection failed");
}

// Get login data
$email = $_POST['email'];
$password = $_POST['password'];

// Check user in database
$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

// Verify login
if (mysqli_num_rows($result) == 1) {
    $_SESSION['user'] = $email;
    header("Location: dashboard.php");
} else {
    echo "Invalid email or password";
}
?>
