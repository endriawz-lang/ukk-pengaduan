<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_aspirasi = intval($_POST['id_aspirasi']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    $query = "UPDATE aspirasi 
              SET feedback='$feedback', status='Proses' 
              WHERE id_aspirasi=$id_aspirasi";


    if (mysqli_query($conn, $query)) {
        header("Location: ../admin/index.php?page=laporan&status=feedback_sukses");
        exit;
    } else {
        echo "ERROR: " . mysqli_error($conn); // biar keliatan errornya
    }
}
?>