<?php
// =====================================================
// AUTHENTICATION CHECK
// =====================================================
// Include this file at the TOP of every admin page.
// It checks if the user is logged in (has a session).
// If NOT logged in, it redirects them back to the login page.
// =====================================================

// Start the session (needed to access $_SESSION variables)
session_start();

// Admin pages must only be accessible to logged-in admin users.
if (!isset($_SESSION['admin_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    // Redirect to login page
    // __DIR__ gives the current folder path, but for redirect we use a relative URL
    header("Location: /ttms/admin/login.php?login_type=admin");
    exit(); // Stop the script so no admin content is shown
}
?>
