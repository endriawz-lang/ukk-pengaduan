<?php
session_start();
require_once('../config/koneksi.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    
    $id_sarana = intval($_POST['id_sarana']);
    
    // Ambil id_kategori_prasarana untuk redirect
    $sqlGetKategori = "SELECT id_kategori_prasarana FROM sarana WHERE id_sarana = $id_sarana";
    $result = mysqli_query($conn, $sqlGetKategori);
    if (!$result) {
        error_log("Query error (hapus_sarana get kategori): " . mysqli_error($conn));
        $_SESSION['error'] = 'Gagal mengambil data sarana';
        header("Location: index.php?page=sarana_kelas");
        exit;
    }
    $data = mysqli_fetch_assoc($result);
    if (!$data) {
        $_SESSION['error'] = 'Data sarana tidak ditemukan';
        header("Location: index.php?page=sarana_kelas");
        exit;
    }
    $id_kategori = $data['id_kategori_prasarana'];
    
    // Hapus data
    $sql = "DELETE FROM sarana WHERE id_sarana = $id_sarana";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = 'Sarana berhasil dihapus';
    } else {
        $_SESSION['error'] = 'Error: ' . mysqli_error($conn);
    }
    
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
    header("Location: /pengaduan-sarana/admin/index.php?page=$page");
    exit;
}
?>