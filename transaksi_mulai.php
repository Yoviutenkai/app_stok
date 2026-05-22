<?php
$idpelanggan = $_GET['id'];

mysqli_query($koneksi,"INSERT INTO penjualan (id_pelanggan) VALUES ('$idpelanggan')");
$idpenjualan = mysqli_insert_id($koneksi);
header("location:?hal=transaksi_barang&id=$idpenjualan");
exit;
?>