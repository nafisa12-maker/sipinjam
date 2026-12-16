// validasi form peminjaman
function validasiPinjam() {
    var nama = document.getElementById('nama').value;
    var nim = document.getElementById('nim').value;

    if (nama == '') {
        alert('Nama peminjam harus diisi!');
        return false;
    }
    if (nim == '' || isNaN(nim)) {
        alert('NIM harus diisi dengan angka!');
        return false;
    }
    return true;
}

function konfirmasiHapus() {
    return confirm('Yakin ingin menghapus data ini?');
}

function konfirmasiKembali() {
    return confirm('Proses pengembalian alat ini?');
}
