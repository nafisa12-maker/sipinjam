<?php
include "koneksi.php";
include "fungsi.php";

// data untuk kartu dashboard
$q = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM alat");
$d = mysqli_fetch_assoc($q);
$jml_alat = $d['jml'];

$q = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM peminjaman WHERE status != 'kembali'");
$d = mysqli_fetch_assoc($q);
$jml_pinjam = $d['jml'];

$q = mysqli_query($conn, "SELECT SUM(denda) AS total FROM peminjaman");
$d = mysqli_fetch_assoc($q);
$total_denda = $d['total'];

// data untuk grafik
$nama_bulan = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
$label = array();
$nilai = array();
$q = mysqli_query($conn, "SELECT MONTH(tgl_pinjam) AS bln, COUNT(*) AS jml FROM peminjaman GROUP BY MONTH(tgl_pinjam) ORDER BY bln");
while ($r = mysqli_fetch_assoc($q)) {
    $label[] = $nama_bulan[$r['bln'] - 1];
    $nilai[] = (int)$r['jml'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiPinjam - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <a class="navbar-brand" href="index.php">SiPinjam</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#menu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav">
            <li class="nav-item active"><a class="nav-link" href="index.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="alat.php">Data Alat</a></li>
            <li class="nav-item"><a class="nav-link" href="pinjam.php">Peminjaman</a></li>
            <li class="nav-item"><a class="nav-link" href="kembali.php">Pengembalian</a></li>
            <li class="nav-item"><a class="nav-link" href="laporan.php">Laporan</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <h3>Sistem Peminjman Alat Laboratorium</h3>
    <p class="text-muted">Laboratorium Teknik Komputer</p>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h6>Jumlah Jenis Alat</h6>
                    <h2><?php echo $jml_alat; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h6>Sedang Dipinjam</h6>
                    <h2><?php echo $jml_pinjam; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h6>Total Denda</h6>
                    <h2><?php echo rupiah($total_denda); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body">
            <h5>Grafik Peminjaman per Bulan</h5>
            <canvas id="grafik" height="100"></canvas>
        </div>
    </div>
</div>

<footer class="text-center text-muted mt-5 mb-3">&copy; 2023 Lab Teknik Komputer - Politeknik Negeri Medan</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script>
var ctx = document.getElementById('grafik').getContext('2d');
var grafik = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($label); ?>,
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: <?php echo json_encode($nilai); ?>,
            backgroundColor: 'rgba(0, 123, 255, 0.6)'
        }]
    },
    options: {
        scales: {
            yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }]
        }
    }
});
</script>
</body>
</html>
