<?php
// Path koneksi yang benar (naik 2 tingkat ke folder config)
include '../config/koneksi.php';

// Ambil semua kategori prasarana
$sql = "SELECT * FROM kategori_prasarana ORDER BY kategori ASC";
$query = mysqli_query($conn, $sql);
if (!$query) {
    die("Query Error: " . mysqli_error($conn));
}
?> 

<div class="container mt-4 mb-5">

    <h1 class="mt-4">Data Kategori Sarana dan Prasarana</h1>

    <!-- Tombol navigasi statis (opsional) -->
    <div class="mb-4">
        <a href="?page=sarana_kelas" class="btn btn-dark btn-lg">Kelas</a>
        <a href="?page=sarana_perpustakaan" class="btn btn-dark btn-lg">Perpustakaan</a>
        <a href="?page=sarana_labkomputer" class="btn btn-dark btn-lg">Lab Komputer</a>
        <a href="?page=sarana_lapangan" class="btn btn-dark btn-lg">Lapangan</a>
        <a href="?page=sarana_toilet" class="btn btn-dark btn-lg">Toilet</a>
    </div>

    <!-- DROPDOWN DINAMIS DARI DATABASE -->
    <div class="mb-4">
        <label for="prasaranaSelect" class="form-label fw-bold">Pilih Prasarana :</label>
        <select id="prasaranaSelect" class="form-select w-25">
            <option value="">-- Pilih Kategori --</option>
            <?php
        // Ambil ulang data untuk dropdown (atau pakai ulang $query, tapi reset pointer)
        $sqlDrop = "SELECT * FROM kategori_prasarana ORDER BY kategori ASC";
        $queryDrop = mysqli_query($conn, $sqlDrop);
        while ($row = mysqli_fetch_assoc($queryDrop)) {
            // Buat slug: "sarana_" + lowercase + ganti spasi jadi underscore
            $slug = 'sarana_' . strtolower(str_replace(' ', '_', $row['kategori']));
            echo "<option value='{$slug}'>{$row['kategori']}</option>";
        }
        ?>
        </select>
    </div>

    <div class="row mb-3">
        <h1 class="h3 mb-0 text-gray-800">Data Kategori</h1>
    </div>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="col-md-3">
            <select class="form-select" id="sortSelect">
                <option>Urutkan</option>
                <option>A - Z</option>
                <option>Z - A</option>
            </select>
        </div>
        <button class="btn btn-primary btn-sm btn-icon-split" data-bs-toggle="modal" data-bs-target="#prasaranaModal">
            <span class="icon text-white-50"><i class="fas fa-user-plus"></i></span>
            <span class="text">Tambah Prasarana</span>
        </button>
    </div>

    <!-- Modal Tambah Prasarana -->
    <div class="modal fade" id="prasaranaModal" tabindex="-1" aria-labelledby="prasaranaModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><b>Tambah Prasarana</b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="tambah_prasarana.php" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label fw-bold text-primary">Nama Prasarana</label>
                            <input type="text" name="nama_prasarana" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="tambah_prasarana" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Status Pesan -->
    <?php if(isset($_GET['status'])): ?>
    <?php if($_GET['status'] == 'edit_sukses'): ?>
    <div class="alert alert-success">Data berhasil di edit</div>
    <?php elseif($_GET['status'] == 'edit_gagal'): ?>
    <div class="alert alert-danger">Data gagal di edit</div>
    <?php elseif($_GET['status'] == 'hapus_sukses'): ?>
    <div class="alert alert-success">Data berhasil di hapus</div>
    <?php elseif($_GET['status'] == 'hapus_gagal'): ?>
    <div class="alert alert-danger">Data gagal di hapus</div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Tabel daftar kategori prasarana -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="dataTable">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
            // Reset pointer hasil query
            mysqli_data_seek($query, 0);
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) :
            ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($data['kategori']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#editModal<?= $data['id_kategori_prasarana']; ?>">Edit</button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                data-bs-target="#hapusModal<?= $data['id_kategori_prasarana']; ?>">Hapus</button>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="editModal<?= $data['id_kategori_prasarana']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="edit.php" method="POST">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Edit Data Prasarana</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $data['id_kategori_prasarana']; ?>">
                                        <div class="form-group">
                                            <label>Nama Prasarana</label>
                                            <input type="text" name="kategori"
                                                value="<?= htmlspecialchars($data['kategori']); ?>"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="edit" class="btn btn-primary">Simpan</button>
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Kembali</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Hapus -->
                    <div class="modal fade" id="hapusModal<?= $data['id_kategori_prasarana']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="hapus.php" method="POST">
                                    <div class="modal-header bg-danger text-white">

                                        <h5 class="modal-title">Hapus Data</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Yakin ingin menghapus data ini?</p>
                                        <input type="hidden" name="id" value="<?= $data['id_kategori_prasarana']; ?>">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Redirect dropdown ke halaman sesuai pilihan
document.getElementById('prasaranaSelect').addEventListener('change', function() {
    let selected = this.value;
    if (selected) {
        window.location.href = '?page=' + selected;
    }
});

// Sorting sederhana untuk tabel
document.getElementById('sortSelect')?.addEventListener('change', function() {
    let sort = this.value;
    let table = document.getElementById('dataTable');
    let rows = Array.from(table.querySelectorAll('tbody tr'));
    let isAsc = (sort === 'A - Z');
    rows.sort((a, b) => {
        let namaA = a.cells[1].innerText.trim();
        let namaB = b.cells[1].innerText.trim();
        return isAsc ? namaA.localeCompare(namaB) : namaB.localeCompare(namaA);
    });
    rows.forEach(row => table.querySelector('tbody').appendChild(row));
});
</script>