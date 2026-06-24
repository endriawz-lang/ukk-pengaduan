<?php
include '../config/session_config.php';
require_once('../config/koneksi.php');

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    header("Location: login_admin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    
    $id_sarana = intval($_POST['id_sarana']);
    $jumlah_baik = intval($_POST['jumlah_baik']);
    $jumlah_ringan = intval($_POST['jumlah_rusak_ringan']);
    $jumlah_berat = intval($_POST['jumlah_rusak_berat']);
    
    // Ambil id_kategori_prasarana dari database untuk redirect
    $stmt = $conn->prepare("SELECT id_kategori_prasarana FROM sarana WHERE id_sarana = ?");
    $stmt->bind_param("i", $id_sarana);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $id_kategori = $data['id_kategori_prasarana'];
    $stmt->close();
    
    if ($id_sarana <= 0 || $jumlah_baik < 0 || $jumlah_ringan < 0 || $jumlah_berat < 0) {
        $_SESSION['error'] = 'Data tidak lengkap';
        redirectBack($id_kategori);
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE sarana SET jumlah_baik = ?, jumlah_rusak_ringan = ?, jumlah_rusak_berat = ? WHERE id_sarana = ?");
    $stmt->bind_param("iiii", $jumlah_baik, $jumlah_ringan, $jumlah_berat, $id_sarana);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'Sarana berhasil diupdate';
    } else {
        $_SESSION['error'] = 'Gagal mengupdate sarana';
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
