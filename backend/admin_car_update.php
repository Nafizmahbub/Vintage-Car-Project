<?php
session_start();
require_once "db.php";

$id = (int)($_POST['id'] ?? 0);
$car_name = trim($_POST['car_name'] ?? "");
$price = (float)($_POST['price'] ?? 0);
$year = trim($_POST['year'] ?? "");
$brand = trim($_POST['brand'] ?? "");
$model = trim($_POST['model'] ?? "");

if ($id <= 0 || $car_name === "" || $price <= 0) {
  die("Invalid data");
}


$res = $conn->query("SELECT image FROM cars WHERE id=$id");
$oldImg = "";
if ($res && $res->num_rows > 0) {
  $oldImg = $res->fetch_assoc()['image'] ?? "";
}

$newImgName = $oldImg;


if (!empty($_FILES['image']['name'])) {
  $tmp = $_FILES['image']['tmp_name'];
  $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
  $newImgName = "car_" . uniqid() . "." . strtolower($ext);
  $dest = "../uploads/" . $newImgName;

  if (!is_dir("../uploads")) mkdir("../uploads", 0777, true);

  move_uploaded_file($tmp, $dest);


  if ($oldImg) {
    $oldPath = "../uploads/" . $oldImg;
    if (file_exists($oldPath)) @unlink($oldPath);
  }
}

$stmt = $conn->prepare("UPDATE cars SET car_name=?, price=?, year=?, brand=?, model=?, image=? WHERE id=?");
$stmt->bind_param("sdssssi", $car_name, $price, $year, $brand, $model, $newImgName, $id);
$stmt->execute();

header("Location: ../admin_cars.php");
exit;
