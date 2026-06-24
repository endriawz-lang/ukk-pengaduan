<?php
include '../config/session_config.php';
include '../config/koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if (isset($_POST['update'])) {

    $id = intval($_POST['id_aspirasi']);
    $status = $_POST['status'];

    $allowed_statuses = ['Menunggu', 'Proses', 'Selesai'];
    if (!in_array($status, $allowed_statuses)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
        exit;
    }

    // cek feedback sebelum selesai
    $stmt = $conn->prepare("SELECT feedback FROM aspirasi WHERE id_aspirasi = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    header('Content-Type: application/json');

    if ($status == 'Selesai' && empty($data['feedback'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Isi umpan balik dulu sebelum menyelesaikan laporan!'
        ]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE aspirasi SET status = ? WHERE id_aspirasi = ?");
    $stmt->bind_param("si", $status, $id);
    $update = $stmt->execute();
    $stmt->close();

    echo json_encode([
        'success' => $update ? true : false,
        'message' => $update ? 'Status berhasil diubah' : 'Gagal mengubah status'
    ]);
}
?>
