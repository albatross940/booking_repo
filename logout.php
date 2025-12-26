<?php
session_start();

// Destroy all session data
$_SESSION = [];
session_unset();
session_destroy();

// Clear any cookies if set (optional)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirect back to home page
header("Location: practice1.php");
exit();
