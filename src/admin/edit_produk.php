<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'];

if (isset($_POST['update'])) {

  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $deskripsi = $_POST['deskripsi'];

  if ($_FILES['gambar']['name'] != '') {

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../img/" . $gambar);

    mysqli_query($con, "UPDATE produk SET 
      nama_produk='$nama',
      harga='$harga',
      deskripsi='$deskripsi',
      gambar='$gambar'
      WHERE id_produk=$id");

  } else {
    mysqli_query($con, "UPDATE produk SET 
      nama_produk='$nama',
      harga='$harga',
      deskripsi='$deskripsi'
      WHERE id_produk=$id");
  }

  header("Location: produk_admin.php");
  exit;
}

$query = mysqli_query($con, "SELECT * FROM produk WHERE id_produk = $id");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container py-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 500px;">
      <h4 class="mb-4 fw-bold text-center">Edit Produk</h4>

      <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
          <label>Nama Produk</label>
          <input type="text" name="nama" class="form-control" value="<?php echo $data['nama_produk']; ?>" required>
        </div>

        <div class="mb-3">
          <label>Harga</label>
          <input type="number" name="harga" class="form-control" value="<?php echo $data['harga']; ?>" required>
        </div>

        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea name="deskripsi" class="form-control"><?php echo $data['deskripsi']; ?></textarea>
        </div>

        <div class="mb-3">
          <label>Gambar Sekarang</label><br>
          <img src="../img/<?php echo $data['gambar']; ?>" width="100">
        </div>

        <div class="mb-3">
          <label>Ganti Gambar</label>
          <input type="file" name="gambar" class="form-control">
        </div>

        <button type="submit" name="update" class="btn btn-success w-100">Update</button>
        <a href="produk_admin.php" class="btn btn-secondary w-100 mt-2">Kembali</a>

      </form>
    </div>
  </div>

</body>

</html>