<?php
session_start();
require_once('../config/koneksi.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_sarana'])) {
    // Ambil data dari form
    $id_kategori = intval($_POST['id_kategori_prasarana']);
    $prasarana = trim($_POST['prasarana']);
    $jenis_sarana = trim($_POST['jenis_sarana']);
    $jumlah_baik = intval($_POST['jumlah_baik']);
    $jumlah_ringan = intval($_POST['jumlah_rusak_ringan']);
    $jumlah_berat = intval($_POST['jumlah_rusak_berat']);    
    // Validasi
    if ($id_kategori <= 0 || $prasarana === '' || $jenis_sarana === '' || $jumlah_baik < 0 || $jumlah_ringan < 0 || $jumlah_berat < 0) {
        $_SESSION['error'] = 'Data sarana tidak lengkap';
        redirectBack($id_kategori);
        exit;
    }
    // Escape untuk keamanan
    $prasarana = mysqli_real_escape_string($conn, $prasarana);
    $jenis_sarana = mysqli_real_escape_string($conn, $jenis_sarana);
    // Insert ke database
    $sql = "INSERT INTO sarana (id_kategori_prasarana, prasarana, jenis_sarana, jumlah_baik, jumlah_rusak_ringan, jumlah_rusak_berat) 
            VALUES ($id_kategori, '$prasarana', '$jenis_sarana', $jumlah_baik, $jumlah_ringan, $jumlah_berat)";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = 'Sarana berhasil ditambahkan';
    } else {
        $_SESSION['error'] = 'Error: ' . mysqli_error($conn);
    }
    redirectBack($id_kategori);
}
function redirectBack($id_kategori) {
    // Mapping ID kategori ke halaman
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