<?php
// Koneksi database
include '../config/koneksi.php';

// Cek apakah siswa sudah login
if (!isset($_SESSION['nis'])) {
    header("Location: login.php");
    exit();
}

$nis = $_SESSION['nis'];

// Query untuk mengambil data laporan siswa
$stmt = $conn->prepare("SELECT 
    aspirasi.id_aspirasi,
    aspirasi.isi_aspirasi,
    aspirasi.status,
    aspirasi.tanggal_aspirasi,
    aspirasi.feedback,
    aspirasi.foto,
    aspirasi.id_kategori_laporan,
    sarana.prasarana,
    sarana.jenis_sarana,
    kategori_laporan
FROM aspirasi
LEFT JOIN sarana ON aspirasi.id_sarana = sarana.id_sarana
LEFT JOIN kategori_laporan ON aspirasi.id_kategori_laporan = kategori_laporan.id_kategori_laporan
WHERE aspirasi.nis = ?
ORDER BY aspirasi.id_aspirasi DESC");
$stmt->bind_param("s", $nis);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Terjadi kesalahan pada query");
}
?>


    <style>
        .status-badge {
            font-size: 0.85rem;
            padding: 0.35rem 0.75rem;
        }
        .feedback-card {
            background-color: #f8f9fa;
border-left: 4px solid #065084;
        }
        .laporan-card {
            transition: transform 0.2s;
        }
        .laporan-card:hover {
            transform: translateY(-5px);
        }
    </style>


