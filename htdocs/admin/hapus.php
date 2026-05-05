<?php
include '../config/koneksi.php';

if(isset($_POST['hapus'])){
    $id = $_POST['id'];

    $hapus = mysqli_query($conn, "DELETE FROM kategori_prasarana 
        WHERE id_kategori_prasarana='$id'");

    if($hapus){
        // Redirect dengan parameter status
        header("Location: index.php?page=sarana&status=hapus_sukses");
        exit();
    } else {
        header("Location: index.php?page=sarana&status=hapus_gagal");
        exit();
    }
} else {
    // Jika akses langsung tanpa submit
    header("Location: data_sarana.php");
    exit();
}
?>