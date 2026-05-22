<?php
// Proteksi halaman - hanya admin
if (!isset($_SESSION['lvl']) || $_SESSION['lvl'] != 'admin') {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak!',
            text: 'Hanya Admin yang dapat menghapus petugas'
        }).then(() => {
            window.location = 'index.php?hal=home';
        });
    </script>";
    exit;
}

$id = $_GET['id'];

$sql = "DELETE FROM user WHERE id_user='$id'";

if (mysqli_query($koneksi, $sql)) {
    echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data petugas berhasil dihapus'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = 'index.php?hal=petugas';
            }
        });
    </script>
    ";
} else {
    echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Data gagal dihapus',
            footer: '" . mysqli_error($koneksi) . "'
        });
    </script>
    ";
}
