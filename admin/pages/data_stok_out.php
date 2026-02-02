<h1>Data Stok Keluar</h1>
<br>
<br>
<table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama Item</th>
      <th scope="col">jumlah</th>
      <th scope="col">Stok masuk</th>
      <th scope="col">staff penginput</th>
    </tr>
  </thead>
  <tbody>
    <?php 

    $query = mysqli_query($koneksi, "SELECT item.nama_item, stock_out.jumlah, stock_out.tgl_out, user.nama AS nama_user FROM stock_out JOIN item ON stock_out.id_item = item.id_item JOIN user ON stock_out.id_user = user.id_user");
    $no = 1;
    foreach ($query as $data) {
     ?>
    <tr>
      <th scope="row"><?php echo $no++; ?></th>
      <td><?php echo $data['nama_item']; ?></td>
      <td><?php echo $data['jumlah']; ?></td>
      <td><?php echo $data['tgl_out']; ?></td>
      <td><?php echo $data['nama_user']; ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>