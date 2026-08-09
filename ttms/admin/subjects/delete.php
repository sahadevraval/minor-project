<?php
// =====================================================
// SUBJECTS — Delete Subject
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$subject_id = intval($_GET['id'] ?? 0);

if ($subject_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid subject ID.';
    header("Location: list.php");
    exit();
}

$stmt = mysqli_prepare($conn, "DELETE FROM subjects WHERE subject_id = ?");
mysqli_stmt_bind_param($stmt, "i", $subject_id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success_msg'] = 'Subject deleted successfully!';
} else {
    $_SESSION['error_msg'] = 'Failed to delete subject.';
}

mysqli_stmt_close($stmt);
header("Location: list.php");
exit();
?>
