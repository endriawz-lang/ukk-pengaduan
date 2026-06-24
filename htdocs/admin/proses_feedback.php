<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_aspirasi = intval($_POST['id_aspirasi'] ?? 0);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback'] ?? '');

    if ($id_aspirasi <= 0 || empty($feedback)) {
        header("Location: ../admin/index.php?page=laporan&status=feedback_gagal");
        exit;
    }

    $query = "UPDATE aspirasi 
              SET feedback='$feedback', status='Proses' 
              WHERE id_aspirasi=$id_aspirasi";

    if (mysqli_query($conn, $query)) {
        header("Location: ../admin/index.php?page=laporan&status=feedback_sukses");
        exit;
    } else {
        error_log("Feedback update failed: " . mysqli_error($conn));
        header("Location: ../admin/index.php?page=laporan&status=feedback_gagal");
        exit;
    }
} else {
    header("Location: ../admin/index.php?page=laporan");
    exit;
}
?>