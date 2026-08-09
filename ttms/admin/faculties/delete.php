<?php
// =====================================================
// FACULTIES — Delete Faculty
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$faculty_id = intval($_GET['id'] ?? 0);

if ($faculty_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid faculty ID.';
    header("Location: list.php");
    exit();
}

$stmt = mysqli_prepare($conn, "DELETE FROM faculties WHERE faculty_id = ?");
mysqli_stmt_bind_param($stmt, "i", $faculty_id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success_msg'] = 'Faculty deleted successfully!';
} else {
    $_SESSION['error_msg'] = 'Failed to delete faculty. They may be assigned to subjects.';
}

mysqli_stmt_close($stmt);
header("Location: list.php");
exit();
?>
