<?php
// =====================================================
// TERMS — Delete Term
// =====================================================
// Deletes a term by its ID (received via URL parameter).
// The SweetAlert confirmation is handled on the list page
// BEFORE redirecting here.
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

// Get the term_id from the URL
$term_id = intval($_GET['id'] ?? 0);

if ($term_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid term ID.';
    header("Location: list.php");
    exit();
}

// Delete the term using prepared statement
$stmt = mysqli_prepare($conn, "DELETE FROM terms WHERE term_id = ?");
mysqli_stmt_bind_param($stmt, "i", $term_id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success_msg'] = 'Term deleted successfully!';
} else {
    $_SESSION['error_msg'] = 'Failed to delete term. It may be linked to subjects.';
}

mysqli_stmt_close($stmt);

// Redirect back to the list page
header("Location: list.php");
exit();
?>
