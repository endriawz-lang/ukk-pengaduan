<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="description" content="Layanan Pengaduan Sarana Sekolah " />
    <meta name="author" content="" />
    <title>Apsara - Layanan Pengaduan Sarana Sekolah</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/img/apsara.ico" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/heroic-features.css" rel="stylesheet" />
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark static-top shadow">
        <div class="container">
            <a class="navbar-brand" href="?page=home"
                style="position: relative; display: inline; padding-left: 50px; line-height: 40px;">
                <img src="assets/img/apsara_icon.png" alt="Logo Apsara"
                    style="position: absolute; left: 7px; top: 50%; transform: translateY(-60%); height: 40px; width: auto;">
                <h5 class="font-weight-bold">APSARA</h5>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <?php if(isset($_SESSION['nis'])): ?>
                        <?php else: ?>
                        <a class="nav-link" href="login.php">Buat Laporan</a>
                        <?php endif; ?>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?page=lihat">Lihat Laporan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php 
        if (isset($_GET['page'])) {
            $page = $_GET['page'];

            switch ($page) {
                case 'home':
                    include "views/home.php";
                    break;

                case 'laporan':
                    include "views/form_pengaduan.php";
                    break;

                case 'lihat':
                    include "views/lihat_laporan.php";
                    break;
                    
                default:
                    include "views/home.php";
                    break;
            }
        } else {
            include "views/home.php";
        }
    ?>

    <!-- Footer-->
    <footer class="py-5 bg-dark">
        <div class="container">
            <p class="m-0 text-center text-white">Copyright &copy; Apsara 2026</p>
        </div>
    </footer>
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/heroic-features.js"></script>
</body>

</html>