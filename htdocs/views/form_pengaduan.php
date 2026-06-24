<?php
$conn = new mysqli("sql100.infinityfree.com", "if0_41775254", "uQMsJXPy6ZROWwC", "if0_41775254_db_pengaduan");
if ($conn->connect_error) die("Koneksi gagal");

// Pesan notifikasi
$pesan = "";
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') 
    $pesan = '
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Laporan berhasil dikirim!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>';
    elseif ($_GET['status'] == 'upload_failed') $pesan = '<div class="alert alert-danger"> Gagal mengupload foto!</div>';
    elseif ($_GET['status'] == 'file_too_large') $pesan = '<div class="alert alert-danger"> Ukuran file terlalu besar! Maksimal 5MB.</div>';
    elseif ($_GET['status'] == 'invalid_type') $pesan = '<div class="alert alert-danger"> Format file tidak didukung! Gunakan JPG, JPEG, PNG, atau GIF.</div>';
    elseif ($_GET['status'] == 'db_error') $pesan = '<div class="alert alert-danger"> Gagal menyimpan laporan. Silakan coba lagi.</div>';
    elseif ($_GET['status'] == 'empty_fields') $pesan = '<div class="alert alert-danger"> Data tidak boleh kosong! Periksa kembali isian Anda.</div>';
}

// Ambil data prasarana & sarana untuk dropdown
$query_prasarana = "SELECT DISTINCT k.id_kategori_prasarana, k.kategori 
                    FROM kategori_prasarana k 
                    INNER JOIN sarana s ON k.id_kategori_prasarana = s.id_kategori_prasarana 
                    ORDER BY k.kategori";
$result_prasarana = $conn->query($query_prasarana);
if (!$result_prasarana) {
    error_log("Query error (form prasarana): " . $conn->error);
    echo '<div class="alert alert-danger">Gagal memuat data prasarana.</div>';
    return;
}

$query_sarana = "SELECT id_sarana, id_kategori_prasarana, prasarana, jenis_sarana FROM sarana ORDER BY id_kategori_prasarana, jenis_sarana";
$result_sarana = $conn->query($query_sarana);
if (!$result_sarana) {
    error_log("Query error (form sarana): " . $conn->error);
    echo '<div class="alert alert-danger">Gagal memuat data sarana.</div>';
    return;
}
$sarana_by_prasarana = [];
while ($row = $result_sarana->fetch_assoc()) {
    $sarana_by_prasarana[$row['id_kategori_prasarana']][] = $row;
}
$conn->close();
?>

