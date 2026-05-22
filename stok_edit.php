<?php
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID Produk tidak ditemukan atau tidak valid!'); window.location = 'index.php?hal=stok';</script>";
    exit;
}

$id_produk = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'");

if (!$query || mysqli_num_rows($query) == 0) {
    echo "<script>alert('Data produk tidak ditemukan di database!'); window.location = 'index.php?hal=stok';</script>";
    exit;
}

$data = mysqli_fetch_array($query);

// Proses update data
if (isset($_POST['submit'])) {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $sql = "UPDATE produk SET nama_produk='$nama_produk', harga='$harga', stok='$stok' WHERE id_produk='$id_produk'";

    if (mysqli_query($koneksi, $sql)) {
        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data stok berhasil diupdate'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'index.php?hal=stok';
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
                text: 'Data gagal diupdate',
                footer: '" . mysqli_error($koneksi) . "'
            });
        </script>
        ";
    }
}
?>

<h3>Edit Data Stok</h3>

<form action="index.php?hal=stok_edit&id=<?php echo $id_produk; ?>" method="post">
    <div class="mb-3">
        <div class="row g-3">
            <div class="col-md-12">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" value="<?php echo $data['nama_produk']; ?>" class="form-control" id="nama_produk" required>
            </div>

            <div class="col-12">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" name="harga" value="<?php echo $data['harga']; ?>" class="form-control" id="harga" required>
            </div>

            <div class="col-12">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" value="<?php echo $data['stok']; ?>" class="form-control" id="stok" required>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <a href="index.php?hal=stok" class="btn btn-secondary">Kembali</a>
        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>