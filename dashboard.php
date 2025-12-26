<?php
session_start();

// 🔐 Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Current date and time
date_default_timezone_set('Asia/Kolkata');
$currentDateTime = date('l, d F Y, h:i A T'); 

// Database connection
$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname_hotel = "hotel_booking";
$dbname_royal = "royalbnb";

try {
    $conn_hotel = new PDO("mysql:host=$servername;dbname=$dbname_hotel", $username, $password);
    $conn_hotel->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $totalBookings = $conn_hotel->query("SELECT COUNT(*) FROM registration")->fetchColumn();
    $pendingBookings = $conn_hotel->query("SELECT COUNT(*) FROM registration WHERE status='Pending'")->fetchColumn();
    $confirmedBookings = $conn_hotel->query("SELECT COUNT(*) FROM registration WHERE status='Confirmed'")->fetchColumn();
    $rejectedBookings = $conn_hotel->query("SELECT COUNT(*) FROM registration WHERE status='Rejected'")->fetchColumn();
    $pendingPayments = $conn_hotel->query("SELECT COUNT(*) FROM payments WHERE status='Pending'")->fetchColumn();
    $failedPayments = $conn_hotel->query("SELECT COUNT(*) FROM payments WHERE status='Failed'")->fetchColumn();

    $conn_royal = new PDO("mysql:host=$servername;dbname=$dbname_royal", $username, $password);
    $conn_royal->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $totalLogins = $conn_royal->query("SELECT COUNT(*) FROM login")->fetchColumn();

} catch (PDOException $e) {
    $totalBookings = $pendingBookings = $confirmedBookings = $rejectedBookings = $pendingPayments = $failedPayments = $totalLogins = 'Error';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - ROYAL B&B</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
:root {
    --soft-black: #fff;
    --soft-gold: #d4af37;
    --gold-hover: #c49e2c;
    --card-bg: #2b2b2b;
    --text-light: #f0e6d2;
    --shadow-color: rgba(0,0,0,0.2);
}
body {
    font-family: 'Poppins', sans-serif;
    margin:0;
    background: #fff;
    color: var(--text-light);
    display:flex;
    min-height:100vh;
}
.sidebar {
    width:260px;
    background: #fff;
    color: var(--soft-gold);
    padding:20px 0;
    position:fixed;
    height:100%;
    overflow-y:auto;
    border-right: 1px solid #fff;
}
.sidebar h2 {
    text-align:center;
    font-size:1.6em;
    margin-bottom:30px;
    letter-spacing:1px;
    color: var(--soft-gold);
}
.sidebar ul {
    list-style:none;
}
.sidebar ul li a {
    display:flex;
    align-items:center;
    padding:12px 25px;
    color: var(--soft-gold);
    text-decoration:none;
    font-size:1em;
    border-radius:6px;
    transition: 0.3s;
}
.sidebar ul li a i {
    margin-right:12px;
    font-size:1.2em;
}
.sidebar ul li a:hover {
    background: var(--gold-hover);
    color:#1c1c1c;
}
.sidebar .logout-btn {
    display:block;
    margin:20px auto;
    background: var(--soft-gold);
    color:#1c1c1c;
    padding:12px;
    border-radius:50px;
    text-align:center;
    font-weight:600;
    transition:0.3s;
}
.sidebar .logout-btn:hover { background:#c49e2c; }

.content {
    margin-left:260px;
    padding:30px;
    flex-grow:1;
}
.content-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    flex-wrap:wrap;
}
.content h1 { font-size:2em; color: var(--soft-gold); }
.content p { color:#f0e6d2; font-size:1em; }

.theme-toggle {
    background: var(--soft-gold);
    border:none;
    color: var(--soft-black);
    padding:10px 20px;
    border-radius:50px;
    cursor:pointer;
    font-weight:500;
    transition:0.3s;
}
.theme-toggle:hover { background: var(--gold-hover); }

.stats {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(260px,1fr));
    gap:25px;
    margin-top:20px;
}
.card {
    background: #fff;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px var(--shadow-color);
    transition:0.3s;
    position:relative;
}
.card:hover { transform: translateY(-5px); box-shadow:0 8px 20px var(--shadow-color);}
.card i {
    font-size:2em;
    color: var(--soft-gold);
    margin-bottom:10px;
}
.card h3 { font-size:1.2em; margin:10px 0; color: var(--soft-gold);}
.card p { font-size:2.2em; margin:10px 0; color: var(--soft-gold); font-weight:700; }
.view-btn {
    display:inline-block;
    margin-top:10px;
    padding:10px 20px;
    background: var(--soft-gold);
    color: var(--soft-black);
    text-decoration:none;
    border-radius:50px;
    font-weight:500;
    transition:0.3s;
}
.view-btn:hover { background: var(--gold-hover); }

@media(max-width:768px){
    .sidebar{width:100%;position:relative;}
    .content{margin-left:0;padding:20px;}
    .stats{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<div class="sidebar">
    <h2><i class="fas fa-crown"></i> ROYAL B&B</h2>
    <ul>
        <li><a href="admin_home.php"><i class="fas fa-home"></i> Home</a></li>
        
        <li><a href="admin_hotel.php"><i class="fas fa-hotel"></i> Hotels</a></li>
        <li class="dropdown">
            <a href="#"><i class="fas fa-city"></i> Cities</a>
            <ul>
                <li><a href="admin_gujarat.php">Gujarat</a></li>
                <li><a href="admin_rajasthan.php">Rajasthan</a></li>
                <li><a href="admin_mumbai.php">Mumbai</a></li>
            </ul>
        </li>
        <li><a href="admin_homestays.php"><i class="fas fa-home"></i> Homestays</a></li>
        <li><a href="admin_villas.php"><i class="fas fa-hotel"></i> Villas</a></li>
        <li><a href="admin_registration.php"><i class="fas fa-book"></i> Bookings</a></li>
        <li><a href="admin_payment.php"><i class="fas fa-credit-card"></i> Payments</a></li>
       
        <li><a href="admin_login.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="content">
    <div class="content-header">
        <div>
            <h1>Welcome Admin</h1>
            <p>Current Date & Time: <?php echo $currentDateTime; ?></p>
        </div>
        <button class="theme-toggle" onclick="document.body.classList.toggle('dark-mode')">Toggle Theme</button>
    </div>
    
    <div class="stats">
        <div class="card"><i class="fas fa-book"></i><h3>Total Bookings</h3><p><?php echo $totalBookings;?></p><a href="admin_registration.php" class="view-btn">View</a></div>
        <div class="card"><i class="fas fa-user"></i><h3>Total Logins</h3><p><?php echo $totalLogins;?></p><a href="manage_login_admin.php" class="view-btn">View</a></div>
        <div class="card"><i class="fas fa-hourglass-half"></i><h3>Pending Bookings</h3><p><?php echo $pendingBookings;?></p><a href="admin_booking_pending.php" class="view-btn">View</a></div>
        <div class="card"><i class="fas fa-check-circle"></i><h3>Confirmed Bookings</h3><p><?php echo $confirmedBookings;?></p><a href="confirm_booking.php" class="view-btn">View</a></div>
        <div class="card"><i class="fas fa-times-circle"></i><h3>Rejected Bookings</h3><p><?php echo $rejectedBookings;?></p><a href="reject_bookings.php" class="view-btn">View</a></div>
        <div class="card"><i class="fas fa-credit-card"></i><h3>Pending Payments</h3><p><?php echo $pendingPayments;?></p><a href="pending_payment.php" class="view-btn">View</a></div>
        <div class="card"><i class="fas fa-ban"></i><h3>Failed Payments</h3><p><?php echo $failedPayments;?></p><a href="failed_payment.php" class="view-btn">View</a></div>
    </div>
</div>

</body>
</html>
