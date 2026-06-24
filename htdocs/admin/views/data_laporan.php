<?php
include '../config/koneksi.php';

// ============================================================
// Fungsi helper untuk URL foto
// ============================================================
function getFotoUrl($filename) {
    if (empty($filename)) return false;
    return "/pengaduan-sarana/uploads/" . $filename;
}

// ============================================================
// Ambil parameter filter dari GET
// ============================================================
$filter_type = $_GET['filter_type'] ?? 'all';
$filter_value = $_GET['filter_value'] ?? '';

// ============================================================
// Bangun query WHERE berdasarkan filter (prepared statements)
// ============================================================
$where_clause = "";
$bind_type = "";
$bind_value = null;

$allowed_filters = ['tanggal', 'bulan', 'siswa', 'kategori', 'all'];
if (!in_array($filter_type, $allowed_filters)) {
    $filter_type = 'all';
}

if ($filter_type == 'tanggal' && !empty($filter_value)) {
    $where_clause = "WHERE DATE(aspirasi.tanggal_aspirasi) = ?";
    $bind_type = "s";
    $bind_value = $filter_value;
} 
elseif ($filter_type == 'bulan' && !empty($filter_value)) {
    $where_clause = "WHERE DATE_FORMAT(aspirasi.tanggal_aspirasi, '%Y-%m') = ?";
    $bind_type = "s";
    $bind_value = $filter_value;
}
elseif ($filter_type == 'siswa' && !empty($filter_value)) {
    $where_clause = "WHERE aspirasi.nis = ?";
    $bind_type = "s";
    $bind_value = $filter_value;
}
elseif ($filter_type == 'kategori' && !empty($filter_value)) {
    $where_clause = "WHERE kategori_prasarana.id_kategori_prasarana = ?";
    $bind_type = "i";
    $bind_value = intval($filter_value);
}

// ============================================================
// Query utama dengan join dan filter
// ============================================================
$sql = "SELECT 
    aspirasi.*, 
    siswa.nama AS nama_pelapor,
    siswa.nis,
    sarana.prasarana, 
    sarana.jenis_sarana,
    kategori_prasarana.kategori,
    kategori_prasarana.id_kategori_prasarana,
    kategori_laporan.kategori_laporan
FROM aspirasi
LEFT JOIN siswa ON aspirasi.nis = siswa.nis
LEFT JOIN sarana ON aspirasi.id_sarana = sarana.id_sarana
LEFT JOIN kategori_laporan ON aspirasi.id_kategori_laporan = kategori_laporan.id_kategori_laporan
LEFT JOIN kategori_prasarana 
ON aspirasi.id_kategori_prasarana = kategori_prasarana.id_kategori_prasarana $where_clause
ORDER BY 
    CASE 
        WHEN aspirasi.status = 'Menunggu' THEN 1
        WHEN aspirasi.status = 'Proses' THEN 2
        WHEN aspirasi.status = 'Selesai' THEN 3
        ELSE 4
    END,
    aspirasi.tanggal_aspirasi ASC";

$stmt_laporan = $conn->prepare($sql);
if ($bind_value !== null) {
    $stmt_laporan->bind_param($bind_type, $bind_value);
}
$stmt_laporan->execute();
$query = $stmt_laporan->get_result();
if(!$query){
    die("Terjadi kesalahan pada query");
}

// ============================================================
// Ambil data untuk dropdown filter (daftar siswa, kategori, dll)
// ============================================================
$siswa_list = mysqli_query($conn, "SELECT nis, nama FROM siswa ORDER BY nama");
$kategori_list = mysqli_query($conn, "SELECT id_kategori_prasarana, kategori FROM kategori_prasarana ORDER BY kategori");
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Laporan - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />

