<h1 class="text-center">Tambah Staff</h1>
<br>
<form method="post" autocomplete="off">
  <div class="form-group">
    <label>Nama Pegawai</label>
    <input type="text" name="nama" class="form-control">
  </div>

  <div class="form-group">
    <label for="exampleFormControlSelect1">Level</label>
    <select name="level" class="form-control" id="exampleFormControlSelect1">
      <option>opsi</option>
      <option value="Admin">Admin</option>
      <option value="Staff">Staff</option>
    </select>
  </div>

  <div class="form-group">
    <label>username</label>
    <input type="text" name="username" class="form-control">
  </div>

  <div class="form-group">
    <label>password</label>
    <input type="text" name="password" class="form-control">
  </div>
  <button type="submit" name="tambah" class="btn btn-primary">TAMBAH</button>
  <?php 

if (isset($_POST['tambah'])) {

  $nama = $_POST['nama'];
  $level = $_POST['level'];
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = mysqli_query($koneksi,"INSERT INTO user (nama, username, password, level) VALUES ('$nama', '$username', '$password','$level')");
  if ($query) {
    ?>
    <script type="text/javascript">
      alert("input pegawai berhasil");
      window.location.href="?page=pegawai";
    </script>
    <?php
  }else{
    ?>
    <script type="text/javascript">
    alert("input gagal");
    window.location.href="?page=pegawai";
    </script>
    <?php
  }
}

 ?>
</form>
