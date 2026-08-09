<?php
// =====================================================
// LOGIN PAGE — Role-Based Authentication
// =====================================================
// This page shows a login form. When submitted, it checks
// the username, password, and selected role against the database.
// If correct, it creates a role-specific session and redirects.
// =====================================================

// Start session (needed to store login status)
session_start();

// If already logged in, redirect to the correct dashboard
if (isset($_SESSION['user_role'])) {
    $dashboard_paths = [
        'admin' => '/ttms/admin/dashboard.php',
        'student' => '/ttms/student/dashboard.php',
        'faculty' => '/ttms/faculty/dashboard.php',
        'parent' => '/ttms/parent/dashboard.php'
    ];

    if (isset($dashboard_paths[$_SESSION['user_role']])) {
        header("Location: " . $dashboard_paths[$_SESSION['user_role']]);
        exit();
    }
}

if (isset($_SESSION['admin_id'])) {
    $_SESSION['user_role'] = 'admin';
    $_SESSION['role_id'] = $_SESSION['admin_id'];
    header("Location: /ttms/admin/dashboard.php");
    exit();
}

// Include database connection
require_once '../config/db.php';

// Variable to store error message
$error = '';

$roles = [
    'admin' => [
        'label' => 'Admin',
        'table' => 'admin_users',
        'id_column' => 'admin_id',
        'name_column' => 'username',
        'dashboard' => '/ttms/admin/dashboard.php'
    ],
    'student' => [
        'label' => 'Student',
        'table' => 'students',
        'id_column' => 'student_id',
        'name_column' => 'student_name',
        'dashboard' => '/ttms/student/dashboard.php'
    ],
    'faculty' => [
        'label' => 'Faculty',
        'table' => 'faculties',
        'id_column' => 'faculty_id',
        'name_column' => 'faculty_name',
        'dashboard' => '/ttms/faculty/dashboard.php'
    ],
    'parent' => [
        'label' => 'Parent',
        'table' => 'parents',
        'id_column' => 'parent_id',
        'name_column' => 'parent_name',
        'dashboard' => '/ttms/parent/dashboard.php'
    ]
];

$requested_login_type = $_GET['login_type'] ?? '';
$selected_role_value = isset($roles[$requested_login_type]) ? $requested_login_type : '';

function findUsernameRole($conn, $username, $roles, $selected_role) {
    foreach ($roles as $role_key => $role_config) {
        if ($role_key === $selected_role) {
            continue;
        }

        $table = $role_config['table'];
        $stmt = mysqli_prepare($conn, "SELECT username FROM `$table` WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $exists = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($exists) {
            return $role_config['label'];
        }
    }

    return null;
}

// Check if the form was submitted (POST method)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get the submitted role, username, and password
    $selected_role = trim($_POST['role'] ?? '');
    $selected_role_value = $selected_role;
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Server-side validation: check that fields are not empty
    if (empty($selected_role) || !isset($roles[$selected_role])) {
        $error = 'Please select a valid login role.';
    } elseif (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $role_config = $roles[$selected_role];
        $table = $role_config['table'];
        $id_column = $role_config['id_column'];
        $name_column = $role_config['name_column'];

        // Prepare a SQL statement to find the user by username in the selected role table
        $stmt = mysqli_prepare($conn, "SELECT `$id_column` AS user_id, username, password, `$name_column` AS display_name FROM `$table` WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);  // "s" = string type
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Check if a user with that username was found
        if ($row = mysqli_fetch_assoc($result)) {
            // Verify the password using password_verify()
            // This compares the plain text password with the hashed version in DB
            if (password_verify($password, $row['password'])) {
                // Password is correct! Create session variables
                $_SESSION['user_role'] = $selected_role;
                $_SESSION['role_id'] = $row['user_id'];
                $_SESSION['display_name'] = $row['display_name'];
                $_SESSION['username'] = $row['username'];
                $_SESSION[$selected_role . '_id'] = $row['user_id'];

                // Redirect to role dashboard
                header("Location: " . $role_config['dashboard']);
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            $actual_role = findUsernameRole($conn, $username, $roles, $selected_role);
            if ($actual_role) {
                $error = 'Wrong role selected. This account belongs to ' . $actual_role . '.';
            } else {
                $error = 'Account not found.';
            }
        }

        // Close the prepared statement
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/ttms/assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        <!-- Login Header -->
        <div class="login-header">
            <div class="login-icon">
                <i class="bi bi-calendar2-week"></i>
            </div>
            <h1>TTMS</h1>
            <p>Time Table Management System</p>
        </div>

        <!-- Show error message if login failed -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-1"></i>
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="<?php echo $selected_role_value ? '?login_type=' . urlencode($selected_role_value) : ''; ?>">
            <div class="mb-3">
                <label for="role" class="form-label">Login As</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <select class="form-select" id="role" name="role" required>
                        <option value="">Select role</option>
                        <?php foreach ($roles as $role_key => $role_config): ?>
                            <option value="<?php echo htmlspecialchars($role_key); ?>"
                                <?php echo ($selected_role_value === $role_key) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($role_config['label']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="username" name="username"
                           placeholder="Enter username" required
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Enter password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2" style="border-radius: 8px; font-weight: 600;">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
            </button>
        </form>

        <p class="text-center text-muted mt-3" style="font-size: 0.8rem;">
            K.D. Polytechnic, Patan
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
