<?php
session_start();
include 'db_connect.php';

// Get user info
$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

// Get property details from form or URL
$property_id   = $_POST['property_id'] ?? $_GET['property_id'] ?? null;
$property_type = $_POST['property_type'] ?? $_GET['property_type'] ?? null;

if (!$property_id || !$property_type) {
    die("Invalid booking request.");
}

// Insert booking into my_bookings
$stmt = $conn->prepare("INSERT INTO my_bookings (user_id, session_id, property_id, property_type, booked_at)
                        VALUES (?, ?, ?, ?, NOW())");

$stmt->bind_param("isis", $user_id, $session_id, $property_id, $property_type);

if ($stmt->execute()) {
    echo "Booking successful!";
    // Redirect to My Bookings page
    header("Location: my_bookings.php");
    exit;
} else {
    echo "Booking failed: " . $stmt->error;
}
?>
