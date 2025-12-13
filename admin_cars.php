

<?php
session_start();
require_once "backend/db.php";   

$cars = $conn->query("SELECT id, car_name, price FROM cars ORDER BY id DESC");

if(!$cars){
  die("DB Error: " . $conn->error);
}

$result = $conn->query("SELECT * FROM cars ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Manage Cars</title>
  <link rel="stylesheet" href="styles/styles.css">
</head>
<body>

<div class="admin-container">
  <div class="admin-card">

    <div class="admin-header">
      <h2>Admin — Manage Cars</h2>
      <a href="admin_add_car.html" class="btn-primary">+ Add New Car</a>
    </div>

    <table class="admin-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Car Name</th>
          <th>Price ($)</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $cars->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['car_name']) ?></td>
            <td>$<?= number_format($row['price']) ?></td>
            <td>
              <a class="btn-edit" href="admin_edit_car.php?id=<?= $row['id'] ?>">Edit</a>
              <a class="btn-delete"
                 href="backend/admin_car_delete.php?id=<?= $row['id'] ?>"
                 onclick="return confirm('Delete this car?')">
                 Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

  </div>
</div>

</body>

</html>