<div class="container mt-4 mb-5">


    <?php if(isset($_GET['status'])): ?>
    <div class="modal fade" id="notifModal" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <!-- modal kecil -->
            <div class="modal-content">

                <!-- HEADER -->
                <div class="modal-header">
                    <h5 class="modal-title">Notifikasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- BODY -->
                <div class="modal-body text-center">

                    <?php if($_GET['status'] == 'feedback_sukses'): ?>
                    <p class="text-success mb-0">✅ Umpan balik berhasil dikirim</p>

                    <?php elseif($_GET['status'] == 'feedback_gagal'): ?>
                    <p class="text-danger mb-0">❌ Gagal mengirim umpan balik</p>

                    <?php elseif($_GET['status'] == 'edit_sukses'): ?>
                    <p class="text-success mb-0">✅ Status berhasil diubah</p>

                    <?php elseif($_GET['status'] == 'edit_gagal'): ?>
                    <p class="text-danger mb-0">❌ Gagal mengubah status</p>

                    <?php elseif($_GET['status'] == 'hapus_sukses'): ?>
                    <p class="text-success mb-0">✅ Laporan berhasil dihapus</p>

                    <?php elseif($_GET['status'] == 'hapus_gagal'): ?>
                    <p class="text-danger mb-0">❌ Gagal menghapus laporan</p>
                    <?php endif; ?>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer justify-content-center">
                    <button class="btn btn-primary btn-sm" data-bs-dismiss="modal">OK</button>
                </div>

            </div>
        </div>
    </div>
    <?php endif; ?>


    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content text-center">
                <div class="modal-body" id="statusMessage"></div>
                <div class="modal-footer justify-content-center">
                    <button class="btn btn-primary btn-sm" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>


    <h1 class="mt-4">Data Laporan</h1>

    <!-- ============================================= -->
    <!-- FORM FILTER DINAMIS                              -->
    <!-- ============================================= -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-filter"></i> Filter Laporan
        </div>
        <div class="card-body">
            <form method="GET" id="filterForm" class="row g-3 align-items-end">
                <input type="hidden" name="page" value="laporan">

                <!-- Tipe filter -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Tipe Filter</label>
                    <select name="filter_type" id="filter_type" class="form-select">
                        <option value="all" <?= $filter_type == 'all' ? 'selected' : '' ?>>📋 Keseluruhan
                        </option>
                        <option value="tanggal" <?= $filter_type == 'tanggal' ? 'selected' : '' ?>>📅 Per
                            Tanggal</option>
                        <option value="bulan" <?= $filter_type == 'bulan' ? 'selected' : '' ?>>🗓️ Per Bulan
                        </option>
                        <option value="siswa" <?= $filter_type == 'siswa' ? 'selected' : '' ?>>👨‍🎓 Per Siswa
                        </option>
                        <option value="kategori" <?= $filter_type == 'kategori' ? 'selected' : '' ?>>🏷️ Per
                            Kategori Prasarana</option>
                    </select>
                </div>

                <!-- Nilai filter (dinamis) -->
                <div class="col-md-3" id="filter_value_container">
                    <?php if($filter_type == 'tanggal'): ?>
                    <label class="form-label fw-bold">Pilih Tanggal</label>
                    <input type="date" name="filter_value" class="form-control"
                        value="<?= htmlspecialchars($filter_value) ?>">
                    <?php elseif($filter_type == 'bulan'): ?>
                    <label class="form-label fw-bold">Pilih Bulan & Tahun</label>
                    <input type="month" name="filter_value" class="form-control"
                        value="<?= htmlspecialchars($filter_value) ?>">
                    <?php elseif($filter_type == 'siswa'): ?>
                    <label class="form-label fw-bold">Pilih Siswa</label>
                    <select name="filter_value" class="form-select">
                        <option value="">-- Pilih Siswa --</option>
                        <?php while($sis = mysqli_fetch_assoc($siswa_list)): ?>
                        <option value="<?= $sis['nis'] ?>" <?= ($filter_value == $sis['nis']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sis['nama']) ?> (<?= $sis['nis'] ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                    <?php elseif($filter_type == 'kategori'): ?>
                    <label class="form-label fw-bold">Pilih Kategori Prasarana</label>
                    <select name="filter_value" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <?php while($kat = mysqli_fetch_assoc($kategori_list)): ?>
                        <option value="<?= $kat['id_kategori_prasarana'] ?>"
                            <?= ($filter_value == $kat['id_kategori_prasarana']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kat['kategori']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                    <?php else: ?>
                    <!-- filter all -> tidak perlu input -->
                    <input type="hidden" name="filter_value" value="">
                    <?php endif; ?>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="?page=laporan" class="btn btn-secondary w-100">
                            <i class="fas fa-undo-alt"></i> Reset Filter
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data Laporan -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelapor</th>
                            <!-- <th>NIS</th> -->
                            <th>Kategori Laporan</th>
                            <th>Prasarana dan Sarana</th>
                            <!-- <th>Sarana</th> -->
                            <th>Tanggal Laporan</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            <!-- <th>Foto</th> -->
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if(mysqli_num_rows($query) == 0){
                            echo '<tr><td colspan="10" class="text-center">Tidak ada laporan yang ditemukan.</td></tr>';
                        }
                        while ($data = mysqli_fetch_assoc($query)) :
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($data['nama_pelapor'] ?? '-') ?></td>
                            <!-- <td><?= htmlspecialchars($data['nis'] ?? '-') ?></td> -->
                            <td><?= htmlspecialchars($data['kategori_laporan'] ?? '-') ?></td>
                            <td>
                                <?php
if($data['kategori_laporan'] == 'Pengadaan'){
    echo htmlspecialchars($data['kategori']) . ' - (Pengadaan)';
} else {
    echo htmlspecialchars($data['kategori'] . ' - ' . $data['jenis_sarana']);
}?>
                            </td> <!-- <td><?= htmlspecialchars($data['jenis_sarana'] ?? '-') ?></td> -->
                            <td><?= htmlspecialchars($data['tanggal_aspirasi']) ?></td>
                            <td id="status-<?= $data['id_aspirasi']; ?>">
                                <?php
                                $status_class = '';
                                if($data['status'] == 'Selesai') $status_class = 'badge bg-success';
                                elseif($data['status'] == 'Proses') $status_class = 'badge bg-warning';
                                else $status_class = 'badge bg-secondary';
                                echo "<span class='$status_class'>" . htmlspecialchars($data['status']) . "</span>";
                                ?>
                            </td>
                            <td>
                                <?php if(!empty($data['feedback'])): ?>
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Sudah</span>
                                <?php else: ?>
                                <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> Belum</span>
                                <?php endif; ?>
                            </td>
                            <!-- <td>
                                <?php if (!empty($data['foto'])): ?>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                    data-bs-target="#fotoModal<?= $data['id_aspirasi']; ?>">
                                    <i class="bi bi-image"></i> Lihat Foto
                                </button>
                                <?php else: ?>
                                <span class="badge bg-secondary"><i class="bi bi-camera"></i> Tidak ada</span>
                                <?php endif; ?>
                            </td> -->
                            <td>
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#detailModal<?= $data['id_aspirasi']; ?>">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                            </td>
                        </tr>

                        <!-- ========== MODAL DETAIL ========== -->
                        <div class="modal fade" id="detailModal<?= $data['id_aspirasi']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Laporan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- informasi lengkap -->
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Nama Pelapor</label>
                                                <input type="text" class="form-control"
                                                    value="<?= htmlspecialchars($data['nama_pelapor'] ?? '-') ?>"
                                                    readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">NIS</label>
                                                <input type="text" class="form-control"
                                                    value="<?= htmlspecialchars($data['nis'] ?? '-') ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Tanggal Laporan</label>
                                                <input type="text" class="form-control"
                                                    value="<?= htmlspecialchars($data['tanggal_aspirasi']) ?>" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Kategori Laporan</label>
                                                <input type="text" class="form-control"
                                                    value="<?= htmlspecialchars($data['kategori_laporan'] ?? '-') ?>"
                                                    readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Prasarana</label>
                                                <input type="text" class="form-control"
                                                    value="<?= htmlspecialchars($data['kategori'] ?? '-') ?>" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Sarana</label>
                                            <?php
                                            if($data['kategori_laporan'] == 'Pengadaan'){
                                                preg_match('/\[PENGAJUAN BARANG: (.*?)\]/', $data['isi_aspirasi'], $match);
                                                $nama_barang = $match[1] ?? 'Pengajuan barang';
                                            } else {
                                                $nama_barang = $data['jenis_sarana'] ?? '-';
                                            }
                                            ?>

                                            <input type="text" class="form-control"
                                            value="<?= htmlspecialchars($nama_barang) ?>" readonly>
                                            </div>
                                        </div>
                                            <!-- <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Kategori Prasarana</label>
                                                <input type="text" class="form-control"
                                                    value="<?= htmlspecialchars($data['kategori'] ?? '-') ?>" readonly>
                                            </div>
                                        </div> -->
                                            <div class="mb-2">
                                                <label class="form-label fw-bold">Foto Pendukung</label>
                                                <div class="modal-body text-center">
                                                    <?php if (!empty($data['foto'])): ?>
                                                    <img src="../uploads/<?= htmlspecialchars($data['foto']) ?>"
                                                        class="img-fluid rounded" style="max-height: 200px;">
                                                    <div class="mt-3">
                                                        <a href="../uploads/<?= htmlspecialchars($data['foto']) ?>"
                                                            class="btn btn-primary" target="_blank">Buka di Tab Baru</a>
                                                    </div>
                                                    <?php else: ?>
                                                    <p class="text-muted">Tidak ada foto</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label fw-bold">Isi Laporan</label>
                                                <textarea class="form-control" rows="4"
                                                    readonly><?= htmlspecialchars($data['isi_aspirasi'] ?? '') ?></textarea>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label fw-bold">Status</label>
                                                <input type="text" id="modal-status-<?= $data['id_aspirasi']; ?>"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($data['status']) ?>">
                                            </div>
                                        </div>
                                        <div class="mb-3 ms-3">
                                            <button class="btn btn-primary btn-sm"
                                                onclick="openFeedbackModal(<?= $data['id_aspirasi']; ?>)">
                                                Beri Umpan Balik
                                            </button>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#hapusModal<?= $data['id_aspirasi']; ?>">
                                                Hapus
                                            </button>

                                            <button type="button" class="btn btn-success"
                                                onclick="updateStatus(<?= $data['id_aspirasi']; ?>)">
                                                Simpan Status
                                            </button>

                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>
            <!-- ========== MODAL UMPAN BALIK ========== -->
            <div class="modal fade" id="umpanbalikModal<?= $data['id_aspirasi']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="proses_feedback.php" method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title">Kirim Umpan Balik</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id_aspirasi" value="<?= $data['id_aspirasi']; ?>">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Isi Laporan</label>
                                    <textarea class="form-control" rows="2"
                                        readonly><?= htmlspecialchars($data['isi_aspirasi'] ?? '') ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Umpan Balik Admin</label>

                                    <?php if(empty($data['feedback'])): ?>
                                    <!-- BELUM ADA FEEDBACK -->
                                    <textarea class="form-control" name="feedback" rows="4" required
                                        placeholder="Tulis umpan balik..."></textarea>
                                    <?php else: ?>
                                    <!-- SUDAH ADA FEEDBACK -->
                                    <textarea class="form-control" rows="4" readonly><?php echo htmlspecialchars($data['feedback']); ?>
                                                     </textarea>
                                    <?php endif; ?>

                                </div>
                            </div>
                            <div class="modal-footer">
                                <?php if(empty($data['feedback'])): ?>
                                <button class="btn btn-primary">Kirim</button>
                                <?php else: ?>
                                <button class="btn btn-success" disabled>Sudah Dikirim</button>
                                <?php endif; ?>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Foto
                        <div class="modal fade" id="fotoModal<?= $data['id_aspirasi']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Foto Pendukung</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    
                                </div>
                            </div>
                        </div> -->

            <!-- Modal Hapus -->
            <div class="modal fade" id="hapusModal<?= $data['id_aspirasi']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="hapus_laporan.php" method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title">Hapus Laporan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>Yakin ingin menghapus laporan ini?</p>
                                <input type="hidden" name="id_aspirasi" value="<?= $data['id_aspirasi']; ?>">
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="hapus" class="btn btn-danger">Hapus</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php endwhile; ?>
            </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<script>
// ============================================================
// FUNCTION: Buka modal feedback setelah modal detail ditutup
// ============================================================
function openFeedbackModal(id) {
    let detailEl = document.getElementById('detailModal' + id);
    let feedbackEl = document.getElementById('umpanbalikModal' + id);

    let detailModal = bootstrap.Modal.getOrCreateInstance(detailEl);

    const handler = function() {
        let feedbackModal = bootstrap.Modal.getOrCreateInstance(feedbackEl);
        feedbackModal.show();

        // hapus event biar gak numpuk
        detailEl.removeEventListener('hidden.bs.modal', handler);
    };

    detailEl.addEventListener('hidden.bs.modal', handler);
    detailModal.hide();
}

// ============================================================
// EVENT: Saat semua modal feedback dibuka / ditutup
// ============================================================
document.querySelectorAll('[id^="umpanbalikModal"]').forEach(modal => {

    // Fix backdrop nyangkut
    modal.addEventListener('hidden.bs.modal', function() {
        document.body.classList.remove('modal-open');
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    });

    // ============================================================
    // EVENT: Saat modal feedback dibuka → ubah status ke Proses
    // ============================================================
    modal.addEventListener('show.bs.modal', function() {

        let idAspirasi = this.id.replace('umpanbalikModal', '');
        let statusInput = document.getElementById('modal-status-' + idAspirasi);

        if (statusInput && statusInput.value === 'Menunggu') {

            fetch('update_status_proses.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'id_aspirasi=' + encodeURIComponent(idAspirasi)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('status-' + idAspirasi).innerHTML =
                            '<span class="badge bg-warning">Proses</span>';

                        statusInput.value = 'Proses';
                        showNotif('Status berubah ke Proses', 'warning');
                    }
                });
        }
    });
});

