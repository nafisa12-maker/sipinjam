<?php
include "koneksi.php";
include "fungsi.php";

$pesan = "";
if (isset($_POST['pinjam'])) {
    $id_alat = $_POST['id_alat'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $lama = $_POST['lama'];
    $tgl_batas = date('Y-m-d', strtotime($tgl_pinjam . ' + ' . $lama . ' days'));

    mysqli_query($conn, "INSERT INTO peminjaman (id_alat, nama_peminjam, nim, tgl_pinjam, tgl_batas, status) VALUES ('$id_alat', '$nama', '$nim', '$tgl_pinjam', '$tgl_batas', 'dipinjam')");
    mysqli_query($conn, "UPDATE alat SET stok = stok - 1 WHERE id = '$id_alat'");
    $pesan = "Peminjaman berhasil disimpan. Batas pengembalian: " . format_tanggal($tgl_batas);
}

$alat = mysqli_query($conn, "SELECT * FROM alat WHERE stok > 0 ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiPinjam - Peminjaman</title>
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
            <li class="nav-item active"><a class="nav-link" href="pinjam.php">Peminjaman</a></li>
            <li class="nav-item"><a class="nav-link" href="kembali.php">Pengembalian</a></li>
            <li class="nav-item"><a class="nav-link" href="laporan.php">Laporan</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <h3>Form Peminjaman Alat</h3>

    <?php if ($pesan != "") { ?>
        <div class="alert alert-success"><?php echo $pesan; ?></div>
    <?php } ?>

    <div class="card">
        <div class="card-body">
            <form method="post" onsubmit="return validasiPinjam()">
                <div class="form-group">
                    <label>Alat</label>
                    <select name="id_alat" class="form-control">
                        <?php while ($a = mysqli_fetch_assoc($alat)) { ?>
                            <option value="<?php echo $a['id']; ?>"><?php echo $a['nama']; ?> (stok: <?php echo $a['stok']; ?>)</option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nama Peminjam</label>
                    <input type="text" name="nama" id="nama" class="form-control">
                </div>
                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" id="nim" class="form-control">
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Tanggal Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Lama Pinjam</label>
                        <select name="lama" class="form-control">
                            <option value="1">1 hari</option>
                            <option value="3">3 hari</option>
                            <option value="7">7 hari</option>
                        </select>
                    </div>
                </div>
                <button type="submit" name="pinjam" class="btn btn-primary">Simpan Peminjaman</button>
            </form>
        </div>
    </div>
</div>

<footer class="text-center text-muted mt-5 mb-3">&copy; 2023 Lab Teknik Komputer - Politeknik Negeri Medan</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
