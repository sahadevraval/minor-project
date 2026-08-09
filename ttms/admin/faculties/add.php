<?php
// =====================================================
// FACULTIES — Add New Faculty
// =====================================================
// Faculty Name is displayed first, followed by Faculty Initial.
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Add New Faculty";
$error = '';

// Fetch all branches for the dropdown
$branches = mysqli_query($conn, "SELECT branch_id, branch_name, branch_code FROM branches ORDER BY branch_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $faculty_name = trim($_POST['faculty_name'] ?? '');
    $faculty_initial = strtoupper(trim($_POST['faculty_initial'] ?? ''));
    $branch_id = intval($_POST['branch_id'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Validation
    if (empty($faculty_name) || empty($faculty_initial) || $branch_id <= 0) {
        $error = 'Faculty name, initial, and branch are required.';
    } else {
        // Backend duplicate validation: check if faculty_initial exists
        $check_stmt = mysqli_prepare($conn, "SELECT faculty_id FROM faculties WHERE faculty_initial = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $faculty_initial);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Faculty Initial already exists. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            // Make email and phone NULL if empty
            $email_val = !empty($email) ? $email : null;
            $phone_val = !empty($phone) ? $phone : null;

            try {
                $stmt = mysqli_prepare($conn, "INSERT INTO faculties (faculty_initial, faculty_name, branch_id, email, phone) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssiss", $faculty_initial, $faculty_name, $branch_id, $email_val, $phone_val);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Faculty added successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Faculty Initial already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to add faculty. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Faculty Initial already exists. Please enter a different value.';
            }
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-plus-circle me-2"></i>Add New Faculty</h2>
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
                       placeholder="e.g., Prof. K.M. Mehta"
                       value="<?php echo htmlspecialchars($_POST['faculty_name'] ?? ''); ?>" required>
            </div>

            <!-- Faculty Initial Second -->
            <div class="col-md-6 mb-3">
                <label for="faculty_initial" class="form-label">Faculty Initial <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="faculty_initial" name="faculty_initial"
                       placeholder="e.g., KMM, MCT" maxlength="10"
                       value="<?php echo htmlspecialchars($_POST['faculty_initial'] ?? ''); ?>" required
                       style="text-transform: uppercase;">
                <div class="form-text">Unique initial/abbreviation for the faculty member.</div>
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
                    <?php echo (intval($_POST['branch_id'] ?? 0) === $b['branch_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($b['branch_name'] . ' (' . $b['branch_code'] . ')'); ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       placeholder="e.g., faculty@kdpoly.ac.in"
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="tel" class="form-control" id="phone" name="phone"
                       placeholder="e.g., 9876543210"
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Add Faculty
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
