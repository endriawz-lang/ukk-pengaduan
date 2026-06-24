<?php
session_start();
include '../config/koneksi.php';

$nis = $_POST['nis'] ?? '';
$isi_aspirasi = trim($_POST['isi_aspirasi'] ?? '');
$tanggal_aspirasi = $_POST['tanggal_aspirasi'] ?? '';
$id_kategori_laporan = $_POST['klasifikasi'] ?? 0;
$id_kategori_prasarana = $_POST['id_kategori_prasarana'] ?? 0;
$id_sarana = $_POST['id_sarana'] ?? null;
$sarana_text = trim($_POST['sarana_text'] ?? '');
$status = 'Menunggu';
$klasifikasi = $_POST['klasifikasi'] ?? 0;



// Validasi dasar
if (empty($nis) || empty($id_kategori_laporan) || empty($id_kategori_prasarana) || empty($isi_aspirasi) || empty($tanggal_aspirasi)) {
    header("Location: form_pengaduan.php?status=empty_fields");
    exit();
}

// Proses berdasarkan klasifikasi/kategori laporan
if ($id_kategori_laporan == 1 || $id_kategori_laporan == 3) {
    if (!isset($id_sarana) || $id_sarana === '') {
        header("Location: form_pengaduan.php?status=empty_fields");
        exit();
    }
} elseif ($id_kategori_laporan == 2) {
    if (empty($sarana_text)) {
        header("Location: form_pengaduan.php?status=empty_fields");
        exit();
    }
    $isi_aspirasi = "[PENGAJUAN BARANG: $sarana_text] " . $isi_aspirasi;
    $id_sarana = null;
} else {
    header("Location: form_pengaduan.php?status=empty_fields");
    exit();
}

// Upload foto
$foto_nama = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $root_path = dirname(__DIR__);
    $target_dir = $root_path . '/uploads/';
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','gif'])) {
        header("Location: form_pengaduan.php?status=invalid_type");
        exit();
    }
    if ($_FILES['foto']['size'] > 5*1024*1024) {
        header("Location: form_pengaduan.php?status=file_too_large");
        exit();
    }
    $foto_nama = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $target_file = $target_dir . $foto_nama;
    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
        header("Location: form_pengaduan.php?status=upload_failed");
        exit();
    } 
}

// Simpan ke database
if ($foto_nama) {
    $query = "INSERT INTO aspirasi 
(nis, isi_aspirasi, tanggal_aspirasi, status, id_kategori_prasarana, id_kategori_laporan, id_sarana, foto) 
VALUES (?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($query);
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    header("Location: form_pengaduan.php?status=db_error");
    exit();
}
$stmt->bind_param("ssssiiis", 
    $nis, 
    $isi_aspirasi, 
    $tanggal_aspirasi, 
    $status, 
    $id_kategori_prasarana, 
    $id_kategori_laporan, 
    $id_sarana,
    $foto_nama
);
} else {
$query = "INSERT INTO aspirasi 
(nis, isi_aspirasi, tanggal_aspirasi, status, id_kategori_prasarana, id_kategori_laporan, id_sarana) 
VALUES (?,?,?,?,?,?,?)";

$stmt = $conn->prepare($query);
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    header("Location: form_pengaduan.php?status=db_error");
    exit();
}
$stmt->bind_param("ssssiii", 
    $nis, 
    $isi_aspirasi, 
    $tanggal_aspirasi, 
    $status, 
    $id_kategori_prasarana, 
    $id_kategori_laporan, 
    $id_sarana
);}

if (($id_kategori_laporan == 1 || $id_kategori_laporan == 3) && $id_sarana <= 0) {
    header("Location: form_pengaduan.php?status=empty_fields");
    exit();
}

if ($stmt->execute()) {

    // =========================
    // UPDATE OTOMATIS SARANA
    // =========================
    if ($id_kategori_laporan == 1) { // KERUSAKAN

        $kondisi = $_POST['kondisi'] ?? '';
        
        if ($kondisi == 'Rusak Ringan') {
            $update = "UPDATE sarana 
                       SET jumlah_rusak_ringan = jumlah_rusak_ringan + 1,
                           jumlah_baik = GREATEST(jumlah_baik - 1, 0)
                       WHERE id_sarana = ?";
        } 
        elseif ($kondisi == 'Rusak Berat') {
            $update = "UPDATE sarana 
                       SET jumlah_rusak_berat = jumlah_rusak_berat + 1,
                           jumlah_baik = GREATEST(jumlah_baik - 1, 0)
                       WHERE id_sarana = ?";
        }

        if (!empty($update)) {
            $stmtUpdate = $conn->prepare($update);
            if ($stmtUpdate) {
                $stmtUpdate->bind_param("i", $id_sarana);
                if (!$stmtUpdate->execute()) {
                    error_log("Update sarana failed: " . $stmtUpdate->error);
                }
                $stmtUpdate->close();
            } else {
                error_log("Prepare update sarana failed: " . $conn->error);
            }
        }
    }

    // KEHILANGAN (3) -> gak diapa-apain

    header("Location: beranda.php?page=buat_laporan&status=success");
    exit();
} else {
    error_log("Insert aspirasi failed: " . $stmt->error);
    header("Location: form_pengaduan.php?status=db_error");
    exit();
}

$stmt->close();
$conn->close();
?>

