<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "vintage_car_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
