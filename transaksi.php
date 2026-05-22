<div class="h1">APLIKASI TRANKSAKSI</div>

<div class="card">
  <div class="card-header">
    Featured
  </div>
  <div class="card-body">
    <h5 class="card-title">Mulia tranksaksi</h5>
    <form action="" method="post">
      <input type="text" name="nama_produk" class="form-control">

      <button type="submit" name="submit" class="btn btn-primary mt-3">cari</button>
    </form>
    <table class="table table-striped">
       <?php
   if (isset($_POST['submit'])) {
        $nama_produk = $_POST['nama_produk'];

        $query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE nama_pelanggan LIKE '%$nama_produk%' ");
  
    if (mysqli_num_rows($query) == 0) {
        echo "<tr><td colspan='8' class='text-center'>Belum ada data siswa.</td></tr>";
    } else {
        while ($row = mysqli_fetch_assoc($query)) {
    ?>
            <tr>
               
                <td><?= $row['nama_pelanggan'] ?></td>
                
                    <a href="?hal=transaksi_mulai&id=<?= $row['id_pelanggan'] ?>" class="btn btn-danger">Mulai transaksi</a>
                    
                </td>
            </tr>
    <?php
        }
    }
   }
    ?>