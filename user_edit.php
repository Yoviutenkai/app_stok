<?php
if (!isset($_GET['id_user']) || empty($_GET['id_user'])) {
    echo "<script>alert('ID User tidak ditemukan atau tidak valid!'); window.location = 'index.php?hal=user';</script>";
    exit;
}

$id_user = $_GET['id_user'];

// Periksa apakah ID ada di tabel user
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id_user'");

if (!$query || mysqli_num_rows($query) == 0) {
    // Jika tidak ditemukan di tabel user, periksa di tabel pelanggan
    $query_pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$id_user'");

    if ($query_pelanggan && mysqli_num_rows($query_pelanggan) > 0) {
        // Jika ditemukan di tabel pelanggan, salin data ke tabel user
        $data_pelanggan = mysqli_fetch_array($query_pelanggan);
        $username = $data_pelanggan['username'];
        $password = $data_pelanggan['password'];
        $lvl = 'pelanggan'; // Atur level sebagai pelanggan

        $insert_user = mysqli_query($koneksi, "INSERT INTO user (id_user, username, password, lvl) VALUES ('$id_user', '$username', '$password', '$lvl')");

        if (!$insert_user) {
            echo "<script>alert('Gagal menyalin data dari pelanggan ke user!'); window.location = 'index.php?hal=user';</script>";
            exit;
        }

        // Setelah berhasil menyalin, ambil data dari tabel user
        $query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id_user'");
    } else {
        echo "<script>alert('Data user atau pelanggan tidak ditemukan di database!'); window.location = 'index.php?hal=user';</script>";
        exit;
    }
}

$data = mysqli_fetch_array($query);

// Proses update data
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $lvl = $_POST['lvl'];

    $sql = "UPDATE user SET username='$username', password='$password', lvl='$lvl' WHERE id_user='$id_user'";

    if (mysqli_query($koneksi, $sql)) {
        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title:'Berhasil!',
                text:'Data stok berhasil diupdate'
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

<h3>Edit Data User</h3>

<form action="index.php?hal=user_edit&id_user=<?php echo $id_user; ?>" method="post">
    <div class="mb-3">
        <div class="row g-3">
            <div class="col-md-12">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" value="<?php echo $data['username']; ?>" class="form-control" id="username" required>
            </div>

            <div class="col-12">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" value="<?php echo $data['password']; ?>" class="form-control" id="password" required>
            </div>

            <div class="col-12">
                <label for="lvl" class="form-label">Level</label>
                <input type="number" name="lvl" value="<?php echo $data['lvl']; ?>" class="form-control" id="lvl" required>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <a href="index.php?hal=stok" class="btn btn-secondary">Kembali</a>
        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>