<?php
include '../config/session_config.php';
include '../config/koneksi.php';
include __DIR__ . '/../helpers/login.php';

session_unset();
session_destroy();
session_start();

if (isset($_POST['login_admin'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Admin uses plain password comparison (no hashing)
    $data = process_login($conn, 'admin', 'username', $username, $password, 'login_admin.php', false);

    // Set session on success
    $_SESSION['status'] = "login";
    $_SESSION['admin_username'] = $data['username'];
    $_SESSION['admin_role'] = true;

    header("Location: index.php");
    exit();
} else {
    header("Location: login_admin.php");
    exit();
}
?>
