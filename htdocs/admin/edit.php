<?php
include '../config/koneksi.php';

if(isset($_POST['edit'])){  
    $id = intval($_POST['id'] ?? 0);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori'] ?? '');

    if ($id <= 0 || empty($kategori)) {
        header("Location: index.php?page=prasarana&status=edit_gagal");
        exit();
    }

    $update = mysqli_query($conn, "UPDATE kategori_prasarana 
        SET kategori='$kategori'
        WHERE id_kategori_prasarana='$id'");

    if($update){
        // Redirect dengan parameter status
        header("Location: index.php?page=prasarana&status=edit_sukses");
        exit();
    } else {
        header("Location: index.php?page=prasarana&status=edit_gagal");
        exit();
    }
} else {
    // Jika akses langsung tanpa submit
    header("Location: data_sarana.php");
    exit();
}
?>