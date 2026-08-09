<?php
// =====================================================
// LABS — Delete Lab
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$lab_id = intval($_GET['id'] ?? 0);

if ($lab_id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM labs WHERE lab_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $lab_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_msg'] = 'Lab deleted successfully!';
    } else {
        $_SESSION['error_msg'] = 'Failed to delete lab.';
    }
    mysqli_stmt_close($stmt);
} else {
    $_SESSION['error_msg'] = 'Invalid lab ID.';
}

header("Location: list.php");
exit();
