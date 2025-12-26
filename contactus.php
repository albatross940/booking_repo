<?php
// ====== DATABASE CONNECTION ======
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_booking"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$showPopup = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data safely
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    // Insert into database
    $sql = "INSERT INTO contact_messages (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        $showPopup = true;
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Royal B&B</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
* {box-sizing:border-box; margin:0; padding:0; font-family:'Roboto',sans-serif;}
body {background-color:#fdf7f0; color:#333;}
.contact-container {max-width:1200px; margin:50px auto; padding:20px;}
h1 {text-align:center; color:#b76e79; margin-bottom:40px; font-size:36px;}
.contact-grid {display:grid; grid-template-columns:1fr 1fr; gap:40px;}
.contact-info {background-color:#fff0f5; padding:30px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.1);}
.contact-info h2 {color:#b76e79; margin-bottom:20px;}
.contact-info p {margin-bottom:15px; line-height:1.6;}
.contact-info i {color:#b76e79; margin-right:10px;}
.contact-form {background-color:#fff; padding:30px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.1);}
.contact-form h2 {color:#b76e79; margin-bottom:20px;}
.contact-form input, .contact-form textarea {width:100%; padding:15px; margin-bottom:20px; border:1px solid #ccc; border-radius:8px; font-size:16px;}
.contact-form textarea {resize:none; height:150px;}
.contact-form button {background-color:#b76e79; color:#fff; border:none; padding:15px 30px; border-radius:8px; cursor:pointer; font-size:16px; transition:0.3s;}
.contact-form button:hover {background-color:#a55a66;}
@media(max-width:900px) {.contact-grid{grid-template-columns:1fr;}}

/* Modal Styles */
.modal {display:none; position:fixed; z-index:999; left:0; top:0; width:100%; height:100%; overflow:auto; background-color: rgba(0,0,0,0.5);}
.modal-content {background-color:#fff0f5; margin:15% auto; padding:30px; border-radius:12px; max-width:400px; text-align:center; box-shadow:0 8px 20px rgba(0,0,0,0.2); position:relative; animation:slideDown 0.5s ease;}
.modal-content h2 {color:#b76e79; margin-bottom:20px;}
.modal-content button {background-color:#b76e79; color:#fff; border:none; padding:10px 25px; border-radius:8px; cursor:pointer; font-size:16px; margin-top:15px; transition:0.3s;}
.modal-content button:hover {background-color:#a55a66;}
@keyframes slideDown {from {opacity:0; transform:translateY(-50px);} to {opacity:1; transform:translateY(0);}}
</style>
</head>
<body>

<div class="contact-container">
    <h1>Contact Us</h1>
    <div class="contact-grid">
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p><i class="fas fa-map-marker-alt"></i>123 Royal Street, City Name, Country</p>
            <p><i class="fas fa-phone"></i>+91 12345 67890</p>
            <p><i class="fas fa-envelope"></i>info@royalbnb.com</p>
            <p>We’re here to help you 24/7. Reach out for bookings, queries, or feedback.</p>
        </div>
        <div class="contact-form">
            <h2>Send a Message</h2>
            <form method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <input type="text" name="subject" placeholder="Subject" required>
                <textarea name="message" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>
</div>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!-- Success Modal -->
<div id="successModal" class="modal">
  <div class="modal-content">
    <h2>Message Sent Successfully!</h2>
    <p>Thank you for reaching out. We will get back to you soon.</p>
    <button onclick="closeModal()">OK</button>
  </div>
</div>

<script>
function closeModal() {
    document.getElementById('successModal').style.display = 'none';
}

// Show modal if PHP flag is set
<?php if($showPopup): ?>
    document.getElementById('successModal').style.display = 'block';
<?php endif; ?>
</script>

</body>
</html>
