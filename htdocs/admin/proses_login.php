<?php
include '../config/session_config.php';
include '../config/koneksi.php';

session_unset();
session_destroy();
session_start();

if(isset($_POST['login_admin'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) || empty($password)){
        header("Location: login_admin.php?error=3");
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $data = $result->fetch_assoc();

        if(password_verify($password, $data['password'])){
            $_SESSION['status'] = "login";
            $_SESSION['admin_username'] = $data['username'];
            $_SESSION['admin_role'] = true;

            header("Location: index.php");
            exit;
        } else {
            header("Location: login_admin.php?error=2");
            exit;
        }
    } else {
        header("Location: login_admin.php?error=1");
        exit;
    }
    $stmt->close();
} else {
    header("Location: login_admin.php");
    exit();
}
?>
