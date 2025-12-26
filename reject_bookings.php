<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Database connection
$servername = "localhost";
$username = "root"; // DB username
$password = "";     // DB password
$dbname = "hotel_booking";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $message = '';

    // Handle status update (Rejected -> Pending)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $message = '<div class="error">CSRF token validation failed</div>';
        } else {
            $booking_id = intval($_POST['booking_id']);
            $new_status = $_POST['update_status'];
            if ($new_status === 'Pending') {
                $stmt = $conn->prepare("UPDATE registration SET status = ? WHERE id = ?");
                $stmt->execute([$new_status, $booking_id]);
                $message = '<div class="success">Booking moved to Pending!</div>';
            }
        }
    }

    // Handle delete action
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $message = '<div class="error">CSRF token validation failed</div>';
        } else {
            $delete_id = intval($_POST['delete_id']);
            $stmt = $conn->prepare("DELETE FROM registration WHERE id = ?");
            $stmt->execute([$delete_id]);
            $message = '<div class="success">Booking deleted successfully!</div>';
        }
    }

    // Fetch rejected bookings
    $stmt = $conn->prepare("SELECT * FROM registration WHERE status = 'Rejected' ORDER BY created_at DESC");
    $stmt->execute();
    $rejectedBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = '<div class="error">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    $rejectedBookings = [];
}
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rejected Bookings - ROYAL B&B</title>
<style>
    body 
    {
        font-family: Arial, sans-serif; 
        margin:0; padding:20px; 
        background:#f5f5f5;
         min-height:100vh;
    }
    .content
     {
        max-width:1200px;
        margin:0 auto;
        padding:20px; 
        background:#fff; 
        border:2px solid #2A2A2A; 
        border-radius:4px; 
        box-sizing:border-box;
    }
    .content h1 
    {
        font-size:1.8em; 
        color:#E6B800; 
        margin-bottom:20px; 
        text-align:center;
    }
    .nav-links 
    {
        margin-bottom:20px; 
        text-align:center;
    }
    .nav-links a 
    {
        display:inline-block; 
        margin:0 10px; 
        padding:8px 16px;
        background-color:#2980b9; 
        color:white; 
        text-decoration:none;
         border-radius:5px;
    }
    .nav-links a:hover 
    {
        background-color:#1c5980;
    }
    .table-section 
    {
        padding:20px; 
        overflow-x:auto;
    }
    table 
    {
        width:100%; 
        border-collapse:collapse; 
        margin-top:10px;
    }
    th, td 
    {
        border:1px solid #ccc; 
        padding:10px; 
        text-align:left;
    }
    th 
    {
        background:#2A2A2A; 
        color:#EED9C4;
        font-weight:bold;
    }
    tr:nth-child(even)
    {
        background:#f9f9f9;
    }
    
    /* Action buttons */
    .action-buttons form 
    {
        display:flex; 
        gap:8px; 
        margin:0; 
        padding:0; 
        flex-wrap:wrap;
    }
    .action-buttons button 
    {
        padding:6px 12px; 
        border:none; 
        border-radius:4px; 
        font-size:14px; 
        font-weight:600; 
        cursor:pointer; 
        transition:0.15s;
    }
    .action-buttons .pending 
    {
        background:#ffc107; 
        color:#000;
    }
    .action-buttons .pending:hover 
    {
        background:#e0a800;
    }
    .action-buttons .delete 
    {
        background:#ff4444; 
        color:#fff;}
    .action-buttons .delete:hover 
    {
        background:#cc0000;
    }

    .error 
    {
        color:red; 
        text-align:center; 
        margin:10px 0;
    }
    .success 
    {
        color:green; 
        text-align:center; 
        margin:10px 0;
    }
    .no-bookings 
    {
        font-size:14px; 
        text-align:center; 
        margin-top:20px;
    }
</style>
</head>
<body>
<div class="content">
    <h1>Rejected Bookings</h1>
    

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
                <?php if (count($rejectedBookings) > 0): ?>
                    <?php foreach ($rejectedBookings as $booking): ?>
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
                                <form method="POST" action="">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="booking_id" value="<?= $booking['id']; ?>">
                                    <button type="submit" name="update_status" value="Pending" class="pending">Pending</button>
                                </form>
                                <form method="POST" action="">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="delete_id" value="<?= $booking['id']; ?>">
                                    <button type="submit" class="delete" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="20" class="no-bookings">No rejected bookings found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
