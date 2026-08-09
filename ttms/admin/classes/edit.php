<?php
// =====================================================
// CLASSES — Edit Class
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Edit Class";
$error = '';

$class_id = intval($_GET['id'] ?? 0);

if ($class_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid class ID.';
    header("Location: list.php");
    exit();
}

// Fetch current class data
$stmt = mysqli_prepare($conn, "SELECT * FROM classes WHERE class_id = ?");
mysqli_stmt_bind_param($stmt, "i", $class_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cls = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$cls) {
    $_SESSION['error_msg'] = 'Class not found.';
    header("Location: list.php");
    exit();
}

// Fetch terms dropdown
$terms = mysqli_query($conn, "SELECT term_id, term_name, term_type FROM terms ORDER BY term_name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $term_id = intval($_POST['term_id'] ?? 0);
    $semester = intval($_POST['semester'] ?? 0);
    $class_name = strtoupper(trim($_POST['class_name'] ?? ''));

    if ($term_id <= 0 || $semester < 1 || $semester > 6 || empty($class_name)) {
        $error = 'Term, semester (1 to 6), and class name are required.';
    } else {
        // Duplicate check excluding current class_id
        $check_stmt = mysqli_prepare($conn, "SELECT class_id FROM classes WHERE term_id = ? AND semester = ? AND class_name = ? AND class_id != ?");
        mysqli_stmt_bind_param($check_stmt, "iisi", $term_id, $semester, $class_name, $class_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Class already exists for the selected Term and Semester. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            try {
                $stmt = mysqli_prepare($conn, "UPDATE classes SET term_id = ?, semester = ?, class_name = ? WHERE class_id = ?");
                mysqli_stmt_bind_param($stmt, "iisi", $term_id, $semester, $class_name, $class_id);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Class updated successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Class already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to update class. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Class already exists. Please enter a different value.';
            }
        }
    }

    $cls['term_id'] = $term_id;
    $cls['semester'] = $semester;
    $cls['class_name'] = $class_name;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-pencil me-2"></i>Edit Class</h2>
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
            <label for="term_id" class="form-label">Term <span class="text-danger">*</span></label>
            <select class="form-select" id="term_id" name="term_id" required>
                <option value="">-- Select Term --</option>
                <?php
                mysqli_data_seek($terms, 0);
                while ($t = mysqli_fetch_assoc($terms)):
                ?>
                <option value="<?php echo $t['term_id']; ?>"
                    <?php echo (intval($cls['term_id']) === intval($t['term_id'])) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($t['term_name'] . ' (' . $t['term_type'] . ')'); ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
            <select class="form-select" id="semester" name="semester" required>
                <option value="">-- Select Semester (1 - 6) --</option>
                <?php for ($s = 1; $s <= 6; $s++): ?>
                <option value="<?php echo $s; ?>"
                    <?php echo (intval($cls['semester']) === $s) ? 'selected' : ''; ?>>
                    Semester <?php echo $s; ?>
                </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="class_name" class="form-label">Class Name <span class="text-danger">*</span></label>
            <select class="form-select" id="class_name" name="class_name" required>
                <option value="">-- Select Class --</option>
                <?php foreach (['A', 'B', 'C'] as $class_option): ?>
                <option value="<?php echo $class_option; ?>"
                    <?php echo ($cls['class_name'] === $class_option) ? 'selected' : ''; ?>>
                    Class <?php echo $class_option; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Update Class
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
