<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

switch ($role) {
    case 'admin':
        include 'admin_dashboard.php';
        break;
    case 'blogger':
        include 'blogger_dashboard.php';
        break;
    case 'client':
        include 'client_dashboard.php';
        break;
    default:
        echo "Invalid role.";
        break;
}
?>
