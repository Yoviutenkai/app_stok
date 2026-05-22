<?php
// Proteksi halaman - hanya admin
if (!isset($_SESSION['lvl']) || $_SESSION['lvl'] != 'admin') {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak!',
            text: 'Hanya Admin yang dapat mengakses halaman ini'
        }).then(() => {
            window.location = 'index.php?hal=home';
        });
    </script>";
    exit;
}

// Proses simpan data petugas baru
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Password tidak cocok'
            });
        </script>
        ";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $lvl = 'petugas';

        $sql = "INSERT INTO user (username, password, lvl)
        VALUES ('$username', '$hashed_password', '$lvl')";

        if (mysqli_query($koneksi, $sql)) {
            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Petugas baru berhasil ditambahkan'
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
                    text: 'Data gagal disimpan',
                    footer: '" . mysqli_error($koneksi) . "'
                });
            </script>
            ";
        }
    }
}
?>

<div class="mb-4"></div>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Petugas Baru</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?hal=petugas" method="post">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" id="username" required>
                        </div>

                        <div class="col-12">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="password" required>
                        </div>
                        <div class="col-12">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" id="confirm_password" required>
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


<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="h1 mb-0">DATA PETUGAS</div>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-badge-fill" viewBox="0 0 16 16">
            <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm4.5 0a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1zM8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6m5 2.755C12.146 12.825 10.623 12 8 12s-4.146.826-5 1.755V14a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1z"/>
        </svg> Tambah Petugas
    </button>
</div>

<table class="table table-hover">
    <tr>
        <td>No</td>
        <td>Username</td>
        <td>Level</td>
        <td>Aksi</td>
    </tr>

    <?php
    $no = 1;
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE lvl='petugas'");

    if (mysqli_num_rows($query) == 0) {
        echo "<tr><td colspan='4' class='text-center'>Belum ada data petugas.</td></tr>";
    } else {
        while ($row = mysqli_fetch_assoc($query)) {
    ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['username'] ?></td>
                <td><span class="badge bg-warning"><?= strtoupper($row['lvl']) ?></span></td>
                <td>
                    <a href="?hal=petugas_delete&id=<?= $row['id_user'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus petugas ini?')">Delete</a>
                </td>
            </tr>
    <?php
        }
    }
    ?>
</table>
