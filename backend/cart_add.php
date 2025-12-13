<?php
session_start();
header('Content-Type: application/json');

$car_id = isset($_POST['car_id']) ? (int)$_POST['car_id'] : 0;
$qty    = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;

if ($car_id <= 0) {
  http_response_code(400);
  echo json_encode(["ok"=>false, "message"=>"Invalid car_id"]);
  exit;
}

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['cart'][$car_id])) $_SESSION['cart'][$car_id] = 0;

$_SESSION['cart'][$car_id] += max(1, $qty);

echo json_encode(["ok"=>true, "count"=>array_sum($_SESSION['cart'])]);
