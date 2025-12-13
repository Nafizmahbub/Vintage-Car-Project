<?php
session_start();
header('Content-Type: application/json');
require __DIR__ . "/db.php";

if (!isset($_SESSION["user_id"])) {
  http_response_code(401);
  echo json_encode(["ok" => false, "message" => "Not logged in"]);
  exit;
}

$uid = (int)$_SESSION["user_id"];

$stmt = $conn->prepare("
  SELECT id, fullname, email, phone, role, created_at
  FROM users
  WHERE id = ?
");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
  http_response_code(404);
  echo json_encode(["ok" => false, "message" => "User not found"]);
  exit;
}

echo json_encode([
  "ok" => true,
  "user" => $user
]);
