<?php
/**
 * logout.php - User Logout Handler
 * 
 * Destroys the user session and redirects to home page.
 * Called when admin user clicks logout button.
 */

session_start();

include_once './includes/connection.php';
include_once './includes/Auth.php';

// Initialize Auth and log the logout event
$auth = new Auth($pdo);
$username = $_SESSION['username'] ?? 'unknown';
log_security_event('user_logout', "User: $username");

// Destroy the session and all session data
$auth->logout();

// Redirect to home page after logout
header('Location: /admin/index.php');
exit();
?>

