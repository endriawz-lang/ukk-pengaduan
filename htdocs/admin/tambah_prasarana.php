<?php
include '../config/session_config.php';
require_once('../config/koneksi.php');

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    header("Location: login_admin.php");
    exit();
}

if (isset($_POST['tambah_prasarana'])) {
    $nama_prasarana = $_POST['nama_prasarana'] ?? '';

    if (empty($nama_prasarana)) {
        echo "<script>alert('Nama prasarana tidak boleh kosong'); window.history.back();</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO kategori_prasarana (kategori) VALUES (?)");
    $stmt->bind_param("s", $nama_prasarana);

    if ($stmt->execute()) {
        header("Location: index.php?page=prasarana&status=edit_sukses");
        exit;
    } else {
        header("Location: index.php?page=prasarana&status=edit_gagal");
        exit;
    }
    $stmt->close();
}
?>
