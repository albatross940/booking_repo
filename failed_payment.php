<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_booking";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// fetch all failed payments
$result = $conn->query("SELECT id, method, amount, created_at FROM payments WHERE status='Failed'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Failed Payments</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f7f7f7; padding:20px; }
    h1 { text-align:center; color:#E6B800; }
    table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; }
    th, td { border:1px solid #ddd; padding:12px; text-align:center; }
    th { background:#2A2A2A; color:#EED9C4; }
    tr:nth-child(even) { background:#f9f9f9; }
  </style>
</head>
<body>
  <h1>❌ Failed Payments</h1>
  <table>
    <tr>
      <th>ID</th>
      <th>Method</th>
      <th>Amount</th>
      <th>Date</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['method'] ?></td>
          <td>₹<?= number_format($row['amount'], 2) ?></td>
          <td><?= $row['created_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="4">No failed payments 🎉</td></tr>
    <?php endif; ?>
  </table>
</body>
</html>
