<?php
// =====================================================
// SUBJECTS — List All Subjects (with Term Filter)
// =====================================================
// Shows subjects with their branch, term, and faculty.
// Supports filtering by term using a dropdown.
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Subject Management";

// Get filter value from URL (if set)
$filter_term = intval($_GET['term_id'] ?? 0);

// Build the query with a prepared statement
$query = "SELECT s.*, b.branch_name, b.branch_code, b.branch_short_name, t.term_name, t.term_type,
                 f.faculty_initial, f.faculty_name
          FROM subjects s
          JOIN branches b ON s.branch_id = b.branch_id
          JOIN terms t ON s.term_id = t.term_id
          LEFT JOIN faculties f ON s.faculty_id = f.faculty_id";

if ($filter_term > 0) {
    $query .= " WHERE s.term_id = ?";
}

$query .= " ORDER BY t.term_name ASC, s.subject_name ASC";

$stmt = mysqli_prepare($conn, $query);
if ($filter_term > 0) {
    mysqli_stmt_bind_param($stmt, "i", $filter_term);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Fetch all terms for the filter dropdown
$terms = mysqli_query($conn, "SELECT term_id, term_name, term_type FROM terms ORDER BY term_name ASC");

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-book me-2"></i>Subject Management</h2>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Add New Subject
    </a>
</div>

<!-- Filter Bar — Filter by Term -->
<div class="filter-bar">
    <label for="termFilter"><i class="bi bi-funnel me-1"></i> Filter by Term:</label>
    <form method="GET" action="" class="d-flex align-items-center gap-2" style="flex: 1;">
        <select class="form-select" id="termFilter" name="term_id" onchange="this.form.submit()">
            <option value="0">All Terms</option>
            <?php
            mysqli_data_seek($terms, 0);
            while ($t = mysqli_fetch_assoc($terms)):
            ?>
            <option value="<?php echo $t['term_id']; ?>"
                <?php echo ($filter_term === intval($t['term_id'])) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($t['term_name'] . ' (' . $t['term_type'] . ')'); ?>
            </option>
            <?php endwhile; ?>
        </select>
    </form>
    <input type="text" class="form-control" style="max-width: 250px; border-radius: 8px;"
           placeholder="Search subjects..." onkeyup="searchTable('subjectsTable', this.value)">
</div>

<!-- Subjects Table -->
<div class="table-card">
    <div class="table-responsive">
        <table class="table" id="subjectsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject Name</th>
                    <th>Initial</th>
                    <th>Code</th>
                    <th>Branch</th>
                    <th>Term</th>
                    <th>Faculty</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0):
                    $count = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?php echo $count++; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['subject_name']); ?></strong></td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['subject_initial'] ?? '-'); ?></span></td>
                    <td><code><?php echo htmlspecialchars($row['subject_code']); ?></code></td>
                    <td>
                        <span class="badge bg-primary"><?php echo htmlspecialchars($row['branch_code']); ?></span>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($row['term_name'] . ' (' . $row['term_type'] . ')'); ?>
                    </td>
                    <td>
                        <?php if ($row['faculty_initial']): ?>
                            <strong><?php echo htmlspecialchars($row['faculty_initial']); ?></strong>
                            <small class="text-muted d-block"><?php echo htmlspecialchars($row['faculty_name']); ?></small>
                        <?php else: ?>
                            <span class="text-muted">Not Assigned</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['subject_id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button onclick="confirmDelete('delete.php?id=<?php echo $row['subject_id']; ?>')"
                                class="btn btn-sm btn-outline-danger btn-action">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </td>
                </tr>
                <?php
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-book"></i>
                            <p>No subjects found. <?php echo $filter_term > 0 ? 'Try changing the filter or ' : ''; ?>Click "Add New Subject" to get started.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
