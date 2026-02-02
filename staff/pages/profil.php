<div class="card">
  <div class="card-header">
    Profil Staff
  </div>
  <div class="card-body">
  	<form method="post">
  		<label>Nama</label>
	    <input type="text" name="nama" class="form-control" value="<?php echo $data_user['nama']; ?>" >
	    <label>Username</label>
	    <input type="text" name="username" class="form-control" value="<?php echo $data_user['username']; ?>" >
	    <label>Password</label>
	    <input type="text" name="password" class="form-control" value="<?php echo $data_user['password']; ?>" >
	    <button type="submit" name="update" class="btn btn-success">Ubah Data</button>
  	</form>
  	<?php 

  	if(isset($_POST['update'])){
  		$nama = $_POST['nama'];
  		$username = $_POST['username'];
  		$password = $_POST['password'];
  		$id_user = $_SESSION['id_user'];

  		$query = mysqli_query($koneksi,"UPDATE user set nama = '$nama', username = '$username', password = '$password' where id_user = '$id_user'");

  		if ($query) {
  			?>
  			<script type="text/javascript">
		    alert("Update Profil berhasil");
		    window.location.href="?page=profil";
		    </script>
  			<?php
  		}else{
  			echo "Error: " . mysqli_error($koneksi);
  		}
  	}

  	 ?>
  </div>
</div>