<?php
include '../config/koneksi.php';
$sql = "SELECT * FROM sarana WHERE id_kategori_prasarana = '4'";
$query = mysqli_query($conn, $sql);

// Ambil semua kategori untuk dropdown
$sqlKategori = "SELECT * FROM kategori_prasarana ORDER BY kategori ASC";
$queryKategori = mysqli_query($conn, $sqlKategori);
if (!$queryKategori) {
    die("Query Error: " . mysqli_error($conn));
}

// Ambil parameter sort
$sort = $_GET['sort'] ?? '';

// Tentukan ORDER BY berdasarkan $sort
switch ($sort) {
    case 'nama_asc':
        $orderBy = "ORDER BY prasarana ASC, jenis_sarana ASC";
        break;
    case 'nama_desc':
        $orderBy = "ORDER BY prasarana DESC, jenis_sarana DESC";
        break;
    case 'jumlah_asc':
    $orderBy = "ORDER BY (jumlah_baik + jumlah_rusak_ringan + jumlah_rusak_berat) ASC";
    break;

    case 'jumlah_desc':
    $orderBy = "ORDER BY (jumlah_baik + jumlah_rusak_ringan + jumlah_rusak_berat) DESC";
    break;
    default:
        $orderBy = "ORDER BY prasarana ASC";
}

$sql = "SELECT * FROM sarana WHERE id_kategori_prasarana = '4' $orderBy";
$query = mysqli_query($conn, $sql);

if (!empty($_SESSION['success'])) {
    echo "<script>alert('{$_SESSION['success']}');</script>";
    unset($_SESSION['success']);
}
if (!empty($_SESSION['error'])) {
    echo "<script>alert('{$_SESSION['error']}');</script>";
    unset($_SESSION['error']);
}
?>

<div class="container mt-4 mb-5">

