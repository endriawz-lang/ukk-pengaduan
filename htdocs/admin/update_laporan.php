<?php
include '../config/koneksi.php';

header('Content-Type: application/json');

if (isset($_POST['update'])) {

    $id = intval($_POST['id_aspirasi'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($id <= 0 || empty($status)) {
        echo json_encode([
            'success' => false,
            'message' => 'Data tidak lengkap'
        ]);
        exit;
    }

    // ambil feedback dulu
    $cek = mysqli_query($conn, "SELECT feedback FROM aspirasi WHERE id_aspirasi='$id'");
    if (!$cek) {
        error_log("Query error (update_laporan check feedback): " . mysqli_error($conn));
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan saat memeriksa data laporan'
        ]);
        exit;
    }

    $data = mysqli_fetch_assoc($cek);
    if (!$data) {
        echo json_encode([
            'success' => false,
            'message' => 'Laporan tidak ditemukan'
        ]);
        exit;
    }

    // kalau mau selesai tapi belum ada feedback
    if ($status == 'Selesai' && empty($data['feedback'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Isi umpan balik dulu sebelum menyelesaikan laporan!'
        ]);
        exit;
    }

    // kalau lolos, baru update
    $update = mysqli_query($conn, "UPDATE aspirasi SET status='" . mysqli_real_escape_string($conn, $status) . "' WHERE id_aspirasi='$id'");

    if (!$update) {
        error_log("Update laporan failed: " . mysqli_error($conn));
    }

    echo json_encode([
        'success' => $update ? true : false,
        'message' => $update ? 'Status berhasil diubah' : 'Gagal mengubah status'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request'
    ]);
}
?>