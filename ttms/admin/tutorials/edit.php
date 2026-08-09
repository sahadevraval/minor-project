<?php
// =====================================================
// TUTORIALS — Edit Tutorial
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Edit Tutorial";
$error = '';

$tutorial_id = intval($_GET['id'] ?? 0);

if ($tutorial_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid tutorial ID.';
    header("Location: list.php");
    exit();
}

// Fetch current tutorial data
$stmt = mysqli_prepare($conn, "SELECT * FROM tutorials WHERE tutorial_id = ?");
mysqli_stmt_bind_param($stmt, "i", $tutorial_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tutorial = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$tutorial) {
    $_SESSION['error_msg'] = 'Tutorial not found.';
    header("Location: list.php");
    exit();
}

// Fetch available classes
$classes_query = "SELECT c.class_id, c.semester, c.class_name, t.term_name 
                 FROM classes c
                 JOIN terms t ON c.term_id = t.term_id
                 ORDER BY t.term_name ASC, c.semester ASC, c.class_name ASC";
$classes_result = mysqli_query($conn, $classes_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $class_id = intval($_POST['class_id'] ?? 0);
    $tutorial_name = trim($_POST['tutorial_name'] ?? '');

    if ($class_id <= 0 || empty($tutorial_name)) {
        $error = 'Please select a class and enter a tutorial name.';
    } else {
        // Duplicate check excluding current tutorial_id
        $check_stmt = mysqli_prepare($conn, "SELECT tutorial_id FROM tutorials WHERE class_id = ? AND tutorial_name = ? AND tutorial_id != ?");
        mysqli_stmt_bind_param($check_stmt, "isi", $class_id, $tutorial_name, $tutorial_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Tutorial already exists for the selected Class. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            try {
                $stmt = mysqli_prepare($conn, "UPDATE tutorials SET class_id = ?, tutorial_name = ? WHERE tutorial_id = ?");
                mysqli_stmt_bind_param($stmt, "isi", $class_id, $tutorial_name, $tutorial_id);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Tutorial updated successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Tutorial already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to update tutorial. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Tutorial already exists. Please enter a different value.';
            }
        }
    }

    $tutorial['class_id'] = $class_id;
    $tutorial['tutorial_name'] = $tutorial_name;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-pencil me-2"></i>Edit Tutorial</h2>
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
            <label for="class_id" class="form-label">Select Class (Term — Semester — Class) <span class="text-danger">*</span></label>
            <select class="form-select" id="class_id" name="class_id" required>
                <option value="">-- Select Existing Class --</option>
                <?php
                mysqli_data_seek($classes_result, 0);
                while ($cls = mysqli_fetch_assoc($classes_result)):
                ?>
                <option value="<?php echo $cls['class_id']; ?>"
                    <?php echo (intval($tutorial['class_id']) === intval($cls['class_id'])) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cls['term_name'] . ' — Sem ' . $cls['semester'] . ' — Class ' . $cls['class_name']); ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="tutorial_name" class="form-label">Tutorial Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="tutorial_name" name="tutorial_name"
                   value="<?php echo htmlspecialchars($tutorial['tutorial_name']); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Update Tutorial
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
