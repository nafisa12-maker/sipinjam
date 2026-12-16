<?php
// fungsi-fungsi bantu SiPinjam

define('DENDA_PER_HARI', 2000);

// ubah tanggal 2024-08-17 jadi 17 Agustus 2024
function format_tanggal($tgl) {
   $bulan = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    $x = explode('-', $tgl);
    return $x[2] . ' ' . $bulan[(int)$x[1]] . ' ' . $x[0];
}

// hitung denda keterlambatan
function hitung_denda($tgl_batas, $tgl_kembali) {
    $a = strtotime($tgl_batas);
    $b = strtotime($tgl_kembali);
    $selisih = ($b - $a) / 86400;
    if ($selisih >= 0) {
        $hari = floor($selisih) + 1;
        return $hari * DENDA_PER_HARI;
    }
    return 0;
}

// format angka jadi rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// function cek_stok($id_alat) {
//     global $conn;
//     $q = mysqli_query($conn, "SELECT stok FROM alat WHERE id = $id_alat");
//     $d = mysqli_fetch_assoc($q);
//     return $d['stok'];
// }
?>
