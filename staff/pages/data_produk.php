<h1>Data Produk</h1>
<br>
<br>
<table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama Produk</th>
      <th scope="col">Satuan</th>
      <th scope="col">Jumlah Stok</th>
      <th>OPSI</th>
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
      <td><a class="btn btn-sm btn-warning" href="?page=tambah_stok&id_item=<?php echo $data['id_item']; ?>">Stock In</a> | <a class="btn btn-sm btn-info" href="?page=kurang_stok&id_item=<?php echo $data['id_item']; ?>">Stock Out</a></td>
    </tr>
    <?php } ?>
  </tbody>
</table>