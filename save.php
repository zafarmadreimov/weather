<?php
$conn = new mysqli("localhost", "root", "", "weather_db");

if ($conn->connect_error) {
  die("Xatolik");
}

$t = $_GET['t'];
$h = $_GET['h'];
$p = $_GET['p'];
$r = $_GET['r'];

$conn->query("INSERT INTO data (temperature, humidity, pressure, rain)
VALUES ('$t','$h','$p','$r')");

echo "OK";
?>