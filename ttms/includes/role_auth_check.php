<?php
// =====================================================
// ROLE AUTHENTICATION CHECK
// =====================================================
// Set $required_role before including this file.
// Example: $required_role = 'student';
// =====================================================

session_start();

if (!isset($required_role)) {
    $required_role = '';
}

$role_id_key = $required_role . '_id';

if (
    empty($required_role) ||
    !isset($_SESSION['user_role']) ||
    $_SESSION['user_role'] !== $required_role ||
    !isset($_SESSION[$role_id_key])
) {
    header("Location: /ttms/admin/login.php?login_type=" . urlencode($required_role));
    exit();
}
?>
