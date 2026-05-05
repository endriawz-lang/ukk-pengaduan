<?php
include '../config/session_config.php';
include '../config/koneksi.php';

session_unset();
session_destroy();
session_start();

if(isset($_POST['login_admin'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    // Validasi kosong
    if(empty($username) || empty($password)){
        header("Location: login_admin.php?error=3"); // input kosong
        exit();
    }

    // Cek username 
    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    if(!$query){
        die("Query Error: " . mysqli_error($conn)); 
    }

    $cek = mysqli_num_rows($query);
    if($cek > 0){

        $data = mysqli_fetch_assoc($query);
        // Cek password
        if($data['password'] == $password){

            $_SESSION['status'] = "login";
            $_SESSION['admin_username'] = $data['username'];
            $_SESSION['admin_role'] = true;

            header("Location: index.php");
            exit;
        } else {
            //  Password salah
            header("Location: login_admin.php?error=2");
            exit;
        }
    } else {
        // Username tidak ditemukan
        header("Location: login_admin.php?error=1");
        exit;
    }
} else {
    header("Location: login_admin.php");
    exit();
}
?>