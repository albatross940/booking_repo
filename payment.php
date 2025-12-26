<?php
session_start();
include 'db_connect.php';

// Get booking details from GET
$booking_id    = $_GET['booking_id'] ?? 0;
$amount        = $_GET['amount'] ?? 0; 
$property_type = $_GET['type'] ?? '';
$property_id   = intval($_GET['id'] ?? 0);
$city          = $_GET['city'] ?? '';
$user_id       = $_SESSION['user_id'] ?? null;

$allowed_types = ['hotels1', 'villas', 'homestays'];
$property_name_display = "";
$property_price = 0;

// Fetch property info dynamically
if ($property_id && in_array($property_type, $allowed_types)) {
    $stmt = $conn->prepare("SELECT name, price_per_night_inr FROM $property_type WHERE id=?");
    $stmt->bind_param("i", $property_id);
    $stmt->execute();
    $stmt->bind_result($property_name_display, $property_price);
    $stmt->fetch();
    $stmt->close();
}

// Insert payment record if not already present
$paymentId = null;
if ($booking_id && $amount > 0) {
    $stmt_check = $conn->prepare("SELECT id FROM payments WHERE booking_id=?");
    $stmt_check->bind_param("i", $booking_id);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows == 0) {
        $stmt_insert = $conn->prepare("
            INSERT INTO payments 
            (booking_id, user_id, property_id, property_type, amount, status) 
            VALUES (?, ?, ?, ?, ?, 'pending')
        ");
        $stmt_insert->bind_param("iiisd", $booking_id, $user_id, $property_id, $property_type, $amount);
        $stmt_insert->execute();
        $paymentId = $stmt_insert->insert_id;
        $stmt_insert->close();
    }

    $stmt_check->close();
}

// Handle Payment Submit (update method/status)
$statusMessage = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $method = $_POST['method'] ?? 'Card';

    if ($booking_id && $amount > 0 && $method) {
        $stmt_update = $conn->prepare("UPDATE payments SET method=?, status='Success' WHERE booking_id=?");
        $stmt_update->bind_param("si", $method, $booking_id);
        if ($stmt_update->execute()) {
            $statusMessage = "<div class='status-box' id='statusBox'>
                                <b style='color:#2b2b2b'>Status: <span style='color:#c49e2c'>Success ✅</span></b><br><br>
                                🎉 Payment Successful for <b>" . htmlspecialchars($property_name_display) . "</b>!
                              </div>";
        } else {
            $statusMessage = "<div class='status-box'><b style='color:red'>Error: " . $stmt_update->error . "</b></div>";
        }
        $stmt_update->close();
    } else {
        $statusMessage = "<div class='status-box'><b style='color:red'>Error: Payment method or amount missing</b></div>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Royal B&B Payment</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: #fdfdfd;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
  color: #2b2b2b;
}
.payment-card {
  width: 420px;
  padding: 30px;
  border-radius: 20px;
  background: #fff;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  text-align: center;
}
h2 {
  color: #c49e2c;
  margin-bottom: 10px;
}
.tabs {
  display: flex;
  margin-bottom: 20px;
  background: #f3f3f3;
  border-radius: 10px;
}
.tab {
  flex: 1;
  padding: 10px;
  cursor: pointer;
  color: #2b2b2b;
  font-weight: 500;
}
.tab.active {
  background: linear-gradient(135deg, #c49e2c, #2b2b2b);
  color: #fff;
}
.field {
  background: #f9f9f9;
  padding: 10px;
  border-radius: 10px;
  margin-bottom: 12px;
  display: flex;
  justify-content: space-between;
}
.field input, .field select {
  border: none;
  background: transparent;
  outline: none;
  width: 100%;
}
.pay-btn {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 15px;
  background: linear-gradient(135deg, #c49e2c, #2b2b2b);
  color: #fff;
  font-weight: bold;
  cursor: pointer;
}
.pay-btn:hover {
  background: linear-gradient(135deg, #2b2b2b, #c49e2c);
}
.status-box {
  margin-top: 20px;
  padding: 15px;
  border-radius: 10px;
  background: #f1f1f1;
  font-weight: bold;
  color: #2b2b2b;
}
.hidden { display: none; }
.hotel-details {
  margin-bottom: 15px;
  text-align: left;
}
.hotel-details p {
  margin: 5px 0;
  font-weight: bold;
}
</style>
</head>
<body>
<div class="payment-card">
  <h2>Royal B&B Payment</h2>

  <div class="hotel-details">
    <p>Property Name: <?= htmlspecialchars($property_name_display) ?></p>
    <p>Amount to Pay: ₹<?= htmlspecialchars($amount) ?></p>
  </div>

  <form method="POST">
    <input type="hidden" name="method" id="method" value="Card">
    <input type="hidden" name="amount" value="<?= htmlspecialchars($amount) ?>">
    <input type="hidden" name="property_id" value="<?= $property_id ?>">
    <input type="hidden" name="property_name" value="<?= htmlspecialchars($property_name_display) ?>">
    <input type="hidden" name="property_type" value="<?= htmlspecialchars($property_type) ?>">
    <input type="hidden" name="city" value="<?= htmlspecialchars($city) ?>">

    <div class="tabs">
      <div class="tab active" onclick="showTab('card','Card')">💳 Card</div>
      <div class="tab" onclick="showTab('wallet','Wallet')">👛 Wallet</div>
      <div class="tab" onclick="showTab('netbanking','Netbanking')">🏦 Netbanking</div>
    </div>

    <div id="card" class="tab-content">
      <div class="field"><input type="text" name="card_number" placeholder="Card Number"><span>💳</span></div>
    </div>

    <div id="wallet" class="tab-content hidden">
      <div class="field"><select name="wallet_type"><option>Paytm</option><option>Google Pay</option></select></div>
      <div class="field"><input type="text" name="wallet_number" placeholder="Wallet Mobile Number"><span>📱</span></div>
    </div>

    <div id="netbanking" class="tab-content hidden">
      <div class="field"><select name="bank_name"><option>SBI</option><option>HDFC</option></select></div>
      <div class="field"><input type="text" name="user_id" placeholder="User ID"><span>👤</span></div>
    </div>

    <button class="pay-btn" type="submit">Pay Now</button>
  </form>

  <?= $statusMessage ?>
</div>

<script>
function showTab(tab, method) {
  document.querySelectorAll('.tab-content').forEach(div => div.classList.add('hidden'));
  document.querySelectorAll('.tab').forEach(div => div.classList.remove('active'));
  document.getElementById(tab).classList.remove('hidden');
  event.target.classList.add('active');
  document.getElementById("method").value = method;
}
</script>
</body>
</html>
