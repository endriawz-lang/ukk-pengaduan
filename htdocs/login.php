<?php
session_start();

// Jika sudah login, redirect ke beranda
if(isset($_SESSION['status']) && isset($_SESSION['nis'])) {
    header("Location: views/beranda.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Apsara - Login Siswa</title>
    <link href="css/styles.css" rel="stylesheet">
        <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/img/apsara.ico" />

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="login">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row align-items-center" style="min-height: 100vh;">

                        <!-- KOLOM KIRI (teks sambutan) -->
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="h-100 d-flex flex-column justify-content-center ps-5">
                                <div style="margin-top: -80px;">
                                    <h1 class="text">Selamat Datang</h1>
                                    <h4 class="text-muted">Untuk dapat mengakses fitur membuat laporan dan melihat laporan, silakan login dengan username dan password Anda.</h4>
                                </div>
                            </div>
                        </div>

                        <!-- KOLOM KANAN (FORM LOGIN) -->
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Login Siswa</h3>
                                </div>
                                <div class="card-body">

                                    <?php if(isset($_GET['error'])): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?php 
                                            if($_GET['error'] == 1) echo "Username tidak ditemukan!";
                                            if($_GET['error'] == 2) echo "Password salah!";
                                            if($_GET['error'] == 3) echo "Semua field harus diisi!";
                                        ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                    <?php endif; ?>

                                    <?php if(isset($_GET['success'])): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        Pendaftaran berhasil! Silakan login.
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                    <?php endif; ?>

                                    <form action="proses_login_siswa.php" method="POST">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputUsername" type="text" name="username"
                                                placeholder="Username" required />
                                            <label for="inputUsername">Username</label>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputPassword" type="password"
                                                name="password" placeholder="Password" required />
                                            <label for="inputPassword">Password</label>
                                        </div>

                                        <div class="d-flex justify-content-between mt-4">
                                            <a class="small" href="lupa_password.php">Lupa Password?</a>
                                            <button type="submit" name="login_siswa"
                                                class="btn btn-primary">Login</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small">
                                        <a href="register.php">Belum punya akun? Daftar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <div id="layoutAuthentication_footer">
            <footer class="py-3 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Apsara 2026</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
</body>

</html>