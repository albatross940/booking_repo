<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_booking";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $message = '';
    // Handle status updates
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status']) && isset($_POST['booking_id'])) {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $message = '<div class="error">CSRF token validation failed</div>';
        } else {
            $id = $_POST['booking_id'];
            $status = $_POST['update_status'];
            $stmt = $conn->prepare("UPDATE registration SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            $message = '<div class="success">Booking status updated to ' . htmlspecialchars($status) . '!</div>';
        }
    }

    // Fetch all bookings
    $stmt = $conn->prepare("SELECT * FROM registration ORDER BY created_at DESC");
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = '<div class="error">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    $bookings = [];
}
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Bookings - ROYAL B&B</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
            min-height: 100vh;
        }
        .content {
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border: 2px solid #2A2A2A;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .content h1 {
            font-size: 1.8em;
            color: #E6B800;
            margin-bottom: 20px;
            text-align: center;
        }
        .table-section {
            padding: 20px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #2A2A2A;
            color:#EED9C4;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        .action-buttons button {
            padding: 6px 14px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }
        .action-buttons .confirm {
            background-color: #28a745;
            color: #fff;
        }
        .action-buttons .confirm:hover {
            background-color: #218838;
        }
        .action-buttons .pending {
            background-color: #ffc107;
            color: #000;
        }
        .action-buttons .pending:hover {
            background-color: #e0a800;
        }
        .action-buttons .reject {
            background-color: #ff4444;
            color: #fff;
        }
        .action-buttons .reject:hover {
            background-color: #cc0000;
        }
        .error, .success {
            text-align: center;
            margin: 10px 0;
            font-weight: bold;
        }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <div class="content">
        <h1>All Bookings</h1>
        <div class="table-section">
            <?php if ($message) echo $message; ?>
            <?php if (isset($error)) echo $error; ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Property Name</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Address 1</th>
                        <th>Address 2</th>
                        <th>City</th>
                        <th>State</th>
                        <th>Zip Code</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Check-in Date</th>
                        <th>Check-in Time</th>
                        <th>Check-out Date</th>
                        <th>Check-out Time</th>
                        <th>Room Preference</th>
                        <th>Adults</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($bookings) > 0): ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?= htmlspecialchars($booking['id']); ?></td>
                                <td><?= htmlspecialchars($booking['property_name']); ?></td>
                                <td><?= htmlspecialchars($booking['first_name']); ?></td>
                                <td><?= htmlspecialchars($booking['last_name']); ?></td>
                                <td><?= htmlspecialchars($booking['address1']); ?></td>
                                <td><?= htmlspecialchars($booking['address2'] ?: 'N/A'); ?></td>
                                <td><?= htmlspecialchars($booking['city']); ?></td>
                                <td><?= htmlspecialchars($booking['state']); ?></td>
                                <td><?= htmlspecialchars($booking['zip_code']); ?></td>
                                <td><?= htmlspecialchars($booking['phone']); ?></td>
                                <td><?= htmlspecialchars($booking['email']); ?></td>
                                <td><?= htmlspecialchars($booking['check_in_date']); ?></td>
                                <td><?= htmlspecialchars($booking['check_in_time']); ?></td>
                                <td><?= htmlspecialchars($booking['check_out_date']); ?></td>
                                <td><?= htmlspecialchars($booking['check_out_time']); ?></td>
                                <td><?= htmlspecialchars($booking['room_preference']); ?></td>
                                <td><?= htmlspecialchars($booking['adults']); ?></td>
                                <td><?= htmlspecialchars($booking['status']); ?></td>
                                <td><?= htmlspecialchars($booking['created_at']); ?></td>
                                <td class="action-buttons">
                                    <form method="POST" action="" style="display:flex; gap:8px;">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
                                        <input type="hidden" name="booking_id" value="<?= $booking['id']; ?>">
                                        <button type="submit" name="update_status" value="Confirmed" class="confirm">Confirm</button>
                                        <button type="submit" name="update_status" value="Pending" class="pending">Pending</button>
                                        <button type="submit" name="update_status" value="Rejected" class="reject">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="20">No bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
