<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
require __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  echo json_encode(["ok" => false, "message" => "Method not allowed"]);
  exit;
}

$fullname = trim($_POST["registerFullname"] ?? "");
$email    = trim($_POST["registerEmail"] ?? "");
$phone    = trim($_POST["registerPhone"] ?? "");
$pass     = $_POST["registerPassword"] ?? "";
$confirm  = $_POST["registerConfirmPassword"] ?? "";

if ($fullname === "" || $email === "" || $pass === "" || $confirm === "") {
  echo json_encode(["ok" => false, "message" => "All required fields are required"]);
  exit;
}

if ($pass !== $confirm) {
  echo json_encode(["ok" => false, "message" => "Passwords do not match"]);
  exit;
}

$password_hash = password_hash($pass, PASSWORD_DEFAULT);

// DB check
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
  echo json_encode(["ok" => false, "message" => "Email already registered"]);
  exit;
}

// Insert
$stmt = $conn->prepare(
  "INSERT INTO users (fullname, email, phone, password_hash) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $fullname, $email, $phone, $password_hash);

if ($stmt->execute()) {
  echo json_encode(["ok" => true, "message" => "REGISTER OK"]);
} else {
  echo json_encode(["ok" => false, "message" => "DB insert failed"]);
}
