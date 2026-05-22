<?php
$idproduk = $_GET['id'];

// Batasi akses hanya untuk admin
if ($_SESSION['lvl'] !== 'admin') {
    echo "<script>
        alert('Akses ditolak! Halaman ini hanya untuk admin.');
        window.location = 'index.php';
    </script>";
    exit;
}

// Hapus data terkait di tabel detail_penjualan terlebih dahulu
mysqli_query($koneksi, "DELETE FROM detail_penjualan WHERE id_produk='$idproduk'");

// Hapus data di tabel produk
$hapus = mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk='$idproduk'");

if ($hapus) {
    echo "<script>
        alert('Data produk berhasil dihapus');
        window.location = 'index.php?hal=stok';
    </script>";
} else {
    echo "<script>
        alert('Data gagal dihapus: " . mysqli_error($koneksi) . "');
        window.location = 'index.php?hal=stok';
    </script>";
}
?>