<?php


if (isset($_POST['submit'])) {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $sql = "INSERT INTO produk (id, nama_tugas, stok)
    VALUES ('$nama_produk', '$harga', '$stok')";

    if (mysqli_query($koneksi, $sql)) {
        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data stok berhasil disimpan'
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
                text: 'Data gagal disimpan',
                footer: '" . mysqli_error($koneksi) . "'
            });
        </script>
        ";
    }
}
?>

<div class="mb-4"></div>
<!-- Modal Tambah Stok -->
<?php if (!$isUser): ?>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Stok</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?hal=stok" method="post">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" id="nama_produk" required>
                        </div>

                        <div class="col-12">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control" id="harga" placeholder="10000" required>
                        </div>

                        <div class="col-12">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" id="stok" placeholder="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="h1 mb-0">Data stok</div>
    <?php if (!$isUser): ?>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
        </svg> Tambah Stok
    </button>
    <?php endif; ?>
</div>

<table class="table table-hover">
    <tr>
        <td>Id</td>
        <td>Nama Produk</td>
        <td>Harga</td>
        <td>Stok</td>
        <?php if (!$isUser): ?>
        <td>Aksi</td>
        <?php endif; ?>
    </tr>

    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM produk");

    if (mysqli_num_rows($query) == 0) {
        echo "<tr><td colspan='5' class='text-center'>Belum ada data stok.</td></tr>";
    } else {
        while ($row = mysqli_fetch_assoc($query)) {
    ?>
            <tr>
                <td><?= $row['id_produk'] ?></td>
                <td><?= $row['nama_produk'] ?></td>
                <td><?= $row['harga'] ?></td>
                <td><?= $row['stok'] ?></td>
                <?php if (!$isUser): ?>
                <td>
                    <a href="?hal=stok_delete&id=<?= $row['id_produk'] ?>" class="btn btn-danger">Delete</a>
                    <a href="?hal=stok_edit&id=<?= $row['id_produk'] ?>" class="btn btn-warning">Edit</a>
                </td>
                <?php endif; ?>
            </tr>
    <?php
        }
    }
    ?>
</table>