<?php
// ---- DB Connection ----
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_booking"; // change if needed

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---- Update Status ----
if (isset($_POST['update_status'])) {
    $payment_id = $_POST['payment_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE payments SET status='$status' WHERE id=$payment_id");
}

// ---- Fetch Payments ----
$result = $conn->query("SELECT * FROM payments ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Manage Payments</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      padding: 20px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color:#E6B800;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
    }
    table, th, td {
      border: 1px solid #ddd;
    }
    th, td {
      padding: 10px;
      text-align: center;
      font-size: 14px;
    }
    th {
      background: #2A2A2A;
      color: #EED9C4;
    }
    tr:nth-child(even) {background: #f9f9f9;}
    .status-pending { color: orange; font-weight: bold; }
    .status-success { color: green; font-weight: bold; }
    .status-failed { color: red; font-weight: bold; }
    .btn {
      padding: 5px 10px;
      border: none;
      cursor: pointer;
      border-radius: 6px;
      color: white;
    }
    .btn-success { background: green; }
    .btn-failed { background: red; }
    .btn-pending { background: orange; }
  </style>
</head>
<body>
  <h2> All Payments</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Method</th>
      <th>Amount</th>
      <th>Details</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id']; ?></td>
        <td><?= ucfirst($row['method']); ?></td>
        <td>₹<?= $row['amount']; ?></td>
        <td>
          <?php if ($row['method'] == "card") { ?>
            Card: <?= $row['card_number']; ?> <br>
            Holder: <?= $row['card_holder']; ?>
          <?php } elseif ($row['method'] == "wallet") { ?>
            Wallet: <?= $row['wallet_type']; ?> <br>
            Number: <?= $row['wallet_number']; ?>
          <?php } else { ?>
            Bank: <?= $row['bank_name']; ?> <br>
            User ID: <?= $row['user_id']; ?>
          <?php } ?>
        </td>
        <td class="status-<?= strtolower($row['status']); ?>">
          <?= $row['status']; ?>
        </td>
        <td>
          <form method="post" style="display:inline;">
            <input type="hidden" name="payment_id" value="<?= $row['id']; ?>">
            <button name="update_status" value="1" class="btn btn-success" type="submit" 
              onclick="this.form.status.value='Success'">✔ Success</button>
            <button name="update_status" value="1" class="btn btn-failed" type="submit" 
              onclick="this.form.status.value='Failed'">✖ Failed</button>
            <button name="update_status" value="1" class="btn btn-pending" type="submit" 
              onclick="this.form.status.value='Pending'">⏳ Pending</button>
            <input type="hidden" name="status" value="">
          </form>
        </td>
      </tr>
    <?php } ?>
  </table>
</body>
</html>
<?php $conn->close(); ?>
