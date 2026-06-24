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

if (empty($password)) {
    $_SESSION['error'] = "Password tidak boleh kosong!";
    header("Location: reset_password.php");
    exit;
}

if ($password !== $confirm) {
    $_SESSION['error'] = "Password tidak sama!";
    header("Location: reset_password.php");
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE siswa SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $hash, $username);
$stmt->execute();
$stmt->close();

unset($_SESSION['reset_user']);

$_SESSION['success'] = "Password berhasil diubah!";
header("Location: login.php");
exit;
?>
