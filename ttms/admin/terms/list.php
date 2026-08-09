<?php
// =====================================================
// TERMS — List All Terms
// =====================================================
// Shows a table of all terms with Edit/Delete actions.
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Term Management";

// Fetch all terms from the database
$query = "SELECT * FROM terms ORDER BY term_name ASC";
$result = mysqli_query($conn, $query);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-calendar3 me-2"></i>Term Management</h2>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Add New Term
    </a>
</div>

<!-- Search Box -->
<div class="mb-3">
    <input type="text" class="form-control" style="max-width: 300px; border-radius: 8px;"
           placeholder="Search terms..." onkeyup="searchTable('termsTable', this.value)">
</div>

<!-- Terms Table -->
<div class="table-card">
    <div class="table-responsive">
        <table class="table" id="termsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Term Name</th>
                    <th>Term Type</th>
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
                    <td><strong><?php echo htmlspecialchars($row['term_name']); ?></strong></td>
                    <td><span class="badge <?php echo $row['term_type'] === 'Odd' ? 'bg-primary' : 'bg-info'; ?>"><?php echo htmlspecialchars($row['term_type']); ?></span></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['term_id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button onclick="confirmDelete('delete.php?id=<?php echo $row['term_id']; ?>')"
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
                            <i class="bi bi-calendar-x"></i>
                            <p>No terms found. Click "Add New Term" to get started.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
