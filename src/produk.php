<?php
// 1. Memanggil koneksi database
include 'koneksi.php';

// 2. Menyiapkan query untuk mengambil semua data dari tabel produk
$query_produk = mysqli_query($con, "SELECT * FROM produk ORDER BY id_produk DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog Produk - Kios Sehat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-success fs-3" href="index.php">KIOS SEHAT</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse"
        data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active fw-bold text-success" href="produk.php">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="tentang.php">Cerita Kami</a></li>
          <li class="nav-item"><a class="btn btn-success text-white ms-2 px-3 rounded-pill" href="pesan.php">Pesan</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div style="margin-top: 76px;"></div>

  <div class="container py-4">
    <div class="text-center mb-5">
      <h1 class="fw-bold">Katalog Produk Kami</h1>
      <p class="text-muted">Pilih jamu dan herbal terbaik untuk kesehatan Anda hari ini.</p>
      <div style="width: 100px; height: 4px; background-color: #198754; margin: 0 auto;"></div>
    </div>

    <div class="row g-4">

      <?php
      while ($data = mysqli_fetch_array($query_produk)):
        ?>
        <div class="col-md-4 col-lg-3">
          <div class="card h-100 border-0 shadow-sm rounded-4">
            <img src="img/<?php echo $data['gambar']; ?>" class="card-img-top rounded-top-4"
              alt="<?php echo $data['nama_produk']; ?>" style="height: 200px; object-fit: cover;"
              onerror="this.onerror=null; this.src='https://via.placeholder.com/300x200/e9ecef/6c757d?text=Gambar+Belum+Ada';">

            <div class="card-body d-flex flex-column">
              <h5 class="card-title fw-bold"><?php echo $data['nama_produk']; ?></h5>
              <p class="card-text text-muted small flex-grow-1"><?php echo $data['deskripsi']; ?></p>

              <div class="mt-3">
                <h5 class="text-success fw-bold mb-3">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></h5>
                <a href="pesan.php?id=<?php echo $data['id_produk']; ?>"
                  class="btn btn-outline-success rounded-pill w-100 fw-bold">Pesan Sekarang</a>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>

    </div>
  </div>

  <footer class="bg-dark text-white text-center py-3 mt-5">
    <div class="container">
      <small>&copy; 2026 Kios Sehat.</small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>