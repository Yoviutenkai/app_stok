<?php
session_start();
session_destroy(); // Hapus semua session
header('Location: index.php?hal=login'); // Arahkan ke halaman login melalui index.php
exit;
?>
