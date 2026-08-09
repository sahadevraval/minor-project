<?php
$required_role = 'faculty';
require_once '../includes/role_auth_check.php';

$page_title = "Faculty Dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> | TTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/ttms/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="content-wrapper">
    <div class="page-header">
        <h2><i class="bi bi-person-workspace me-2"></i>Faculty Dashboard</h2>
        <a href="/ttms/admin/logout.php" class="btn btn-outline-secondary">
            <i class="bi bi-box-arrow-left me-1"></i> Logout
        </a>
    </div>

    <div class="table-card p-4">
        <h5 class="mb-2">Welcome, <?php echo htmlspecialchars($_SESSION['display_name'] ?? $_SESSION['username']); ?></h5>
        <p class="text-muted mb-0">You are logged in as Faculty.</p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
