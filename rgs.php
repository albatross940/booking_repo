<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_booking";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Capture property info
$property_id   = $_GET['id'] ?? ($_POST['property_id'] ?? '');
$property_type = $_GET['type'] ?? ($_POST['property_type'] ?? '');
$property_name = '';
$property_price = 0;

// Fetch property details
if ($property_id && $property_type) {
    if (!in_array($property_type, ['hotels1','villas','homestays','gujarat','rajasthan','mumbai'])) {
        die("Invalid property type");
    }
    $stmt = $conn->prepare("SELECT name, price_per_night_inr FROM $property_type WHERE id=?");
    $stmt->bind_param("i", $property_id);
    $stmt->execute();
    $stmt->bind_result($property_name, $property_price);
    $stmt->fetch();
    $stmt->close();
}

// Save in session
$_SESSION['property_id'] = $property_id;
$_SESSION['property_type'] = $property_type;
$_SESSION['property_name'] = $property_name;
$_SESSION['property_price'] = $property_price;

// Form variables
$errors = [];
$first_name = $_POST['first_name'] ?? '';
$last_name  = $_POST['last_name'] ?? '';
$address1   = $_POST['address1'] ?? '';
$address2   = $_POST['address2'] ?? '';
$city       = $_POST['city'] ?? '';
$state      = $_POST['state'] ?? '';
$zip_code   = $_POST['zip_code'] ?? '';
$phone      = $_POST['phone'] ?? '';
$email      = $_POST['email'] ?? '';
$check_in_date  = $_POST['check_in_date'] ?? '';
$check_in_time  = $_POST['check_in_time'] ?? '';
$check_out_date = $_POST['check_out_date'] ?? '';
$check_out_time = $_POST['check_out_time'] ?? '';
$room_preference = $_POST['room_preference'] ?? '';
$adults = intval($_POST['adults'] ?? 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($first_name)) $errors['first_name'] = 'First Name required';
    if (empty($last_name))  $errors['last_name']  = 'Last Name required';
    if (empty($phone))      $errors['phone']      = 'Phone required';
    if (empty($email))      $errors['email']      = 'Email required';

    // ✅ calculate nights
    $nights = 1;
    if (!empty($check_in_date) && !empty($check_out_date)) {
        $d1 = new DateTime($check_in_date);
        $d2 = new DateTime($check_out_date);
        $nights = $d1->diff($d2)->days;
        if ($nights < 1) $nights = 1;
    }

    // ✅ calculate total (NOT stored in DB)
    $total_amount = $property_price * $adults * $nights;

    if (empty($errors)) {
        // Insert into registration (without total_amount)
        $stmt = $conn->prepare("
            INSERT INTO registration (
                property_id, property_name, property_type, property_price,
                first_name, last_name, address1, address2, city, state, zip_code,
                phone, email, check_in_date, check_in_time, check_out_date, check_out_time, 
                room_preference, adults
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "issdssssssssssssssi",
            $property_id, $property_name, $property_type, $property_price,
            $first_name, $last_name, $address1, $address2, $city, $state, $zip_code,
            $phone, $email, $check_in_date, $check_in_time, $check_out_date, $check_out_time, 
            $room_preference, $adults
        );

        if ($stmt->execute()) {
            $booking_id = $stmt->insert_id;
            $_SESSION['booking_id'] = $booking_id;

            // Insert into my_bookings
            $user_id = $_SESSION['user_id'] ?? null;
            $session_id = session_id();
            $stmt2 = $conn->prepare("INSERT INTO my_bookings (user_id, session_id, property_id, property_type) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("isis", $user_id, $session_id, $property_id, $property_type);
            $stmt2->execute();
            $stmt2->close();

            // ✅ redirect with total amount (not saved in DB)
            header("Location: payment.php?booking_id=$booking_id&amount=$total_amount&type=$property_type&id=$property_id&city=$city");
            exit;
        } else {
            $errors['general'] = "Database error: " . $stmt->error;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ROYAL B&B Booking</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* ================================
   ATTRACTIVE BOOKING FORM CSS
================================ */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #74ABE2, #5563DE);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 20px;
    color: #333;
}

.booking-wrapper {
    width: 95%;
    max-width: 850px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    animation: fadeIn 0.8s ease-in-out;
}

.booking-header {
    background: linear-gradient(135deg, #5563DE, #74ABE2);
    color: #fff;
    text-align: center;
    padding: 35px 25px;
    position: relative;
}

.booking-header::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 80%;
    height: 2px;
    background: rgba(255,255,255,0.4);
    transform: translateX(-50%);
}

.booking-header h1 {
    margin: 0;
    font-size: 30px;
    font-weight: 600;
    letter-spacing: 1px;
}

.booking-header p {
    font-size: 15px;
    opacity: 0.9;
    margin-top: 8px;
}

.booking-form {
    padding: 35px 45px;
    background: #fff;
}

h2 {
    color: #5563DE;
    margin-bottom: 15px;
    font-size: 20px;
    border-left: 4px solid #5563DE;
    padding-left: 10px;
    font-weight: 600;
}

.row {
    display: flex;
    gap: 25px;
    margin-bottom: 18px;
    flex-wrap: wrap;
}

.form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
}

.form-group:hover {
    transform: translateY(-2px);
}

.form-group.full {
    flex: 100%;
}

label {
    font-weight: 500;
    margin-bottom: 6px;
    color: #333;
}

input[type="text"],
input[type="tel"],
input[type="email"],
input[type="date"],
select {
    padding: 11px 12px;
    border: 1.5px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    width: 100%;
    transition: all 0.3s ease;
    outline: none;
}

input:focus,
select:focus {
    border-color: #5563DE;
    box-shadow: 0 0 5px rgba(85, 99, 222, 0.3);
}

.submit-btn {
    width: 100%;
    background: linear-gradient(135deg, #5563DE, #74ABE2);
    color: white;
    border: none;
    padding: 14px;
    border-radius: 10px;
    font-size: 17px;
    cursor: pointer;
    margin-top: 25px;
    font-weight: 500;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(85, 99, 222, 0.3);
    transition: all 0.3s ease;
}

.submit-btn:hover {
    background: linear-gradient(135deg, #74ABE2, #5563DE);
    transform: scale(1.03);
    box-shadow: 0 6px 20px rgba(85, 99, 222, 0.4);
}

@media(max-width: 768px){
    .row { flex-direction: column; }
    .booking-form { padding: 25px; }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>
<div class="booking-wrapper">
    <div class="booking-header">
        <h1>Book Your Stay at ROYAL B&B</h1>
        <p>Fill the form below to confirm your booking</p>
    </div>

    <form method="POST" action="#" class="booking-form">
        <h2>👤 Personal Information</h2>
        <div class="row">
            <div class="form-group">
                <label>First Name <span>*</span></label>
                <input type="text" name="first_name" placeholder="Enter your first name">
            </div>
            <div class="form-group">
                <label>Last Name <span>*</span></label>
                <input type="text" name="last_name" placeholder="Enter your last name">
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Phone <span>*</span></label>
                <input type="tel" name="phone" placeholder="Enter your phone number">
            </div>
            <div class="form-group">
                <label>Email <span>*</span></label>
                <input type="email" name="email" placeholder="Enter your email">
            </div>
        </div>

        <h2>🏠 Address Details</h2>
        <div class="row">
            <div class="form-group full">
                <label>Address Line 1 <span>*</span></label>
                <input type="text" name="address1" placeholder="Street address, house no.">
            </div>
        </div>
        <div class="row">
            <div class="form-group full">
                <label>Address Line 2</label>
                <input type="text" name="address2" placeholder="Apartment, suite, etc. (optional)">
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <label>City <span>*</span></label>
                <input type="text" name="city" placeholder="Enter city">
            </div>
            <div class="form-group">
                <label>State <span>*</span></label>
                <input type="text" name="state" placeholder="Enter state">
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <label>Zip Code <span>*</span></label>
                <input type="text" name="zip_code" placeholder="Enter zip code">
            </div>
            <div class="form-group">
                <label>Adults</label>
                <select name="adults" id="adults" onchange="updateTotal()">
                    <option value="1">1</option>
                    <option value="2" selected>2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                </select>
            </div>
        </div>

        <h2>🗓️ Booking Details</h2>
        <div class="row">
            <div class="form-group">
                <label>Check-in Date</label>
                <input type="date" name="check_in_date" onchange="updateTotal()">
            </div>
            <div class="form-group">
                <label>Check-out Date</label>
                <input type="date" name="check_out_date" onchange="updateTotal()">
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <label>Room Type</label>
                <select name="room_preference">
                    <option value="Standard">Standard</option>
                    <option value="Deluxe">Deluxe</option>
                    <option value="Suite">Suite</option>
                </select>
            </div>
           <div class="form-group">
    <label>Total Price</label>
    <input type="text" id="totalPrice" value="₹<?php echo number_format($property_price); ?>" readonly>
</div>

        </div>

        <button type="submit" class="submit-btn">Book Now</button>
    </form>
</div>

<script>
/* ===============================
   AUTO TOTAL PRICE CALCULATION
================================ */
function setAdults(num) {
    document.getElementById('adults').value = num;

    let basePrice = <?php echo (int)$property_price; ?>;
    let nights = 1;

    const checkIn = document.querySelector('[name="check_in_date"]').value;
    const checkOut = document.querySelector('[name="check_out_date"]').value;

    if(checkIn && checkOut){
        const d1 = new Date(checkIn);
        const d2 = new Date(checkOut);
        nights = (d2 - d1)/(1000*60*60*24);
        if(nights < 1) nights = 1;
    }

    let total = basePrice * num * nights;
    document.getElementById('totalPrice').value = "₹" + total.toLocaleString();
}

// Optional: Update total price when dates change
document.querySelector('[name="check_in_date"]').addEventListener('change', () => setAdults(parseInt(document.getElementById('adults').value)));
document.querySelector('[name="check_out_date"]').addEventListener('change', () => setAdults(parseInt(document.getElementById('adults').value)));

</script>
</body>
</html>
