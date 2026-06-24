<?php
include __DIR__ . '/../../config/koneksi.php';

/* =========================================================
   QUERY TABEL (DATA LAPORAN)
   Ambil data + join biar bisa tampil nama prasarana
========================================================= */
$sql = "SELECT a.*, kp.kategori 
FROM aspirasi a
JOIN kategori_prasarana kp 
ON a.id_kategori_prasarana = kp.id_kategori_prasarana";

$query = mysqli_query($conn, $sql);
if (!$query) {
    error_log("Query error (admin dashboard): " . mysqli_error($conn));
}

/* =========================================================
   BAR CHART (Kategori Laporan)
   Tujuan: Menampilkan jumlah laporan per jenis laporan
========================================================= */
$bar_sql = "SELECT 
    kl.kategori_laporan, 
    COUNT(a.id_aspirasi) as total
FROM kategori_laporan kl
LEFT JOIN aspirasi a 
    ON kl.id_kategori_laporan = a.id_kategori_laporan
GROUP BY kl.id_kategori_laporan";

$bar_query = mysqli_query($conn, $bar_sql);

// Cek error query
if (!$bar_query) {
    die("Query BAR ERROR: " . mysqli_error($conn));
}

// Siapkan data untuk chart
$bar_labels = [];
$bar_data = [];

while ($row = mysqli_fetch_assoc($bar_query)) {
    $bar_labels[] = $row['kategori_laporan'];
    $bar_data[] = (int)$row['total'];
}


/* =========================================================
   PIE CHART (Kategori Prasarana)
   Tujuan: Menampilkan distribusi laporan berdasarkan lokasi
========================================================= */
$pie_sql = "SELECT 
    kp.kategori, 
    COUNT(a.id_aspirasi) as total
FROM kategori_prasarana kp
LEFT JOIN aspirasi a 
    ON kp.id_kategori_prasarana = a.id_kategori_prasarana
GROUP BY kp.id_kategori_prasarana";

$pie_query = mysqli_query($conn, $pie_sql);

// Cek error query
if (!$pie_query) {
    die("Query PIE ERROR: " . mysqli_error($conn));
}

// Siapkan data untuk chart
$pie_labels = [];
$pie_data = [];

while ($row = mysqli_fetch_assoc($pie_query)) {
    $pie_labels[] = $row['kategori'];
    $pie_data[] = (int)$row['total'];
}
?>

<!-- Load Chart.js (WAJIB sebelum dipakai) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container mt-4 mb-5">

    <h1 class="mt-4">Dashboard</h1>

    <div class="row">

        <!-- ================= BAR CHART ================= -->
<!-- ================= BAR CHART ================= -->
<div class="col-lg-6">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-chart-bar me-1"></i>
            Bar Chart (Kategori Laporan)
        </div>

        <!-- Biarkan tinggi 350px, padding tetap default -->
        <div class="card-body" style="height: 350px;">
            <canvas id="myBarChart" style="width: 100%; height: 100%;"></canvas>
        </div>

        <script>
        const barCtx = document.getElementById('myBarChart').getContext('2d');
        const barLabels = <?= json_encode($bar_labels) ?>;
        const barData = <?= json_encode($bar_data) ?>;

        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: barLabels,
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: barData,
                    backgroundColor: '#0d6efd'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // 🔥 Kunci: chart akan memenuhi tinggi kontainer
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Jumlah Laporan per Kategori Laporan'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
        </script>
    </div>
</div>

        <!-- ================= PIE CHART ================= -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-1"></i>
                    Pie Chart (Prasarana)
                </div>

                <div class="card-body"
                    style="height: 350px; display: flex; align-items: center; justify-content: center;">
                    <canvas id="myPieChart"
                        style="max-width: 100%; max-height: 100%; width: auto; height: auto;"></canvas>


                    <script>
                    // Ambil context canvas
                    const pieCtx = document.getElementById('myPieChart').getContext('2d');

                    // Data dari PHP
                    const pieLabels = <?= json_encode($pie_labels) ?>;
                    const pieData = <?= json_encode($pie_data) ?>;

                    // Warna otomatis (biar beda semua)
                    const colors = [
                        '#fc0000', '#6e05f7', '#5a4205',
                        '#16c0c0', '#07fc50', '#e8f803',
                        '#077461', '#f77810', '#e00af3'
                    ];

                    // Buat pie chart
                    new Chart(pieCtx, {
                        type: 'pie',
                        data: {
                            labels: pieLabels,
                            datasets: [{
                                data: pieData,
                                backgroundColor: colors.slice(0, pieData.length),
                                borderWidth: 2,
                                borderColor: '#fff'
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom',

                                    // Tambahin jumlah ke label
                                    labels: {
                                        generateLabels: function(chart) {
                                            const data = chart.data;
                                            return data.labels.map((label, i) => ({
                                                text: label + " (" + data.datasets[0].data[i] +
                                                    ")",
                                                fillStyle: data.datasets[0].backgroundColor[i]
                                            }));
                                        }
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'Distribusi Laporan per Prasarana'
                                }
                            }
                        }
                    });
                    </script>
                </div>
            </div>
        </div>

    </div>


    <!-- ================= TABEL ================= -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Data Laporan
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Prasarana</th>
                        <!-- <th>Sarana</th> -->
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; while ($query && $data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['nis']; ?></td>
                        <td><?= $data['kategori']; ?></td>
                        <!-- <td><?= $data['id_sarana']; ?></td> -->
                        <td><?= $data['tanggal_aspirasi']; ?></td>
                        <td><?= $data['status']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>