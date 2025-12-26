<?php


// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname_hotel = "hotel_booking";
$dbname_royal = "royalbnb";

try {
    // hotel_booking DB
    $conn_hotel = new PDO("mysql:host=$servername;dbname=$dbname_hotel;charset=utf8", $username, $password);
    $conn_hotel->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // royalbnb DB
    $conn_royal = new PDO("mysql:host=$servername;dbname=$dbname_royal;charset=utf8", $username, $password);
    $conn_royal->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ✅ Booking stats
    $totalBookings = (int) $conn_hotel->query("SELECT COUNT(*) FROM registration")->fetchColumn();

    $pendingBookings = (int) $conn_hotel->query("SELECT COUNT(*) FROM registration WHERE status='Pending'")->fetchColumn();

    $confirmedBookings = (int) $conn_hotel->query("SELECT COUNT(*) FROM registration WHERE status='Confirmed'")->fetchColumn();

    // ✅ Logins
    $totalLogins = (int) $conn_royal->query("SELECT COUNT(*) FROM login")->fetchColumn();

} catch (PDOException $e) {
    $totalBookings = $pendingBookings = $confirmedBookings = $totalLogins = "Error";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Reports</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background: #f4f4f4;
    }
    h1 {
      text-align: center;
    }
    table {
      width: 60%;
      margin: 30px auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th {
      background: #333;
      color: #fff;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
  </style>
</head>
<body>

  <h1>Admin Reports</h1>

  <table>
    <tr>
      <th>Report Type</th>
      <th>Count</th>
    </tr>
    <tr>
      <td>Total Bookings</td>
      <td><?php echo $totalBookings; ?></td>
    </tr>
    <tr>
      <td>Pending Bookings</td>
      <td><?php echo $pendingBookings; ?></td>
    </tr>
    <tr>
      <td>Confirmed Bookings</td>
      <td><?php echo $confirmedBookings; ?></td>
    </tr>
    <tr>
      <td>Total Logins</td>
      <td><?php echo $totalLogins; ?></td>
    </tr>
  </table>

</body>
</html>
