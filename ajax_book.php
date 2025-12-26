<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

// Get POST data
$property_id   = $_POST['property_id'] ?? null;
$property_type = $_POST['property_type'] ?? null;

if (!$property_id || !$property_type) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid booking request.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO my_bookings (user_id, session_id, property_id, property_type, booked_at)
                        VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("isis", $user_id, $session_id, $property_id, $property_type);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Booking successful!']);
} else {
    echo json_encode(['status' => 'error', 'message' => $stmt->error]);
}
?>