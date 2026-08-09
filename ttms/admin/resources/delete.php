<?php
// =====================================================
// RESOURCES — Delete Resource
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$resource_id = intval($_GET['id'] ?? 0);

if ($resource_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid resource ID.';
    header("Location: list.php");
    exit();
}

$stmt = mysqli_prepare($conn, "DELETE FROM resources WHERE resource_id = ?");
mysqli_stmt_bind_param($stmt, "i", $resource_id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success_msg'] = 'Resource deleted successfully!';
} else {
    $_SESSION['error_msg'] = 'Failed to delete resource.';
}

mysqli_stmt_close($stmt);
header("Location: list.php");
exit();
?>
