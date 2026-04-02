<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>IoT Smart Home | Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
* {
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  margin: 0;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  color: white;
}

/* NAVBAR */
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 40px;
  background: rgba(0,0,0,0.35);
}

.navbar h2 {
  margin: 0;
}

.navbar a {
  color: #00ffcc;
  text-decoration: none;
  font-weight: 600;
}

/* CONTAINER */
.container {
  padding: 40px;
}

/* HERO */
.hero {
  text-align: center;
  margin-bottom: 70px;
}

.hero h1 {
  font-size: 44px;
}

.hero p {
  opacity: 0.85;
  font-size: 15px;
}

/* SECTION */
.section {
  margin-top: 80px;
}

.section h2 {
  text-align: center;
  margin-bottom: 30px;
}

/* CARD GRID */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 25px;
}

.card {
  background: rgba(255,255,255,0.12);
  backdrop-filter: blur(10px);
  padding: 25px;
  border-radius: 18px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.4);
  text-align: center;
}

/* INFO GRID */
.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
  max-width: 1000px;
  margin: auto;
}

/* BUTTON */
button {
  margin-top: 12px;
  padding: 10px 18px;
  border: none;
  border-radius: 10px;
  background: #00ffcc;
  font-weight: 600;
  cursor: pointer;
}

button:hover {
  background: #00d6aa;
}

/* LIST */
ul {
  line-height: 1.8;
  padding-left: 20px;
}

/* FOOTER */
.footer {
  margin-top: 90px;
  padding: 40px;
  background: rgba(0,0,0,0.45);
}

.footer-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 30px;
}

.footer h3 {
  margin-top: 0;
}

.footer a {
  color: #00ffcc;
  text-decoration: none;
  font-size: 14px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
  <h2>IoT Smart Home</h2>
  <a href="logout.php">Logout</a>
</div>

<div class="container">

  <!-- HERO -->
  <div class="hero">
    <h1>Smart Home Dashboard</h1>
    <p>Secure • Automated • Intelligent Living Environment</p>
  </div>

  <!-- LIVE STATUS -->
  <div class="section">
    <h2>📊 Live Home Activity</h2>

    <div class="cards">
      <div class="card">
        <h3>🔐 Smart Door</h3>
        <p id="door">Locked</p>
        <button onclick="toggle('door','Locked','Unlocked')">Toggle</button>
      </div>

      <div class="card">
        <h3>🟡 Gas Leakage</h3>
        <p id="gas">Normal</p>
        <button onclick="toggle('gas','Normal','⚠ Gas Detected')">Simulate</button>
      </div>

      <div class="card">
        <h3>💡 Lighting</h3>
        <p id="light">OFF</p>
        <button onclick="toggle('light','OFF','ON')">Toggle</button>
      </div>

      <div class="card">
        <h3>🚶 Motion</h3>
        <p id="motion">No Motion</p>
        <button onclick="toggle('motion','No Motion','Motion Detected')">Simulate</button>
      </div>
    </div>
  </div>

  <!-- SYSTEM HEALTH (NEW FEATURE) -->
  <div class="section">
    <h2>🧠 System Health</h2>

    <div class="cards">
      <div class="card">
        <h3>Controller Status</h3>
        <p>Arduino UNO : Online</p>
      </div>
      <div class="card">
        <h3>Sensor Status</h3>
        <p>All Sensors Responding</p>
      </div>
      <div class="card">
        <h3>Connectivity</h3>
        <p>Local Mode (Simulation)</p>
      </div>
    </div>
  </div>

  <!-- FEATURES + COMPONENTS -->
  <div class="section">
    <h2>🧩 System Overview</h2>

    <div class="info-grid">
      <div class="card">
        <h3>✨ Features & Advantages</h3>
        <ul>
          <li>Gas leakage safety alerts</li>
          <li>Automated lighting & appliances</li>
          <li>Smart access control</li>
          <li>Low-cost IoT architecture</li>
        </ul>
      </div>

      <div class="card">
        <h3>🔧 Hardware Components</h3>
        <ul>
          <li>Arduino UNO</li>
          <li>PIR Motion Sensor</li>
          <li>Ultrasonic Sensor</li>
          <li>Gas Sensor (MQ)</li>
          <li>Servo Motor</li>
          <li>Relay Module</li>
          <li>LDR, Buzzer</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- PROTOTYPE -->
  <div class="section">
    <h2>🔗 Hardware Prototype</h2>
    <p style="text-align:center;">
      Tested and validated using Tinkercad simulation.
    </p>
    <div style="text-align:center;">
      <a href="https://www.tinkercad.com/things/2pZhOVdw8h1-desem5" target="_blank">
        <button>View Prototype</button>
      </a>
    </div>
  </div>

  <!-- FEEDBACK -->
  <div class="section">
    <h2>💬 User Feedback</h2>
    <p style="text-align:center;">
      Your feedback helps improve system quality and usability.
    </p>
    <div style="text-align:center;">
      <a href="feedback.php"><button>Give Feedback</button></a>
    </div>
  </div>

  <!-- FUTURE -->
  <div class="section">
    <h2>🚀 Future Enhancements</h2>
    <ul style="max-width:800px;margin:auto;">
      <li>ESP32 Wi-Fi connectivity</li>
      <li>Cloud monitoring (Firebase / AWS IoT)</li>
      <li>Mobile application support</li>
      <li>AI-based automation</li>
      <li>Voice assistant integration</li>
    </ul>
  </div>

</div>

<!-- FOOTER -->
<div class="footer">
  <div class="footer-grid">
    <div>
      <h3>📞 Contact</h3>
      <p>Phone : +91 1122334455</p>
      <p>Email: support@iotsmarthome.com</p>
    </div>
    <div>
      <h3>📘 Project</h3>
      <p>IoT Based Smart Home System</p>
      <p>Academic Prototype</p>
    </div>
    <div>
      <h3>© Credits</h3>
      <p>AEROSMITH</p>
      <p>2025</p>
    </div>
  </div>
</div>

<script>
function toggle(id, a, b) {
  const el = document.getElementById(id);
  el.innerText = el.innerText === a ? b : a;
}
</script>

</body>
</html>
