<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ob_start(); // Mulai output buffering

$koneksi = new mysqli("localhost", "root", "", "db_stok");

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>APP STOK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

    <?php if (!isset($_GET['hal']) || ($_GET['hal'] !== 'login' && $_GET['hal'] !== 'registrasi')): ?>
        <nav class="navbar navbar-expand-lg bg-primary rounded" data-bs-theme="dark" aria-label="Thirteenth navbar example">
            <div class="container-fluid"> <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample11" aria-controls="navbarsExample11" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
                <div class="collapse navbar-collapse d-lg-flex" id="navbarsExample11"> <a class="navbar-brand col-lg-3 me-0" href="#">Rapapa Made</a>
                    <ul class="navbar-nav col-lg-6 justify-content-lg-center">
                        <li class="nav-item"> <a class="nav-link active" aria-current="page" href="?hal=home">Home</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="?hal=stok">Stok</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="?hal=pelanggan">Pelanggan</a> </li>
                        <li class="nav-item "> <a class="nav-link" href="?hal=transaksi">Transaksi</a>
                        <li class="nav-item "> <a class="nav-link" href="?hal=user">User</a>

                        </li>
                    </ul>
                    <div class="d-lg-flex col-lg-3 justify-content-lg-end"> <a class="btn btn-danger rounded-pill px-3" href="?hal=logout">Logout</a> </div>
                </div>
            </div>

        </nav>
    <?php endif; ?>

    <div class="container">
        <div class="row">
            <div class="col-12 mt-4">
                <?php

                if (isset($_GET['hal'])) {
                    switch ($_GET['hal']) {

                        case 'home':
                            include "home.php";
                            break;

                        case 'pelanggan':
                            include "pelanggan.php";
                            break;

                        case 'pelanggan_edit':
                            include "pelanggan_edit.php";
                            break;

                        case 'pelanggan_delete':
                            include "pelanggan_delete.php";
                            break;

                        case 'stok':
                            include "stok.php";
                            break;

                        case 'stok_edit':
                            include "stok_edit.php";
                            break;

                        case 'stok_delete':
                            include "stok_delete.php";
                            break;

                        case 'transaksi':
                            include "transaksi.php";
                            break;

                        case 'transaksi_mulai':
                            include "transaksi_mulai.php";
                            break;

                        case 'transaksi_barang':
                            include "transaksi_barang.php";
                            break;

                        case 'transaksi_selesai':
                            include "transaksi_selesai.php";
                            break;

                        case 'user':
                            include "user.php";
                            break;

                        case 'user_delete':
                            include "user_delete.php";
                            break;

                        case 'user_edit':
                            include "user_edit.php";
                            break;

                        case 'login':
                            include "login.php";
                            break;

                        case 'registrasi':
                            include "registrasi.php";
                            break;

                        case 'logout':
                            include "logout.php";
                            break;

                        default:
                            echo "<center><h3>Maaf. Halaman tidak ditemukan!</h3></center>";
                            break;
                    }
                } else {
                    include "home.php";
                }

                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>

<?php
ob_end_flush(); // Kirim semua output ke browser
?>