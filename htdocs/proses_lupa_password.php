<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['username'] ?? '';
$nis      = $_POST['nis'] ?? '';

if(empty($username) || empty($nis)){
    $_SESSION['error'] = "Semua field harus diisi!";
    header("Location: lupa_password.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM siswa WHERE username = ? AND nis = ?");
$stmt->bind_param("ss", $username, $nis);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['reset_user'] = $username;
    $_SESSION['success'] = "Data sesuai, silakan isi password baru!";
    header("Location: reset_password.php");
} else {
    $_SESSION['error'] = "Username atau NIS salah!";
    header("Location: lupa_password.php");
}
$stmt->close();
exit;
?>
