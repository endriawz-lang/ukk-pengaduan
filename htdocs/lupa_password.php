<?php
session_start();
if (isset($_SESSION['error'])) {
?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= $_SESSION['error']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php
    unset($_SESSION['error']);
}
?>
<html>

<head>
    <title>Apsara - Lupa Password</title>
    <link href="css/styles.css" rel="stylesheet">
        <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="/pengaduan-sarana/assets/img/apsara.ico" />

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="login">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Lupa Password</h3>
                                </div>
                                <div class="card-body">
                                    <?php if (isset($_SESSION['error'])) { ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?= $_SESSION['error']; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                    <?php unset($_SESSION['error']); } ?>

                                    <?php if (isset($_SESSION['success'])) { ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <?= $_SESSION['success']; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                    <?php unset($_SESSION['success']); } ?>
                                    <div class="small mb-3 text-muted">
                                        Masukkan Username dan NIS untuk reset password.
                                    </div>

                                    <form action="proses_lupa_password.php" method="POST">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" name="username" type="text"
                                                placeholder="Username" required />
                                            <label>Username</label>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <input class="form-control" name="nis" type="text" placeholder="NIS"
                                                required />
                                            <label>NIS</label>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between mt-4 mb-3">
                                            <a class="small" href="login.php">Kembali ke login</a>
                                            <button type="submit" class="btn btn-primary"
                                                class="confirm">Konfirmasi</button>
                                        </div>
                                    </form>
                                    <div class="card-footer text-center py-3">
                                        <div class="small"><a href="register.php">Belum Punya Akun? Daftar disini!</a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="js/scripts.js"></script>
</body>

</html>