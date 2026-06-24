<?php
include '../config/session_config.php';
require_once('../config/koneksi.php');

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    header("Location: login_admin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    
    $id_sarana = intval($_POST['id_sarana']);
    
    // Ambil id_kategori_prasarana untuk redirect
    $stmt = $conn->prepare("SELECT id_kategori_prasarana FROM sarana WHERE id_sarana = ?");
    $stmt->bind_param("i", $id_sarana);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $id_kategori = $data['id_kategori_prasarana'];
    $stmt->close();
    
    // Hapus data
    $stmt = $conn->prepare("DELETE FROM sarana WHERE id_sarana = ?");
    $stmt->bind_param("i", $id_sarana);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Sarana berhasil dihapus';
    } else {
        $_SESSION['error'] = 'Gagal menghapus sarana';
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