<section class="mb-5 mt-1">
    <div class="container-fluid px-3 px-md-4 mt-4">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white p-4">
                <h2 class="h3 mb-0 fw-bold"><i class="bi bi-megaphone-fill me-2"></i> Layanan Aspirasi dan Pengaduan
                    Online</h2>
            </div>
            <div class="card-body p-4 p-lg-5">
                <?= $pesan ?>
                <form id="laporanForm" method="POST" action="simpan_laporan.php" enctype="multipart/form-data">
                    <input type="hidden" name="nis" value="<?= htmlspecialchars($_SESSION['nis'] ?? '') ?>">

                    <!-- Klasifikasi Laporan -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Klasifikasi Laporan <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2 flex-wrap">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="klasifikasi" value="1"
                                    id="klas_kerusakan" required>
                                <label class="form-check-label"><span class="badge bg-danger">KERUSAKAN</span></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="klasifikasi" value="2"
                                    id="klas_pengadaan">
                                <label class="form-check-label"><span class="badge bg-success">PENGAJUAN</span></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="klasifikasi" value="3"
                                    id="klas_kehilangan">
                                <label class="form-check-label"><span class="badge bg-info">KEHILANGAN</span></label>
                            </div>
                        </div>
                        <div id="error-klasifikasi" class="text-danger small mt-1" style="display:none;">Pilih
                            klasifikasi laporan!</div>
                    </div>

                    <!-- Prasarana -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Prasarana <span class="text-danger">*</span></label>
                        <select class="form-select" id="prasarana" name="id_kategori_prasarana" required>
                            <option value="">-- Pilih Prasarana --</option>
                            <?php while ($prasarana = $result_prasarana->fetch_assoc()): ?>
                            <option value="<?= $prasarana['id_kategori_prasarana'] ?>">
                                <?= htmlspecialchars($prasarana['kategori']) ?></option>
                            <?php endwhile; ?>
                        </select>
                        <div id="error-prasarana" class="text-danger small mt-1" style="display:none;">Pilih prasarana!
                        </div>
                    </div>

                    <!-- Sarana (Dropdown untuk Kerusakan/Kehilangan) -->
                    <div class="mb-3" id="sarana-dropdown-container">
                        <label class="form-label fw-bold">Pilih Sarana <span class="text-danger">*</span></label>
                        <select class="form-select" id="sarana" name="id_sarana" disabled>
                            <option value="">-- Pilih Prasarana Terlebih Dahulu --</option>
                        </select>
                        <div id="error-sarana" class="text-danger small mt-1" style="display:none;">Pilih sarana!</div>
                    </div>

                    <!-- Kondisi Kerusakan (Hanya untuk Kerusakan) -->
                    <div class="mb-3" id="kondisi-container" style="display:none;">
                        <label class="form-label fw-bold">Kondisi Kerusakan <span class="text-danger">*</span></label>
                        <select class="form-select" name="kondisi" id="kondisi">
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>
                    </div>

                    <!-- Sarana (Input teks untuk Pengadaan) -->
                    <div class="mb-3" id="sarana-text-container" style="display: none;">
                        <label class="form-label fw-bold">Nama Sarana / Barang yang Diajukan <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="sarana_text" name="sarana_text"
                            placeholder="Contoh: Kursi lipat, Proyektor, Dll.">
                        <div id="error-sarana-text" class="text-danger small mt-1" style="display:none;">Isi nama
                            sarana/barang!</div>
                    </div>

                    <!-- Upload Foto -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Upload Foto Pendukung</label>
                        <input type="file" class="form-control" name="foto" accept="image/*"
                            onchange="previewImage(this)">
                        <div class="form-text">Format: JPG, JPEG, PNG, GIF (Maks. 5MB)</div>
                        <div id="preview-container" class="mt-2" style="display:none;">
                            <img id="foto-preview" src="#" class="img-thumbnail" style="max-height:200px;">
                            <button type="button" class="btn btn-sm btn-danger mt-1" onclick="removeImage()">Hapus
                                Foto</button>
                        </div>
                    </div>

                    <!-- Isi Laporan -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Isi Laporan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="isi_aspirasi" id="isi_aspirasi" rows="6" required
                            minlength="20"></textarea>
                        <div id="error-isi" class="text-danger small mt-1" style="display:none;">Isi laporan minimal 20
                            karakter!</div>
                    </div>

                    <!-- Tanggal Kejadian -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Kejadian <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="tanggal_aspirasi" id="tanggal_aspirasi" required
                            max="<?= date('Y-m-d') ?>">
                        <div id="error-tanggal" class="text-danger small mt-1" style="display:none;">Pilih tanggal
                            kejadian!</div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-outline-secondary btn-lg px-4"
                            onclick="resetForm()">Reset</button>
                        <button type="button" class="btn btn-primary btn-lg px-5"
                            onclick="validateForm()">KIRIM</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const alertBox = document.querySelector('.alert');
    if (alertBox) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});
</script>
<script>
const kondisiContainer = document.getElementById('kondisi-container');
const kondisiSelect = document.getElementById('kondisi');

// function toggleSaranaField() {
//     let isPengadaan = radioPengadaan.checked;

//     if (isPengadaan) {
//         dropdownContainer.style.display = 'none';
//         textContainer.style.display = 'block';
//         kondisiContainer.style.display = 'none';

//         saranaSelect.disabled = true;
//         kondisiSelect.value = '';
//     } else {
//         dropdownContainer.style.display = 'block';
//         textContainer.style.display = 'none';

//         kondisiContainer.style.display = 'block';
//     }
// }

const saranaData = <?= json_encode($sarana_by_prasarana) ?>;
const prasaranaSelect = document.getElementById('prasarana');
const saranaSelect = document.getElementById('sarana');
const saranaText = document.getElementById('sarana_text');
const dropdownContainer = document.getElementById('sarana-dropdown-container');
const textContainer = document.getElementById('sarana-text-container');
const radioKerusakan = document.getElementById('klas_kerusakan');
const radioPengadaan = document.getElementById('klas_pengadaan');
const radioKehilangan = document.getElementById('klas_kehilangan');

function updateSaranaDropdown() {
    const id = prasaranaSelect.value;
    saranaSelect.innerHTML = '<option value="">-- Pilih Sarana --</option>';
    if (id && saranaData[id]) {
        saranaSelect.disabled = false;
        saranaData[id].forEach(s => {
            let opt = document.createElement('option');
            opt.value = s.id_sarana;
            opt.textContent = `${s.prasarana} - ${s.jenis_sarana}`;
            saranaSelect.appendChild(opt);
        });
    } else {
        saranaSelect.disabled = true;
        saranaSelect.innerHTML = '<option value="">-- Pilih Prasarana Terlebih Dahulu --</option>';
    }
}

