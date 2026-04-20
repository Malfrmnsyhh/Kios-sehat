<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}

if (isset($_POST['simpan'])) {

  $nama = mysqli_real_escape_string($con, $_POST['nama']);
  $harga = $_POST['harga'];
  $deskripsi = mysqli_real_escape_string($con, $_POST['deskripsi']);

  $nama_file = $_POST['nama_file'];
  $tmp = $_FILES['gambar']['tmp_name'];
  $error = $_FILES['gambar']['error'];

  if ($error === 0) {

    $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (!in_array($ext, $allowed)) {
      echo "<script>alert('Format gambar harus JPG/JPEG/PNG');</script>";
    } else {

      $nama_gambar = $nama_file . '.' . $ext;
      
      if (!preg_match("/^[a-zA-Z0-9-_]+$/", $nama_file)) {
        echo "<script>alert('Nama file hanya boleh huruf, angka, - dan _');</script>";
        return;
      }

      if (file_exists("../img/" . $nama_gambar)) {
        echo "<script>alert('Nama file sudah digunakan!');</script>";
        return;
      }

      move_uploaded_file($tmp, "../img/" . $nama_gambar);

      mysqli_query($con, "INSERT INTO produk 
        (nama_produk, harga, deskripsi, gambar) 
        VALUES ('$nama', '$harga', '$deskripsi', '$nama_gambar')");

      echo "<script>
        alert('Produk berhasil ditambahkan!');
        window.location='produk_admin.php';
      </script>";
    }

  } else {
    echo "<script>alert('Gambar wajib diupload!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container py-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 500px;">
      <h4 class="fw-bold mb-4 text-center">Tambah Produk</h4>

      <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
          <label>Nama Produk</label>
          <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Harga</label>
          <input type="number" name="harga" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea name="deskripsi" class="form-control"></textarea>
        </div>

        <div class="mb-3">
          <label>Upload Gambar</label>
          <input type="file" name="gambar" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Nama file gambar</label>
          <input type="text" name="nama_file" class="form-control" placeholder="Contoh: jamu_kunyit" required>
        </div>

        <button type="submit" name="simpan" class="btn btn-success w-100">
          Simpan Produk
        </button>

        <a href="produk_admin.php" class="btn btn-secondary w-100 mt-2">
          Kembali
        </a>

      </form>
    </div>
  </div>

</body>

</html>