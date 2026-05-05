<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Apsara - Register Siswa</title>
    <link href="css/styles.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

        <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="/pengaduan-sarana/assets/img/apsara.ico" />

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="login">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container mb-5">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Daftar Akun Siswa</h3>
                                </div>
                                <div class="card-body">

                                    <?php if(isset($_GET['error'])): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?php 
                                            if($_GET['error'] == 1) echo "NIS sudah terdaftar!";
                                            if($_GET['error'] == 2) echo "Password dan konfirmasi password tidak cocok!";
                                            if($_GET['error'] == 3) echo "Semua field harus diisi!";
                                            if($_GET['error'] == 4) echo "Gagal mendaftar, silahkan coba lagi!";
                                            if($_GET['error'] == 5) echo "Username sudah digunakan, pilih username lain!";
                                        ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                    <?php endif; ?>

                                    <form action="proses_register_siswa.php" method="POST">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputNIS" type="text" name="nis"
                                                placeholder="Masukan NIS" required />
                                            <label for="inputNIS">NIS</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputNamaLengkap" type="text" name="nama"
                                                placeholder="Nama Lengkap" required />
                                            <label for="inputNamaLengkap">Nama Lengkap</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputKelas" type="text" name="kelas"
                                                placeholder="Kelas" required />
                                            <label for="inputKelas">Kelas</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputUsername" type="text" name="username"
                                                placeholder="Username" required />
                                            <label for="inputUsername">Username (untuk login)</label>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" id="inputPassword" type="password"
                                                        name="password" placeholder="Password" required />
                                                    <label for="inputPassword">Password</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control" id="inputKonfirmasiPassword"
                                                        type="password" name="konfirmasi_password"
                                                        placeholder="Konfirmasi password" required />
                                                    <label for="inputKonfirmasiPassword">Konfirmasi Password</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-4 mb-0">
                                            <div class="d-grid"><button type="submit" name="register"
                                                    class="btn btn-primary btn-block">Registrasi</button></div>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small"><a href="login.php">Sudah Punya Akun? Login di sini!</a></div>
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