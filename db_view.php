<?php
session_start();

// Optional: protect page (recommended)
if (!isset($_SESSION['user'])) {
    die("Access denied. Please login.");
}

$conn = mysqli_connect("localhost", "root", "", "login");

if (!$conn) {
    die("Database connection failed");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>IoT Database Viewer</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: left;
    }
    th {
      background: #667eea;
      color: white;
    }
  </style>
</head>
<body>

<div class="container" style="width:90%;">
  <h2>📊 IoT Database Viewer</h2>

  <!-- USERS TABLE -->
  <h3>👤 Registered Users</h3>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
    </tr>

    <?php
    $users = mysqli_query($conn, "SELECT id, name, email FROM users");
    while ($row = mysqli_fetch_assoc($users)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
              </tr>";
    }
    ?>
  </table>

  <!-- FEEDBACK TABLE -->
  <h3>📝 User Feedback</h3>
  <table>
    <tr>
      <th>ID</th>
      <th>User</th>
      <th>Message</th>
      <th>Rating</th>
      <th>Date</th>
    </tr>

    <?php
    $feedback = mysqli_query($conn, "SELECT * FROM feedback");
    while ($row = mysqli_fetch_assoc($feedback)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['user_email']}</td>
                <td>{$row['message']}</td>
                <td>{$row['rating']}</td>
                <td>{$row['created_at']}</td>
              </tr>";
    }
    ?>
  </table>

  <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>
