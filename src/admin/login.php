<?php
session_start();
if (isset($_SESSION['admin_logged_in'])) {
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Kios Sehat</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #198754 0%, #146c43 100%);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      width: 100%;
      max-width: 400px;
    }

    .login-header {
      background-color: white;
      padding: 40px 30px 20px;
      text-align: center;
    }

    .login-body {
      background-color: white;
      padding: 20px 30px 40px;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px 15px;
      border: 1px solid #e0e0e0;
    }

    .form-control:focus {
      box-shadow: 0 0 0 0.25 darkgreen;
      border-color: #198754;
    }

    .btn-login {
      background-color: #198754;
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-login:hover {
      background-color: #146c43;
      transform: translateY(-2px);
    }
  </style>
</head>

<body>

  <div class="login-card">
    <div class="login-header">
      <h3 class="fw-bold text-success mb-1">ADMIN LOGIN</h3>
      <p class="text-muted small">Dashboard Admin</p>
    </div>
    <div class="login-body">

      <?php if (isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
        <div class="alert alert-danger small rounded-3 mb-4" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i> Username atau Password salah!
        </div>
      <?php endif; ?>

      <form action="proses_login.php" method="POST">
        <div class="mb-3">
          <label class="form-label small fw-bold">Username</label>
          <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
            <input type="text" name="username" class="form-control border-start-0" placeholder="Masukkan username"
              required>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-bold">Password</label>
          <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" name="password" class="form-control border-start-0" placeholder="Masukkan password"
              required>
          </div>
        </div>
        <button type="submit" class="btn btn-success w-100 btn-login shadow-sm">MASUK SEKARANG</button>
      </form>

      <div class="text-center mt-4">
        <a href="../index.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Kembali ke
          Website</a>
      </div>
    </div>
  </div>

</body>

</html>