<?php
// =====================================================
// FACULTIES — Edit Faculty
// =====================================================
// Faculty Name is displayed first, followed by Faculty Initial.
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Edit Faculty";
$error = '';

$faculty_id = intval($_GET['id'] ?? 0);

if ($faculty_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid faculty ID.';
    header("Location: list.php");
    exit();
}

// Fetch current faculty data
$stmt = mysqli_prepare($conn, "SELECT * FROM faculties WHERE faculty_id = ?");
mysqli_stmt_bind_param($stmt, "i", $faculty_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$faculty = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$faculty) {
    $_SESSION['error_msg'] = 'Faculty not found.';
    header("Location: list.php");
    exit();
}

// Fetch all branches for the dropdown
$branches = mysqli_query($conn, "SELECT branch_id, branch_name, branch_code FROM branches ORDER BY branch_name");

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $faculty_name = trim($_POST['faculty_name'] ?? '');
    $faculty_initial = strtoupper(trim($_POST['faculty_initial'] ?? ''));
    $branch_id = intval($_POST['branch_id'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (empty($faculty_name) || empty($faculty_initial) || $branch_id <= 0) {
        $error = 'Faculty name, initial, and branch are required.';
    } else {
        // Duplicate check excluding current faculty_id
        $check_stmt = mysqli_prepare($conn, "SELECT faculty_id FROM faculties WHERE faculty_initial = ? AND faculty_id != ?");
        mysqli_stmt_bind_param($check_stmt, "si", $faculty_initial, $faculty_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Faculty Initial already exists. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            $email_val = !empty($email) ? $email : null;
            $phone_val = !empty($phone) ? $phone : null;

            try {
                $stmt = mysqli_prepare($conn, "UPDATE faculties SET faculty_initial = ?, faculty_name = ?, branch_id = ?, email = ?, phone = ? WHERE faculty_id = ?");
                mysqli_stmt_bind_param($stmt, "ssissi", $faculty_initial, $faculty_name, $branch_id, $email_val, $phone_val, $faculty_id);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Faculty updated successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Faculty Initial already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to update faculty. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Faculty Initial already exists. Please enter a different value.';
            }
        }
    }

    // Keep submitted values for redisplay
    $faculty['faculty_name'] = $faculty_name;
    $faculty['faculty_initial'] = $faculty_initial;
    $faculty['branch_id'] = $branch_id;
    $faculty['email'] = $email;
    $faculty['phone'] = $phone;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-pencil me-2"></i>Edit Faculty</h2>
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
        <div class="row">
            <!-- Faculty Name First -->
            <div class="col-md-6 mb-3">
                <label for="faculty_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="faculty_name" name="faculty_name"
                       value="<?php echo htmlspecialchars($faculty['faculty_name']); ?>" required>
            </div>

            <!-- Faculty Initial Second -->
            <div class="col-md-6 mb-3">
                <label for="faculty_initial" class="form-label">Faculty Initial <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="faculty_initial" name="faculty_initial"
                       value="<?php echo htmlspecialchars($faculty['faculty_initial']); ?>" maxlength="10" required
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
                    <?php echo (intval($faculty['branch_id']) === $b['branch_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($b['branch_name'] . ' (' . $b['branch_code'] . ')'); ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?php echo htmlspecialchars($faculty['email'] ?? ''); ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="tel" class="form-control" id="phone" name="phone"
                       value="<?php echo htmlspecialchars($faculty['phone'] ?? ''); ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Update Faculty
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
