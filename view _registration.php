<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking - ROYAL B&B</title>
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
        .view-container {
            width: 90%;
            max-width: 500px;
            margin: 20px;
            background-color: #fff;
            border: 2px solid #00aaff;
            border-radius: 0;
            overflow: hidden;
        }
        .header {
            height: 200px;
            background: url('<?php include 'config.php'; echo htmlspecialchars($header_image_url); ?>') no-repeat center;
            background-size: cover;
            position: relative;
        }
        .header h2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 36px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin: 0;
        }
        .details-section {
            padding: 20px;
        }
        .details-section p {
            margin: 10px 0;
        }
        .details-section strong {
            display: inline-block;
            width: 150px;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #00aaff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .back-btn:hover {
            background-color: #0088cc;
        }
        .error {
            color: red;
            text-align: center;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="view-container">
        <div class="header">
            <h2>ROYAL B&B</h2>
        </div>
        <div class="details-section">
            <?php
            session_start();

            // Admin authentication check
            if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
                header("Location: login.php");
                exit;
            }

            // Database connection
            $servername = "localhost";
            $username = "root"; // Replace with your DB username
            $password = ""; // Replace with your DB password
            $dbname = "hotel_booking";

            try {
                $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Fetch booking by ID
                if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
                    echo '<div class="error">Invalid booking ID</div>';
                } else {
                    $id = $_GET['id'];
                    $stmt = $conn->prepare("SELECT * FROM registration WHERE id = ?");
                    $stmt->execute([$id]);
                    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($booking) {
                        ?>
                        <p><strong>ID:</strong> <?php echo htmlspecialchars($booking['id']); ?></p>
                        <p><strong>First Name:</strong> <?php echo htmlspecialchars($booking['first_name']); ?></p>
                        <p><strong>Last Name:</strong> <?php echo htmlspecialchars($booking['last_name']); ?></p>
                        <p><strong>Address 1:</strong> <?php echo htmlspecialchars($booking['address1']); ?></p>
                        <p><strong>Address 2:</strong> <?php echo htmlspecialchars($booking['address2'] ?: 'N/A'); ?></p>
                        <p><strong>City:</strong> <?php echo htmlspecialchars($booking['city']); ?></p>
                        <p><strong>State:</strong> <?php echo htmlspecialchars($booking['state']); ?></p>
                        <p><strong>Zip Code:</strong> <?php echo htmlspecialchars($booking['zip_code']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($booking['phone']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>
                        <p><strong>Check-in Date:</strong> <?php echo htmlspecialchars($booking['check_in_date']); ?></p>
                        <p><strong>Check-in Time:</strong> <?php echo htmlspecialchars($booking['check_in_time']); ?></p>
                        <p><strong>Check-out Date:</strong> <?php echo htmlspecialchars($booking['check_out_date']); ?></p>
                        <p><strong>Check-out Time:</strong> <?php echo htmlspecialchars($booking['check_out_time']); ?></p>
                        <p><strong>Room Preference:</strong> <?php echo htmlspecialchars($booking['room_preference']); ?></p>
                        <p><strong>Adults:</strong> <?php echo htmlspecialchars($booking['adults']); ?></p>
                        <p><strong>Created At:</strong> <?php echo htmlspecialchars($booking['created_at']); ?></p>
                        <a href="admin_registration.php" class="back-btn">Back to Dashboard</a>
                        <?php
                    } else {
                        echo '<div class="error">Booking not found</div>';
                    }
                }
            } catch (PDOException $e) {
                echo '<div class="error">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            $conn = null;
            ?>
        </div>
    </div>
</body>
</html>