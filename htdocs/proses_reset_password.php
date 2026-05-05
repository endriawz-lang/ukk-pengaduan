<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['reset_user'])) {
    header("Location: lupa_password.php");
    exit;
}

$username = $_SESSION['reset_user'];
$password = $_POST['password'];
$confirm  = $_POST['confirm'];

// validasi
if ($password !== $confirm) {
    $_SESSION['error'] = "Password tidak sama!";
    header("Location: reset_password.php");
    exit;
}

// hash
$hash = password_hash($password, PASSWORD_DEFAULT);

// update
mysqli_query($conn, "UPDATE siswa SET password='$hash' WHERE username='$username'");

// hapus session
unset($_SESSION['reset_user']);

// redirect pake session 
$_SESSION['success'] = "Password berhasil diubah!";
header("Location: login.php");
exit;
?>