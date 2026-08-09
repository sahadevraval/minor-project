<?php
// =====================================================
// DATABASE CONNECTION FILE
// =====================================================
// This file connects PHP to our MySQL database using MySQLi.
// We include this file at the top of every page that needs
// to talk to the database.
// =====================================================

// Database credentials — change these if your XAMPP setup is different
define('DB_HOST', 'localhost');   // Server name (localhost for XAMPP)
define('DB_USER', 'root');       // Default XAMPP MySQL username
define('DB_PASS', '');           // Default XAMPP MySQL password (empty)
define('DB_NAME', 'ttms_db');    // Our database name

// Create connection using MySQLi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check if connection was successful
if (!$conn) {
    // If connection fails, stop the script and show error
    die("Connection failed: " . mysqli_connect_error());
}

// Set character encoding to UTF-8 (supports all languages/special characters)
mysqli_set_charset($conn, "utf8mb4");
?>
