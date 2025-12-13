<?php
session_start();
header("Content-Type: application/json");
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
  echo json_encode(["ok"=>false, "message"=>"Not logged in"]);
  exit;
}

$user_id = (int)$_SESSION['user_id'];

$res = $conn->query("
  SELECT id, total_amount, status, created_at
  FROM orders
  WHERE user_id = $user_id
  ORDER BY id DESC
");

if (!$res) {
  echo json_encode(["ok"=>false, "message"=>"Query failed: ".$conn->error]);
  exit;
}

$orders = [];
while ($row = $res->fetch_assoc()) {
  $orders[] = $row;
}

echo json_encode(["ok"=>true, "orders"=>$orders]);
exit;
