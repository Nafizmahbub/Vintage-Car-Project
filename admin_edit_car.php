<?php
session_start();
require_once "backend/db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  header("Location: admin_cars.php");
  exit;
}

$res = $conn->query("SELECT * FROM cars WHERE id=$id");
if (!$res || $res->num_rows == 0) {
  die("Car not found");
}
$car = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Car</title>
  <link rel="stylesheet" href="styles/styles.css">
</head>
<body>

<div class="admin-container">
  <div class="admin-card">

    <h2>Edit Car <span class="muted">(ID: <?= $car['id'] ?>)</span></h2>

    <form action="backend/admin_car_update.php" method="POST" enctype="multipart/form-data">

      <input type="hidden" name="id" value="<?= $car['id'] ?>">

      <div class="form-group">
        <label>Car Name</label>
        <input type="text" name="car_name" value="<?= htmlspecialchars($car['car_name']) ?>" required>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Price ($)</label>
          <input type="number" name="price" value="<?= (int)$car['price'] ?>" required>
        </div>

        <div class="form-group">
          <label>Year</label>
          <input type="text" name="year" value="<?= htmlspecialchars($car['year'] ?? '') ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Brand</label>
          <input type="text" name="brand" value="<?= htmlspecialchars($car['brand'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label>Model</label>
          <input type="text" name="model" value="<?= htmlspecialchars($car['model'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group">
        <label>Change Image (optional)</label>
        <input type="file" name="image">
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary">Update Car</button>
        <a href="admin_cars.php" class="btn-secondary">Back</a>
      </div>

    </form>

  </div>
</div>

</body>

</html>
