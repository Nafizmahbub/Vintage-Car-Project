<?php
header("Content-Type: application/json");
require_once "db.php";

$car1 = (int)($_GET['car1'] ?? 0);
$car2 = (int)($_GET['car2'] ?? 0);

if (!$car1 || !$car2) {
  echo json_encode(["ok"=>false, "message"=>"Missing car ids"]);
  exit;
}

$r1 = $conn->query("SELECT id, car_name, price, year FROM cars WHERE id=$car1");
$r2 = $conn->query("SELECT id, car_name, price, year FROM cars WHERE id=$car2");

$c1 = $r1->fetch_assoc();
$c2 = $r2->fetch_assoc();

if (!$c1 || !$c2) {
  echo json_encode(["ok"=>false, "message"=>"Car not found"]);
  exit;
}

echo json_encode(["ok"=>true, "car1"=>$c1, "car2"=>$c2]);
