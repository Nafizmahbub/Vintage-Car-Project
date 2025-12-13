<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . "/db.php";   // must create $conn (like register.php)

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $car_name    = trim($_POST["car_name"] ?? "");
    $brand       = trim($_POST["brand"] ?? "");
    $model       = trim($_POST["model"] ?? "");
    $year        = trim($_POST["year"] ?? "");
    $price       = trim($_POST["price"] ?? "");
    $engine      = trim($_POST["engine"] ?? "");
    $fuel_type   = trim($_POST["fuel_type"] ?? "");
    $mileage     = trim($_POST["mileage"] ?? "");
    $description = trim($_POST["description"] ?? "");

    // Basic required check (minimum)
    if ($car_name === "" || $brand === "" || $model === "" || $year === "" || $price === "") {
        echo "Error: Required fields missing.";
        exit;
    }

    // Image required check
    if (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        echo "Error: Image upload failed.";
        exit;
    }

    // Uploads folder
    $uploadsDir = __DIR__ . "/../uploads";
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0777, true);
    }

    // Validate image extension
    $originalName = $_FILES["image"]["name"];
    $tmpPath      = $_FILES["image"]["tmp_name"];

    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ["jpg", "jpeg", "png", "webp"];
    if (!in_array($ext, $allowed)) {
        echo "Error: Only JPG, JPEG, PNG, WEBP allowed.";
        exit;
    }

    // Unique filename
    $image_name = uniqid("car_", true) . "." . $ext;
    $destPath = $uploadsDir . "/" . $image_name;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        echo "Error: Could not save uploaded image.";
        exit;
    }

    // Insert using prepared statement (SAFE)
    $stmt = $conn->prepare(
        "INSERT INTO cars (car_name, brand, model, year, price, engine, fuel_type, mileage, description, image)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        echo "Prepare failed: " . $conn->error;
        exit;
    }

    $stmt->bind_param(
        "ssssssssss",
        $car_name, $brand, $model, $year, $price, $engine, $fuel_type, $mileage, $description, $image_name
    );

    if ($stmt->execute()) {
        echo "Car Added Successfully!";
    } else {
        echo "DB insert failed: " . $stmt->error;
    }

    exit;
}
?>
