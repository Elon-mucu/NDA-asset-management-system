 <?php
session_start();

// Log the logout activity before destroying session
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    require_once 'includes/config.php';
    require_once 'includes/log_functions.php';
    logActivity($conn, "Logged out", 'LOGOUT', 'session', $_SESSION['user_id'], "User logged out");
}

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page with logout message
header("Location: index.php?success=logout");
exit();
?>