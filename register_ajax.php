<?php
session_start();
include 'db_connect.php';

// Identify user: logged-in or guest
$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

$property_id = $_POST['property_id'] ?? null;

if(!$property_id){
    echo "Property not specified!";
    exit;
}

// Insert into my_bookings
$stmt = $conn->prepare("INSERT INTO my_bookings (user_id, session_id, property_id) VALUES (?, ?, ?)");
$stmt->bind_param("isi", $user_id, $session_id, $property_id);

if($stmt->execute()){
    echo "Booking successful!";
} else {
    echo "Error: " . $stmt->error;
}
?>
