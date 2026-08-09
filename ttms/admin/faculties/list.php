<?php
// =====================================================
// FACULTIES — List All Faculty Members
// =====================================================
// Shows faculty with their branch (using JOIN query).
// Faculty Name is displayed before Faculty Initial.
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Faculty Management";

// JOIN query to get branch name along with faculty data
$query = "SELECT f.*, b.branch_name, b.branch_code
          FROM faculties f
          JOIN branches b ON f.branch_id = b.branch_id
          ORDER BY f.faculty_name ASC";
$result = mysqli_query($conn, $query);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-people me-2"></i>Faculty Management</h2>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Add New Faculty
    </a>
</div>

<div class="mb-3">
    <input type="text" class="form-control" style="max-width: 300px; border-radius: 8px;"
           placeholder="Search faculty..." onkeyup="searchTable('facultyTable', this.value)">
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table" id="facultyTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Faculty Name</th>
                    <th>Faculty Initial</th>
                    <th>Branch</th>
                    <th>Email</th>
                    <th>Phone</th>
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
                    <td><strong><?php echo htmlspecialchars($row['faculty_name']); ?></strong></td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['faculty_initial']); ?></span></td>
                    <td>
                        <span class="badge bg-primary"><?php echo htmlspecialchars($row['branch_code']); ?></span>
                        <?php echo htmlspecialchars($row['branch_name']); ?>
                    </td>
                    <td><?php echo $row['email'] ? htmlspecialchars($row['email']) : '-'; ?></td>
                    <td><?php echo $row['phone'] ? htmlspecialchars($row['phone']) : '-'; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['faculty_id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button onclick="confirmDelete('delete.php?id=<?php echo $row['faculty_id']; ?>')"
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
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <p>No faculty members found. Click "Add New Faculty" to get started.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