<div class="container-fluid px-3 px-md-4 mt-4">    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                        <div>
                            <h3 class="mb-0">
                                <i class="bi bi-megaphone-fill"></i> Riwayat Laporan Saya
                            </h3>
                            <p class="mb-0 mt-2">Berikut adalah daftar laporan yang telah Anda kirimkan</p>
                        </div>
                        <a href="?page=buat_laporan" class="btn btn-light">
                            <i class="bi bi-plus-circle" ></i> Buat Laporan Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="row mb-3 g-2">
        <div class="col-12  col-md-4">
            <select class="form-select" id="filterStatus">
                <option value="all">Semua Status</option>
                <option value="Menunggu">Menunggu</option>
                <option value="Proses">Diproses</option>
                <option value="Selesai">Selesai</option>
            </select>
        </div>
        <div class="col-12  col-md-4">
            <input type="text" class="form-control" id="searchInput" placeholder="Cari laporan...">
        </div>
    </div>

    <!-- Daftar Laporan -->
    <div class="row" id="laporanContainer">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($data = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-6 col-lg-4 mb-4 laporan-card" data-status="<?= $data['status'] ?>">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <!-- Status Badge -->
                            <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                                <?php
                                $status_class = '';
                                $status_icon = '';
                                if ($data['status'] == 'Selesai') {
                                    $status_class = 'bg-success';
                                    $status_icon = 'bi-check-circle-fill';
                                } elseif ($data['status'] == 'Proses') {
                                    $status_class = 'bg-warning';
                                    $status_icon = 'bi-arrow-repeat';
                                } else {
                                    $status_class = 'bg-secondary';
                                    $status_icon = 'bi-clock-fill';
                                }
                                ?>
                                <span class="badge <?= $status_class ?> status-badge">
                                    <i class="bi <?= $status_icon ?>"></i> <?= $data['status'] ?>
                                </span>
                                
                                <!-- Tombol Foto jika ada -->
                                <?php if (!empty($data['foto'])): ?>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                        data-bs-target="#fotoModal<?= $data['id_aspirasi']; ?>">
                                        <i class="bi bi-image"></i> Lihat Foto
                                    </button>
                                <?php else: ?>
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-camera"></i> Tidak ada foto
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Info Laporan -->
                            <h5 class="card-title">
                                <?= htmlspecialchars($data['prasarana'] ?? 'Tidak ada prasarana') ?>
                            </h5>
                            <h6 class="card-subtitle mb-2 text-muted">
                                <?= htmlspecialchars($data['jenis_sarana'] ?? 'Tidak ada sarana') ?>
                            </h6>
                            
                            <p class="card-text text-muted small">
                                <i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($data['tanggal_aspirasi'])) ?>
                            </p>
                            
                            <p class="card-text">
                                <?= substr(htmlspecialchars($data['isi_aspirasi']), 0, 100) ?>...
                            </p>

                            <!-- Tombol Detail -->
                            <button class="btn btn-primary btn-sm w-100" data-bs-toggle="modal"
                                data-bs-target="#detailModal<?= $data['id_aspirasi']; ?>">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal Detail Laporan -->
                <div class="modal fade" id="detailModal<?= $data['id_aspirasi']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="bi bi-file-text-fill"></i> Detail Laporan
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Informasi Laporan -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold">Tanggal Laporan:</label>
                                        <p><?= date('d/m/Y H:i', strtotime($data['tanggal_aspirasi'])) ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold">Status:</label>
                                        <div>
                                            <span class="badge <?= $status_class ?>">
                                                <i class="bi <?= $status_icon ?>"></i> <?= $data['status'] ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold">Klasifikasi Laporan:</label>
                                    <p><?= htmlspecialchars($data['kategori_laporan'] ?? '-') ?></p>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold">Prasarana:</label>
                                    <p><?= htmlspecialchars($data['prasarana'] ?? '-') ?></p>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold">Sarana:</label>
                                    <p><?= htmlspecialchars($data['jenis_sarana'] ?? '-') ?></p>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold">Isi Laporan:</label>
                                    <div class="p-3 bg-light rounded">
                                        <?= nl2br(htmlspecialchars($data['isi_aspirasi'])) ?>
                                    </div>
                                </div>

                                <!-- Foto Pendukung -->
                                <?php if (!empty($data['foto'])): ?>
                                <div class="mb-3">
                                    <label class="fw-bold">Foto Pendukung:</label>
                                    <div class="mt-2 text-center">
                                        <img src="../uploads/<?= htmlspecialchars($data['foto']) ?>" 
                                             class="img-fluid rounded" 
                                             alt="Foto Laporan"
                                             style="max-height: 300px; cursor: pointer;"
                                             onclick="window.open('../uploads/<?= htmlspecialchars($data['foto']) ?>', '_blank')">
                                        <div class="mt-2">
                                            <a href="../uploads/<?= htmlspecialchars($data['foto']) ?>" 
                                               class="btn btn-sm btn-primary" 
                                               target="_blank">
                                                <i class="bi bi-arrows-fullscreen"></i> Lihat Fullscreen
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <!-- Umpan Balik Admin -->
                                <div class="mb-3">
                                    <label class="fw-bold">
                                        <i class="bi bi-chat-dots-fill text-success"></i> Umpan Balik Admin:
                                    </label>
                                    <div class="feedback-card p-3 rounded mt-2">
                                        <?php if (!empty($data['feedback'])): ?>
                                            <div class="text-dark">
                                                <?= nl2br(htmlspecialchars($data['feedback'])) ?>
                                            </div>
                                            <small class="text-muted">
                                                <i class="bi bi-clock"></i> Diberikan oleh Admin
                                            </small>
                                        <?php else: ?>
                                            <span class="text-muted">
                                                <i class="bi bi-clock-history"></i> Belum ada umpan balik dari admin
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="bi bi-x-circle"></i> Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Foto -->
                <div class="modal fade" id="fotoModal<?= $data['id_aspirasi']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="bi bi-image-fill"></i> Foto Pendukung Laporan
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <?php if (!empty($data['foto'])): ?>
                                    <img src="../uploads/<?= htmlspecialchars($data['foto']) ?>" 
                                         class="img-fluid rounded" 
                                         alt="Foto Laporan"
                                         style="max-height: 500px;">
                                    <div class="mt-3">
                                        <a href="../uploads/<?= htmlspecialchars($data['foto']) ?>" 
                                           class="btn btn-primary" 
                                           target="_blank">
                                            <i class="bi bi-box-arrow-up-right"></i> Buka di Tab Baru
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted">
                                        <i class="bi bi-camera-slash"></i> Tidak ada foto pendukung
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle-fill"></i> Anda belum memiliki laporan. 
                    <a href="?page=buat_laporan" class="alert-link">Buat laporan sekarang</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Script untuk Filter dan Search -->
<script>
    // Filter berdasarkan status
    document.getElementById('filterStatus').addEventListener('change', function() {
        const status = this.value;
        const cards = document.querySelectorAll('.laporan-card');
        
        cards.forEach(card => {
            if (status === 'all' || card.dataset.status === status) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Pencarian
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase();
        const cards = document.querySelectorAll('.laporan-card');
        
        cards.forEach(card => {
            const cardText = card.textContent.toLowerCase();
            if (cardText.includes(searchText)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>


<?php
mysqli_close($conn);
?>