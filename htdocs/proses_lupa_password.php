<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['username'] ?? '';
$nis      = $_POST['nis'] ?? '';

if (empty($username) || empty($nis)) {
    $_SESSION['error'] = "Username dan NIS harus diisi!";
    header("Location: lupa_password.php");
    exit;
}

// cek user
$query = mysqli_query($conn, "SELECT * FROM siswa WHERE username='" . mysqli_real_escape_string($conn, $username) . "' AND nis='" . mysqli_real_escape_string($conn, $nis) . "'");

if (!$query) {
    error_log("Query error (lupa password): " . mysqli_error($conn));
    $_SESSION['error'] = "Terjadi kesalahan sistem, silakan coba lagi.";
    header("Location: lupa_password.php");
    exit;
}

if (mysqli_num_rows($query) > 0) {
    // sukses
    $_SESSION['reset_user'] = $username;
    $_SESSION['success'] = "Data sesuai, silakan isi password baru!";
    header("Location: reset_password.php");
} else {
    // gagal
    $_SESSION['error'] = "Username atau NIS salah!";
    header("Location: lupa_password.php");
}
exit;
?>