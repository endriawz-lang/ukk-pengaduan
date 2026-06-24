<?php
include '../config/session_config.php';
include '../config/koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    header("Location: login_admin.php");
    exit();
}

if(isset($_POST['hapus'])){
    $id = intval($_POST['id']);

    $stmt = $conn->prepare("DELETE FROM kategori_prasarana WHERE id_kategori_prasarana = ?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        header("Location: index.php?page=sarana&status=hapus_sukses");
        exit();
    } else {
        header("Location: index.php?page=sarana&status=hapus_gagal");
        exit();
    }
    $stmt->close();
} else {
    header("Location: index.php?page=prasarana");
    exit();
}
?>
