<?php
// =====================================================
// TERMS — Edit Term
// =====================================================
// Pre-filled form to update an existing term.
// Gets the term_id from the URL (?id=X).
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Edit Term";
$error = '';

// Get term_id from URL parameter
$term_id = intval($_GET['id'] ?? 0);

// If no valid ID provided, redirect back to list
if ($term_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid term ID.';
    header("Location: list.php");
    exit();
}

// Fetch the current term data from database
$stmt = mysqli_prepare($conn, "SELECT * FROM terms WHERE term_id = ?");
mysqli_stmt_bind_param($stmt, "i", $term_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$term = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// If term not found, redirect with error
if (!$term) {
    $_SESSION['error_msg'] = 'Term not found.';
    header("Location: list.php");
    exit();
}

// Handle form submission (update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $term_name = trim($_POST['term_name'] ?? '');
    $term_type = trim($_POST['term_type'] ?? '');

    // Server-side validation
    if (empty($term_name) || empty($term_type)) {
        $error = 'Term name and term type are required.';
    } elseif (!in_array($term_type, ['Odd', 'Even'])) {
        $error = 'Invalid term type selected.';
    } else {
        // Backend duplicate check: check if another term has same term_name and term_type
        $check_stmt = mysqli_prepare($conn, "SELECT term_id FROM terms WHERE term_name = ? AND term_type = ? AND term_id != ?");
        mysqli_stmt_bind_param($check_stmt, "ssi", $term_name, $term_type, $term_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Term already exists with the selected Term Type. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            // Update the term using prepared statement
            try {
                $stmt = mysqli_prepare($conn, "UPDATE terms SET term_name = ?, term_type = ? WHERE term_id = ?");
                mysqli_stmt_bind_param($stmt, "ssi", $term_name, $term_type, $term_id);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Term updated successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Term already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to update term. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Term already exists. Please enter a different value.';
            }
        }
    }

    // Keep submitted values for redisplay if error occurred
    $term['term_name'] = $term_name;
    $term['term_type'] = $term_type;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-pencil me-2"></i>Edit Term</h2>
    <a href="list.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<!-- Error Message -->
<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="max-width: 700px;">
        <i class="bi bi-exclamation-circle me-1"></i> <?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Edit Term Form -->
<div class="form-card">
    <form method="POST" action="">
        <div class="mb-3">
            <label for="term_name" class="form-label">Term Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="term_name" name="term_name"
                   value="<?php echo htmlspecialchars($term['term_name']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="term_type" class="form-label">Term Type <span class="text-danger">*</span></label>
            <select class="form-select" id="term_type" name="term_type" required>
                <option value="">-- Select Term Type --</option>
                <option value="Odd" <?php echo ($term['term_type'] === 'Odd') ? 'selected' : ''; ?>>Odd</option>
                <option value="Even" <?php echo ($term['term_type'] === 'Even') ? 'selected' : ''; ?>>Even</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Update Term
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
