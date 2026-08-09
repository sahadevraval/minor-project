<?php
// =====================================================
// RESOURCES — Add New Resource
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Add New Resource";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $resource_name = trim($_POST['resource_name'] ?? '');
    $resource_type = trim($_POST['resource_type'] ?? '');
    $capacity = trim($_POST['capacity'] ?? '');
    $status = trim($_POST['status'] ?? 'Available');

    // Server-side validation
    if (empty($resource_name) || empty($resource_type)) {
        $error = 'Resource name and type are required.';
    } else {
        // Backend duplicate validation: check resource_name
        $check_stmt = mysqli_prepare($conn, "SELECT resource_id FROM resources WHERE resource_name = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $resource_name);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Resource Name already exists. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            $capacity_val = !empty($capacity) ? intval($capacity) : null;

            try {
                $stmt = mysqli_prepare($conn, "INSERT INTO resources (resource_name, resource_type, capacity, status) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssis", $resource_name, $resource_type, $capacity_val, $status);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Resource added successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Resource Name already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to add resource. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Resource Name already exists. Please enter a different value.';
            }
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-plus-circle me-2"></i>Add New Resource</h2>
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
            <label for="resource_name" class="form-label">Resource Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="resource_name" name="resource_name"
                   placeholder="e.g., Classroom A1, Computer Lab 1"
                   value="<?php echo htmlspecialchars($_POST['resource_name'] ?? ''); ?>" required>
        </div>

        <div class="mb-3">
            <label for="resource_type" class="form-label">Resource Type <span class="text-danger">*</span></label>
            <select class="form-select" id="resource_type" name="resource_type" required>
                <option value="">-- Select Type --</option>
                <option value="Classroom" <?php echo (($_POST['resource_type'] ?? '') === 'Classroom') ? 'selected' : ''; ?>>Classroom</option>
                <option value="Lab" <?php echo (($_POST['resource_type'] ?? '') === 'Lab') ? 'selected' : ''; ?>>Lab</option>
                <option value="PC" <?php echo (($_POST['resource_type'] ?? '') === 'PC') ? 'selected' : ''; ?>>PC</option>
                <option value="Other" <?php echo (($_POST['resource_type'] ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="capacity" class="form-label">Capacity</label>
            <input type="number" class="form-control" id="capacity" name="capacity"
                   placeholder="e.g., 30, 60 (optional)"
                   value="<?php echo htmlspecialchars($_POST['capacity'] ?? ''); ?>" min="1">
            <div class="form-text">Number of seats or stations. Leave blank if not applicable.</div>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="Available" <?php echo (($_POST['status'] ?? 'Available') === 'Available') ? 'selected' : ''; ?>>Available</option>
                <option value="Unavailable" <?php echo (($_POST['status'] ?? '') === 'Unavailable') ? 'selected' : ''; ?>>Unavailable</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Add Resource
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
