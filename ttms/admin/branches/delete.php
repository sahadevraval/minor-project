<?php
// =====================================================
// BRANCHES — Delete Branch
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$branch_id = intval($_GET['id'] ?? 0);

if ($branch_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid branch ID.';
    header("Location: list.php");
    exit();
}

$stmt = mysqli_prepare($conn, "DELETE FROM branches WHERE branch_id = ?");
mysqli_stmt_bind_param($stmt, "i", $branch_id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success_msg'] = 'Branch deleted successfully!';
} else {
    $_SESSION['error_msg'] = 'Failed to delete branch. It may be linked to faculties or subjects.';
}

mysqli_stmt_close($stmt);
header("Location: list.php");
exit();
?>
