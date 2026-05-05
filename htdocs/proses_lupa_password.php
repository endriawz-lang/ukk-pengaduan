<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['username'];
$nis      = $_POST['nis'];

// cek user
$query = mysqli_query($conn, "SELECT * FROM siswa WHERE username='$username' AND nis='$nis'");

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