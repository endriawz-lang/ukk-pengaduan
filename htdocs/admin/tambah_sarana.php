<?php
include '../config/session_config.php';
require_once('../config/koneksi.php');

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    header("Location: login_admin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_sarana'])) {
    $id_kategori = intval($_POST['id_kategori_prasarana']);
    $prasarana = trim($_POST['prasarana']);
    $jenis_sarana = trim($_POST['jenis_sarana']);
    $jumlah_baik = intval($_POST['jumlah_baik']);
    $jumlah_ringan = intval($_POST['jumlah_rusak_ringan']);
    $jumlah_berat = intval($_POST['jumlah_rusak_berat']);

    if ($id_kategori <= 0 || $prasarana === '' || $jenis_sarana === '' || $jumlah_baik < 0 || $jumlah_ringan < 0 || $jumlah_berat < 0) {
        $_SESSION['error'] = 'Data sarana tidak lengkap';
        redirectBack($id_kategori);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO sarana (id_kategori_prasarana, prasarana, jenis_sarana, jumlah_baik, jumlah_rusak_ringan, jumlah_rusak_berat) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issiii", $id_kategori, $prasarana, $jenis_sarana, $jumlah_baik, $jumlah_ringan, $jumlah_berat);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'Sarana berhasil ditambahkan';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan sarana';
    }
    $stmt->close();
    redirectBack($id_kategori);
}

function redirectBack($id_kategori) {
    $pageMap = [
        1 => 'sarana_kelas',
        2 => 'sarana_perpustakaan',
        3 => 'sarana_labkomputer',
        4 => 'sarana_lapangan',
        5 => 'sarana_toilet'
    ];

    $page = isset($pageMap[$id_kategori]) ? $pageMap[$id_kategori] : 'sarana_kelas';
    header("Location: index.php?page=$page");
    exit;
}
?>
