<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "login");

// Check connection
if (!$conn) {
    die("Database connection failed");
}

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Server-side validation
if ($password !== $confirm_password) {
    echo "Passwords do not match";
    exit();
}

// Insert user into database
$sql = "INSERT INTO users (name, email, password) 
        VALUES ('$name', '$email', '$password')";

if (mysqli_query($conn, $sql)) {
    // Redirect to login page
    header("Location: index.html");
} else {
    echo "Registration failed";
}
?>
