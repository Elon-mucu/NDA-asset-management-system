<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=2");
    exit();
}

$role = $_SESSION['role'];

switch ($role) {
    case 'admin':
        header("Location: admin/index.php");
        break;
    case 'it_support':
        header("Location: it_support/index.php");
        break;
    case 'employee':
        header("Location: employee/index.php");
        break;
    default:
        header("Location: logout.php");
        break;
}
exit();
?>