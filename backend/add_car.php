<?php
include "db.php";   // database connection

// Check if form submitted with POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $car_name   = $_POST["car_name"];
    $brand      = $_POST["brand"];
    $model      = $_POST["model"];
    $year       = $_POST["year"];
    $price      = $_POST["price"];
    $engine     = $_POST["engine"];
    $fuel_type  = $_POST["fuel_type"];
    $mileage    = $_POST["mileage"];
    $description = $_POST["description"];

    // IMAGE Upload
    $image_name = $_FILES["image"]["name"];
    $image_tmp  = $_FILES["image"]["tmp_name"];
    $upload_path = "../uploads/" . $image_name;

    // Create uploads folder if not exists
    if (!is_dir("../uploads")) {
        mkdir("../uploads");
    }

    move_uploaded_file($image_tmp, $upload_path);

    // Insert into database
    $sql = "INSERT INTO cars (car_name, brand, model, year, price, engine, fuel_type, mileage, description, image)
            VALUES ('$car_name', '$brand', '$model', '$year', '$price', '$engine', '$fuel_type', '$mileage', '$description', '$image_name')";

    if ($connect->query($sql) === TRUE) {
        echo "Car Added Successfully!";
    } else {
        echo "Error: " . $connect->error;
    }
}
?>
