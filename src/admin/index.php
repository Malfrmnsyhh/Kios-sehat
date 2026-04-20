<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}

$query = mysqli_query($con, "SELECT pesanan.*, produk.nama_produk 
                             FROM pesanan 
                             JOIN produk ON pesanan.id_produk = produk.id_produk 
                             ORDER BY pesanan.tanggal_pesan DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Kios Sehat</title>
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

    .status-badge {
      font-size: 0.8rem;
      padding: 5px 12px;
      border-radius: 20px;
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

    tr:hover {
      background-color: #f1fdf3;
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
            <a class="nav-link active p-3" href="index.php">
              <i class="bi bi-cart-check me-2"></i> Pesanan
            </a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link p-3" href="produk_admin.php">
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
          class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
          <h1 class="h2 fw-bold">Daftar Pesanan Masuk</h1>
          <div class="text-muted">Halo, <?php echo $_SESSION['username']; ?>! 👋</div>
        </div>

        <div class="card">
          <div class="card-body p-0">
            <div class="table-container">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="ps-4">Tanggal</th>
                    <th>Pelanggan</th>
                    <th>WA</th>
                    <th>Pesanan</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                      <td class="ps-4 small"><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pesan'])); ?></td>
                      <td><span class="fw-bold"><?php echo $row['nama_pelanggan']; ?></span></td>
                      <td>
                        <a href="https://wa.me/<?php echo $row['no_wa']; ?>" target="_blank"
                          class="text-success text-decoration-none">
                          <i class="bi bi-whatsapp"></i> <?php echo $row['no_wa']; ?>
                        </a>
                      </td>
                      <td><?php echo $row['nama_produk']; ?></td>
                      <td><?php echo $row['jumlah_pesan']; ?> saset</td>
                      <td>
                        <?php
                        if ($row['status'] == 'Menunggu') {
                          echo '<span class="status-badge bg-warning text-dark">Menunggu</span>';
                        } elseif ($row['status'] == 'Diproses') {
                          echo '<span class="status-badge bg-info text-white">Diproses</span>';
                        } else {
                          echo '<span class="status-badge bg-success text-white">Selesai</span>';
                        }
                        ?>
                      </td>
                      <td class="text-center">
                        <div class="dropdown">
                          <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown">
                            Ubah Status
                          </button>
                          <ul class="dropdown-menu">
                            <li><a class="dropdown-menu-item p-2 text-decoration-none d-block small text-dark"
                                href="update_status.php?id=<?php echo $row['id_pesanan']; ?>&status=Diproses">Set
                                Diproses</a></li>
                            <li><a class="dropdown-menu-item p-2 text-decoration-none d-block small text-dark"
                                href="update_status.php?id=<?php echo $row['id_pesanan']; ?>&status=Selesai">Set
                                Selesai</a></li>
                            <li>
                              <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-menu-item p-2 text-decoration-none d-block small text-danger"
                                href="hapus_pesanan.php?id=<?php echo $row['id_pesanan']; ?>"
                                onclick="return confirm('Hapus data pesanan ini?')">Hapus</a></li>
                          </ul>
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