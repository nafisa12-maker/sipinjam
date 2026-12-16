<?php
include "koneksi.php";

// simpan alat baru
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $kondisi = $_POST['kondisi'];
    mysqli_query($conn, "INSERT INTO alat (kode, nama, kategori, stok, kondisi) VALUES ('$kode', '$nama', '$kategori', '$stok', '$kondisi')");
    header("location:alat.php");
}

// hapus alat
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM alat WHERE id = $id");
    header("location:alat.php");
}

// pencarian
$cari = "";
if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
}
$data = mysqli_query($conn, "SELECT * FROM alat WHERE nama LIKE '$cari%' ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiPinjam - Data Alat</title>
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
            <li class="nav-item active"><a class="nav-link" href="alat.php">Data Alat</a></li>
            <li class="nav-item"><a class="nav-link" href="pinjam.php">Peminjaman</a></li>
            <li class="nav-item"><a class="nav-link" href="kembali.php">Pengembalian</a></li>
            <li class="nav-item"><a class="nav-link" href="laporan.php">Laporan</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <h3>Data Alat Laboratorium</h3>

    <form method="get" class="form-inline mb-3">
        <input type="text" name="cari" class="form-control mr-2" placeholder="Cari nama alat..." value="<?php echo $cari; ?>">
        <button type="submit" class="btn btn-secondary">Cari</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondsi</th>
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
                <td><?php echo $r['kode']; ?></td>
                <td><?php echo $r['nama']; ?></td>
                <td><?php echo $r['kategori']; ?></td>
                <td><?php echo $r['stok']; ?></td>
                <td><?php echo $r['kondisi']; ?></td>
                <td><a href="alat.php?hapus=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return konfirmasiHapus()">Hapus</a></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <div class="card mt-4 mb-4">
        <div class="card-body">
            <h5>Tambah Alat</h5>
            <form method="post">
                <div class="form-row">
                    <div class="col-md-2"><input type="text" name="kode" class="form-control" placeholder="Kode" required></div>
                    <div class="col-md-4"><input type="text" name="nama" class="form-control" placeholder="Nama alat" required></div>
                    <div class="col-md-2"><input type="text" name="kategori" class="form-control" placeholder="Kategori"></div>
                    <div class="col-md-1"><input type="number" name="stok" class="form-control" placeholder="Stok"></div>
                    <div class="col-md-2">
                        <select name="kondisi" class="form-control">
                            <option>Baik</option>
                            <option>Rusak Ringan</option>
                            <option>Rusak Berat</option>
                        </select>
                    </div>
                    <div class="col-md-1"><button type="submit" name="simpan" class="btn btn-primary">Simpan</button></div>
                </div>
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
