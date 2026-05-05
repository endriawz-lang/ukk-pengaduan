<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../config/koneksi.php';
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("Location: ../login.php");
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1); // Bisa dihapus setelah debugging selesai

// Cegah akses jika belum login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../login.php");
    exit();
}

$nis = $_SESSION['nis'];
$nama = $_SESSION['nama'];

// Hitung jumlah laporan berdasarkan status
$queryStatus = "SELECT status, COUNT(*) as total FROM aspirasi WHERE nis = '$nis' GROUP BY status";
$statusResult = mysqli_query($conn, $queryStatus);
$counts = ['menunggu'=>0, 'proses'=>0, 'selesai'=>0];
while($row = mysqli_fetch_assoc($statusResult)){
    if($row['status'] == 'Menunggu') $counts['menunggu'] = $row['total'];
    elseif($row['status'] == 'Proses') $counts['proses'] = $row['total'];
    elseif($row['status'] == 'Selesai') $counts['selesai'] = $row['total'];
}

// Ambil data histori laporan (join dengan sarana)
$queryHistori = "SELECT 
    a.id_aspirasi,
    a.tanggal_aspirasi,
    a.isi_aspirasi,
    a.status,
    a.feedback,
    a.foto,
    s.prasarana,
    s.jenis_sarana
    FROM aspirasi a
    LEFT JOIN sarana s ON a.id_sarana = s.id_sarana
    WHERE a.nis = '$nis'
    ORDER BY a.tanggal_aspirasi DESC
    LIMIT 20";  // <-- batasi 20 laporan terbaru
$historiResult = mysqli_query($conn, $queryHistori);
if (!$historiResult) {
    die("Query error (histori): " . mysqli_error($conn));
}
?>


<div class="container-fluid px-3 px-md-4 mt-4">
    <div class="card mb-4 border-0 shadow-lg bg-primary text-white">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="fw-bold display-6">
                        <i class="bi bi-emoji-sunglasses me-2"></i> Selamat Datang, <?= htmlspecialchars($nama) ?>!
                    </h1>
                    <p class="text-white-50 mb-0 mt-2">
                        <i class="bi bi-calendar-check"></i> Dashboard pengaduan sarana & prasarana sekolah
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12 col-sm-6 col-lg-4 mb-3">
            <div class="card bg-warning text-white shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-3">Laporan Menunggu</h6>
                            <h2 class="fw-bold mt-2"><?= $counts['menunggu'] ?? 0 ?></h2>
                        </div>
                        <i class="bi bi-clock-history fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 mb-3">
            <div class="card bg-info text-white shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-3">Sedang Diproses</h6>
                            <h2 class="fw-bold mt-2"><?= $counts['proses'] ?? 0 ?></h2>
                        </div>
                        <i class="bi bi-arrow-repeat fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 mb-3">
            <div class="card bg-success text-white shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-3">Selesai Ditangani</h6>
                            <h2 class="fw-bold mt-2"><?= $counts['selesai'] ?? 0 ?></h2>
                        </div>
                        <i class="bi bi-check-circle-fill fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== TABEL HISTORI LAPORAN ========== -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-white py-3">
            <i class="bi bi-table me-1 text-primary"></i>
            <span class="fw-bold"> Histori Laporan Saya</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Tanggal Laporan</th>
                            <th>Prasarana & Sarana</th>
                            <th>Isi Laporan</th>
                            <th>Umpan Balik</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($historiResult) > 0): ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($historiResult)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d/m/Y', strtotime($row['tanggal_aspirasi'])) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['prasarana'] ?? '-') ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($row['jenis_sarana'] ?? '-') ?></small>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#modalIsi<?= $row['id_aspirasi'] ?>">
                                    <i class="bi bi-eye"></i> Lihat Isi
                                </button>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                                    data-bs-target="#modalFeedback<?= $row['id_aspirasi'] ?>">
                                    <i class="bi bi-chat-dots"></i> Lihat Umpan Balik
                                </button>
                            </td>
                        </tr>

                        <!-- MODAL ISI LAPORAN (Detail lengkap) -->
                        <div class="modal fade" id="modalIsi<?= $row['id_aspirasi'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            <i class="bi bi-file-text-fill"></i> Detail Laporan
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="fw-bold">Tanggal Laporan</label>
                                                <p><?= date('d/m/Y H:i', strtotime($row['tanggal_aspirasi'])) ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="fw-bold">Status</label>
                                                <?php 
                                                            $statusBadge = 'secondary';
                                                            if ($row['status'] == 'Selesai') $statusBadge = 'success';
                                                            elseif ($row['status'] == 'Proses') $statusBadge = 'warning';
                                                        ?>
                                                <p><span
                                                        class="badge bg-<?= $statusBadge ?>"><?= $row['status'] ?></span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold">Prasarana & Sarana</label>
                                            <p><?= htmlspecialchars($row['prasarana'] ?? '-') ?> -
                                                <?= htmlspecialchars($row['jenis_sarana'] ?? '-') ?></p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold">Isi Laporan</label>
                                            <div class="p-3 bg-light rounded">
                                                <?= nl2br(htmlspecialchars($row['isi_aspirasi'])) ?>
                                            </div>
                                        </div>
                                        <?php if (!empty($row['foto'])): ?>
                                        <div class="mb-3">
                                            <label class="fw-bold">Foto Pendukung</label>
                                            <div class="text-center mt-2">
                                                <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>"
                                                    class="img-fluid rounded"
                                                    style="max-height: 300px; cursor: pointer;"
                                                    onclick="window.open('../uploads/<?= htmlspecialchars($row['foto']) ?>', '_blank')">
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL UMPAN BALIK -->
                        <div class="modal fade" id="modalFeedback<?= $row['id_aspirasi'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title">
                                            <i class="bi bi-chat-dots-fill"></i> Umpan Balik Admin
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <?php if (!empty($row['feedback'])): ?>
                                        <div class="p-3 bg-light rounded">
                                            <i class="bi bi-quote"></i>
                                            <?= nl2br(htmlspecialchars($row['feedback'])) ?>
                                        </div>
                                        <small class="text-muted mt-2 d-block">
                                            <i class="bi bi-clock"></i> Diberikan oleh Admin
                                        </small>
                                        <?php else: ?>
                                        <div class="text-center py-4">
                                            <i class="bi bi-chat-square-text fs-1 text-muted"></i>
                                            <p class="mt-2 text-muted">Belum ada umpan balik dari admin.</p>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="mt-2">Anda belum membuat laporan. <a href="?page=buat_laporan">Buat laporan
                                        sekarang</a></p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>