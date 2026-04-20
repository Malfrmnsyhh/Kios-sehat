<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cerita Kami - Kios Sehat</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="/css/style.css">
  <style>
    .icon-box {
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      font-size: 24px;
    }
  </style>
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
          <li class="nav-item"><a class="nav-link active fw-bold text-success" href="tentang.php">Cerita Kami</a></li>
          <li class="nav-item"><a class="btn btn-success text-white ms-2 px-3 rounded-pill" href="pesan.php">Pesan</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div style="margin-top: 76px;"></div>

  <section class="py-5 bg-success text-white text-center">
    <div class="container py-4">
      <h1 class="display-5 fw-bold mb-3">Tentang Kios Sehat</h1>
      <p class="lead opacity-75">Meracik kebaikan alam dari rumah, langsung ke cangkir Anda.</p>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <h2 class="fw-bold text-success mb-3">Resep Keluarga, Diramu Sepenuh Hati</h2>
          <p class="text-muted" style="line-height: 1.8;">
            Kios Sehat berawal dari skala UMKM rumahan. Setiap saset jamu bubuk yang kami sediakan murni diracik oleh
            tangan ibu saya, berdasarkan pengalaman dan resep warisan keluarga. Kami memastikan setiap racikan dibuat
            secara berkala (fresh) untuk menjaga khasiatnya.
          </p>
          <p class="text-muted" style="line-height: 1.8;">
            Kami berfokus pada <strong>jamu bubuk racikan alami</strong> dengan varian utama seperti jahe merah, kunyit
            asam, temulawak, dan ramuan tradisional lainnya yang praktis diseduh kapan saja. Tanpa pengawet, murni dari
            bahan pilihan yang dijaga kebersihannya.
          </p>
          <div class="alert alert-success border-0 border-start border-5 border-success rounded-3 mt-4">
            <strong>Kenapa tidak perlu Login?</strong><br>
            Sistem Kios Sehat sengaja didesain tanpa fitur akun atau login. Ini adalah komitmen kami untuk memberikan
            pengalaman yang <em>cepat, anti ribet, dan ramah untuk pengguna awam</em>. Langsung pilih, isi data, dan
            pesanan kami proses!
          </div>
        </div>
        <div class="col-lg-6">
          <img src="/img/toko-jamu.jpg" alt="Proses Pembuatan Jamu" class="img-fluid rounded-4 shadow-lg w-100"
            style="object-fit: cover; height: 400px;">
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 bg-white">
    <div class="container text-center py-4">
      <h2 class="fw-bold mb-5">Cara Pesan yang Super Mudah</h2>
      <div class="row g-4 justify-content-center">
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
            <div class="icon-box bg-success text-white mx-auto mb-3 shadow-sm">
              <i class="bi bi-box-seam"></i>
            </div>
            <h5 class="fw-bold">1. Pilih Produk</h5>
            <p class="text-muted small">Jelajahi katalog kami dan pilih varian jamu bubuk yang sesuai dengan kebutuhan
              kesehatan Anda.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
            <div class="icon-box bg-success text-white mx-auto mb-3 shadow-sm">
              <i class="bi bi-pencil-square"></i>
            </div>
            <h5 class="fw-bold">2. Isi Formulir</h5>
            <p class="text-muted small">Masukkan nama, nomor WhatsApp aktif, dan jumlah pesanan Anda tanpa perlu repot
              mendaftar akun.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
            <div class="icon-box bg-success text-white mx-auto mb-3 shadow-sm">
              <i class="bi bi-whatsapp"></i>
            </div>
            <h5 class="fw-bold">3. Konfirmasi WhatsApp</h5>
            <p class="text-muted small">Pesanan masuk, dan kami akan segera mengirimkan pesan WhatsApp untuk konfirmasi
              total harga & pengiriman.</p>
          </div>
        </div>
      </div>
      <a href="pesan.php" class="btn btn-success btn-lg rounded-pill px-5 mt-5 shadow-sm fw-bold">Mulai Pesan
        Sekarang</a>
    </div>
  </section>

  <section class="py-5 bg-light">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-5">
          <h3 class="fw-bold mb-4">Informasi Layanan</h3>
          <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
              <ul class="list-unstyled mb-0 text-muted">
                <li class="mb-3"><i class="bi bi-geo-alt text-success me-2 fs-5"></i> <strong>Lokasi:</strong> Kec.
                  [Nama Kecamatan], [Nama Kota]</li>
                <li class="mb-3"><i class="bi bi-truck text-success me-2 fs-5"></i> <strong>Pengiriman:</strong>
                  Melayani pesanan area kota/kabupaten sekitar. Ongkos kirim menyesuaikan jarak.</li>
                <li class="mb-3"><i class="bi bi-wallet2 text-success me-2 fs-5"></i> <strong>Pembayaran:</strong> Cash
                  On Delivery (COD) dan Transfer Bank/E-Wallet.</li>
                <li><i class="bi bi-clock text-success me-2 fs-5"></i> <strong>Operasional:</strong> Setiap Hari
                  (16.30 - 21.30 WIB)</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-lg-7">
          <h3 class="fw-bold mb-4">Pertanyaan Seputar Jamu Kami</h3>
          <div class="accordion accordion-flush rounded-4 shadow-sm overflow-hidden" id="faqJamu">

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                  Berapa lama jamu bubuk ini tahan disimpan?
                </button>
              </h2>
              <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqJamu">
                <div class="accordion-body text-muted">
                  Karena dibuat tanpa bahan pengawet sintesis, jamu bubuk kami tahan hingga <strong>3-4 bulan</strong>
                  jika disimpan di tempat kering, sejuk, dan terhindar dari sinar matahari langsung.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                  data-bs-target="#faq2">
                  Bagaimana cara menyeduhnya?
                </button>
              </h2>
              <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqJamu">
                <div class="accordion-body text-muted">
                  Sangat mudah! Tuangkan 1 saset / 1 sendok makan munjung jamu bubuk ke dalam gelas. Tambahkan 150ml air
                  hangat atau panas, aduk rata. Jika suka, Anda bisa menambahkan sedikit madu murni.
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                  data-bs-target="#faq3">
                  Apakah bisa request racikan khusus?
                </button>
              </h2>
              <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqJamu">
                <div class="accordion-body text-muted">
                  Bisa. Jika Anda memiliki pantangan tertentu (misal: racikan tanpa gula pasir untuk penderita
                  diabetes), silakan sampaikan melalui chat WhatsApp saat kami melakukan konfirmasi pesanan.
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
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