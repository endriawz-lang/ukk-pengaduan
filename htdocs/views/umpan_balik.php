<?php
// Cek apakah user sudah login (asumsi admin, karena lihat semua laporan)
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../login.php");
    exit();
}

// Koneksi database
include '../config/koneksi.php';

// Query untuk mengambil semua laporan (tanpa filter NIS) + nama siswa
$query = "SELECT 
    aspirasi.id_aspirasi,
    aspirasi.isi_aspirasi,
    aspirasi.status,
    aspirasi.tanggal_aspirasi,
    aspirasi.feedback,
    aspirasi.foto,
    sarana.prasarana,
    sarana.jenis_sarana
FROM aspirasi
LEFT JOIN siswa ON aspirasi.nis = siswa.nis
LEFT JOIN sarana ON aspirasi.id_sarana = sarana.id_sarana
ORDER BY aspirasi.tanggal_aspirasi DESC";

$result = $conn->query($query);
if (!$result) {
    error_log("Query error (umpan_balik): " . $conn->error);
    echo '<div class="alert alert-danger">Gagal memuat data umpan balik.</div>';
    return;
}
?>

<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white py-3">
            <i class="bi bi-chat-dots-fill me-2"></i>
            <span class="fw-bold">Umpan Balik Semua Laporan</span>
            <span class="text-white">Diurutkan berdasarkan tanggal (terlama ke terbaru)</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>NO</th>
                            <th>Isi Aspirasi</th>
                            <th>Foto</th>
                            <th>Umpan Balik Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?= nl2br(htmlspecialchars(substr($row['isi_aspirasi'], 0, 100))) ?>
                                        <?php if (strlen($row['isi_aspirasi']) > 100): ?>...<?php endif; ?>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-building"></i> <?= htmlspecialchars($row['prasarana'] ?? '-') ?> - <?= htmlspecialchars($row['jenis_sarana'] ?? '-') ?>
                                            &nbsp;|&nbsp;
                                            <?php
                                               $statusBadge = 'secondary';
                                                if ($row['status'] == 'Selesai') $statusBadge = 'success';
                                                elseif ($row['status'] == 'Proses') $statusBadge = 'warning';
                                            ?>
                                            <span class="badge bg-<?= $statusBadge ?>"><?= $row['status'] ?></span>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($row['foto'])): ?>
                                            <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>" 
                                                 alt="Foto" width="200" height="80" 
                                                 class="rounded img-thumbnail" 
                                                 style="object-fit: cover; cursor: pointer;"
                                                 data-bs-toggle="modal" 
                                                 data-bs-target="#fotoModal<?= $row['id_aspirasi'] ?>"
                                                 title="Klik untuk memperbesar">
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Tidak ada foto</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($row['feedback'])): ?>
                                            <div class="text-success">
                                                <i class="bi bi-chat-dots-fill"></i> 
                                                <?= nl2br(htmlspecialchars(substr($row['feedback'], 0, 150))) ?>
                                                <?php if (strlen($row['feedback']) > 150): ?>...<?php endif; ?>
                                            </div>
                                            
                                        <?php else: ?>
                                            <span class="text-muted">
                                                <i class="bi bi-clock-history"></i> Belum ada umpan balik
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- MODAL FOTO (sama seperti sebelumnya) -->
                                <div class="modal fade" id="fotoModal<?= $row['id_aspirasi'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-info text-white">
                                                <h5 class="modal-title"><i class="bi bi-image-fill"></i> Foto Pendukung</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>" class="img-fluid rounded" style="max-height: 500px;">
                                                <div class="mt-3">
                                                    <a href="../uploads/<?= htmlspecialchars($row['foto']) ?>" class="btn btn-primary" target="_blank">
                                                        <i class="bi bi-box-arrow-up-right"></i> Buka di Tab Baru
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- MODAL DETAIL UMPAN BALIK -->
                                <div class="modal fade" id="feedbackModal<?= $row['id_aspirasi'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title"><i class="bi bi-chat-dots-fill"></i> Detail Umpan Balik</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="fw-bold">Nama Siswa:</label>
                                                    <p><?= htmlspecialchars($row['nama_siswa'] ?? '-') ?></p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold">Isi Laporan:</label>
                                                    <div class="p-3 bg-light rounded">
                                                        <?= nl2br(htmlspecialchars($row['isi_aspirasi'])) ?>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold">Umpan Balik Admin:</label>
                                                    <div class="p-3 bg-success bg-opacity-10 rounded border border-success">
                                                        <?= nl2br(htmlspecialchars($row['feedback'])) ?>
                                                    </div>
                                                    <small class="text-muted mt-2 d-block">
                                                        <i class="bi bi-clock"></i> Diberikan oleh Admin
                                                    </small>
                                                </div>
                                                <?php if (!empty($row['foto'])): ?>
                                                <div class="mb-3">
                                                    <label class="fw-bold">Foto Pendukung:</label>
                                                    <div class="mt-2">
                                                        <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>" class="img-fluid rounded" style="max-height: 250px;">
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

                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="mt-2">Belum ada laporan yang masuk.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>