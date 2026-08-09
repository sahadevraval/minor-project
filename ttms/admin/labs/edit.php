<?php
// =====================================================
// LABS — Edit Lab
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Edit Lab";
$error = '';

$lab_id = intval($_GET['id'] ?? 0);

if ($lab_id <= 0) {
    $_SESSION['error_msg'] = 'Invalid lab ID.';
    header("Location: list.php");
    exit();
}

// Fetch current lab data
$stmt = mysqli_prepare($conn, "SELECT * FROM labs WHERE lab_id = ?");
mysqli_stmt_bind_param($stmt, "i", $lab_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$lab = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$lab) {
    $_SESSION['error_msg'] = 'Lab not found.';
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
    $lab_name = trim($_POST['lab_name'] ?? '');

    if ($class_id <= 0 || empty($lab_name)) {
        $error = 'Please select a class and enter a lab name.';
    } else {
        // Duplicate check excluding current lab_id
        $check_stmt = mysqli_prepare($conn, "SELECT lab_id FROM labs WHERE class_id = ? AND lab_name = ? AND lab_id != ?");
        mysqli_stmt_bind_param($check_stmt, "isi", $class_id, $lab_name, $lab_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = 'This Lab already exists for the selected Class. Please enter a different value.';
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            try {
                $stmt = mysqli_prepare($conn, "UPDATE labs SET class_id = ?, lab_name = ? WHERE lab_id = ?");
                mysqli_stmt_bind_param($stmt, "isi", $class_id, $lab_name, $lab_id);

                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_msg'] = 'Lab updated successfully!';
                    header("Location: list.php");
                    exit();
                } else {
                    if (mysqli_errno($conn) == 1062) {
                        $error = 'This Lab already exists. Please enter a different value.';
                    } else {
                        $error = 'Failed to update lab. Please try again.';
                    }
                }
                mysqli_stmt_close($stmt);
            } catch (Exception $e) {
                $error = 'This Lab already exists. Please enter a different value.';
            }
        }
    }

    $lab['class_id'] = $class_id;
    $lab['lab_name'] = $lab_name;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-pencil me-2"></i>Edit Lab</h2>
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
                    <?php echo (intval($lab['class_id']) === intval($cls['class_id'])) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cls['term_name'] . ' — Sem ' . $cls['semester'] . ' — Class ' . $cls['class_name']); ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="lab_name" class="form-label">Lab Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="lab_name" name="lab_name"
                   value="<?php echo htmlspecialchars($lab['lab_name']); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i> Update Lab
        </button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
