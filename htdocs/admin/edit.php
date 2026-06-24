<?php
include '../config/session_config.php';
include '../config/koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
    header("Location: login_admin.php");
    exit();
}

if(isset($_POST['edit'])){  
    $id = intval($_POST['id']);
    $kategori = $_POST['kategori'] ?? '';

    if (empty($kategori)) {
        header("Location: index.php?page=prasarana&status=edit_gagal");
        exit();
    }

    $stmt = $conn->prepare("UPDATE kategori_prasarana SET kategori = ? WHERE id_kategori_prasarana = ?");
    $stmt->bind_param("si", $kategori, $id);

    if($stmt->execute()){
        header("Location: index.php?page=prasarana&status=edit_sukses");
        exit();
    } else {
        header("Location: index.php?page=prasarana&status=edit_gagal");
        exit();
    }
    $stmt->close();
} else {
    header("Location: index.php?page=prasarana");
    exit();
}
?>
