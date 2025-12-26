<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Database connection
$servername = "localhost";
$username = "root"; // Replace with your DB username
$password = ""; // Replace with your DB password
$dbname = "hotel_booking";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle delete action
    $message = '';
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $message = '<div class="error">CSRF token validation failed</div>';
        } else {
            $delete_id = $_POST['delete_id'];
            $stmt = $conn->prepare("DELETE FROM registration WHERE id = ? AND status = 'Pending'");
            $stmt->execute([$delete_id]);
            $message = '<div class="success">Pending booking deleted successfully!</div>';
        }
    }

    // Handle approve/reject actions
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && isset($_POST['id'])) {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $message = '<div class="error">CSRF token validation failed</div>';
        } else {
            $id = $_POST['id'];
            $status = $_POST['action'] === 'approve' ? 'Confirmed' : 'Rejected';
            $stmt = $conn->prepare("UPDATE registration SET status = ? WHERE id = ? AND status = 'Pending'");
            $stmt->execute([$status, $id]);
            $message = '<div class="success">Booking ' . ($status === 'Confirmed' ? 'approved' : 'rejected') . ' successfully!</div>';
        }
    }

    // Fetch pending bookings
    $stmt = $conn->prepare("SELECT * FROM registration WHERE status = 'Pending' ORDER BY created_at DESC");
    $stmt->execute();
    $pendingBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = '<div class="error">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    $pendingBookings = [];
}
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Bookings - ROYAL B&B</title>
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
            max-width: 1200px;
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
        .nav-links {
            margin-bottom: 20px;
            text-align: center;
        }
        .nav-links a {
            display: inline-block;
            margin: 0 10px;
            padding: 8px 16px;
            background-color: #2980b9;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .nav-links a:hover {
            background-color: #1c5980;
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
            font-weight: bold;
            color:#EED9C4;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .action-buttons a, .action-buttons form {
            display: inline-block;
        }
        .action-buttons a, .action-buttons button {
            padding: 5px 10px;
            text-decoration: none;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 5px;
        }
        .action-buttons a.view {
            background-color: #00aaff;
        }
        .action-buttons a.view:hover {
            background-color: #0088cc;
        }
        .action-buttons button.approve {
            background-color: #00aaff;
        }
        .action-buttons button.approve:hover {
            background-color: #0088cc;
        }
        .action-buttons button.reject {
            background-color: #ff4444;
        }
        .action-buttons button.reject:hover {
            background-color: #cc0000;
        }
        .action-buttons button.delete {
            background-color: #ff4444;
        }
        .action-buttons button.delete:hover {
            background-color: #cc0000;
        }
        .error, .success {
            color: red;
            text-align: center;
            margin: 10px 0;
        }
        .success {
            color: green;
        }
        .no-bookings {
            font-size: 14px;
            color: #333;
            text-align: center;
            margin-top: 20px;
        }
        .action-buttons {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}
.action-buttons button {
    flex: 1;
    min-width: 70px;
}

    </style>
</head>
<body>
    <div class="content">
        <h1>Pending Bookings</h1>
      
        <div class="table-section">
            <?php if ($message) echo $message; ?>
            <?php if (isset($error)) echo $error; ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hotel Name</th>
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
                    <?php if (count($pendingBookings) > 0): ?>
                        <?php foreach ($pendingBookings as $booking): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['id']); ?></td>
                                <td><?= htmlspecialchars($booking['property_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['first_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['address1']); ?></td>
                                <td><?php echo htmlspecialchars($booking['address2'] ?: 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($booking['city']); ?></td>
                                <td><?php echo htmlspecialchars($booking['state']); ?></td>
                                <td><?php echo htmlspecialchars($booking['zip_code']); ?></td>
                                <td><?php echo htmlspecialchars($booking['phone']); ?></td>
                                <td><?php echo htmlspecialchars($booking['email']); ?></td>
                                <td><?php echo htmlspecialchars($booking['check_in_date']); ?></td>
                                <td><?php echo htmlspecialchars($booking['check_in_time']); ?></td>
                                <td><?php echo htmlspecialchars($booking['check_out_date']); ?></td>
                                <td><?php echo htmlspecialchars($booking['check_out_time']); ?></td>
                                <td><?php echo htmlspecialchars($booking['room_preference']); ?></td>
                                <td><?php echo htmlspecialchars($booking['adults']); ?></td>
                                <td><?php echo htmlspecialchars($booking['status']); ?></td>
                                <td><?php echo htmlspecialchars($booking['created_at']); ?></td>
                                <td class="action-buttons">
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" style="display:inline;">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($booking['id']); ?>">
        <button type="submit" name="action" value="approve" class="approve">Approve</button>
    </form>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" style="display:inline;">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($booking['id']); ?>">
        <button type="submit" name="action" value="reject" class="reject">Reject</button>
    </form>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" style="display:inline;">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <input type="hidden" name="delete_id" value="<?php echo htmlspecialchars($booking['id']); ?>">
        <button type="submit" class="delete" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</button>
    </form>
</td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="19">No pending bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>