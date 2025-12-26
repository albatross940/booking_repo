<?php
session_start(); // Start session for user authentication

// Database connection settings
$servername = "localhost";
$username = "root"; // Replace with your MySQL username
$password = ""; // Replace with your MySQL password
$dbname = "royalbnb"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Simple validation
    if (!empty($username) && !empty($password)) {
        // Check if username already exists
        $check_stmt = $conn->prepare("SELECT username FROM royal WHERE username = ?");
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $message = "Username already exists. Please choose a different username.";
        } else {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO royal (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed_password);

            // Execute the statement
            if ($stmt->execute()) {
                // Store username in session
                $_SESSION['username'] = $username;
                // Redirect to existing home page
                header("Location: practice.php"); // Change 'practice.php' to your actual homepage filename
                exit();
            } else {
                $message = "Error saving data to database: " . $stmt->error;
            }

            // Close statement
            $stmt->close();
        }
        $check_stmt->close();
    } else {
        $message = "Please fill all fields.";
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Hotel & Restaurant</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('https://www.hotelierindia.com/cloud/2021/11/22/u95LOioo-JW-Marriott-Jaipur-Resort-Spa.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }
        .header {
            text-align: center;
            padding: 20px;
        }
        .logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 10px;
            align:left;
        }
        .logo img {
            width: 100%;
            height: 140%;
            object-fit: cover;
        }
        .content {
            display: flex;
            justify-content: space-around;
            padding: 50px;
        }
        .reservation {
            background: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            font-size: 1.1em;
        }
        .reservation label {
            display: block;
            margin: 10px 0 10px;
        }
        .reservation input {
            width: 100%;
            padding: 8px;
            margin-bottom: 5px;
            margin-top:2px;
            font-size: 1em;
        }
        .reservation button {
            background: #d4a373;
            border: none;
            padding: 15px;
            color: #fff;
            cursor: pointer;
            font-size: 1em;
            width: 100%;
            margin-bottom: 15px;
            margin-top:15px;
        }
        .reservation .google-btn {
            background: #fff;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 1px solid #ccc;
        }
        .reservation .google-btn img {
            width: 20px;
            height: 20px;
        }
        .or-line {
            display: flex;
            align-items: center;
            text-align: center;
            color: #ccc;
            margin: 15px 0;
        }
        .or-line hr {
            flex-grow: 1;
            height: 1px;
            background: #ccc;
            border: none;
            margin: 0 10px;
        }
        .forgot-password {
            color: #ccc;
            text-align: right;
            margin: 5px 0;
            text-decoration: underline;
            cursor: pointer;
        }
        .welcome {
            text-align: center;
            font-size:20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="LOGO.PNG" alt="ROYAL B&B Logo">
        </div>
        <h1>ROYAL B&B</h1>
        <p>Hotel & ROOMS</p>
    </div>
    <div class="content">
        <div class="reservation">
            <h2>LOG IN</h2>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <label for="username">Username</label>
                <input type="text" id="username" name="username">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                <a class="forgot-password" href="#">Forgot Password?</a>
                <button type="submit">Log In</button>
                <div class="or-line">
                    <hr><span>Or Login/Signup With</span><hr>
                </div>
            </form>
            <button class="google-btn" onclick="handleGoogleSignIn()">
                <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo">
                Continue with Google
            </button>
            <?php if (isset($message)) echo "<p>$message</p>"; ?>
        </div>
        <div class="welcome">
            <h1>Welcome to Royal B&B</h1>
            <p>A place to experience Royalty</p>
        </div>
    </div>

    <script>
        function handleGoogleSignIn() {
            // Placeholder for Google Sign-In logic
            alert("Google Sign-In initiated. Please configure Google OAuth in your application.");
            // For actual implementation, use Google's Sign-In JavaScript API
            // Example: window.location.href = 'https://your-server.com/auth/google';
        }
    </script>
</body>
</html>