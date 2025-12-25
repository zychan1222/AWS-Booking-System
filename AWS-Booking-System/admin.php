<?php
$conn = new mysqli("YOUR-RDS-ENDPOINT", "admin", "YOUR_PASSWORD", "booking");

if ($conn->connect_error) {
    die("Database connection failed");
}

$result = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin – Reservations</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container admin">
  <h1>All Reservations</h1>

  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Date</th>
      <th>Time</th>
      <th>Guests</th>
      <th>Status</th>
      <th>Created At</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['phone']) ?></td>
      <td><?= $row['booking_date'] ?></td>
      <td><?= $row['booking_time'] ?></td>
      <td><?= $row['guests'] ?></td>
      <td>
        <span class="status <?= $row['status'] ?>">
          <?= $row['status'] ?>
        </span>
      </td>
      <td><?= $row['created_at'] ?></td>
    </tr>
    <?php } ?>

  </table>
  <form action="export_to_s3.php" method="post" style="margin-bottom:20px;">
    <button type="submit" class="export-btn">Export Bookings to S3</button>
</form>
<form action="export_download.php" method="post" style="margin-top:10px;">
    <button type="submit" class="download-btn">
        Download CSV Backup (Manual S3 Upload)
    </button>
</form>

</div>

</body>
</html>