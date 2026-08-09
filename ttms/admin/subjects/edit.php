<?php
// =====================================================
// SUBJECTS — Edit Subject
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Edit Subject";
$error = '';

$subject_id = intval($_GET['id'] ?? 0);

if ($subject_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid subject ID.';
    header("Location: list.php");
    exit();
}

// Fetch current subject data
$stmt = mysqli_prepare($conn, "SELECT * FROM subjects WHERE subject_id = ?");
mysqli_stmt_bind_param($stmt, "i", $subject_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$subject = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$subject) {
    $_SESSION['error_msg'] = 'Subject not found.';
    header("Location: list.php");
    exit();
}

// Fetch data for dropdowns
$branches = mysqli_query($conn, "SELECT branch_id, branch_name, branch_code FROM branches ORDER BY branch_name");
$terms = mysqli_query($conn, "SELECT term_id, term_name, term_type FROM terms ORDER BY term_name ASC");

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $subject_name = trim($_POST['subject_name'] ?? '');
    $subject_initial = strtoupper(trim($_POST['subject_initial'] ?? ''));
    $subject_code = strtoupper(trim($_POST['subject_code'] ?? ''));
    $branch_id = intval($_POST['branch_id'] ?? 0);
    $term_id = intval($_POST['term_id'] ?? 0);

    if (empty($subject_name) || empty($subject_initial) || empty($subject_code) || $branch_id <= 0 || $term_id <= 0) {
        $error = 'Subject name, initial, code, branch, and term are required.';
    } else {
        // Duplicate check excluding current subject_id
        $check_stmt = mysqli_prepare($conn, "SELECT subject_id FROM subjects WHERE branch_id = ? AND term_id = ? AND (subject_code = ? OR subject_initial = ?) AND subject_id != ?");
        mysqli_stmt_bind_param($check_stmt, "iissi", $branch_id, $term_id, $subject_code, $subject_initial, $subject_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'A Subject with this Code or Subject Initial already exists for the selected Branch and Term. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            try {
                $stmt = mysqli_prepare($conn, "UPDATE subjects SET subject_name = ?, subject_initial = ?, subject_code = ?, branch_id = ?, term_id = ? WHERE subject_id = ?");
                mysqli_stmt_bind_param($stmt, "sssiii", $subject_name, $subject_initial, $subject_code, $branch_id, $term_id, $subject_id);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Subject updated successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Subject Code or Initial already exists for this branch and term.';
                    } else {
                        $error = 'Failed to update subject. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Subject Code or Initial already exists for this branch and term.';
            }
        }
    }

    // Keep submitted values
    $subject['subject_name'] = $subject_name;
    $subject['subject_initial'] = $subject_initial;
    $subject['subject_code'] = $subject_code;
    $subject['branch_id'] = $branch_id;
    $subject['term_id'] = $term_id;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-pencil me-2"></i>Edit Subject</h2>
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
            <label for="subject_name" class="form-label">Subject Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="subject_name" name="subject_name"
                   value="<?php echo htmlspecialchars($subject['subject_name']); ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="subject_initial" class="form-label">Subject Initial <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="subject_initial" name="subject_initial"
                       value="<?php echo htmlspecialchars($subject['subject_initial'] ?? ''); ?>" maxlength="20" required
                       style="text-transform: uppercase;">
            </div>

            <div class="col-md-6 mb-3">
                <label for="subject_code" class="form-label">Subject Code <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="subject_code" name="subject_code"
                       value="<?php echo htmlspecialchars($subject['subject_code']); ?>" maxlength="20" required
                       style="text-transform: uppercase;">
            </div>
        </div>

        <div class="mb-3">
            <label for="branch_id" class="form-label">Branch <span class="text-danger">*</span></label>
            <select class="form-select" id="branch_id" name="branch_id" required>
                <option value="">-- Select Branch --</option>
                <?php
                mysqli_data_seek($branches, 0);
                while ($b = mysqli_fetch_assoc($branches)):
                ?>
                <option value="<?php echo $b['branch_id']; ?>"
                    <?php echo (intval($subject['branch_id']) === $b['branch_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($b['branch_name'] . ' (' . $b['branch_code'] . ')'); ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="term_id" class="form-label">Term <span class="text-danger">*</span></label>
            <select class="form-select" id="term_id" name="term_id" required>
                <option value="">-- Select Term --</option>
                <?php
                mysqli_data_seek($terms, 0);
                while ($t = mysqli_fetch_assoc($terms)):
                ?>
                <option value="<?php echo $t['term_id']; ?>"
                    <?php echo (intval($subject['term_id']) === intval($t['term_id'])) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($t['term_name'] . ' (' . $t['term_type'] . ')'); ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Update Subject
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
