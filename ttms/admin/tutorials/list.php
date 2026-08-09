<?php
// =====================================================
// TUTORIALS — List All Tutorials
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Tutorial Management";

// Check total classes available
$class_count_query = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM classes");
$total_classes = mysqli_fetch_assoc($class_count_query)['cnt'] ?? 0;

// Fetch tutorials with class, term, semester info
$query = "SELECT tu.*, c.semester, c.class_name, t.term_name, t.term_type
          FROM tutorials tu
          JOIN classes c ON tu.class_id = c.class_id
          JOIN terms t ON c.term_id = t.term_id
          ORDER BY t.term_name ASC, c.semester ASC, c.class_name ASC, tu.tutorial_name ASC";
$result = mysqli_query($conn, $query);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-journal-bookmark me-2"></i>Tutorial Management</h2>
    <?php if ($total_classes > 0): ?>
        <a href="add.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add New Tutorial
        </a>
    <?php else: ?>
        <button class="btn btn-secondary" disabled title="Please add a Class first">
            <i class="bi bi-plus-circle me-1"></i> Add New Tutorial (Disabled)
        </button>
    <?php endif; ?>
</div>

<?php if ($total_classes == 0): ?>
    <div class="alert alert-warning d-flex align-items-center" role="alert" style="max-width: 700px;">
        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
        <div>
            <strong>No Class found!</strong> Please <a href="/ttms/admin/classes/add.php" class="alert-link">add a Class first</a> before adding Tutorials.
        </div>
    </div>
<?php endif; ?>

<!-- Search Box -->
<div class="mb-3">
    <input type="text" class="form-control" style="max-width: 300px; border-radius: 8px;"
           placeholder="Search tutorials..." onkeyup="searchTable('tutorialsTable', this.value)">
</div>

<!-- Tutorials Table -->
<div class="table-card">
    <div class="table-responsive">
        <table class="table" id="tutorialsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Class (Term — Sem — Class)</th>
                    <th>Tutorial Name</th>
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
                    <td><strong><?php echo htmlspecialchars($row['term_name'] . ' — Sem ' . $row['semester'] . ' — Class ' . $row['class_name']); ?></strong></td>
                    <td><span class="badge bg-warning text-dark"><?php echo htmlspecialchars($row['tutorial_name']); ?></span></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['tutorial_id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button onclick="confirmDelete('delete.php?id=<?php echo $row['tutorial_id']; ?>')"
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
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="bi bi-journal-x"></i>
                            <p>No tutorials found. <?php echo $total_classes > 0 ? 'Click "Add New Tutorial" to get started.' : 'Please add a Class first.'; ?></p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
