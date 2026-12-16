<?php
include "koneksi.php";
include "fungsi.php";

$data = mysqli_query($conn, "SELECT p.*, a.nama AS nama_alat FROM peminjaman p JOIN alat a ON p.id_alat = a.id ORDER BY p.tgl_pinjam DESC");
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiPinjam - Laporan</title>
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
            <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="alat.php">Data Alat</a></li>
            <li class="nav-item"><a class="nav-link" href="pinjam.php">Peminjaman</a></li>
            <li class="nav-item"><a class="nav-link" href="kembali.php">Pengembalian</a></li>
            <li class="nav-item active"><a class="nav-link" href="laporan.php">Laporan</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <h3>Laporan Peminjaman Alat</h3>
    <button class="btn btn-secondary mb-3" onclick="window.print()">Cetak</button>

    <table class="table table-bordered table-sm">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>NIM</th>
                <th>Alat</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembli</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        while ($r = mysqli_fetch_assoc($data)) {
            $total = $total + $r['denda'];
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $r['nama_peminjam']; ?></td>
                <td><?php echo $r['nim']; ?></td>
                <td><?php echo $r['nama_alat']; ?></td>
                <td><?php echo format_tanggal($r['tgl_pinjam']); ?></td>
                <td>
                    <?php
                    if ($r['tgl_kembali'] == null) {
                        echo "-";
                    } else {
                        echo format_tanggal($r['tgl_kembali']);
                    }
                    ?>
                </td>
                <td><?php echo $r['status']; ?></td>
                <td><?php echo rupiah($r['denda']); ?></td>
            </tr>
        <?php } ?>
            <tr>
                <th colspan="7" class="text-right">Total Denda</th>
                <th><?php echo rupiah($total); ?></th>
            </tr>
        </tbody>
    </table>
</div>

<footer class="text-center text-muted mt-5 mb-3">&copy; 2023 Lab Teknik Komputer - Politeknik Negeri Medan</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
