<?php
// =====================================================
// DASHBOARD — Main admin panel page
// =====================================================
// Shows summary cards with total counts for each module:
// Terms, Resources, Branches, Faculties, Subjects.
// =====================================================

// Check if user is logged in
require_once '../includes/auth_check.php';

// Connect to database
require_once '../config/db.php';

// Set the page title (used in header.php)
$page_title = "Dashboard";

// --- Count records from each table ---
// We run a COUNT(*) query on each table to get totals

$term_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM terms"))['count'];
$resource_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM resources"))['count'];
$branch_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM branches"))['count'];
$faculty_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM faculties"))['count'];
$subject_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM subjects"))['count'];

// Include header and sidebar
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- Dashboard Content -->
<div class="page-header">
    <h2><i class="bi bi-speedometer2 me-2"></i>Dashboard</h2>
    <span class="text-muted">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
</div>

<!-- Summary Cards Row -->
<div class="row g-4 mb-4">

    <!-- Terms Card -->
    <div class="col-sm-6 col-lg-4 col-xl">
        <div class="stat-card card-blue">
            <div class="stat-icon">
                <i class="bi bi-calendar3"></i>
            </div>
            <div class="stat-number"><?php echo $term_count; ?></div>
            <div class="stat-label">Total Terms</div>
        </div>
    </div>

    <!-- Resources Card -->
    <div class="col-sm-6 col-lg-4 col-xl">
        <div class="stat-card card-green">
            <div class="stat-icon">
                <i class="bi bi-building"></i>
            </div>
            <div class="stat-number"><?php echo $resource_count; ?></div>
            <div class="stat-label">Total Resources</div>
        </div>
    </div>

    <!-- Branches Card -->
    <div class="col-sm-6 col-lg-4 col-xl">
        <div class="stat-card card-purple">
            <div class="stat-icon">
                <i class="bi bi-diagram-3"></i>
            </div>
            <div class="stat-number"><?php echo $branch_count; ?></div>
            <div class="stat-label">Total Branches</div>
        </div>
    </div>

    <!-- Faculties Card -->
    <div class="col-sm-6 col-lg-4 col-xl">
        <div class="stat-card card-orange">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-number"><?php echo $faculty_count; ?></div>
            <div class="stat-label">Total Faculties</div>
        </div>
    </div>

    <!-- Subjects Card -->
    <div class="col-sm-6 col-lg-4 col-xl">
        <div class="stat-card card-pink">
            <div class="stat-icon">
                <i class="bi bi-book"></i>
            </div>
            <div class="stat-number"><?php echo $subject_count; ?></div>
            <div class="stat-label">Total Subjects</div>
        </div>
    </div>

</div>

<!-- Quick Info Section -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="table-card">
            <div class="p-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-people me-2"></i>Recent Faculty</h6>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Initial</th>
                            <th>Name</th>
                            <th>Branch</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Get latest 5 faculty members with branch code
                        $faculty_query = "SELECT f.faculty_initial, f.faculty_name, b.branch_code
                                          FROM faculties f
                                          JOIN branches b ON f.branch_id = b.branch_id
                                          ORDER BY f.created_at DESC LIMIT 5";
                        $faculty_result = mysqli_query($conn, $faculty_query);

                        if (mysqli_num_rows($faculty_result) > 0):
                            while ($fac = mysqli_fetch_assoc($faculty_result)):
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($fac['faculty_initial']); ?></strong></td>
                            <td><?php echo htmlspecialchars($fac['faculty_name']); ?></td>
                            <td><?php echo htmlspecialchars($fac['branch_code']); ?></td>
                        </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">No faculty added yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="table-card">
            <div class="p-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-building me-2"></i>Resources Overview</h6>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Get latest 5 resources
                        $res_query = "SELECT resource_name, resource_type, status FROM resources ORDER BY created_at DESC LIMIT 5";
                        $res_result = mysqli_query($conn, $res_query);

                        if (mysqli_num_rows($res_result) > 0):
                            while ($res = mysqli_fetch_assoc($res_result)):
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($res['resource_name']); ?></td>
                            <td><?php echo htmlspecialchars($res['resource_type']); ?></td>
                            <td>
                                <span class="badge-<?php echo $res['status'] === 'Available' ? 'available' : 'unavailable'; ?>">
                                    <?php echo htmlspecialchars($res['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">No resources added yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer (closes HTML, loads JS)
require_once '../includes/footer.php';
?>
