<?php
header('Content-Type: application/json');
include '../config/koneksi.php';  // atau sesuai path config Anda

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_aspirasi'])) {
    $id = intval($_POST['id_aspirasi']);
    $query = "UPDATE aspirasi SET status = 'Proses' WHERE id_aspirasi = $id AND status = 'Menunggu'";
    if (mysqli_query($conn, $query)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Status sudah bukan Menunggu']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>

