<?php include 'koneksi.php'; 

$query = mysqli_query($con, "SELECT * FROM produk LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kios Sehat</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
</head>


<body>

  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-success fs-3" href="index.php">KIOS SEHAT</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active fw-bold text-success" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="produk.php">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="tentang.php">Cerita Kami</a></li>
          <li class="nav-item"><a class="btn btn-success text-white ms-2 px-3 rounded-pill" href="pesan.php">Pesan</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div style="margin-top: 76px;"></div>

  <section class="py-5 bg-light text-center text-md-start">
    <div class="container py-5">
      <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
          <span class="badge bg-success mb-2 px-3 py-2 rounded-pill">100% Alami & Menyehatkan</span>
          <h1 class="display-4 fw-bold mb-3">Warisan Leluhur untuk <span class="text-success">Kesehatanmu</span></h1>
          <p class="lead text-muted mb-4">Sedia berbagai macam jamu saset dan minuman herbal berkualitas. Praktis
            diseduh, khasiat nyata, dan harga terjangkau untuk menemani aktivitas harian Anda.</p>
          <a href="produk.php" class="btn btn-success btn-lg rounded-pill px-4 me-2 shadow-sm">Lihat Produk</a>
          <a href="#about" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Cerita Kami</a>
        </div>
        <div class="col-md-6 text-center">
          <img src="/img/toko-jamu.jpg" class="img-fluid rounded-4 shadow-lg" alt="Ilustrasi Kios Sehat">
        </div>
      </div>
    </div>
  </section>

  <section id="about" class="py-5">
    <div class="container py-4">
      <div class="row justify-content-center text-center">
        <div class="col-lg-8">
          <h2 class="fw-bold mb-3">Dari Hati, Untuk Kesehatan Bersama</h2>
          <div class="mb-4" style="width: 390px; height: 4px; background-color: #198754; margin: 0 auto;"></div>
          <p class="text-muted" style="font-size: 1.1rem; line-height: 1.7;">
            &quot;Berawal dari toko kecil di desa, ibuku meluangkan waktunya setiap hari untuk meracik dan
            menyediakan jamu bagi warga sekitar. Senyum pelanggan yang merasa lebih bugar adalah kepuasan terbesarnya.
            Website <strong>Kios Sehat</strong> ini aku buat secara khusus sebagai bentuk apresiasi dan dukunganku yang
            telah menyekolahkanku ke jenjang sarjana Informatika agar usaha kecil ibu bisa menjangkau lebih banyak
            orang.
            Karena saya percaya, sehat itu hak semua orang dan bisa dimulai dari hal yang sederhana. Saya harap
            apresiasi
            kecil ini sangat berarti bagi orang sekitar dan masyarakat luas. &quot;
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 bg-light featured-products">
    <div class="container py-4">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Produk Pilihan Kami</h2>
        <p class="text-muted">Jamu paling laris yang wajib Anda coba</p>
      </div>

      <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($query)) : ?>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4">
            <img src="img/<?php echo $row['gambar'] ?>" class="card-img-top rounded-top-4" alt="...">
            <div class="card-body text-center">
              <h5 class="card-title fw-bold"><?php echo $row['nama_produk'] ?></h5>
              <p class="card-text text-muted"><?php echo $row['deskripsi'] ?></p>
              <h5 class="text-success fw-bold mb-3">Rp <?php echo $row['harga'] ?></h5>
              <a href="pesan.php?id=<?php echo $row['id_produk'] ?>" class="btn btn-outline-success rounded-pill w-100">Beli Sekarang</a>
            </div>
          </div>
        </div>
        <?php endwhile; ?>

        <?php while($row = mysqli_fetch_assoc($query)) : ?>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4">
            <img src="img/<?php echo $row['gambar'] ?>" class="card-img-top rounded-top-4" alt="...">
            <div class="card-body text-center">
              <h5 class="card-title fw-bold"><?php echo $row['nama_produk'] ?></h5>
              <p class="card-text text-muted"><?php echo $row['deskripsi'] ?></p>
              <h5 class="text-success fw-bold mb-3">Rp <?php echo $row['harga'] ?></h5>
              <a href="pesan.php?id=<?php echo $row['id_produk'] ?>" class="btn btn-outline-success rounded-pill w-100">Beli Sekarang</a>
            </div>
          </div>
        </div>
        <?php endwhile; ?>

        <?php while($row = mysqli_fetch_assoc($query)) : ?>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4">
            <img src="img/<?php echo $row['gambar'] ?>" class="card-img-top rounded-top-4" alt="...">
            <div class="card-body text-center">
              <h5 class="card-title fw-bold"><?php echo $row['nama_produk'] ?></h5>
              <p class="card-text text-muted"><?php echo $row['deskripsi'] ?></p>
              <h5 class="text-success fw-bold mb-3">Rp <?php echo $row['harga'] ?></h5>
              <a href="pesan.php?id=<?php echo $row['id_produk'] ?>" class="btn btn-outline-success rounded-pill w-100">Beli Sekarang</a>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
        
      </div>
      <div class="text-center mt-4">
        <a href="produk.php" class="btn btn-link text-success text-decoration-none fw-bold">Lihat Semua Produk
          &rarr;</a>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container py-4">
      <h2 class="fw-bold text-center mb-5">Apa Kata Pelanggan?</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card border-0 shadow-sm bg-light h-100 rounded-4 p-3">
            <div class="card-body">
              <p class="fst-italic text-muted">"Badan jadi seger banget setelah rutin minum jamu dari ibu. Pelayanannya
                ramah banget!"</p>
              <div class="d-flex align-items-center mt-4">
                <div
                  class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                  style="width: 45px; height: 45px;">A</div>
                <div class="ms-3">
                  <h6 class="mb-0 fw-bold">Pak Agus</h6>
                  <small class="text-muted">Warga Sekitar</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm bg-light h-100 rounded-4 p-3">
            <div class="card-body">
              <p class="fst-italic text-muted">"Galian singsetnya top, cocok buat aku yang lagi jaga badan. Harganya
                juga murah meriah."</p>
              <div class="d-flex align-items-center mt-4">
                <div
                  class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                  style="width: 45px; height: 45px;">U</div>
                <div class="ms-3">
                  <h6 class="mb-0 fw-bold">Bu Ucik</h6>
                  <small class="text-muted">Pelanggan Setia</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm bg-light h-100 rounded-4 p-3">
            <div class="card-body">
              <p class="fst-italic text-muted">"Biasanya beli Tolak Angin cair di sini, selalu ready stok. Sangat
                membantu saat tidak enak badan."</p>
              <div class="d-flex align-items-center mt-4">
                <div
                  class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                  style="width: 45px; height: 45px;">A</div>
                <div class="ms-3">
                  <h6 class="mb-0 fw-bold">Akmal</h6>
                  <small class="text-muted">Mahasiswa</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 bg-success text-white text-center">
    <div class="container py-4">
      <h2 class="fw-bold mb-3">Siap Untuk Mulai Hidup Sehat?</h2>
      <p class="lead mb-4 opacity-75">Pesan jamu favorit Anda sekarang dan rasakan khasiat alaminya.</p>
      <a href="pesan.php" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-success shadow">PESAN SEKARANG</a>
    </div>
  </section>

  <footer class="bg-dark text-white text-center py-3">
    <div class="container">
      <small>&copy; 2026 Kios Sehat.</small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>