<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.html");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>IoT Smart Home | Feedback</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
* {
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  margin: 0;
  height: 100vh;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  display: flex;
  justify-content: center;
  align-items: center;
  color: white;
}

/* Header */
.header {
  position: absolute;
  top: 40px;
  text-align: center;
}

.header h1 {
  font-size: 40px;
  letter-spacing: 2px;
}

.tagline {
  margin-top: 8px;
  font-size: 14px;
  opacity: 0.85;
}

/* Feedback Card */
.feedback-box {
  background: rgba(255,255,255,0.12);
  backdrop-filter: blur(10px);
  padding: 40px;
  width: 400px;
  border-radius: 18px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.feedback-box h2 {
  text-align: center;
  margin-bottom: 20px;
}

textarea {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 10px;
  outline: none;
  resize: none;
  height: 110px;
  margin-bottom: 20px;
}

/* STAR RATING */
.stars {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-bottom: 20px;
}

.stars span {
  font-size: 30px;
  cursor: pointer;
  color: #555;
  transition: 0.2s;
}

.stars span.active {
  color: #00ffcc;
}

/* Button */
button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 10px;
  background: #00ffcc;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #00d6aa;
}

/* Links */
.links {
  text-align: center;
  margin-top: 15px;
}

.links a {
  color: #00ffcc;
  text-decoration: none;
  font-size: 14px;
}

.links a:hover {
  text-decoration: underline;
}
</style>
</head>

<body>

<div class="header">
  <h1>IoT Based Smart Home</h1>
  <div class="tagline">Secure • Automated • Intelligent</div>
</div>

<div class="feedback-box">
  <h2>Your Feedback</h2>

  <form action="feedback.php" method="POST">
    
    <!-- Star Rating -->
    <div class="stars">
      <span onclick="rate(1)">★</span>
      <span onclick="rate(2)">★</span>
      <span onclick="rate(3)">★</span>
      <span onclick="rate(4)">★</span>
      <span onclick="rate(5)">★</span>
    </div>

    <input type="hidden" name="rating" id="rating" required>

    <textarea name="message" placeholder="Share your experience with the smart home system..." required></textarea>

    <button type="submit">Submit Feedback</button>
  </form>

  <div class="links">
    <p><a href="dashboard.php">← Back to Dashboard</a></p>
  </div>
</div>

<script>
function rate(value) {
  document.getElementById('rating').value = value;
  const stars = document.querySelectorAll('.stars span');
  stars.forEach((star, index) => {
    star.classList.toggle('active', index < value);
  });
}
</script>

</body>
</html>
