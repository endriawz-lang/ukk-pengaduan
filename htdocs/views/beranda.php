<?php
include '../cek_auth.php';  
include '../config/koneksi.php';

// Cek apakah sudah login
if(!isset($_SESSION['status']) || $_SESSION['status'] !== "login") {
    header("Location: ../login.php");
    exit();
}

// Cek apakah NIS ada
if(!isset($_SESSION['nis'])) {
    header("Location: ../login.php");
    exit();
}

// Ambil data siswa yang sedang login
$nis = $_SESSION['nis'];
$query_siswa = "SELECT nis, nama, kelas, username, password FROM siswa WHERE nis = '$nis'";
$result_siswa = mysqli_query($conn, $query_siswa);
if (!$result_siswa) {
    error_log("Query error (beranda get siswa): " . mysqli_error($conn));
    header("Location: ../login.php");
    exit();
}
$data_siswa = mysqli_fetch_assoc($result_siswa);
if (!$data_siswa) {
    error_log("Data siswa not found for NIS: " . $nis);
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Apsara - Layanan Aspirasi Siswa</title>

    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="/pengaduan-sarana/assets/img/apsara.ico" />

    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="../css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    
    <style>
    /* Smooth sidebar toggle - GPU accelerated */
    #layoutSidenav_nav {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        will-change: transform;
    }
    
    body.sb-sidenav-toggled #layoutSidenav_nav {
        transform: translateX(-100%);
    }
    
    /* Smooth content expansion */
    #layoutSidenav_content {
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        will-change: margin-left;
    }
    
    /* Reduce lag during toggle */
    body.sb-sidenav-toggled *,
    body:not(.sb-sidenav-toggled) * {
        transition-duration: 0.3s;
    }
    
    /* Mobile overlay */
    @media (max-width: 991.98px) {
        body.sb-sidenav-toggled #layoutSidenav_content {
            margin-left: 0;
        }
    }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" style="padding-left: 50px !important;" href="?page=dashboard">
    <img src="../assets/img/apsara_icon.png" alt="Logo Apsara"
         style="position: absolute; left: 7px; top: 50%; transform: translateY(-50%); height: 40px; width: auto;">
    Apsara
</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
        <ul class="navbar-nav ms-auto me-3 me-lg-4 ps-3">
            <li class="nav-item me-3">
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="javascript:void(0)" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false"><i class="fas fa-user fa-fw"></i> <?php echo $_SESSION['nama']; ?></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown" style="z-index: 9999;">
<li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profilModal"><i class="fas fa-user me-2"></i>Profil</a></li>                    <li><hr class="dropdown-divider" /></li>
                    <li><a class="dropdown-item text-danger" href="#!" data-bs-toggle="modal"
                            data-bs-target="#logoutModal"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link" href="?page=dashboard">
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </a>

                        <div class="sb-sidenav-menu-heading">Laporan</div>

                        <a class="nav-link" href="?page=laporan_user">
                            <i class="bi bi-journal-richtext"></i>
                            Laporan Anda
                        </a>

                        <a class="nav-link" href="?page=buat_laporan">
                            <i class="bi bi-vector-pen"></i>
                            Buat Laporan
                        </a>

                        <div class="sb-sidenav-menu-heading">Lihat Umpan Balik</div>
                        <a class="nav-link" href="?page=umpan_balik">
                            <i class="bi bi-chat-dots"></i>
                            Umpan Balik Laporan
                        </a>


                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <?php echo $_SESSION['nama']; ?>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid">


                    <?php 
                        $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

                            switch ($page) {
                                case 'buat_laporan':
                                    include "form_pengaduan.php";
                                    break;

                                case 'laporan_user':
                                    include "lihat_laporan.php";
                                    break;

                                case 'umpan_balik':
                                    include "umpan_balik.php";
                                    break;
        
                                default:
                                    include "dashboard.php";
                                    break;
                            }
                        
                    ?>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Website 2026</div>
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

    
<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Anda yakin ingin keluar?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Klik "Logout" untuk mengakhiri sesi Anda.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a class="btn btn-primary" href="../logout.php">Logout</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Profile Siswa -->
<div class="modal fade" id="profilModal" tabindex="-1" aria-labelledby="profilModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="profilModalLabel">
                    <i class="fas fa-user-graduate me-2"></i> Profil Siswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Foto/Icon Profile -->
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-light d-inline-flex p-3 mb-2">
                        <i class="fas fa-user-circle fa-4x text-primary"></i>
                    </div>
                    <h4 class="mb-1"><?php echo htmlspecialchars($data_siswa['username']); ?></h4>
                    
                </div>

                <!-- Informasi Detail -->
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 35%; background-color: #f8f9fa;">
                                <i class="fas fa-hashtag text-primary me-2"></i> NIS
                            </th>
                            <td><?php echo htmlspecialchars($data_siswa['nis']); ?></td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">
                                <i class="fas fa-user text-primary me-2"></i> Nama Lengkap
                            </th>
                            <td><?php echo htmlspecialchars($data_siswa['nama']); ?></td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">
                                <i class="fas fa-school text-primary me-2"></i> Kelas
                            </th>
                            <td><?php echo htmlspecialchars($data_siswa['kelas']); ?></td>
                                </tr>
                        
                    </table>
                </div>

                <!-- Informasi Tambahan
                <div class="alert alert-info mt-3 mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    <small>Simpan baik-baik data login Anda. Jangan berikan password kepada siapapun.</small>
                </div> -->
            </div>
            
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/scripts.js?v=2"></script>
     <script>
document.querySelector('#navbarDropdown').addEventListener('click', function () {
    console.log('CLICKED');
});
</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <!-- <script src="../js/datatables-simple-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script> -->
</body>


</html>
