<?php
// C:\xampp\htdocs\POS System\logout.php
require_once 'includes/config.php';

// Unset all session variables
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie.
// Note: This will destroy the session, and not just the session data!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session.
session_destroy();

// Redirect to login page or home page
// Since login.php might not exist yet, we can check its existence or just redirect.
if (file_exists('login.php')) {
    redirect('login.php');
} else {
    // If login.php doesn't exist, we'll redirect to index.php 
    // but the user will likely want to build login.php soon.
    redirect('index.php');
}
?>
