<?php
include '../config/koneksi.php';

if(isset($_POST['edit'])){  
    $id = $_POST['id'];
    $kategori = $_POST['kategori'];
    $status = $_GET['status'];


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