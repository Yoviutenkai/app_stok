<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['username'])) {
    header("location:index.php");
    exit;
}

if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    if (!$query) {
        die("Query error: " . mysqli_error($koneksi));
    }

    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['lvl'] = $user['lvl']; // Simpan level akses ke session

        echo "Redirecting to index.php...";
        header("location:index.php");
        exit;
    } else {
        $error = "Username / Password salah!";
    }
}

if (isset($_POST['new_username']) && isset($_POST['new_password']) && isset($_POST['confirm_password'])) {
    $new_username = $_POST['new_username'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password === $confirm_password) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $lvl = 'user'; // Level default untuk pengguna baru

        $query = mysqli_query($koneksi, "INSERT INTO user (username, password, lvl) VALUES ('$new_username', '$hashed_password', '$lvl')");

        if ($query) {
            $success = "Registration successful! You can now log in.";
        } else {
            $error = "Registration failed: " . mysqli_error($koneksi);
        }

        // Debugging tambahan untuk memeriksa koneksi database
        if (!$koneksi) {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }

        // Debugging: Cetak query untuk memastikan sintaks benar
        error_log("Query INSERT INTO user: INSERT INTO user (username, password, lvl) VALUES ('$new_username', '$hashed_password', '$lvl')");
        error_log("Query INSERT INTO pelanggan: INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, alamat, stok) VALUES (LAST_INSERT_ID(), '$new_username', 'Alamat rahasia', 0)");

        // Tambahkan data ke tabel pelanggan
        $queryPelanggan = mysqli_query($koneksi, "INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, alamat, stok) VALUES (LAST_INSERT_ID(), '$new_username', 'Alamat rahasia', 0)");
        if (!$queryPelanggan) {
            $error = "Gagal menyimpan ke tabel pelanggan: " . mysqli_error($koneksi);
        } else {
            $success = "Data pelanggan berhasil ditambahkan.";
        }
    } else {
        $error = "Passwords do not match.";
    }
}

if (isset($_POST['admin_username']) && isset($_POST['admin_password']) && isset($_POST['admin_confirm_password'])) {
    $admin_username = mysqli_real_escape_string($koneksi, $_POST['admin_username']);
    $admin_password = mysqli_real_escape_string($koneksi, $_POST['admin_password']);
    $admin_confirm_password = mysqli_real_escape_string($koneksi, $_POST['admin_confirm_password']);

    if ($admin_password === $admin_confirm_password) {
        $hashed_admin_password = password_hash($admin_password, PASSWORD_DEFAULT);
        $lvl = 'admin'; // Level khusus untuk admin

        $query_admin = mysqli_query($koneksi, "INSERT INTO user (username, password, lvl) VALUES ('$admin_username', '$hashed_admin_password', '$lvl')");

        if ($query_admin) {
            $success = "Admin berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan admin: " . mysqli_error($koneksi);
        }
    } else {
        $error = "Password dan konfirmasi password tidak cocok.";
    }
}

if (isset($_POST['admin_username']) && isset($_POST['admin_password'])) {
    $admin_username = mysqli_real_escape_string($koneksi, $_POST['admin_username']);
    $admin_password = mysqli_real_escape_string($koneksi, $_POST['admin_password']);

    $query_admin = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$admin_username'");

    if ($query_admin && mysqli_num_rows($query_admin) > 0) {
        $admin = mysqli_fetch_assoc($query_admin);
        if (password_verify($admin_password, $admin['password'])) {
            $_SESSION['id_user'] = $admin['id_user'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['lvl'] = 'petugas'; // Set level sebagai petugas jika login dari form admin

            echo "<script>alert('Login sebagai petugas berhasil!'); window.location = 'index.php';</script>";
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Admin tidak ditemukan!";
    }
}

// Debugging tambahan untuk memeriksa koneksi database
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>


<div class="form-signin w-50 m-auto text-center">
    <ul class="nav nav-tabs mb-3" id="loginRegisterTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab" aria-controls="login" aria-selected="true">Login</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab" aria-controls="register" aria-selected="false">Register</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab" aria-controls="admin" aria-selected="false">Admin</button>
        </li>
    </ul>

    <div class="tab-content" id="loginRegisterContent">
        <!-- Login Form -->
        <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">
            <form method="post" action="">
                <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="username" id="floatingInput" placeholder="Username" required>
                    <label for="floatingInput">Username</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="password" id="floatingPassword" placeholder="Password" required>
                    <label for="floatingPassword">Password</label>
                </div>
                <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button>
            </form>
        </div>

        <!-- Registration Form -->
        <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
            <form method="post" action="">
                <h1 class="h3 mb-3 fw-normal">Register</h1>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="new_username" id="registerUsername" placeholder="Username" required>
                    <label for="registerUsername">Username</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="new_password" id="registerPassword" placeholder="Password" required>
                    <label for="registerPassword">Password</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="confirm_password" id="confirmPassword" placeholder="Confirm Password" required>
                    <label for="confirmPassword">Confirm Password</label>
                </div>
                <button class="btn btn-success w-100 py-2" type="submit">Register</button>
            </form>
        </div>
        
        <!-- Admin Login Form -->
         <div class="tab-pane fade" id="admin" role="tabpanel" aria-labelledby="admin-tab">
            <form method="post" action="">
                <h1 class="h3 mb-3 fw-normal">Petugas/Admin Login</h1>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="admin_username" id="adminUsername" placeholder="Admin Username" required>
                    <label for="adminUsername">Username</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="admin_password" id="adminPassword" placeholder="Admin Password" required>
                    <label for="adminPassword">Password</label>
                </div>
                <button class="btn btn-danger w-100 py-2" type="submit">Login as Admin</button>
            </form>
        </div>
        
    </div>
</div>

<?php if (isset($success)): ?>
    <div class="alert alert-success text-center"> <?= $success ?> </div>
<?php endif; ?>

<style>
    body {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        margin: 0;
        background-color: #f8f9fa;
    }
</style>