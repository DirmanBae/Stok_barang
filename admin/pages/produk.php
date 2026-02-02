<h1>Daftar Produk</h1>
<a class="btn btn-sm btn-success" href="?page=tambah_produk">Tambah Produk</a>
<br>
<br>
<table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama Produk</th>
      <th scope="col">Satuan</th>
      <th scope="col">Jumlah Stok</th>
    </tr>
  </thead>
  <tbody>
    <?php 

    $query = mysqli_query($koneksi, "SELECT * FROM item");
    $no = 1;
    foreach ($query as $data) {
     ?>
    <tr>
      <th scope="row"><?php echo $no++; ?></th>
      <td><?php echo $data['nama_item']; ?></td>
      <td><?php echo $data['satuan']; ?></td>
      <td><?php echo $data['stok']; ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>