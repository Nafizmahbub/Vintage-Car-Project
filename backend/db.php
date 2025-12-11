<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "vintage_car_db"; 

$connect = new mysqli($host, $user, $pass, $db);

if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}
?>
