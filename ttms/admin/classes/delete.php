<?php
// =====================================================
// CLASSES — Delete Class
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$class_id = intval($_GET['id'] ?? 0);

if ($class_id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM classes WHERE class_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $class_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_msg'] = 'Class deleted successfully!';
    } else {
        $_SESSION['error_msg'] = 'Failed to delete class.';
    }
    mysqli_stmt_close($stmt);
} else {
    $_SESSION['error_msg'] = 'Invalid class ID.';
}

header("Location: list.php");
exit();
