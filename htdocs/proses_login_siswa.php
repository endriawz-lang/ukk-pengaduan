<?php
session_start();

include __DIR__ . '/config/koneksi.php';
include __DIR__ . '/helpers/login.php';

if (isset($_POST['login_siswa'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $data = process_login($conn, 'siswa', 'username', $username, $password, 'login.php', true);

    // Set session on success
    $_SESSION['nis'] = $data['nis'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['kelas'] = $data['kelas'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['status'] = "login";

    header("Location: views/beranda.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>
