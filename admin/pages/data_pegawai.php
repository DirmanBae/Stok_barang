<h1>Data Pegawai</h1>
<a class="btn btn-sm btn-success" href="?page=tambah_pegawai">Tambah Pegawai</a>
<br>
<br>
<table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">username</th>
      <th scope="col">Password</th>
      <th scope="col">Level</th>
      <th>OPSI</th>
    </tr>
  </thead>
  <tbody>
    <?php 

    $query = mysqli_query($koneksi, "SELECT * FROM user");
    $no = 1;
    foreach ($query as $data) {
     ?>
    <tr>
      <th scope="row"><?php echo $no++; ?></th>
      <td><?php echo $data['nama']; ?></td>
      <td><?php echo $data['username']; ?></td>
      <td><?php echo $data['password']; ?></td>
      <td><?php echo $data['level']; ?></td>
      <td><a class="btn btn-sm btn-warning" href="?page=hapus_pegawai&id=<?php echo $data['id_user']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a></td>
    </tr>
    <?php } ?>
  </tbody>
</table>