<?php
include 'koneksi.php';

$pesan_sukses = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $no_wa = $_POST['no_wa'];
    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah_pesan'];
    
    $query_insert = "INSERT INTO pesanan (nama_pelanggan, no_wa, id_produk, jumlah_pesan) 
                     VALUES ('$nama_pelanggan', '$no_wa', '$id_produk', '$jumlah')";
    
    if (mysqli_query($con, $query_insert)) {
        $pesan_sukses = "Pesanan atas nama <strong>$nama_pelanggan</strong> berhasil dibuat! Kami akan segera menghubungi via WhatsApp (WA).";
    } else {
        $pesan_sukses = "Gagal membuat pesanan: " . mysqli_error($con);
    }
}

$id_produk_pilihan = isset($_GET['id']) ? $_GET['id'] : '';

$query_produk = mysqli_query($con, "SELECT * FROM produk ORDER BY nama_produk ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Jamu - Kios Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-success fs-3" href="index.php">KIOS SEHAT</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="produk.php">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="tentang.php">Cerita Kami</a></li>
          <li class="nav-item"><a class="btn btn-success active text-white ms-2 px-3 rounded-pill" href="pesan.php">Pesan</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

    <div style="margin-top: 100px;"></div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <?php if($pesan_sukses != "") : ?>
                    <div class="alert alert-success rounded-4 shadow-sm" role="alert">
                      <div class="d-flex justify-content-between align-item-center mb-3">
                        <div>
                          <strong class="fs-5">Berhasil</strong>
                          <p class="mb-0 mt-1"><?php echo $pesan_sukses; ?></p>
                        </div>
                        <button type="button" class="btn-close" onclick="window.location.href='pesan.php';" aria-label="Close"></button>
                      </div>
                      <hr>
                      <div class="text-end">
                        <a href="index.php" class="btn btn-outline-success btn-sm rounded-pill px-3 me-2">Ke Beranda</a>
                        <a href="pesan.php" class="btn btn-success btn-sm rounded-pill">Pesan Lagi</a>
                      </div>
                    </div>
                <?php endif; ?>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-success">Form Pemesanan</h2>
                            <p class="text-muted">Silakan isi detail diri dan pesanan Anda di bawah ini.</p>
                        </div>

                        <form action="pesan.php" method="POST">
                            
                            <div class="mb-3">
                                <label for="nama_pelanggan" class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-lg rounded-3" id="nama_pelanggan" name="nama_pelanggan" placeholder="Masukkan nama Anda" required>
                            </div>

                            <div class="mb-4">
                                <label for="no_wa" class="form-label fw-bold">No. WhatsApp</label>
                                <input type="number" class="form-control form-control-lg rounded-3" id="no_wa" name="no_wa" placeholder="Contoh: 081234567890" required>
                            </div>

                            <div class="mb-3">
                                <label for="id_produk" class="form-label fw-bold">Pilih Jamu</label>
                                <select class="form-select form-select-lg rounded-3" id="id_produk" name="id_produk" required>
                                    <option value="" disabled <?php if($id_produk_pilihan == '') echo 'selected'; ?>>-- Pilih Produk Jamu --</option>
                                    
                                    <?php while($row = mysqli_fetch_assoc($query_produk)) : ?>
                                        <option value="<?php echo $row['id_produk']; ?>" 
                                            <?php if($id_produk_pilihan == $row['id_produk']) echo 'selected'; ?>>
                                            <?php echo $row['nama_produk']; ?> - Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                                        </option>
                                    <?php endwhile; ?>
                                    
                                </select>
                            </div>

                            <div class="mb-5">
                                <label for="jumlah_pesan" class="form-label fw-bold">Jumlah Porsi / Saset</label>
                                <input type="number" class="form-control form-control-lg rounded-3" id="jumlah_pesan" name="jumlah_pesan" min="1" value="1" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg rounded-pill fw-bold shadow-sm">Kirim Pesanan Sekarang</button>
                            </div>

                        </form>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="produk.php" class="text-decoration-none text-muted">&larr; Kembali ke Katalog Produk</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>