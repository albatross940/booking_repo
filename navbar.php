<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db_connect.php'; // adjust path if needed

// Fetch menu items
$result = $conn->query("SELECT * FROM menu_items");
$menuItems = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Check login status
$isLoggedIn = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'];
?>

<!-- Navbar -->
 <html>
    <body>
        <style>
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #ffffff;
  border-radius: 8px;
  padding: 15px 40px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.logo {
  font-size: 24px;
  font-weight: 700;
  color: #222;
  margin-left: 50px;
  margin-right:270px;
}

.logo span {
  color:#E6B800;
}

.menu {
  display: flex;
  gap: 25px;
}

.menu a {
  text-decoration: none;
  font-weight: 600;
  color: #333;
  transition: 0.3s;
}

.menu a:hover {
  color: #E6B800;
}
</style>
<header class="navbar">
  <div class="logo">ROYAL <span>B&B</span></div>
  <nav class="menu">
    <a href="index.php">Home</a>
    <a href="hotel1.php">Hotels</a>
    <a href="homestays.php">Homestays</a>
     <a href="villas.php">Villas</a>
    <a href="contactus.php">Contact</a>
    <a href="aboutus.php">About</a>
  </nav>
</header>
</body>
</html>


<!-- Optional JS for login popup -->
<script>
function openLoginPopup(e) {
  e.preventDefault();
  alert("Please log in to access this page.");
  // You can replace alert with your login modal logic
}
</script>
