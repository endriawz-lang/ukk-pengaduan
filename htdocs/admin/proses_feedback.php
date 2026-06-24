<?php
include '../config/session_config.php';
include '../config/koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    header("Location: login_admin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_aspirasi = intval($_POST['id_aspirasi']);
    $feedback = $_POST['feedback'] ?? '';

    if (empty($feedback)) {
        header("Location: ../admin/index.php?page=laporan&status=feedback_gagal");
        exit;
    }

    $stmt = $conn->prepare("UPDATE aspirasi SET feedback = ?, status = 'Proses' WHERE id_aspirasi = ?");
    $stmt->bind_param("si", $feedback, $id_aspirasi);

    if ($stmt->execute()) {
        header("Location: ../admin/index.php?page=laporan&status=feedback_sukses");
        exit;
    } else {
        header("Location: ../admin/index.php?page=laporan&status=feedback_gagal");
        exit;
    }
    $stmt->close();
}
?>
