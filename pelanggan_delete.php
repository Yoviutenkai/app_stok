<?php
$idpelanggan = $_GET['id'];

$hapus = mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan='$idpelanggan'");

if ($hapus) {
        echo "
        <script>
            Swal.fire({
    		icon: 'success',
    		title: 'Berhasil!',
    		text: 'Data pelanggan berhasil dihapus'
		}).then((result) => {
   	 if (result.isConfirmed) {
        window.location = 'index.php?hal=pelanggan';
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
                text: 'Data gagal disimpan',
                footer: '".mysqli_error($koneksi)."'
            });
        </script>
        ";
    }