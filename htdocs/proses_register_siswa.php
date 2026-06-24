<?php
session_start();
include 'config/koneksi.php';

if(isset($_POST['register'])){
    
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    // validasi kosong
    if(empty($nis) || empty($nama) || empty($kelas) || empty($username) || empty($password)){
        header("Location: register.php?error=3");
        exit();
    }
    
    // validasi password
    if($password != $konfirmasi_password){
        header("Location: register.php?error=2");
        exit();
    }
    
    // cek NIS
    $check_nis = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");
    if(!$check_nis){
        error_log("Query error (check NIS): " . mysqli_error($conn));
        header("Location: register.php?error=4");
        exit();
    }
    if(mysqli_num_rows($check_nis) > 0){
        header("Location: register.php?error=1");
        exit();
    }
    
    // cek username
    $check_user = mysqli_query($conn, "SELECT * FROM siswa WHERE username='$username'");
    if(!$check_user){
        error_log("Query error (check username): " . mysqli_error($conn));
        header("Location: register.php?error=4");
        exit();
    }
    if(mysqli_num_rows($check_user) > 0){
        header("Location: register.php?error=5");
        exit();
    }
    
    // HASH PASSWORD
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // simpan ke DB
    $query = mysqli_query($conn, "INSERT INTO siswa (nis, nama, kelas, username, password) 
                                 VALUES ('$nis', '$nama', '$kelas', '$username', '$hash')");
    
    if($query){
        header("Location: login.php?success=1");
        exit();
    } else {
        header("Location: register.php?error=4");
        exit();
    }
    
} else {
    header("Location: register.php");
    exit();
}
?>