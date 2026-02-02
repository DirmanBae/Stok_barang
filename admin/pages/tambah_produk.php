<h1 class="text-center">Tambah produk</h1>
<br>
<form method="post">
  <div class="form-group">
    <label>Nama Produk</label>
    <input type="text" name="nama" class="form-control">
  </div>

  <div class="form-group">
    <label for="exampleFormControlSelect1">Satuan</label>
    <select name="satuan" class="form-control" id="exampleFormControlSelect1">
      <option>Satuan</option>
      <option value="Meter">Meter</option>
      <option value="Rim">Rim</option>
      <option value="Dus">Dus</option>
      <option value="Set">Set</option>
    </select>
  </div>

  <div class="form-group">
    <label>Jumlah</label>
    <input type="number" name="jumlah" class="form-control">
  </div>
  <button type="submit" name="tambah" class="btn btn-primary">TAMBAH</button>
  <a class="btn btn-warning" href="?page=produk">Kembali</a>
  <?php 

if (isset($_POST['tambah'])) {

  $nama = $_POST['nama'];
  $satuan = $_POST['satuan'];
  $jumlah = $_POST['jumlah'];

  $query = mysqli_query($koneksi,"INSERT INTO item (nama_item, satuan, stok) VALUES ('$nama', '$satuan', '$jumlah')");
  if ($query) {
    ?>
    <script type="text/javascript">
      alert("input data berhasil");
      window.location.href="?page=produk";
    </script>
    <?php
  }else{
    ?>
    <script type="text/javascript">
    alert("input gagal");
    window.location.href="?page=produk";
    </script>
    <?php
  }
}

 ?>
</form>
