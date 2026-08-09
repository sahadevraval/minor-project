<?php
// =====================================================
// BRANCHES — List All Branches
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Branch Management";

$query = "SELECT * FROM branches ORDER BY branch_code ASC";
$result = mysqli_query($conn, $query);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-diagram-3 me-2"></i>Branch Management</h2>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Add New Branch
    </a>
</div>

<div class="mb-3">
    <input type="text" class="form-control" style="max-width: 300px; border-radius: 8px;"
           placeholder="Search branches..." onkeyup="searchTable('branchesTable', this.value)">
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table" id="branchesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Branch Name</th>
                    <th>Short Name</th>
                    <th>Branch Code</th>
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
                    <td><strong><?php echo htmlspecialchars($row['branch_name']); ?></strong></td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['branch_short_name'] ?? '-'); ?></span></td>
                    <td><span class="badge bg-primary"><?php echo htmlspecialchars($row['branch_code']); ?></span></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['branch_id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button onclick="confirmDelete('delete.php?id=<?php echo $row['branch_id']; ?>')"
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
                            <i class="bi bi-diagram-3"></i>
                            <p>No branches found. Click "Add New Branch" to get started.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
