<?php
if (!isset($_SESSION['lvl'])) {
    echo "<script>
        alert('Silakan login terlebih dahulu!');
        window.location = 'login.php';
    </script>";
    exit;
}

// Batasi akses hanya untuk admin dan petugas
if ($_SESSION['lvl'] === 'user') {
    echo "<script>
        alert('Akses ditolak! Halaman ini hanya untuk admin dan petugas.');
        window.location = 'index.php';
    </script>";
    exit;
}

// Query untuk mengambil data user
$query = mysqli_query($koneksi, "SELECT id_user, username, lvl FROM user");
if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}

?>


    <!-- Modal Tambah User -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="post">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" id="username" required>
                            </div>

                            <div class="col-md-12">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" id="password" required>
                            </div>

                            <div class="col-12">
                                <label for="lvl" class="form-label">Level</label>
                                <select name="lvl" class="form-select" id="lvl" required>
                                    <option value="user">User</option>
                                    <option value="petugas">Petugas</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keluar</button>
                        <button type="submit" name="add_user" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Header dan Tombol Tambah User -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="h1 mb-0">Data User</div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
            </svg> Tambah User cant
        </button>
    </div>

    <!-- Tabel Data User -->
    <table class="table table-hover">
        <tr>
            <td>ID</td>
            <td>Username</td>
            <td>Level</td>
            <td>Aksi</td>
        </tr>

        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM user");

        if (mysqli_num_rows($query) == 0) {
            echo "<tr><td colspan='4' class='text-center'>Belum ada data user.</td></tr>";
        } else {
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $row['id_user'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= ucfirst($row['lvl']) ?></td>
                <td>
                    <a href="?hal=user_delete&id=<?= $row['id_user'] ?>" class="btn btn-danger">Delete</a>
                   
                </td>
            </tr>
        <?php
        }
        }
        ?>
    </table>
</div>
