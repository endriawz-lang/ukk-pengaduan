<?php
// auth.php - untuk halaman siswa
session_start();

// Cek apakah login sebagai SISWA
if(!isset($_SESSION['status']) || $_SESSION['status'] !== "login") {
    header("Location: ../login.php");
    exit();
}

// Cek apakah NIS ada di session
if(!isset($_SESSION['nis'])) {
    header("Location: ../login.php");
    exit();
}
?>