<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location:admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PHP Hotel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .sidebar {
            width: 250px;
            position: fixed;
            height: 100%;
            background: #333;
            padding-top: 20px;
        }
        .sidebar a {
            padding: 15px;
            text-decoration: none;
            font-size: 18px;
            color: white;
            display: block;
        }
        .sidebar a:hover {
            background: #333;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
        .header {
            background: #007bff;
            color: white;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }
        .tab {
            padding: 10px 20px;
            background: #ddd;
            cursor: pointer;
        }
        .tab.active {
            background: #28a745;
            color: white;
        }
        .tab.red {
            background: #dc3545;
            color: white;
        }
        .tab.orange {
            background: #fd7e14;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <a href="#">Home</a>
        <a href="#">Rooms</a>
        <a href="#">Bookings</a>
        <a href="#">Website</a>
        <a href="#">Settings</a>
        <a href="#">Extensions</a>
        <a href="#">Admin Users</a>
    </div>

    <div class="content">
        <div class="header">
            <h2>PHP Hotel</h2>
            <div>
                <a href="#" style="color: white;">OPEN THE MAIN SITE</a> | administrator
            </div>
        </div>

        <h3>Dashboard</h3>
        <div class="tabs">
            <div class="tab active">Room Types <span style="background: #e9ecef; padding: 2px 5px;">3</span></div>
            <div class="tab" style="background: #28a745;">New Bookings <span style="background: #e9ecef; padding: 2px 5px;">11</span></div>
            <div class="tab" style="background: #fd7e14;">Confirmed Bookings <span style="background: #e9ecef; padding: 2px 5px;">0</span></div>
            <div class="tab red">Special Offers <span style="background: #e9ecef; padding: 2px 5px;">0</span></div>
        </div>

        <h4>Latest Bookings</h4>
        <table>
            <tr>
                <th>Code</th>
                <th>Room</th>
                <th>Check in</th>
                <th>Check out</th>
                <th>Total</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Remarks</th>
            </tr>
            <tr>
                <td>X80R267</td>
                <td>Beach Double Room</td>
                <td>06/28/2018</td>
                <td>06/30/2018</td>
                <td>$300.00</td>
                <td>John</td>
                <td>Smith</td>
                <td>test1@test.com</td>
                <td>212-324-5422</td>
                <td></td>
            </tr>
            <tr>
                <td>N970N835</td>
                <td>Beach Double Room</td>
                <td>06/28/2018</td>
                <td>06/30/2018</td>
                <td>$300.00</td>
                <td>John</td>
                <td>Smith</td>
                <td>test1@test.com</td>
                <td>212-324-5422</td>
                <td></td>
            </tr>
            <tr>
                <td>Q78Z409</td>
                <td>Beach Double Room</td>
                <td>06/14/2018</td>
                <td>06/18/2018</td>
                <td>$340.00</td>
                <td>Peter</td>
                <td>Smith</td>
                <td>peter@gmail.com</td>
                <td>212-324-5422</td>
                <td></td>
            </tr>
            <tr>
                <td>T56Q433</td>
                <td>Beach Double Room</td>
                <td>06/14/2018</td>
                <td>06/18/2018</td>
                <td>$340.00</td>
                <td>Peter</td>
                <td>Smith</td>
                <td>peter@gmail.com</td>
                <td>212-324-5422</td>
                <td></td>
            </tr>
            <tr>
                <td>C25C672</td>
                <td>Beach Double Room</td>
                <td>06/14/2018</td>
                <td>06/18/2018</td>
                <td>$340.00</td>
                <td>Peter</td>
                <td>Smith</td>
                <td>peter@gmail.com</td>
                <td>212-324-5422</td>
                <td></td>
            </tr>
            <tr>
                <td>A676E50B</td>
                <td>Beach Double Room</td>
                <td>06/14/2018</td>
                <td>06/18/2018</td>
                <td>$340.00</td>
                <td>Peter</td>
                <td>Smith</td>
                <td>peter@gmail.com</td>
                <td>212-324-5422</td>
                <td></td>
            </tr>
        </table>
    </div>
</body>
</html>