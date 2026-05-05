<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);
include __DIR__ . '/config/koneksi.php';// cek apakah tombol login ditekan
if(isset($_POST['login_siswa'])){
    
    // ambil input
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 
    // validasi kosong
    if(empty($username) || empty($password)){
        header("Location: login.php?error=3"); // field kosong
        exit();
    }
    
    // cari user
    $query = mysqli_query($conn, "SELECT * FROM siswa WHERE username='$username'");
    if(!$query){
        die("Query Error: " . mysqli_error($conn));
    }
    
    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query); 
        if(password_verify($password, $data['password'])){    
            // set session login
            $_SESSION['nis'] = $data['nis'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['kelas'] = $data['kelas'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['status'] = "login";     
            // redirect ke dashboard
            header("Location: ../views/beranda.php");
            exit();
        } else {
            // password salah
            header("Location: login.php?error=2");
            exit();
        }
    } else {
        // username tidak ada
        header("Location: login.php?error=1");
        exit();
    }
    
} else {
    header("Location: login.php");
    exit();
}
?>