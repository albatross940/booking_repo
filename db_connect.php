


<?php
// db_connect.php
$db_host = 'localhost'; // Your database host
$db_user = 'root';      // Your database username
$db_pass = '';          // Your database password
$db_name = 'hotel_booking'; // The database name you created
// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Set character set to UTF-8
$conn->set_charset("utf8mb4");
// You can include this file at the beginning of any PHP script that needs database access.
?>