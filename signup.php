<?php
$title = "Signup Page";
$backgroundImage = "https://cf.bstatic.com/xdata/images/hotel/max1024x768/385388071.jpg?k=de0b51f296a3d9431866b51b974921c9ebb50cacf08eb55c1eec1d468849ffe2&o=&hp=1";

// Database configuration
$host = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "royalbnb";

$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // Check if username/email already exists
    $stmt = $conn->prepare("SELECT * FROM login WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $message = "❌ Username or Email already exists!";
    } elseif ($password !== $cpassword) {
        $message = "❌ Passwords do not match!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO login (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);

        if ($stmt->execute()) {
            $message = "✅ Signup successful! You can login now.";
        } else {
            $message = "❌ Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $title; ?></title>
  <style>
    body { display:flex; justify-content:center; align-items:center; height:100vh; background:#f4f4f4; font-family:Arial; }
    .box { background:#fff; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2); width:350px; }
    h2 { text-align:center; }
    input { width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:5px; }
    button { width:100%; padding:10px; background:#2575fc; border:none; border-radius:5px; color:#fff; cursor:pointer; }
    button:hover { background:#1a5ed8; }
    .msg { margin-top:10px; text-align:center; color:red; }
    .link { display:block; margin-top:15px; text-align:center; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Create Account</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="cpassword" placeholder="Confirm Password" required>
      <button type="submit">Sign Up</button>
    </form>
    <?php if ($message) echo "<div class='msg'>$message</div>"; ?>
    <a href="login.php" class="link">Already have an account? Login</a>
  </div>
</body>
</html>
