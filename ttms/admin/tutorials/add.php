<?php
// =====================================================
// TUTORIALS — Add New Tutorial
// =====================================================
// Business Rule: Enabled only when at least one Class exists.
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Add New Tutorial";
$error = '';

$selected_term_id = intval($_POST['term_id'] ?? $_GET['term_id'] ?? 0);
$selected_semester = intval($_POST['semester'] ?? $_GET['semester'] ?? 0);

$terms = mysqli_query($conn, "SELECT term_id, term_name, term_type FROM terms ORDER BY term_name ASC");

$classes_result = false;
$total_classes = 0;
if ($selected_term_id > 0 && $selected_semester >= 1 && $selected_semester <= 6) {
    $classes_stmt = mysqli_prepare($conn, "SELECT c.class_id, c.term_id, c.semester, c.class_name, t.term_name, t.term_type
                                          FROM classes c
                                          JOIN terms t ON c.term_id = t.term_id
                                          WHERE c.term_id = ? AND c.semester = ?
                                          ORDER BY c.class_name ASC");
    mysqli_stmt_bind_param($classes_stmt, "ii", $selected_term_id, $selected_semester);
    mysqli_stmt_execute($classes_stmt);
    $classes_result = mysqli_stmt_get_result($classes_stmt);
    $total_classes = mysqli_num_rows($classes_result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $class_id = intval($_POST['class_id'] ?? 0);
    $tutorial_name = trim($_POST['tutorial_name'] ?? '');

    if ($selected_term_id <= 0 || $selected_semester < 1 || $selected_semester > 6) {
        $error = 'Please select a term and semester first.';
    } elseif ($total_classes == 0) {
        $error = 'Please add a Class for the selected Term and Semester before creating a Tutorial.';
    } elseif ($class_id <= 0 || empty($tutorial_name)) {
        $error = 'Please select a class and enter a tutorial name.';
    } else {
        $class_stmt = mysqli_prepare($conn, "SELECT class_id FROM classes WHERE class_id = ? AND term_id = ? AND semester = ?");
        mysqli_stmt_bind_param($class_stmt, "iii", $class_id, $selected_term_id, $selected_semester);
        mysqli_stmt_execute($class_stmt);
        mysqli_stmt_store_result($class_stmt);

        if (mysqli_stmt_num_rows($class_stmt) === 0) {
            $error = 'Please select a valid class for the selected Term and Semester.';
            mysqli_stmt_close($class_stmt);
        } else {
            mysqli_stmt_close($class_stmt);

        // Backend duplicate validation: check combination of (class_id, tutorial_name)
        $check_stmt = mysqli_prepare($conn, "SELECT tutorial_id FROM tutorials WHERE class_id = ? AND tutorial_name = ?");
        mysqli_stmt_bind_param($check_stmt, "is", $class_id, $tutorial_name);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Tutorial already exists for the selected Class. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            try {
                $stmt = mysqli_prepare($conn, "INSERT INTO tutorials (class_id, tutorial_name) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, "is", $class_id, $tutorial_name);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Tutorial added successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Tutorial already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to add tutorial. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Tutorial already exists. Please enter a different value.';
            }
        }
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-plus-circle me-2"></i>Add New Tutorial</h2>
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

<!-- Check if Class exists requirement -->
<div class="form-card mb-3">
    <form method="GET" action="">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="term_id" class="form-label">Term <span class="text-danger">*</span></label>
                <select class="form-select" id="term_id" name="term_id" required>
                    <option value="">-- Select Term --</option>
                    <?php
                    mysqli_data_seek($terms, 0);
                    while ($t = mysqli_fetch_assoc($terms)):
                    ?>
                    <option value="<?php echo $t['term_id']; ?>"
                        <?php echo ($selected_term_id === intval($t['term_id'])) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($t['term_name'] . ' (' . $t['term_type'] . ')'); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                <select class="form-select" id="semester" name="semester" required>
                    <option value="">-- Select Semester --</option>
                    <?php for ($s = 1; $s <= 6; $s++): ?>
                    <option value="<?php echo $s; ?>" <?php echo ($selected_semester === $s) ? 'selected' : ''; ?>>
                        Semester <?php echo $s; ?>
                    </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-outline-primary">
            <i class="bi bi-funnel me-1"></i> Find Classes
        </button>
    </form>
</div>

<?php if ($selected_term_id <= 0 || $selected_semester < 1 || $selected_semester > 6): ?>
    <div class="alert alert-info" style="max-width: 700px;">
        Select a Term and Semester to enable the Add Tutorial form.
    </div>
<?php elseif ($total_classes == 0): ?>
    <div class="alert alert-warning p-4 border-warning" style="max-width: 700px; border-radius: 12px;">
        <h5 class="alert-heading text-warning-emphasis fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please Add a Class First</h5>
        <p class="mb-3">Tutorials can only be assigned to an existing Class. No Class exists for the selected Term and Semester.</p>
        <a href="/ttms/admin/classes/add.php" class="btn btn-warning text-dark font-weight-bold">
            <i class="bi bi-plus-circle me-1"></i> Go to Add Class
        </a>
    </div>
<?php else: ?>
    <div class="form-card">
        <form method="POST" action="">
            <input type="hidden" name="term_id" value="<?php echo $selected_term_id; ?>">
            <input type="hidden" name="semester" value="<?php echo $selected_semester; ?>">
            <!-- Class Selection Dropdown -->
            <div class="mb-3">
                <label for="class_id" class="form-label">Select Class (Term — Semester — Class) <span class="text-danger">*</span></label>
                <select class="form-select" id="class_id" name="class_id" required>
                    <option value="">-- Select Existing Class --</option>
                    <?php
                    mysqli_data_seek($classes_result, 0);
                    while ($cls = mysqli_fetch_assoc($classes_result)):
                    ?>
                    <option value="<?php echo $cls['class_id']; ?>"
                        <?php echo (intval($_POST['class_id'] ?? 0) === intval($cls['class_id'])) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cls['term_name'] . ' — Sem ' . $cls['semester'] . ' — Class ' . $cls['class_name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
                <div class="form-text">Only classes that already exist in the system are listed here.</div>
            </div>

            <!-- Tutorial Name -->
            <div class="mb-3">
                <label for="tutorial_name" class="form-label">Tutorial Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="tutorial_name" name="tutorial_name"
                       placeholder="e.g., Tut 1, Tut 2, Tutorial A"
                       value="<?php echo htmlspecialchars($_POST['tutorial_name'] ?? ''); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-circle me-1"></i> Add Tutorial
            </button>
        </form>
    </div>
<?php endif; ?>

<?php require_once '../../includes/footer.php'; ?>