// ============================================================
// FUNCTION: Notifikasi alert dinamis
// ============================================================
function showNotif(message, type = 'success') {
    const notifArea = document.getElementById('notif-area');
    if (!notifArea) return;

    const notif = document.createElement('div');
    notif.className = `alert alert-${type} alert-dismissible fade show`;
    notif.innerHTML = `${message} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;

    notifArea.innerHTML = '';
    notifArea.appendChild(notif);

    // 🔥 AUTO SCROLL KE ATAS (ke notif)
    notifArea.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });

    // auto hilang
    setTimeout(() => notif.remove(), 4000);
}

if (window.history.replaceState) {
    let url = new URL(window.location);
    url.searchParams.delete('status');
    window.history.replaceState({}, document.title, url);
}

// ============================================================
// FUNCTION: Update status jadi "Selesai"
// ============================================================
function updateStatus(id) {

    console.log("klik tombol jalan, id:", id);

    // ambil element modal detail
    let detailEl = document.getElementById('detailModal' + id);
    let detailModal = bootstrap.Modal.getOrCreateInstance(detailEl);

    // ambil modal notifikasi
    let modalEl = document.getElementById('statusModal');
    let modalNotif = new bootstrap.Modal(modalEl);
    let msg = document.getElementById('statusMessage');

    // 👉 CLOSING MODAL DETAIL DULU
    const handler = function() {

        // 👉 setelah detail ketutup, baru lanjut fetch
        fetch('update_laporan.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id_aspirasi=' + encodeURIComponent(id) +
                    '&status=Selesai&update=1'
            })
            .then(response => response.text()) // 🔥 ambil raw dulu
            .then(text => {
                console.log("RAW RESPONSE:", text); // debug penting

                let data;
                try {
                    data = JSON.parse(text); // parse manual
                } catch (e) {
                    throw new Error("Response bukan JSON");
                }

                if (data.success) {
                    document.getElementById('status-' + id).innerHTML =
                        '<span class="badge bg-success">Selesai</span>';

                    msg.innerHTML = '<span class="text-success">✅ ' + data.message + '</span>';
                } else {
                    msg.innerHTML = '<span class="text-danger">❌ ' + data.message + '</span>';
                }

                modalNotif.show();
            })
            .catch((err) => {
                console.error(err);
                msg.innerHTML = '<span class="text-danger">❌ Terjadi error sistem</span>';
                modalNotif.show();
            });

        // hapus event biar gak numpuk
        detailEl.removeEventListener('hidden.bs.modal', handler);
    };

    // pas modal detail beneran udah ke-close → jalanin handler
    detailEl.addEventListener('hidden.bs.modal', handler);

    // trigger close modal detail
    detailModal.hide();
}

// EVENT: Auto submit filter

document.getElementById('filter_type').addEventListener('change', function() {
    let filterValueInput = document.querySelector('input[name="filter_value"], select[name="filter_value"]');
    if (filterValueInput) {
        filterValueInput.value = '';
    }
    document.getElementById('filterForm').submit();
});

// ============================================================
// FIX: backdrop nyangkut untuk SEMUA modal detail
// ============================================================
document.querySelectorAll('[id^="detailModal"]').forEach(modal => {
    modal.addEventListener('hidden.bs.modal', function() {
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {

    let notifModal = document.getElementById('notifModal');

    // kalau ada status → tampilkan modal
    if (notifModal) {
        let modal = new bootstrap.Modal(notifModal);
        modal.show();
    }

});
</script>
