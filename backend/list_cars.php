<?php
include "db.php";
$result = $connect->query("SELECT * FROM cars ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Cars List</title></head>
<body>
  <h2>Available Cars</h2>
  <a href="../admin_add_car.html">Add Car</a>
  <div>
    <?php while($row = $result->fetch_assoc()): ?>
      <div style="border:1px solid #ccc; padding:10px; margin:10px;">
        <h3><?php echo htmlspecialchars($row['car_name']); ?> (<?php echo htmlspecialchars($row['brand']); ?>)</h3>
        <p><strong>Model:</strong> <?php echo htmlspecialchars($row['model']); ?> |
           <strong>Year:</strong> <?php echo htmlspecialchars($row['year']); ?> |
           <strong>Price:</strong> <?php echo htmlspecialchars($row['price']); ?></p>
        <?php if ($row['image']): ?>
          <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="car" style="max-width:300px;">
        <?php endif; ?>
        <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
      </div>
    <?php endwhile; ?>
  </div>
</body>
</html>
<?php
$connect->close();
?>
