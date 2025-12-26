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
    <title>Hotel Paradise Resort - Booking Form</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .booking-container { width: 90%; max-width: 500px; margin: 20px; background-color: #fff; border: 2px solid #00aaff; border-radius: 0; overflow: hidden; }
        .header-image { height: 200px; background: url('<?php include 'config.php'; echo htmlspecialchars($header_image_url); ?>') no-repeat center; background-size: cover; position: relative; }
        .header-image h2 { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #fff; font-size: 36px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); margin: 0; }
        .form-section { padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #333; }
        .form-group label span { color: red; }
        .form-group input[type="text"], .form-group input[type="tel"], .form-group input[type="email"], .form-group input[type="date"], .form-group input[type="time"] { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .dual-input { display: flex; gap: 10px; }
        .dual-input input { width: 50%; }
        .dual-input.three-inputs input { width: 33.33%; }
        .radio-group { margin: 10px 0; }
        .radio-group input[type="radio"] { margin-right: 10px; }
        .number-buttons { display: flex; gap: 5px; }
        .number-buttons input[type="button"] { width: 40px; height: 40px; border: 1px solid #ccc; border-radius: 4px; background-color: #fff; cursor: pointer; }
        .number-buttons input[type="button"]:hover { background-color: #f0f0f0; }
        .error { color: red; font-size: 12px; margin-top: 5px; display: none; }
        .error.show { display: block; }
        .submit-btn { width: 100%; padding: 10px; background-color: #00aaff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .submit-btn:hover { background-color: #0088cc; }
    </style>
</head>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    $('#bookingForm').on('submit', function(e){
        e.preventDefault(); // prevent normal submission

        $.ajax({
            url: 'register_ajax.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response){
                $('#bookingMessage').html(response);
                $('#bookingForm')[0].reset(); // optional: clear form
            },
            error: function(){
                $('#bookingMessage').html('Error occurred. Try again.');
            }
        });
    });

});
</script>

<body>
    <div class="booking-container">
        <div class="header-image">
            <h2>ROYAL B&B</h2>
        </div>
        <div class="form-section">
            <?php if (isset($errors['general'])): ?>
                <div class="error show"><?php echo htmlspecialchars($errors['general']); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <!-- Hidden property fields -->
                <input type="hidden" name="property_id" value="<?php echo htmlspecialchars($property_id); ?>">
                <input type="hidden" name="property_name" value="<?php echo htmlspecialchars($property_name); ?>">
                <input type="hidden" name="property_type" value="<?php echo htmlspecialchars($property_type); ?>">
                <input type="hidden" name="property_price" value="<?php echo htmlspecialchars($property_price); ?>">

                <div class="form-group">
        <label for="first_name">First Name <span>*</span></label>
        <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>">
        <div class="error <?php echo $errors['first_name'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['first_name']); ?></div>
    </div>

    <div class="form-group">
        <label for="last_name">Last Name <span>*</span></label>
        <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>">
        <div class="error <?php echo $errors['last_name'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['last_name']); ?></div>
    </div>

    <div class="form-group">
        <label for="address1">Address 1 <span>*</span></label>
        <input type="text" id="address1" name="address1" value="<?php echo htmlspecialchars($address1); ?>">
        <div class="error <?php echo $errors['address1'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['address1']); ?></div>
    </div>

    <div class="form-group">
        <label for="address2">Address 2</label>
        <input type="text" id="address2" name="address2" value="<?php echo htmlspecialchars($address2); ?>">
    </div>

    <div class="form-group dual-input three-inputs">
        <div>
            <label for="city">City <span>*</span></label>
            <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($city); ?>">
            <div class="error <?php echo $errors['city'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['city']); ?></div>
        </div>
        <div>
            <label for="state">State <span>*</span></label>
            <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($state); ?>">
            <div class="error <?php echo $errors['state'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['state']); ?></div>
        </div>
        <div>
            <label for="zip_code">Zip Code <span>*</span></label>
            <input type="text" id="zip_code" name="zip_code" value="<?php echo htmlspecialchars($zip_code); ?>">
            <div class="error <?php echo $errors['zip_code'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['zip_code']); ?></div>
        </div>
    </div>

    <div class="form-group dual-input">
        <div>
            <label for="phone">Phone <span>*</span></label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="(___) ___-____">
            <div class="error <?php echo $errors['phone'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['phone']); ?></div>
        </div>
        <div>
            <label for="email">Email Address <span>*</span></label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <div class="error <?php echo $errors['email'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['email']); ?></div>
        </div>
    </div>

    <div class="form-group dual-input">
        <div>
            <label for="check_in_date">Check-in Date <span>*</span></label>
            <input type="date" id="check_in_date" name="check_in_date" value="<?php echo htmlspecialchars($check_in_date); ?>">
            <div class="error <?php echo $errors['check_in_date'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['check_in_date']); ?></div>
        </div>
        <div>
            <label for="check_in_time">Check-in Time <span>*</span></label>
            <input type="time" id="check_in_time" name="check_in_time" value="<?php echo htmlspecialchars($check_in_time); ?>">
            <div class="error <?php echo $errors['check_in_time'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['check_in_time']); ?></div>
        </div>
    </div>

    <div class="form-group dual-input">
        <div>
            <label for="check_out_date">Check-out Date <span>*</span></label>
            <input type="date" id="check_out_date" name="check_out_date" value="<?php echo htmlspecialchars($check_out_date); ?>">
            <div class="error <?php echo $errors['check_out_date'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['check_out_date']); ?></div>
        </div>
        <div>
            <label for="check_out_time">Check-out Time <span>*</span></label>
            <input type="time" id="check_out_time" name="check_out_time" value="<?php echo htmlspecialchars($check_out_time); ?>">
            <div class="error <?php echo $errors['check_out_time'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['check_out_time']); ?></div>
        </div>
    </div>

    <div class="form-group">
        <label for="room_preference">Room Preference <span>*</span></label>
        <div class="radio-group">
            <input type="radio" id="standard" name="room_preference" value="Standard" <?php echo $room_preference === 'Standard' ? 'checked' : ''; ?>>
            <label for="standard">Standard</label>
            <input type="radio" id="deluxe" name="room_preference" value="Deluxe" <?php echo $room_preference === 'Deluxe' ? 'checked' : ''; ?>>
            <label for="deluxe">Deluxe</label>
            <input type="radio" id="suite" name="room_preference" value="Suite" <?php echo $room_preference === 'Suite' ? 'checked' : ''; ?>>
            <label for="suite">Suite</label>
        </div>
        <div class="error <?php echo $errors['room_preference'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['room_preference']); ?></div>
    </div>

    <div class="form-group">
        <label for="adults">Number of Adults <span>*</span></label>
        <div class="number-buttons">
           <input type="button" value="1" onclick="setAdults(1)">
<input type="button" value="2" onclick="setAdults(2)">
<input type="button" value="3" onclick="setAdults(3)">
<input type="button" value="4" onclick="setAdults(4)">

        </div>
        <input type="text" id="adults" name="adults" value="<?php echo htmlspecialchars($adults); ?>" readonly>
        <div class="error <?php echo $errors['adults'] ? 'show' : ''; ?>"><?php echo htmlspecialchars($errors['adults']); ?></div>
    </div>
    <div class="form-group">
    <label>Total Price</label>
    <input type="text" id="totalPrice" value="₹<?php echo number_format($property_price); ?>" readonly>
</div>

               
    <button type="submit" class="submit-btn">Book Now</button>

           

            </form>
        </div>
    </div>
    <script>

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










