<h1 class="mt-4"><a href="?page=prasarana" class="text-dark text-decoration-none fw-bold">Sarana dan Prasarana</a></h1>
    <div class="mb-4">
        <a href="?page=sarana_kelas" class="btn btn-dark btn-lg">Kelas</a>
        <a href="?page=sarana_perpustakaan" class="btn btn-dark btn-lg">Perpustakaan</a>
        <a href="?page=sarana_labkomputer" class="btn btn-dark btn-lg">Lab Komputer</a>
        <a href="?page=sarana_lapangan" class="btn btn-dark btn-lg">Lapangan</a>
        <a href="?page=sarana_toilet" class="btn btn-dark btn-lg">Toilet</a>
    </div>

    <!-- DROPDOWN DINAMIS -->
    <label for="prasaranaSelect" class="form-label fw-bold mt-2">Atau pilih dari dropdown:</label>
    <select id="prasaranaSelect" class="form-select w-25">
        <option value="">-- Pilih Kategori --</option>
        <?php
        mysqli_data_seek($queryKategori, 0);
        while ($row = mysqli_fetch_assoc($queryKategori)) {
            $slug = 'sarana_' . strtolower(str_replace(' ', '_', $row['kategori']));
            $selected = (isset($_GET['page']) && $_GET['page'] == $slug) ? 'selected' : '';
            echo "<option value='{$slug}' {$selected}>{$row['kategori']}</option>";
        }
        ?>
    </select>

    <!-- Button Tambah -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Lapangan</h1>
        <button class="btn btn-primary btn-sm btn-icon-split" data-bs-toggle="modal" data-bs-target="#lapanganModal">
            <span class="icon text-white-50"><i class="fas fa-user-plus"></i></span>
            <span class="text">Tambah Sarana</span>
        </button>
    </div>

    <!-- Tambah Sarana (Modal) -->
    <div class="modal fade" id="lapanganModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle"><b>Tambah Sarana</b></h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="../admin/tambah_sarana.php" method="POST">
                        <input type="hidden" name="id_kategori_prasarana" value="4">
                        
                        <div class="form-group">
                            <label class="form-label font-weight-bold text-primary" for="nama_sarana_lapangan">Nama Lapangan</label>
                            <input type="text" name="prasarana" class="form-control" id="nama_sarana_lapangan" placeholder="Lapangan" required readonly value="Lapangan">
                        </div>
                        <div class="form-group">
                            <label class="form-label font-weight-bold text-primary" for="jenis_sarana">Jenis Sarana</label>
                            <input type="text" name="jenis_sarana" class="form-control" id="jenis_sarana" placeholder="Jenis Sarana" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label font-weight-bold text-primary" for="jumlah">Jumlah Sarana</label>
                            <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="Jumlah Sarana" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Baik</label>
                            <input type="number" name="jumlah_baik" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Rusak Ringan</label>
                            <input type="number" name="jumlah_rusak_ringan" class="form-control" value="0">
                        </div>

                        <div class="form-group">
                            <label>Jumlah Rusak Berat</label>
                            <input type="number" name="jumlah_rusak_berat" class="form-control" value="0">
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="tambah_sarana" class="btn btn-primary">Tambah</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <form method="GET" id="sortForm">
                <input type="hidden" name="page" value="<?= htmlspecialchars($_GET['page'] ?? 'prasarana') ?>">
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="">Urutkan</option>
                    <option value="nama_asc"
                        <?= isset($_GET['sort']) && $_GET['sort'] == 'nama_asc' ? 'selected' : '' ?>>Nama A-Z</option>
                    <option value="nama_desc"
                        <?= isset($_GET['sort']) && $_GET['sort'] == 'nama_desc' ? 'selected' : '' ?>>Nama Z-A</option>
                    <option value="jumlah_desc"
                        <?= isset($_GET['sort']) && $_GET['sort'] == 'jumlah_desc' ? 'selected' : '' ?>>Jumlah
                        (Tertinggi)</option>
                    <option value="kondisi_baik"
                        <?= isset($_GET['sort']) && $_GET['sort'] == 'kondisi_baik' ? 'selected' : '' ?>>Kondisi Baik
                    </option>
                    <option value="kondisi_ringan"
                        <?= isset($_GET['sort']) && $_GET['sort'] == 'kondisi_ringan' ? 'selected' : '' ?>>Kondisi Rusak
                        Ringan</option>
                    <option value="kondisi_berat"
                        <?= isset($_GET['sort']) && $_GET['sort'] == 'kondisi_berat' ? 'selected' : '' ?>>Kondisi Rusak
                        Berat</option>
                </select>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Jenis Sarana</th>
                        <th>Jumlah Barang</th>
                        <th>Kondisi Baik</th>
                        <th>Kondisi Rusak Ringan</th>
                        <th>Kondisi Rusak Berat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-light">
                    <?php
                    $no = 1;
                    while ($data = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($data['prasarana']); ?></td>
                        <td><?= htmlspecialchars($data['jenis_sarana']); ?></td>
                        <td>
                            <?= $data['jumlah_baik'] + $data['jumlah_rusak_ringan'] + $data['jumlah_rusak_berat']; ?>
                        </td>
                        <td><?= $data['jumlah_baik']; ?></td>
                        <td><?= $data['jumlah_rusak_ringan']; ?></td>
                        <td><?= $data['jumlah_rusak_berat']; ?></td>

                        <td>
                            <button class="btn btn-sm btn-primary btn-edit" data-id="<?= $data['id_sarana']; ?>"
                                data-prasarana="<?= htmlspecialchars($data['prasarana']); ?>"
                                data-jenis_sarana="<?= htmlspecialchars($data['jenis_sarana']); ?>"
                                data-baik="<?= $data['jumlah_baik']; ?>"
                                data-ringan="<?= $data['jumlah_rusak_ringan']; ?>"
                                data-berat="<?= $data['jumlah_rusak_berat']; ?>" data-bs-toggle="modal"
                                data-bs-target="#editModal">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger btn-hapus" data-id="<?= $data['id_sarana']; ?>"
                                data-bs-toggle="modal" data-bs-target="#hapusModal">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><b>Edit Sarana</b></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="../admin/edit_sarana.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_sarana" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Prasarana (Readonly)</label>
                        <input type="text" name="prasarana" id="edit_prasarana" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Sarana (Readonly)</label>
                        <input type="text" name="jenis_sarana" id="edit_jenis_sarana" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                            <label class="form-label font-weight-bold text-primary" for="jumlah_baik">Jumlah Baik</label>
                            <input type="number" name="jumlah_baik" class="form-control" id="jumlah_baik" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-bold text-primary" for="jumlah_rusak_ringan">Jumlah Rusak Ringan</label>
                            <input type="number" name="jumlah_rusak_ringan" class="form-control" id="jumlah_rusak_ringan" value="0">
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-bold text-primary" for="jumlah_rusak_berat">Jumlah Rusak Berat</label>
                            <input type="number" name="jumlah_rusak_berat" class="form-control" id="jumlah_rusak_berat" value="0">
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="hapusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><b>Hapus Sarana</b></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="../admin/hapus_sarana.php" method="POST">
                <div class="modal-body">
                    <p>Yakin ingin menghapus data sarana ini?</p>
                    <input type="hidden" name="id_sarana" id="hapus_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="hapus" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const prasaranaSelect = document.getElementById('prasaranaSelect');
if (prasaranaSelect) {
    prasaranaSelect.addEventListener('change', function() {
        let selected = this.value;
        if (selected) {
            window.location.href = '?page=' + selected;
        }
    });
}

document.querySelectorAll('.btn-edit').forEach(button => {
    button.addEventListener('click', function() {
        document.getElementById('edit_id').value = this.dataset.id;
        document.getElementById('edit_prasarana').value = this.dataset.prasarana;
        document.getElementById('edit_jenis_sarana').value = this.dataset.jenis_sarana;
        document.getElementById('edit_baik').value = this.dataset.baik;
        document.getElementById('edit_ringan').value = this.dataset.ringan;
        document.getElementById('edit_berat').value = this.dataset.berat;
    });
});

document.querySelectorAll('.btn-hapus').forEach(button => {
    button.addEventListener('click', function() {
        document.getElementById('hapus_id').value = this.dataset.id;
    });
});
</script>