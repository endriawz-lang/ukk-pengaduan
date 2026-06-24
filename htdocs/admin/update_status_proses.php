<?php
include '../config/session_config.php';
header('Content-Type: application/json');
include '../config/koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_aspirasi'])) {
    $id = intval($_POST['id_aspirasi']);

    $stmt = $conn->prepare("UPDATE aspirasi SET status = 'Proses' WHERE id_aspirasi = ? AND status = 'Menunggu'");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Status sudah bukan Menunggu']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
