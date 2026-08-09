<?php
// =====================================================
// LOGOUT — Destroy session and redirect to login
// =====================================================
// When the admin clicks "Logout", this script runs.
// It destroys the session (removes login status) and
// sends the user back to the login page.
// =====================================================

session_start();

$login_type = $_SESSION['user_role'] ?? 'admin';

// Destroy all session data
session_unset();    // Remove all session variables
session_destroy();  // Destroy the session

// Redirect to login page
header("Location: login.php?login_type=" . urlencode($login_type));
exit();
?>
