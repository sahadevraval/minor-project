<?php
// =====================================================
// TERMS — Add New Term
// =====================================================
// Form to create a new term.
// Validates input, checks for duplicates, and inserts into DB.
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Add New Term";
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data and trim whitespace
    $term_name = trim($_POST['term_name'] ?? '');
    $term_type = trim($_POST['term_type'] ?? '');

    // Server-side validation
    if (empty($term_name) || empty($term_type)) {
        $error = 'Term name and term type are required.';
    } elseif (!in_array($term_type, ['Odd', 'Even'])) {
        $error = 'Invalid term type selected.';
    } else {
        // Backend duplicate validation: Check if Term with same name and type already exists
        $check_stmt = mysqli_prepare($conn, "SELECT term_id FROM terms WHERE term_name = ? AND term_type = ?");
        mysqli_stmt_bind_param($check_stmt, "ss", $term_name, $term_type);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Term already exists with the selected Term Type. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            // Insert into database using prepared statement
            try {
                $stmt = mysqli_prepare($conn, "INSERT INTO terms (term_name, term_type) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, "ss", $term_name, $term_type);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Term added successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Term already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to add term. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Term already exists. Please enter a different value.';
            }
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-plus-circle me-2"></i>Add New Term</h2>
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

<!-- Add Term Form -->
<div class="form-card">
    <form method="POST" action="">
        <!-- Term Name -->
        <div class="mb-3">
            <label for="term_name" class="form-label">Term Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="term_name" name="term_name"
                   placeholder="e.g., 261, 262, 251"
                   value="<?php echo htmlspecialchars($_POST['term_name'] ?? ''); ?>" required>
            <div class="form-text">Enter the term code (e.g., 261).</div>
        </div>

        <!-- Term Type -->
        <div class="mb-3">
            <label for="term_type" class="form-label">Term Type <span class="text-danger">*</span></label>
            <select class="form-select" id="term_type" name="term_type" required>
                <option value="">-- Select Term Type --</option>
                <option value="Odd" <?php echo (($_POST['term_type'] ?? '') === 'Odd') ? 'selected' : ''; ?>>Odd</option>
                <option value="Even" <?php echo (($_POST['term_type'] ?? '') === 'Even') ? 'selected' : ''; ?>>Even</option>
            </select>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Add Term
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
