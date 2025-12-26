<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_booking";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
if (isset($_POST['update_status'])) {
    $payment_id = $_POST['payment_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE payments SET status='$status' WHERE id=$payment_id");
}

// fetch all pending payments
$result = $conn->query("SELECT id, method, amount, created_at FROM payments WHERE status='Pending'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pending Payments</title>
  <style>
    body 
    {
       
      font-family: Arial, sans-serif; 
      background:#f7f7f7; 
      padding:20px; 
    }
    h2 
    { 
      text-align:center; 
      color:#E6B800; 
    }
    table 
    {
       
      width:100%; 
      border-collapse:collapse; 
      margin-top:20px; 
      background:#fff; 
    }
    th, td 
    { 
      border:1px solid #ddd; 
      padding:12px; 
      text-align:center; 
    }
    th 
    { 
      background:#2A2A2A; 
      color:#EED9C4; 
    }
    tr:nth-child(even) 
    {
       background:#f9f9f9; 
    }
    .btn 
    { 
      padding:6px 12px; 
      border:none; 
      border-radius:6px; 
      cursor:pointer; 
    }
    .success 
    { 
      background:green; 
      color:white; 
    }
    .failed 
    { 
      background:red; 
      color:white; 
    }
  </style>
</head>
<body>
  <h2>⏳ Pending Payments</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Method</th>
      <th>Amount</th>
      <th>Date</th>
      <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['method'] ?></td>
          <td>₹<?= number_format($row['amount'], 2) ?></td>
          <td><?= $row['created_at'] ?></td>
          <td>
            <form method="post" style="display:inline;">
  <input type="hidden" name="payment_id" value="<?= $row['id']; ?>">
  <input type="hidden" name="status" value=""> <!-- FIX: add this -->
  
  <button name="update_status" value="1" class="btn success" type="submit" 
    onclick="this.form.status.value='Success'">✔ Success</button>
  
  <button name="update_status" value="1" class="btn failed" type="submit" 
    onclick="this.form.status.value='Failed'">✖ Failed</button>
</form>

          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5">No pending payments 🎉</td></tr>
    <?php endif; ?>
  </table>
</body>
</html>
