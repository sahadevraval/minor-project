<?php
// =====================================================
// CLASSES — List All Classes
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Class Management";

// Fetch classes with term names
$query = "SELECT c.*, t.term_name, t.term_type 
          FROM classes c
          JOIN terms t ON c.term_id = t.term_id
          ORDER BY t.term_name ASC, c.semester ASC, c.class_name ASC";
$result = mysqli_query($conn, $query);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-door-open me-2"></i>Class Management</h2>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Add New Class
    </a>
</div>

<!-- Search Box -->
<div class="mb-3">
    <input type="text" class="form-control" style="max-width: 300px; border-radius: 8px;"
           placeholder="Search classes..." onkeyup="searchTable('classesTable', this.value)">
</div>

<!-- Classes Table -->
<div class="table-card">
    <div class="table-responsive">
        <table class="table" id="classesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Term Name</th>
                    <th>Semester</th>
                    <th>Class Name</th>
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
                    <td><strong><?php echo htmlspecialchars($row['term_name'] . ' (' . $row['term_type'] . ')'); ?></strong></td>
                    <td>Semester <?php echo htmlspecialchars($row['semester']); ?></td>
                    <td><span class="badge bg-secondary">Class <?php echo htmlspecialchars($row['class_name']); ?></span></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['class_id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button onclick="confirmDelete('delete.php?id=<?php echo $row['class_id']; ?>')"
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
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-door-closed"></i>
                            <p>No classes found. Click "Add New Class" to get started.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
