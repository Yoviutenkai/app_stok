<?php
if (!isset($_SESSION['lvl'])) {
    echo "<script>
        alert('Silakan login terlebih dahulu!');
        window.location = 'login.php';
    </script>";
    exit;
}

// Batasi akses untuk user
$isUser = ($_SESSION['lvl'] === 'user');
?>

<?php
// Proses simpan data
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    $sql = "INSERT INTO pelanggan (nama_pelanggan, alamat, no_hp, stok)
    VALUES ('$nama', '$alamat', '$no_hp', 0)";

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

<div class="mb-4"></div>
<!-- Modal Tambah Pelanggan -->
<?php if (!$isUser): ?>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pelanggan</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?hal=pelanggan" method="post">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" id="nama" required>
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" id="inputAddress" placeholder="1234 Main St" required>
                        </div>
                        <div class="col-12">
                            <label for="nohp" class="form-label">No.Hp</label>
                            <input type="number" name="no_hp" class="form-control" id="nohp" placeholder="08" required>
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
    <div class="h1 mb-0">DATA PELANGGAN</div>
    <?php if (!$isUser): ?>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
        </svg> Tambah Pelanggan
    </button>
    <?php endif; ?>
</div>

<table class="table table-hover">
    <tr>
        <td>No</td> <!-- Kolom nomor urut -->
        <td>Id</td>
        <td>Nama</td>
        <td>Alamat</td>
        <td>No. Hp</td>
        <?php if (!$isUser): ?>
        <td>Aksi</td>
        <?php endif; ?>
    </tr>

    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM pelanggan");

    if (mysqli_num_rows($query) == 0) {
        echo "<tr><td colspan='6' class='text-center'>Belum ada data pelanggan.</td></tr>";
    } else {
        $no = 1; // Inisialisasi nomor urut
        while ($row = mysqli_fetch_assoc($query)) {
    ?>
            <tr>
                <td><?= $no++ ?></td> <!-- Menampilkan nomor urut -->
                <td><?= $row['id_pelanggan'] ?></td>
                <td><?= $row['nama_pelanggan'] ?></td>
                <td><?= $row['alamat'] ?></td>
                <td><?= $row['no_hp'] ?></td>
                <?php if (!$isUser): ?>
                <td>
                    <a href="?hal=pelanggan_delete&id=<?= $row['id_pelanggan'] ?>" class="btn btn-danger">Delete</a>
                    <a href="?hal=pelanggan_edit&id=<?= $row['id_pelanggan'] ?>" class="btn btn-warning">Edit</a>
                </td>
                <?php endif; ?>
            </tr>
    <?php
        }
    }
    ?>
</table>