<?php
/**
 * LOGOUT HANDLER
 * 
 * This script handles user logout by:
 * 1. Destroying the user session
 * 2. Clearing any remember me cookies
 * 3. Redirecting to the home page with a success message
 */

// Start session
session_start();

// Include helper functions
require_once __DIR__ . '/utils/helpers.php';

// Check if user was logged in
$wasLoggedIn = isLoggedIn();
$username = $_SESSION['username'] ?? 'User';

// Destroy user session
destroyUserSession();

// Clear remember me cookie if it exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Set success message
if ($wasLoggedIn) {
    setFlashMessage('success', "Goodbye, {$username}! You have been logged out successfully.");
} else {
    setFlashMessage('info', 'You are now logged out.');
}

// Redirect to home page
header('Location: index.html');
exit;
?>
