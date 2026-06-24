<?php
session_start();

include __DIR__ . '/config/koneksi.php';

if(isset($_POST['login_siswa'])){
    
    $username = $_POST['username'];
    $password = $_POST['password']; 

    if(empty($username) || empty($password)){
        header("Location: login.php?error=3");
        exit();
    }
    
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0){
        $data = $result->fetch_assoc();
        if(password_verify($password, $data['password'])){    
            $_SESSION['nis'] = $data['nis'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['kelas'] = $data['kelas'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['status'] = "login";     
            header("Location: views/beranda.php");
            exit();
        } else {
            header("Location: login.php?error=2");
            exit();
        }
    } else {
        header("Location: login.php?error=1");
        exit();
    }
    $stmt->close();
    
} else {
    header("Location: login.php");
    exit();
}
?>
