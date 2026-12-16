<?php
include "koneksi.php";
include "fungsi.php";

// proses pengembalian
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $q = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id = $id");
    $p = mysqli_fetch_assoc($q);
    $tgl_kembali = date('Y-m-d');
    $denda = hitung_denda($p['tgl_batas'], $tgl_kembali);
    mysqli_query($conn, "UPDATE peminjaman SET tgl_kembali = '$tgl_kembali', denda = $denda, status = 'dikembalikan' WHERE id = $id");
    mysqli_query($conn, "UPDATE alat SET stok = stok - 1 WHERE id = " . $p['id_alat']);
    header("location:kembali.php?sukses=1");
}

$data = mysqli_query($conn, "SELECT peminjaman.*, alat.nama FROM peminjaman JOIN alat ON peminjaman.id_alat = alat.id WHERE status = 'dipinjam' ORDER BY tgl_batas ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiPinjam - Pengembalian</title>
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
            <li class="nav-item active"><a class="nav-link" href="kembali.php">Pengembalian</a></li>
            <li class="nav-item"><a class="nav-link" href="laporan.php">Laporan</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <h3>Pengembalain Alat</h3>

    <?php if (isset($_GET['sukses'])) { ?>
        <div class="alert alert-success">Alat berhasil dikembalikan.</div>
    <?php } ?>

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>NIM</th>
                <th>Alat</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        while ($r = mysqli_fetch_assoc($data)) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $r['nama_peminjam']; ?></td>
                <td><?php echo $r['nim']; ?></td>
                <td><?php echo $r['nama']; ?></td>
                <td><?php echo format_tanggal($r['tgl_pinjam']); ?></td>
                <td>
                    <?php echo format_tanggal($r['tgl_batas']); ?>
                    <?php if (date('Y-m-d') > $r['tgl_batas']) { ?>
                        <span class="badge badge-danger">Terlambat</span>
                    <?php } ?>
                </td>
                <td><a href="kembali.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-success" onclick="return konfirmasiKembali()">Kembalikan</a></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<footer class="text-center text-muted mt-5 mb-3">&copy; 2023 Lab Teknik Komputer - Politeknik Negeri Medan</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
