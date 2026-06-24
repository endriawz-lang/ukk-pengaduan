<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['reset_user'])) {
    header("Location: lupa_password.php");
    exit;
}

$username = $_SESSION['reset_user'];
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm'] ?? '';

if (empty($password) || empty($confirm)) {
    $_SESSION['error'] = "Password tidak boleh kosong!";
    header("Location: reset_password.php");
    exit;
}

// validasi
if ($password !== $confirm) {
    $_SESSION['error'] = "Password tidak sama!";
    header("Location: reset_password.php");
    exit;
}

// hash
$hash = password_hash($password, PASSWORD_DEFAULT);

// update
$update_result = mysqli_query($conn, "UPDATE siswa SET password='$hash' WHERE username='" . mysqli_real_escape_string($conn, $username) . "'");

if (!$update_result) {
    error_log("Reset password failed: " . mysqli_error($conn));
    $_SESSION['error'] = "Gagal mengubah password, silakan coba lagi.";
    header("Location: reset_password.php");
    exit;
}

if (mysqli_affected_rows($conn) === 0) {
    $_SESSION['error'] = "User tidak ditemukan, gagal mengubah password.";
    header("Location: reset_password.php");
    exit;
}

// hapus session
unset($_SESSION['reset_user']);

// redirect pake session 
$_SESSION['success'] = "Password berhasil diubah!";
header("Location: login.php");
exit;
?>