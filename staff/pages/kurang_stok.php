<?php 
$id = $_GET['id_item'];
$qbarang = mysqli_query($koneksi,"SELECT * FROM item where id_item = '$id'");
$data_barang = mysqli_fetch_array($qbarang);
 ?>
 <h1 class="text-center">Barang Keluar</h1>
<br>
<form method="post">
  <div class="form-group">
    <label>Nama Produk</label>
    <input type="text" name="nama" class="form-control" value="<?php echo $data_barang['nama_item']; ?>" readonly>
  </div>

  <div class="form-group">
    <label>Satuan Produk</label>
    <input type="text" name="satuan" class="form-control" value="<?php echo $data_barang['satuan']; ?>" readonly>
  </div>

  <div class="form-group">
    <label>Jumlah awal</label>
    <input type="number" name="jumlah" value="<?php echo $data_barang['stok']; ?>" class="form-control" readonly>
  </div>

  <div class="form-group">
    <label>Stok Yang Keluar</label>
    <input type="number" name="tambah_stok" class="form-control">
  </div>
  <button type="submit" name="update" class="btn btn-primary">UPDATE STOK</button>
  <a href="?page=data_produk" class="btn btn-warning">Kembali</a>

  <?php 


if (isset($_POST['update'])) {

	$tgl = date('d F Y');
	$jumlahawal = (int)$data_barang['stok'];
	$tambahstok = (int)$_POST['tambah_stok'];
	$jumlahakhir = $jumlahawal - $tambahstok;
  $id_barang = $data_barang['id_item'];
	$id_user = $_SESSION['id_user'];

	$query1 = mysqli_query($koneksi, "UPDATE item SET stok = '$jumlahakhir' where id_item = '$id'");
	$query2 = mysqli_query($koneksi, "INSERT INTO stock_out (id_item, jumlah, tgl_out, id_user) VALUES ('$id','$tambahstok','$tgl','$id_user')");

  if ($query1 && $query2) {
    ?>
    <script type="text/javascript">
    alert("Update Stok Berhasil");
    window.location.href="?page=data_produk";
    </script>
    <?php
  }else{
    ?>
    <script type="text/javascript">
    alert("Update Stok Gagal");
    window.location.href="?page=data_produk";
    </script>
    <?php
  }
}

 ?>
</form>
