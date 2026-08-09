<?php
// =====================================================
// RESOURCES — Edit Resource
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Edit Resource";
$error = '';

$resource_id = intval($_GET['id'] ?? 0);

if ($resource_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid resource ID.';
    header("Location: list.php");
    exit();
}

// Fetch current resource data
$stmt = mysqli_prepare($conn, "SELECT * FROM resources WHERE resource_id = ?");
mysqli_stmt_bind_param($stmt, "i", $resource_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$resource = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$resource) {
    $_SESSION['error_msg'] = 'Resource not found.';
    header("Location: list.php");
    exit();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $resource_name = trim($_POST['resource_name'] ?? '');
    $resource_type = trim($_POST['resource_type'] ?? '');
    $capacity = trim($_POST['capacity'] ?? '');
    $status = trim($_POST['status'] ?? 'Available');

    if (empty($resource_name) || empty($resource_type)) {
        $error = 'Resource name and type are required.';
    } else {
        // Duplicate check excluding current resource_id
        $check_stmt = mysqli_prepare($conn, "SELECT resource_id FROM resources WHERE resource_name = ? AND resource_id != ?");
        mysqli_stmt_bind_param($check_stmt, "si", $resource_name, $resource_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Resource Name already exists. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            $capacity_val = !empty($capacity) ? intval($capacity) : null;

            try {
                $stmt = mysqli_prepare($conn, "UPDATE resources SET resource_name = ?, resource_type = ?, capacity = ?, status = ? WHERE resource_id = ?");
                mysqli_stmt_bind_param($stmt, "ssisi", $resource_name, $resource_type, $capacity_val, $status, $resource_id);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Resource updated successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Resource Name already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to update resource. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Resource Name already exists. Please enter a different value.';
            }
        }
    }

    // Keep submitted values
    $resource['resource_name'] = $resource_name;
    $resource['resource_type'] = $resource_type;
    $resource['capacity'] = $capacity;
    $resource['status'] = $status;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-pencil me-2"></i>Edit Resource</h2>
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
                   value="<?php echo htmlspecialchars($resource['resource_name']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="resource_type" class="form-label">Resource Type <span class="text-danger">*</span></label>
            <select class="form-select" id="resource_type" name="resource_type" required>
                <option value="">-- Select Type --</option>
                <option value="Classroom" <?php echo ($resource['resource_type'] === 'Classroom') ? 'selected' : ''; ?>>Classroom</option>
                <option value="Lab" <?php echo ($resource['resource_type'] === 'Lab') ? 'selected' : ''; ?>>Lab</option>
                <option value="PC" <?php echo ($resource['resource_type'] === 'PC') ? 'selected' : ''; ?>>PC</option>
                <option value="Other" <?php echo ($resource['resource_type'] === 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="capacity" class="form-label">Capacity</label>
            <input type="number" class="form-control" id="capacity" name="capacity"
                   value="<?php echo htmlspecialchars($resource['capacity'] ?? ''); ?>" min="1">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="Available" <?php echo ($resource['status'] === 'Available') ? 'selected' : ''; ?>>Available</option>
                <option value="Unavailable" <?php echo ($resource['status'] === 'Unavailable') ? 'selected' : ''; ?>>Unavailable</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Update Resource
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
