<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
  echo json_encode(["ok"=>false, "message"=>"Invalid car id"]);
  exit;
}

$stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$res = $stmt->get_result();
$car = $res->fetch_assoc();

if (!$car) {
  echo json_encode(["ok"=>false, "message"=>"Car not found"]);
  exit;
}

echo json_encode([
  "ok" => true,
  "car" => $car
]);
