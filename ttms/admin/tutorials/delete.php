<?php
// =====================================================
// TUTORIALS — Delete Tutorial
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$tutorial_id = intval($_GET['id'] ?? 0);

if ($tutorial_id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM tutorials WHERE tutorial_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $tutorial_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success_msg'] = 'Tutorial deleted successfully!';
    } else {
        $_SESSION['error_msg'] = 'Failed to delete tutorial.';
    }
    mysqli_stmt_close($stmt);
} else {
    $_SESSION['error_msg'] = 'Invalid tutorial ID.';
}

header("Location: list.php");
exit();
