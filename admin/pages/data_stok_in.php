<h1>Data Stok Masuk</h1>
<br>
<br>
<table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">nama item</th>
      <th scope="col">jumlah</th>
      <th scope="col">Stok masuk</th>
      <th scope="col">staff penginput</th>
    </tr>
  </thead>
  <tbody>
    <?php 

    $query = mysqli_query($koneksi, "SELECT item.nama_item, stock_in.jumlah, stock_in.tgl_in, user.nama AS nama_user FROM stock_in JOIN item ON stock_in.id_item = item.id_item JOIN user ON stock_in.id_user = user.id_user");
    $no = 1;
    foreach ($query as $data) {
     ?>
    <tr>
      <th scope="row"><?php echo $no++; ?></th>
      <td><?php echo $data['nama_item']; ?></td>
      <td><?php echo $data['jumlah']; ?></td>
      <td><?php echo $data['tgl_in']; ?></td>
      <td><?php echo $data['nama_user']; ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>