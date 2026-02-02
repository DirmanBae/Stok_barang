<?php 
session_start();
include 'koneksi.php';
 ?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <title>apliksi stok barang</title>
  </head>
  <body class="bg-secondary">
    <div class="container mt-5">
      <div class="row">
        <div class="col-md-6 offset-md-3">
          <div class="card">
            <div class="card-header text-center bg-warning">
              <h3>LOGIN SYSTEM</h3>
            </div>
            <div class="card-body">
              
              <form method="post" autocomplete="off">
                <div class="form-group">
                  <label for="username">Username</label>
                  <input type="text" name="username" class="form-control" placeholder="Masukan username anda" id="username">
                </div>
                <div class="form-group">
                  <label for="password">Password</label>
                  <input type="password" name="password" placeholder="*************" class="form-control" id="password">
                </div>
                
                <button type="submit" name="login" class="btn btn-block btn-success">LOGIN</button>
                <?php 

                if(isset($_POST['login'])){
                  $username = $_POST['username'];
                  $password = $_POST['password'];


                  // memanggil query tabel
                  $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username' && password = '$password'");
                  $data = mysqli_fetch_array($query);
                  $cek = mysqli_num_rows($query);

                  if ($cek < 1) {
                    echo "login gagal";
                  }else{

                    $_SESSION['id_user'] = $data['id_user'];
                    $_SESSION['username'] = $data['username'];
                    $_SESSION['level'] = $data['level'];

                    if ($data['level']=='Admin') {
                      header("Location: admin/");
                    }if ($data['level']=='Staff') {
                      header("Location: staff/");
                    }

                  }

                  
                }

                 ?>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
  </body>
</html>