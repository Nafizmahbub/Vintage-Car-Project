<?php
session_start();
require_once "db.php";

/* optional: admin check
if (!isset($_SESSION['is_admin'])) {
  die("Access denied");
}
*/

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  header("Location: ../admin_cars.php");
  exit;
}


$res = $conn->query("SELECT image FROM cars WHERE id=$id");
if ($res && $res->num_rows > 0) {
  $row = $res->fetch_assoc();
  $img = $row['image'] ?? "";
  if ($img) {
    $path = "../uploads/" . $img;
    if (file_exists($path)) @unlink($path);
  }
}

$conn->query("DELETE FROM cars WHERE id=$id");

header("Location: ../admin_cars.php");
exit;
