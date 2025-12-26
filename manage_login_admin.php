<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to login page if not logged in
    exit();
}

// Handle delete request via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $host = "localhost";
    $dbUsername = "root";
    $dbPassword = "";
    $dbName = "royalbnb";

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbName", $dbUsername, $dbPassword);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM login WHERE id = ?");
        $stmt->execute([$id]);
        echo 'success';
        exit();
    } catch (PDOException $e) {
        echo 'error';
        exit();
    }
}

// Current date and time
date_default_timezone_set('Asia/Kolkata');
$currentDateTime = date('l, d F Y, h:i A T'); // Saturday, 23 August 2025, 09:03 AM IST

// Database configuration for fetching users
try {
    $conn = new PDO("mysql:host=localhost;dbname=royalbnb", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch all users from login table
    $stmt = $conn->query("SELECT id, username, email, password FROM login");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching users: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Login Users - ROYAL B&B</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
            
            min-height: 100vh;
        }
        .header {
            display: flex;
            color: #FFD43B;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 1.8em;
            color: #E6B800;;
            margin: 0;
        }
        .header p {
            font-size: 1em;
            color: #666;
            
        }
        .search-bar {
            margin-bottom: 20px;
            width: 300px;
        }
        .search-bar input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .users-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        .users-table th, .users-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .users-table th {
            background-color: #2A2A2A; 
            color: #EED9C4;
            
        }
        .users-table tr {
            display: none; /* Hide all rows initially for dynamic filtering */
        }
        .users-table tr.visible {
            display: table-row; /* Show matching rows */
        }
        .users-table tr:hover {
            background-color: #f9e7ff;
        }
        .delete-btn {
            display: inline-block;
            padding: 8px 12px;
            background-color: #E6B800;
            color: #2A2A2A;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .delete-btn:hover {
            background-color: #EED9C4;
        }
        .logout-btn {
            padding: 10px 20px;
            background-color: #E6B800;
            color: #2A2A2A;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .logout-btn:hover {
            background-color: #EED9C4;
        }
        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initial display of all rows
            $('.users-table tr').addClass('visible');

            // Search functionality for ID, username, and email
            $('#searchInput').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('.users-table tbody tr').filter(function() {
                    var id = $(this).find('td:first').text().toLowerCase();
                    var username = $(this).find('td:nth-child(2)').text().toLowerCase();
                    var email = $(this).find('td:nth-child(3)').text().toLowerCase();
                    $(this).toggleClass('visible', id.indexOf(value) > -1 || username.indexOf(value) > -1 || email.indexOf(value) > -1);
                });
            });

            // Delete functionality
            $('.delete-btn').click(function(e) {
                e.preventDefault();
                var userId = $(this).data('id');
                if (confirm('Are you sure you want to delete this user?')) {
                    $.ajax({
                        url: '', // Same file
                        type: 'POST',
                        data: { action: 'delete', id: userId },
                        success: function(response) {
                            if (response === 'success') {
                                $('#user_' + userId).remove(); // Remove the row from the table
                            } else {
                                alert('Error deleting user.');
                            }
                        }
                    });
                }
            });
        });
    </script>
</head>
<body>
    <div class="header">
        <h1>Manage Login Users</h1>
        <p>Current Date and Time: <?php echo $currentDateTime; ?></p>
    </div>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search by ID, username, or email...">
    </div>
    <table class="users-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr id="user_<?php echo $user['id']; ?>">
                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['password']); ?></td>
                    <td>
                        <button class="delete-btn" data-id="<?php echo $user['id']; ?>">Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <form action="logout.php" method="post" style="margin-top: 20px;">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</body>
</html>