<?php
include '../config/koneksi.php';

if (isset($_POST['update'])) {

    $id = $_POST['id_aspirasi'];
    $status = $_POST['status'];

    // ambil feedback dulu
    $cek = mysqli_query($conn, "SELECT feedback FROM aspirasi WHERE id_aspirasi='$id'");
    $data = mysqli_fetch_assoc($cek);

    header('Content-Type: application/json');

    // kalau mau selesai tapi belum ada feedback
    if ($status == 'Selesai' && empty($data['feedback'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Isi umpan balik dulu sebelum menyelesaikan laporan!'
        ]);
        exit;
    }

    // kalau lolos, baru update
    $update = mysqli_query($conn, "UPDATE aspirasi SET status='$status' WHERE id_aspirasi='$id'");

    echo json_encode([
        'success' => $update ? true : false,
        'message' => $update ? 'Status berhasil diubah' : 'Gagal mengubah status'
    ]);
}
?>