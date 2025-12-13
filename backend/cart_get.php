<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (!$cart) {
  echo json_encode(["ok"=>true, "items"=>[], "total"=>0]);
  exit;
}

$ids = array_map('intval', array_keys($cart));
$idList = implode(',', $ids);

$sql = "
  SELECT 
    id,
    car_name,
    price,
    image
  FROM cars
  WHERE id IN ($idList)
";

$result = $conn->query($sql);

$items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
  $id = (int)$row['id'];
  $qty = (int)$cart[$id];
  $price = (float)$row['price'];
  $lineTotal = $price * $qty;

  $items[] = [
    "id" => $id,
    "car_name" => $row['car_name'],
    "price" => $price,
    "qty" => $qty,
    "image" => $row['image'],
    "line_total" => $lineTotal
  ];

  $total += $lineTotal;
}

echo json_encode([
  "ok" => true,
  "items" => $items,
  "total" => $total
]);
