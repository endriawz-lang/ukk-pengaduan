<?php
session_start();
include 'config/koneksi.php';

if(isset($_POST['register'])){
    
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    if(empty($nis) || empty($nama) || empty($kelas) || empty($username) || empty($password)){
        header("Location: register.php?error=3");
        exit();
    }
    
    if($password != $konfirmasi_password){
        header("Location: register.php?error=2");
        exit();
    }
    
    // cek NIS
    $stmt = $conn->prepare("SELECT nis FROM siswa WHERE nis = ?");
    $stmt->bind_param("s", $nis);
    $stmt->execute();
    if($stmt->get_result()->num_rows > 0){
        header("Location: register.php?error=1");
        exit();
    }
    $stmt->close();
    
    // cek username
    $stmt = $conn->prepare("SELECT username FROM siswa WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if($stmt->get_result()->num_rows > 0){
        header("Location: register.php?error=5");
        exit();
    }
    $stmt->close();
    
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, kelas, username, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nis, $nama, $kelas, $username, $hash);
    
    if($stmt->execute()){
        header("Location: login.php?success=1");
        exit();
    } else {
        header("Location: register.php?error=4");
        exit();
    }
    $stmt->close();
    
} else {
    header("Location: register.php");
    exit();
}
?>
