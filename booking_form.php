<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$success = '';
$errors = [
    'first_name' => '', 'last_name' => '', 'address1' => '', 'city' => '',
    'state' => '', 'zip_code' => '', 'phone' => '', 'email' => '',
    'check_in_date' => '', 'check_in_time' => '', 'check_out_date' => '',
    'check_out_time' => '', 'room_preference' => '', 'adults' => ''
];

$first_name = $_POST['first_name'] ?? '';
$last_name = $_POST['last_name'] ?? '';
$address1 = $_POST['address1'] ?? '';
$address2 = $_POST['address2'] ?? '';
$city = $_POST['city'] ?? '';
$state = $_POST['state'] ?? '';
$zip_code = $_POST['zip_code'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$check_in_date = $_POST['check_in_date'] ?? '';
$check_in_time = $_POST['check_in_time'] ?? '';
$check_out_date = $_POST['check_out_date'] ?? '';
$check_out_time = $_POST['check_out_time'] ?? '';
$room_preference = $_POST['room_preference'] ?? '';
$adults = $_POST['adults'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed');
    }

    if (empty($first_name)) $errors['first_name'] = 'First Name is required';
    if (empty($last_name)) $errors['last_name'] = 'Last Name is required';
    if (empty($address1)) $errors['address1'] = 'Address 1 is required';
    if (empty($city)) $errors['city'] = 'City is required';
    if (empty($state)) $errors['state'] = 'State is required';
    if (empty($zip_code)) $errors['zip_code'] = 'Zip Code is required';
    if (!empty($zip_code) && !preg_match('/^\d{5}$/', $zip_code)) $errors['zip_code'] = 'Zip Code must be 5 digits';
    if (empty($phone)) $errors['phone'] = 'Phone is required';
    if (!empty($phone) && !preg_match('/^\(\d{3}\) \d{3}-\d{4}$/', $phone)) $errors['phone'] = 'Invalid phone format (e.g., (123) 456-7890)';
    if (empty($email)) $errors['email'] = 'Email is required';
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email format';
    if (empty($check_in_date)) $errors['check_in_date'] = 'Check-in Date is required';
    if (empty($check_in_time)) $errors['check_in_time'] = 'Check-in Time is required';
    if (empty($check_out_date)) $errors['check_out_date'] = 'Check-out Date is required';
    if (!empty($check_in_date) && !empty($check_out_date) && strtotime($check_out_date) <= strtotime($check_in_date)) {
        $errors['check_out_date'] = 'Check-out date must be after check-in date';
    }
    if (empty($check_out_time)) $errors['check_out_time'] = 'Check-out Time is required';
    if (empty($room_preference)) $errors['room_preference'] = 'Room Preference is required';
    if (empty($adults)) $errors['adults'] = 'Number of Adults is required';
    if (!empty($adults) && (!is_numeric($adults) || $adults < 1 || $adults > 4)) {
        $errors['adults'] = 'Number of adults must be between 1 and 4';
    }

    if (!array_filter($errors)) {
        $conn = new mysqli("localhost", "root", "", "royalbnb");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Generate a simple booking code
        $code = 'BOOK-' . uniqid();
        $total = 0.00; // Default total
        $remarks = ''; // No remarks field in the form

        $sql = "INSERT INTO bookings (first_name, last_name, address1, address2, city, state, zip_code, phone, email, check_in_date, check_in_time, check_out_date, check_out_time, room_preference, adults, code, room_type, total, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssssssisds", $first_name, $last_name, $address1, $address2, $city, $state, $zip_code, $phone, $email, $check_in_date, $check_in_time, $check_out_date, $check_out_time, $room_preference, $adults, $code, $room_preference, $total, $remarks);

        if ($stmt->execute()) {
            $success = "Booking submitted successfully for $first_name $last_name!";
            // Reset form fields
            $first_name = $last_name = $address1 = $address2 = $city = $state = $zip_code = $phone = $email = $check_in_date = $check_in_time = $check_out_date = $check_out_time = $room_preference = $adults = '';
        } else {
            $error = "Booking failed: " . $conn->error;
        }

        $stmt->close();
        $conn->close();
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
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .booking-container {
            width: 200%;
            max-width: 500px;
            margin: 20px;
            background-color: #fff;
            border: 2px solid #00aaff;
            border-radius: 0;
            overflow: hidden;
        }
        .header-image {
            height: 200px;
            background: url('https://www.topindianholidays.com/blog_images/luxury-resort-in-rajasthan.webp') no-repeat center;
            background-size: cover;
            position: relative;
        }
        .header-image h2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 36px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin: 0;
        }
        .form-section {
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }
        .form-group label span {
            color: red;
        }
        .form-group input[type="text"],
        .form-group input[type="tel"],
        .form-group input[type="email"],
        .form-group input[type="date"],
        .form-group input[type="time"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .dual-input {
            display: flex;
            gap: 10px;
        }
        .dual-input input {
            width: 50%;
        }
        .dual-input.three-inputs input {
            width: 33.33%;
        }
        .radio-group {
            margin: 10px 0;
        }
        .radio-group input[type="radio"] {
            margin-right: 10px;
        }
        .number-buttons {
            display: flex;
            gap: 5px;
        }
        .number-buttons input[type="button"] {
            width: 40px;
            height: 40px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fff;
            cursor: pointer;
        }
        .number-buttons input[type="button"]:hover {
            background-color: #f0f0f0;
        }
        .error {
            color: red;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }
        .error.show {
            display: block;
        }
        .success {
            color: green;
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
            display: none;
        }
        .success.show {
            display: block;
        }
        .submit-btn {
            width: 100%;
            padding: 10px;
            background-color: #00aaff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .submit-btn:hover {
            background-color: #0088cc;
        }
    </style>
</head>
<body>
    <div class="booking-container">
        <div class="header-image">
            <h2>ROYAL B&B</h2>
        </div>
        <div class="form-section">
            <?php if ($success): ?>
                <div class="success show"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <div class="form-group">
                    <label for="first_name" aria-required="true">First Name <span>*</span></label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>">
                    <div class="error <?php echo $errors['first_name'] ? 'show' : ''; ?>" id="first_name_error" role="alert"><?php echo htmlspecialchars($errors['first_name']); ?></div>
                </div>

                <div class="form-group">
                    <label for="last_name" aria-required="true">Last Name <span>*</span></label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>">
                    <div class="error <?php echo $errors['last_name'] ? 'show' : ''; ?>" id="last_name_error" role="alert"><?php echo htmlspecialchars($errors['last_name']); ?></div>
                </div>

                <div class="form-group">
                    <label for="address1" aria-required="true">Address 1 <span>*</span></label>
                    <input type="text" id="address1" name="address1" value="<?php echo htmlspecialchars($address1); ?>">
                    <div class="error <?php echo $errors['address1'] ? 'show' : ''; ?>" id="address1_error" role="alert"><?php echo htmlspecialchars($errors['address1']); ?></div>
                </div>

                <div class="form-group">
                    <label for="address2">Address 2</label>
                    <input type="text" id="address2" name="address2" value="<?php echo htmlspecialchars($address2); ?>">
                </div>

                <div class="form-group dual-input three-inputs">
                    <div>
                        <label for="city" aria-required="true">City <span>*</span></label>
                        <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($city); ?>">
                        <div class="error <?php echo $errors['city'] ? 'show' : ''; ?>" id="city_error" role="alert"><?php echo htmlspecialchars($errors['city']); ?></div>
                    </div>
                    <div>
                        <label for="state" aria-required="true">State <span>*</span></label>
                        <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($state); ?>">
                        <div class="error <?php echo $errors['state'] ? 'show' : ''; ?>" id="state_error" role="alert"><?php echo htmlspecialchars($errors['state']); ?></div>
                    </div>
                    <div>
                        <label for="zip_code" aria-required="true">Zip Code <span>*</span></label>
                        <input type="text" id="zip_code" name="zip_code" value="<?php echo htmlspecialchars($zip_code); ?>">
                        <div class="error <?php echo $errors['zip_code'] ? 'show' : ''; ?>" id="zip_code_error" role="alert"><?php echo htmlspecialchars($errors['zip_code']); ?></div>
                    </div>
                </div>

                <div class="form-group dual-input">
                    <div>
                        <label for="phone" aria-required="true">Phone <span>*</span></label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="(___) ___-____">
                        <div class="error <?php echo $errors['phone'] ? 'show' : ''; ?>" id="phone_error" role="alert"><?php echo htmlspecialchars($errors['phone']); ?></div>
                    </div>
                    <div>
                        <label for="email" aria-required="true">Email Address <span>*</span></label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                        <div class="error <?php echo $errors['email'] ? 'show' : ''; ?>" id="email_error" role="alert"><?php echo htmlspecialchars($errors['email']); ?></div>
                    </div>
                </div>

                <div class="form-group dual-input">
                    <div>
                        <label for="check_in_date" aria-required="true">Check-in Date <span>*</span></label>
                        <input type="date" id="check_in_date" name="check_in_date" value="<?php echo htmlspecialchars($check_in_date); ?>">
                        <div class="error <?php echo $errors['check_in_date'] ? 'show' : ''; ?>" id="check_in_date_error" role="alert"><?php echo htmlspecialchars($errors['check_in_date']); ?></div>
                    </div>
                    <div>
                        <label for="check_in_time" aria-required="true">Check-in Time <span>*</span></label>
                        <input type="time" id="check_in_time" name="check_in_time" value="<?php echo htmlspecialchars($check_in_time); ?>">
                        <div class="error <?php echo $errors['check_in_time'] ? 'show' : ''; ?>" id="check_in_time_error" role="alert"><?php echo htmlspecialchars($errors['check_in_time']); ?></div>
                    </div>
                </div>

                <div class="form-group dual-input">
                    <div>
                        <label for="check_out_date" aria-required="true">Check-out Date <span>*</span></label>
                        <input type="date" id="check_out_date" name="check_out_date" value="<?php echo htmlspecialchars($check_out_date); ?>">
                        <div class="error <?php echo $errors['check_out_date'] ? 'show' : ''; ?>" id="check_out_date_error" role="alert"><?php echo htmlspecialchars($errors['check_out_date']); ?></div>
                    </div>
                    <div>
                        <label for="check_out_time" aria-required="true">Check-out Time <span>*</span></label>
                        <input type="time" id="check_out_time" name="check_out_time" value="<?php echo htmlspecialchars($check_out_time); ?>">
                        <div class="error <?php echo $errors['check_out_time'] ? 'show' : ''; ?>" id="check_out_time_error" role="alert"><?php echo htmlspecialchars($errors['check_out_time']); ?></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="room_preference" aria-required="true">Room Preference <span>*</span></label>
                    <div class="radio-group">
                        <input type="radio" id="standard" name="room_preference" value="Standard" <?php echo $room_preference === 'Standard' ? 'checked' : ''; ?>>
                        <label for="standard">Standard</label>
                        <input type="radio" id="deluxe" name="room_preference" value="Deluxe" <?php echo $room_preference === 'Deluxe' ? 'checked' : ''; ?>>
                        <label for="deluxe">Deluxe</label>
                        <input type="radio" id="suite" name="room_preference" value="Suite" <?php echo $room_preference === 'Suite' ? 'checked' : ''; ?>>
                        <label for="suite">Suite</label>
                    </div>
                    <div class="error <?php echo $errors['room_preference'] ? 'show' : ''; ?>" id="room_preference_error" role="alert"><?php echo htmlspecialchars($errors['room_preference']); ?></div>
                </div>

                <div class="form-group">
                    <label for="adults" aria-required="true">Number of Adults <span>*</span></label>
                    <div class="number-buttons">
                        <input type="button" value="1" onclick="document.getElementById('adults').value='1'">
                        <input type="button" value="2" onclick="document.getElementById('adults').value='2'">
                        <input type="button" value="3" onclick="document.getElementById('adults').value='3'">
                        <input type="button" value="4" onclick="document.getElementById('adults').value='4'">
                    </div>
                    <input type="hidden" id="adults" name="adults" value="<?php echo htmlspecialchars($adults); ?>">
                    <div class="error <?php echo $errors['adults'] ? 'show' : ''; ?>" id="adults_error" role="alert"><?php echo htmlspecialchars($errors['adults']); ?></div>
                </div>

                <div class="form-group">
                    <button type="submit" class="submit-btn">Submit Booking</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>