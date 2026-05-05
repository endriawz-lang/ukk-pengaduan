<?php
session_start();

// proteksi: harus lewat lupa password dulu
if (!isset($_SESSION['reset_user'])) {
    header("Location: lupa_password.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="css/styles.css" rel="stylesheet">
        <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="/pengaduan-sarana/assets/img/apsara.ico" />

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
                                <h3 class="text-center">Password Baru</h3>
                            </div>

                            <div class="card-body">

                                <!-- NOTIF ERROR -->
                                <?php if (isset($_SESSION['error'])) { ?>
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <?= $_SESSION['error']; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php unset($_SESSION['error']); } ?>

                                <!-- NOTIF SUCCESS -->
                                <?php if (isset($_SESSION['success'])) { ?>
                                    <div class="alert alert-success alert-dismissible fade show">
                                        <?= $_SESSION['success']; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php unset($_SESSION['success']); } ?>

                                <form action="proses_reset_password.php" method="POST">

                                    <div class="form-floating mb-3">
                                        <input class="form-control" type="password" name="password" required>
                                        <label>Password Baru</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input class="form-control" type="password" name="confirm" required>
                                        <label>Konfirmasi Password</label>
                                    </div>

                                    <button class="btn btn-primary w-100">
                                        Simpan Password
                                    </button>
                                </form>

                            </div>

                            <div class="card-footer text-center">
                                <a href="login.php">Kembali ke login</a>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </main>
    </div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>