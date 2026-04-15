<?php
$conn = new mysqli("localhost","root","","weather_db");
$res = $conn->query("SELECT * FROM data ORDER BY id DESC LIMIT 1");
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Ob-havo stansiyasi</title>

<style>
body {
  margin: 0;
  font-family: Arial;
  background: linear-gradient(to right, #06ffd5, #007980);
  color: white;
  text-align: center;
}

h1 {
  margin-top: 30px;
}

.container {
  display: flex;
  justify-content: center;
  margin-top: 50px;
  flex-wrap: wrap;
}

.card {
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(10px);
  padding: 25px;
  margin: 15px;
  border-radius: 15px;
  width: 200px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.value {
  font-size: 28px;
  font-weight: bold;
}

.label {
  font-size: 14px;
  opacity: 0.8;
}

.footer {
  margin-top: 40px;
  font-size: 14px;
}
</style>

</head>

<body>

<h1>🌦 Ob-havo stansiyasi</h1>

<div class="container">

  <div class="card">
    <div class="value"><?= $row['temperature'] ?>°C</div>
    <div class="label">Harorat</div>
  </div>

  <div class="card">
    <div class="value"><?= $row['humidity'] ?>%</div>
    <div class="label">Namlik</div>
  </div>

  <div class="card">
    <div class="value"><?= $row['pressure'] ?> hPa</div>
    <div class="label">Bosim</div>
  </div>

  <div class="card">
    <div class="value">
      <?= $row['rain'] ? "🌧" : "☀" ?>
    </div>
    <div class="label">Yomg‘ir</div>
  </div>

</div>

<div class="footer">
  So‘nggi yangilanish: <?= $row['time'] ?>
</div>

<script>
setTimeout(() => location.reload(), 5000);
</script>

</body>
</html>