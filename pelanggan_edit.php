<?php
$idpelanggan = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$idpelanggan'");
$data = mysqli_fetch_array($query);
?>



<form class="needs-validation" novalidate action="" method="post">
    <div class="modal-body">
        <form class="row g-3">
            <div class="col-md-6">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" name="nama" value="<?php echo $data['nama_pelanggan']; ?>" class="form-control" id="nama" required>
            </div>
            <div class="invalid-feedback">Nama wajib isi</div>

            <div class="col-12">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="alamat" name="alamat" value="<?php echo $data['alamat']; ?>" class="form-control" id="inputAddress" placeholder="1234 Main St" required>
            </div>
            <div class="invalid-feedback">Alamat wajib isi</div>

            <div class="col-12">
                <label for="nohp" class="form-label">No.Hp</label>
                <input type="number" name="no_hp" value="<?php echo $data['no_hp']; ?>" class="form-control" id="nohp" placeholder="08" required>
            </div>





    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keluar</button>
        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>

<?php
 if (isset($_POST['submit'])) {
                $nama = $_POST['nama'];
                $alamat = $_POST['alamat'];
                $no_hp = $_POST['no_hp'];

                $sql = "UPDATE pelanggan SET nama_pelanggan='$nama', alamat='$alamat', no_hp='$no_hp' WHERE id_pelanggan='$idpelanggan'";

                if (mysqli_query($koneksi, $sql)) {
                    echo "
        <script>
            Swal.fire({
    		icon: 'success',
    		title: 'Berhasil!',
    		text: 'Data pelanggan berhasil disimpan'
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
                footer: '" . mysqli_error($koneksi) . "'
            });
        </script>
        ";
                }
            }

?>