function toggleSaranaField() {
    let isKerusakan = radioKerusakan.checked;
    let isKehilangan = radioKehilangan.checked;
    let isPengadaan = radioPengadaan.checked;

    if (isPengadaan) {
        // Pengajuan
        dropdownContainer.style.display = 'none';
        textContainer.style.display = 'block';
        kondisiContainer.style.display = 'none';

        saranaSelect.disabled = true;
        saranaSelect.removeAttribute('required');
        saranaText.setAttribute('required', 'required');
        saranaSelect.value = "";
saranaText.value = "";

    } else if (isKerusakan) {
        // Kerusakan 
        dropdownContainer.style.display = 'block';
        textContainer.style.display = 'none';
        kondisiContainer.style.display = 'block';

        saranaText.removeAttribute('required');
        saranaSelect.setAttribute('required', 'required');

        if (prasaranaSelect.value) {
            saranaSelect.disabled = false;
        } else {
            saranaSelect.disabled = true;
        }
    } else if (isKehilangan) {
        // Kehilangan
        dropdownContainer.style.display = 'block';
        textContainer.style.display = 'none';
        kondisiContainer.style.display = 'none'; 

        saranaText.removeAttribute('required');
        saranaSelect.setAttribute('required', 'required');

        if (prasaranaSelect.value) {
            saranaSelect.disabled = false;
        } else {
            saranaSelect.disabled = true;
        }

        kondisiSelect.value = ''; // reset
    }

}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('foto-preview').src = e.target.result;
            document.getElementById('preview-container').style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    document.querySelector('input[name="foto"]').value = '';
    document.getElementById('preview-container').style.display = 'none';
    document.getElementById('foto-preview').src = '#';
}

function resetForm() {
    document.getElementById('laporanForm').reset();
    saranaSelect.disabled = true;
    saranaSelect.innerHTML = '<option value="">-- Pilih Prasarana Terlebih Dahulu --</option>';
    dropdownContainer.style.display = 'block'
    textContainer.style.display = 'none';
    document.getElementById('preview-container').style.display = 'none';
    document.querySelectorAll('[id^="error-"]').forEach(el => el.style.display = 'none');
    toggleSaranaField();
}

function validateForm() {
    let isValid = true;
    const klasifikasi = document.querySelector('input[name="klasifikasi"]:checked');
    if (!klasifikasi) {
        document.getElementById('error-klasifikasi').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('error-klasifikasi').style.display = 'none';
    }

    if (klasifikasi && klasifikasi.value === '1') { // kerusakan
    if (!kondisiSelect.value) {
        alert('Pilih kondisi kerusakan!');
        isValid = false;
    }
}
    const prasarana = prasaranaSelect.value;
    if (!prasarana) {
        document.getElementById('error-prasarana').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('error-prasarana').style.display = 'none';
    }

if (klasifikasi && klasifikasi.value === '2') {
    // pengajuan
    if (!saranaText.value.trim()) {
        document.getElementById('error-sarana-text').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('error-sarana-text').style.display = 'none';
    }
} 
else if (klasifikasi && (klasifikasi.value === '1' || klasifikasi.value === '3')) {
    // kerusakan & kehilangan
    if (!saranaSelect.value || saranaSelect.disabled) {
        document.getElementById('error-sarana').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('error-sarana').style.display = 'none';
    }
}

    const isiAspirasi = document.getElementById('isi_aspirasi').value;
    if (!isiAspirasi || isiAspirasi.length < 20) {
        document.getElementById('error-isi').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('error-isi').style.display = 'none';
    }

    const tanggal = document.getElementById('tanggal_aspirasi').value;
    if (!tanggal) {
        document.getElementById('error-tanggal').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('error-tanggal').style.display = 'none';
    }

    if (!isValid) {
        alert('Mohon lengkapi semua data yang diperlukan!');
        return false;
    }
    document.getElementById('laporanForm').submit();
}

prasaranaSelect.addEventListener('change', function() {
    updateSaranaDropdown();
    if (!radioPengadaan.checked && prasaranaSelect.value) {
        saranaSelect.setAttribute('required', 'required');
    }
});
radioKerusakan.addEventListener('change', toggleSaranaField);
radioPengadaan.addEventListener('change', toggleSaranaField);
radioKehilangan.addEventListener('change', toggleSaranaField);

document.addEventListener('DOMContentLoaded', () => {
    if (prasaranaSelect.value) updateSaranaDropdown();
    toggleSaranaField();
});
</script>