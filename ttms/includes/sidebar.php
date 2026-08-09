<?php
// =====================================================
// SIDEBAR — Navigation menu for admin panel
// =====================================================
// This creates the left sidebar with links to all modules.
// The active page is highlighted based on the current URL.
// =====================================================

// Get the current page URL to highlight active menu item
$current_page = $_SERVER['REQUEST_URI'];

// Helper function: returns 'active' class if current page matches the link
function isActive($path) {
    global $current_page;
    // Check if the current URL contains the given path
    if (strpos($current_page, $path) !== false) {
        return 'active';
    }
    return '';
}
?>

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <!-- Sidebar Header / Brand -->
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <i class="bi bi-calendar2-week"></i>
            <span>TTMS</span>
        </div>
        <small class="sidebar-subtitle">K.D. Polytechnic, Patan</small>
    </div>

    <!-- Navigation Links -->
    <ul class="sidebar-nav">
        <!-- Dashboard -->
        <li class="sidebar-item">
            <a href="/ttms/admin/dashboard.php" class="sidebar-link <?php echo isActive('dashboard'); ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Section Label -->
        <li class="sidebar-label">Management</li>

        <!-- Class & Lab Management Sub-Menu -->
        <?php 
        $is_term_active = isActive('/terms/') || isActive('/classes/') || isActive('/labs/') || isActive('/tutorials/');
        ?>
        <li class="sidebar-item">
            <a href="#termSubmenu" data-bs-toggle="collapse" 
               class="sidebar-link d-flex align-items-center <?php echo $is_term_active ? 'active' : ''; ?>"
               aria-expanded="<?php echo $is_term_active ? 'true' : 'false'; ?>">
                <i class="bi bi-calendar3"></i>
                <span class="me-auto">Class & Lab Management</span>
                <i class="bi bi-chevron-down" style="font-size: 0.75rem;"></i>
            </a>
            <div class="collapse <?php echo $is_term_active ? 'show' : ''; ?>" id="termSubmenu">
                <ul class="sidebar-nav ps-3 py-1 mb-0" style="list-style: none;">
                    <li class="sidebar-item">
                        <a href="/ttms/admin/terms/list.php" class="sidebar-link <?php echo isActive('/terms/'); ?>">
                            <i class="bi bi-journal-text"></i>
                            <span>Term List</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/ttms/admin/classes/list.php" class="sidebar-link <?php echo isActive('/classes/'); ?>">
                            <i class="bi bi-door-open"></i>
                            <span>Class Management</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/ttms/admin/labs/list.php" class="sidebar-link <?php echo isActive('/labs/'); ?>">
                            <i class="bi bi-laptop"></i>
                            <span>Lab Management</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/ttms/admin/tutorials/list.php" class="sidebar-link <?php echo isActive('/tutorials/'); ?>">
                            <i class="bi bi-journal-bookmark"></i>
                            <span>Tutorial Management</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Resources -->
        <li class="sidebar-item">
            <a href="/ttms/admin/resources/list.php" class="sidebar-link <?php echo isActive('/resources/'); ?>">
                <i class="bi bi-building"></i>
                <span>Resources</span>
            </a>
        </li>

        <!-- Branches -->
        <li class="sidebar-item">
            <a href="/ttms/admin/branches/list.php" class="sidebar-link <?php echo isActive('/branches/'); ?>">
                <i class="bi bi-diagram-3"></i>
                <span>Branches</span>
            </a>
        </li>

        <!-- Faculties -->
        <li class="sidebar-item">
            <a href="/ttms/admin/faculties/list.php" class="sidebar-link <?php echo isActive('/faculties/'); ?>">
                <i class="bi bi-people"></i>
                <span>Faculties</span>
            </a>
        </li>

        <!-- Subjects -->
        <li class="sidebar-item">
            <a href="/ttms/admin/subjects/list.php" class="sidebar-link <?php echo isActive('/subjects/'); ?>">
                <i class="bi bi-book"></i>
                <span>Subjects</span>
            </a>
        </li>
    </ul>

    <!-- Sidebar Footer — Logout -->
    <div class="sidebar-footer">
        <a href="/ttms/admin/logout.php" class="sidebar-link logout-link">
            <i class="bi bi-box-arrow-left"></i>
            <span>Logout</span>
        </a>
    </div>
</nav>

<!-- Main content area (right side of sidebar) -->
<div class="main-content" id="main-content">

    <!-- Top bar -->
    <div class="topbar">
        <!-- Sidebar toggle button (for mobile/small screens) -->
        <button class="btn btn-link sidebar-toggle" id="sidebarToggle">
            <i class="bi bi-list fs-4"></i>
        </button>
        <div class="topbar-right">
            <span class="topbar-user">
                <i class="bi bi-person-circle"></i>
                <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>
            </span>
        </div>
    </div>

    <!-- Page content starts here -->
    <div class="content-wrapper">
