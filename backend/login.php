<?php
session_start();
header('Content-Type: application/json');
require __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  http_response_code(405);
  echo json_encode(["ok" => false, "message" => "Method not allowed"]);
  exit;
}

$email = trim($_POST["email"] ?? "");
$pass  = $_POST["password"] ?? "";

if ($email === "" || $pass === "") {
  echo json_encode(["ok" => false, "message" => "Email and password are required"]);
  exit;
}

$stmt = $conn->prepare("SELECT id, fullname, email, phone, role, password_hash FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user || !password_verify($pass, $user["password_hash"])) {
  echo json_encode(["ok" => false, "message" => "Invalid email or password"]);
  exit;
}

$_SESSION["user_id"] = (int)$user["id"];
$_SESSION["email"] = $user["email"];
$_SESSION["role"] = $user["role"] ?? "user";

echo json_encode([
  "ok" => true,
  "message" => "LOGIN OK",
  "user" => [
    "id" => $user["id"],
    "fullname" => $user["fullname"],
    "email" => $user["email"],
    "phone" => $user["phone"],
    "role" => $user["role"]
  ]
]);
