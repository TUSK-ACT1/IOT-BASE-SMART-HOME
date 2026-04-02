<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Database connection failed");
}

$user = $_SESSION['user'];
$message = $_POST['message'];
$rating = $_POST['rating'];

$sql = "INSERT INTO feedback (user_email, message, rating)
        VALUES ('$user', '$message', '$rating')";

if (mysqli_query($conn, $sql)) {
    header("Location: dashboard.php");
} else {
    echo "Feedback submission failed";
}
?>
