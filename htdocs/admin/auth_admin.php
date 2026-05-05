<?php
include '../config/session_config.php';
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    destroy_session(); // Clean up
    header("Location: login_admin.php");
    exit();
}
?>

