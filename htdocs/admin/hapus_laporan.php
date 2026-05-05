<?php
include '../config/koneksi.php';

if(isset($_POST['hapus'])){
    $id = $_POST['id_aspirasi'];
    $status = $_POST['status'];


    $delete = mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi='$id'");

    if($delete){
        // Redirect dengan parameter status
        header("Location: index.php?page=laporan&status=hapus_sukses");
        exit();
    } else {
        header("Location: index.php?page=laporan&status=hapus_gagal");
        exit();
    }
} else {
    // Jika akses langsung tanpa submit
    header("Location: data_laporan.php");
    exit();
}

var_dump($_POST);
exit();
?>