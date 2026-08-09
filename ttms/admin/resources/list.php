<?php
// =====================================================
// RESOURCES — List All Resources
// =====================================================

require_once '../../includes/auth_check.php';
require_once '../../config/db.php';

$page_title = "Resource Management";

$query = "SELECT * FROM resources ORDER BY resource_name ASC";
$result = mysqli_query($conn, $query);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div class="page-header">
    <h2><i class="bi bi-building me-2"></i>Resource Management</h2>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Add New Resource
    </a>
</div>

<div class="mb-3">
    <input type="text" class="form-control" style="max-width: 300px; border-radius: 8px;"
           placeholder="Search resources..." onkeyup="searchTable('resourcesTable', this.value)">
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table" id="resourcesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Resource Name</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Status</th>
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
                    <td><strong><?php echo htmlspecialchars($row['resource_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['resource_type']); ?></td>
                    <td><?php echo $row['capacity'] ? htmlspecialchars($row['capacity']) : '-'; ?></td>
                    <td>
                        <span class="badge-<?php echo $row['status'] === 'Available' ? 'available' : 'unavailable'; ?>">
                            <?php echo htmlspecialchars($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['resource_id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button onclick="confirmDelete('delete.php?id=<?php echo $row['resource_id']; ?>')"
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
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-building-x"></i>
                            <p>No resources found. Click "Add New Resource" to get started.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
