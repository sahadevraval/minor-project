<?php
// =====================================================
// BRANCHES — Add New Branch
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Add New Branch";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $branch_name = trim($_POST['branch_name'] ?? '');
    $branch_short_name = strtoupper(trim($_POST['branch_short_name'] ?? ''));
    $branch_code = trim($_POST['branch_code'] ?? '');

    if (empty($branch_name) || empty($branch_short_name) || empty($branch_code)) {
        $error = 'All fields (Branch Name, Short Name, Branch Code) are required.';
    } else {
        // Backend duplicate validation: check branch_name, branch_code, or branch_short_name
        $check_stmt = mysqli_prepare($conn, "SELECT branch_id FROM branches WHERE branch_name = ? OR branch_code = ? OR branch_short_name = ?");
        mysqli_stmt_bind_param($check_stmt, "sss", $branch_name, $branch_code, $branch_short_name);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Branch Name, Short Name, or Branch Code already exists. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            try {
                $stmt = mysqli_prepare($conn, "INSERT INTO branches (branch_name, branch_short_name, branch_code) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sss", $branch_name, $branch_short_name, $branch_code);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Branch added successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Branch already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to add branch. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Branch already exists. Please enter a different value.';
            }
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-plus-circle me-2"></i>Add New Branch</h2>
    <a href="list.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="max-width: 700px;">
        <i class="bi bi-exclamation-circle me-1"></i> <?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="form-card">
    <form method="POST" action="">
        <div class="mb-3">
            <label for="branch_name" class="form-label">Branch Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="branch_name" name="branch_name"
                   placeholder="e.g., Computer Engineering"
                   value="<?php echo htmlspecialchars($_POST['branch_name'] ?? ''); ?>" required>
        </div>

        <div class="mb-3">
            <label for="branch_short_name" class="form-label">Branch Short Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="branch_short_name" name="branch_short_name"
                   placeholder="e.g., CO, ME, CE, EE" maxlength="10"
                   value="<?php echo htmlspecialchars($_POST['branch_short_name'] ?? ''); ?>" required
                   style="text-transform: uppercase;">
            <div class="form-text">Abbreviation (e.g., CO for Computer, ME for Mechanical).</div>
        </div>

        <div class="mb-3">
            <label for="branch_code" class="form-label">Branch Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="branch_code" name="branch_code"
                   placeholder="e.g., 07, 19, 06, 09" maxlength="10"
                   value="<?php echo htmlspecialchars($_POST['branch_code'] ?? ''); ?>" required>
            <div class="form-text">Numerical code (e.g., 07 for Computer, 19 for Mechanical).</div>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Add Branch
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
