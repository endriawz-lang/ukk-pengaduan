<?php
require_once('../config/koneksi.php');

    if (isset($_POST['tambah_prasarana'])) {
        $nama_prasarana = $_POST['nama_prasarana'];
        $sql = "INSERT INTO kategori_prasarana (kategori) VALUES ('$nama_prasarana')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Prasarana berhasil ditambahkan'); window.location.href='http://localhost/pengaduan-sarana/admin/index.php?page=prasarana';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }
?>