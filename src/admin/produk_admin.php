<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}

$query = mysqli_query($con, "SELECT * FROM produk ORDER BY id_produk DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Produk - Kios Sehat</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }

    .sidebar {
      min-height: 100vh;
      background-color: #198754;
      color: white;
    }

    .nav-link {
      color: rgba(255, 255, 255, 0.8);
      transition: 0.3s;
    }

    .nav-link:hover,
    .nav-link.active {
      color: white;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .img-produk {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 10px;
    }

    .table-container {
      max-width: 1200;
      overflow-y: auto;
      border-radius: 15px;
    }

    thead th {
      position: sticky;
      top: 0;
      background: #f8f9fa;
      z-index: 2;
    }
  </style>
</head>

<body>

  <div class="container-fluid">
    <div class="row">
      <div class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
        <ul class="nav flex-column mt-3 sticky-top">
          <h4 class="fw-bold mb-4 mt-2 text-center text-white">ADMIN KIOS</h4>
          <hr>
          <li class="nav-item mb-2">
            <a class="nav-link p-3" href="index.php">
              <i class="bi bi-cart-check me-2"></i> Pesanan
            </a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link active p-3" href="produk_admin.php">
              <i class="bi bi-box-seam me-2"></i> Kelola Produk
            </a>
          </li>
          <li class="nav-item mt-4">
            <a class="nav-link p-3 text-danger fw-bold" href="logout.php"
              onclick="return confirm('Yakin ingin keluar?')">
              <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
          </li>
        </ul>
      </div>

      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div
          class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-5 border-bottom">
          <h1 class="h2 fw-bold">Manajemen Produk</h1>
          <a href="tambah_produk.php" class="btn btn-success rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Tambah Produk Baru
          </a>
        </div>

        <div class="card">
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="ps-4">Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                      <td class="ps-4">
                        <img src="../img/<?php echo $row['gambar']; ?>" class="img-produk border" alt="Produk">
                      </td>
                      <td><span class="fw-bold"><?php echo $row['nama_produk']; ?></span></td>
                      <td><span class="text-success fw-bold">Rp
                          <?php echo number_format($row['harga'], 0, ',', '.'); ?></span></td>
                      <td>
                        <small class="text-muted text-truncate d-inline-block" style="max-width: 200px;">
                          <?php echo $row['deskripsi']; ?>
                        </small>
                      </td>
                      <td class="text-center">
                        <div class="btn-group">
                          <a href="edit_produk.php?id=<?php echo $row['id_produk']; ?>"
                            class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                          </a>
                          <a href="hapus_produk.php?id=<?php echo $row['id_produk']; ?>"
                            class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Hapus produk <?php echo $row['nama_produk']; ?>?')">
                            <i class="bi bi-trash"></i> Hapus
                          </a>
                        </div>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>