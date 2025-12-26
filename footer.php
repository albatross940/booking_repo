<?php
// hotel_footer.php
// Database connection
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "hotel_booking";  // your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch footer data (assuming only one record in footer_content)
$sql = "SELECT * FROM footer_content LIMIT 1";
$result = $conn->query($sql);
$footer = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<style>
/* Footer CSS */
.footer {
    background-color: #2A2A2A; /* Pure black background */
    color: #FFD700; /* Golden yellow text */
    padding: 40px 0;
    font-family: Arial, sans-serif;
}
.container {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
}
.row {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    color: #FFD700;
}
.footer-col {
    flex: 1;
    min-width: 200px;
    color: #FFD700;
}
.footer-logo {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
    color: #FFD700;
}
.footer-links h5 {
    color: #FFD700;
    margin-bottom: 20px;
    font-size: 18px;
}
.footer-links ul {
    list-style: none;
    padding: 0;
}
.footer-links li {
    margin-bottom: 10px;
    color: #FFD700;
}
.footer-links a {
    color: #FFD700;
    text-decoration: none;
    transition: color 0.3s;
}
.footer-links a:hover {
    color: #FFFFFF; /* White hover for contrast */
}
</style>
</head>
<body>

<!-- Footer HTML -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <!-- Logo + Tagline -->
            <div class="footer-col">
                <div class="footer-logo"><?php echo $footer['logo_text']; ?></div>
                <p><?php echo $footer['tagline']; ?></p>
            </div>

            <!-- Contact Info -->
            <div class="footer-col">
                <div class="footer-links">
                    <h5><a href="contactus.php">Contact Us</a></h5>
                    <ul>
                        
                        <li><?php echo $footer['address']; ?></li>
                        <li><?php echo $footer['city'] . ", " . $footer['postal_code']; ?></li>
                        <li>Phone: <?php echo $footer['phone']; ?></li>
                        <li>Email: <?php echo $footer['email']; ?></li>
                        <li><?php echo $footer['reservation_note']; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

</body>
</html>

<?php
$conn->close();
?>
