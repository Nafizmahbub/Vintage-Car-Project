<?php
header('Content-Type: application/json');
require_once "db.php";

$sql = "SELECT * FROM cars ORDER BY id DESC";
$result = $conn->query($sql);

$cars = [];

if ($result) {
  while ($row = $result->fetch_assoc()) {
    $cars[] = $row;
  }
}

echo json_encode($cars);
