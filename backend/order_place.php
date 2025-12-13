<?php
session_start();
header("Content-Type: application/json");
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
  echo json_encode(["ok"=>false, "message"=>"Please login first"]);
  exit;
}

$user_id = (int)$_SESSION['user_id'];

$name = trim($_POST['name'] ?? "");
$phone = trim($_POST['phone'] ?? "");
$address = trim($_POST['address'] ?? "");

if ($name=="" || $phone=="" || $address=="") {
  echo json_encode(["ok"=>false, "message"=>"All fields required"]);
  exit;
}

if (empty($_SESSION['cart'])) {
  echo json_encode(["ok"=>false, "message"=>"Cart empty"]);
  exit;
}

$total = 0;
$items = [];

foreach ($_SESSION['cart'] as $car_id => $qty) {
  $car_id = (int)$car_id;
  $qty = (int)$qty;

  $res = $conn->query("SELECT price FROM cars WHERE id=$car_id");
  if (!$res || $res->num_rows === 0) continue;

  $car = $res->fetch_assoc();
  $price = (float)$car['price'];

  $total += $price * $qty;

  $items[] = [
    "car_id"=>$car_id,
    "price"=>$price,
    "qty"=>$qty
  ];
}

if (count($items) === 0) {
  echo json_encode(["ok"=>false, "message"=>"No valid items found"]);
  exit;
}

/* insert order */
$stmt = $conn->prepare(
  "INSERT INTO orders (user_id, customer_name, phone, address, total_amount)
   VALUES (?,?,?,?,?)"
);
$stmt->bind_param("isssd", $user_id, $name, $phone, $address, $total);
$stmt->execute();

$order_id = $stmt->insert_id;

/* insert order items */
$itemStmt = $conn->prepare(
  "INSERT INTO order_items (order_id, car_id, price, qty)
   VALUES (?,?,?,?)"
);

foreach ($items as $it) {
  $itemStmt->bind_param(
    "iidi",
    $order_id,
    $it['car_id'],
    $it['price'],
    $it['qty']
  );
  $itemStmt->execute();
}

/* ✅ clear cart (SESSION) */
unset($_SESSION['cart']);

echo json_encode(["ok"=>true, "order_id"=>$order_id]);
