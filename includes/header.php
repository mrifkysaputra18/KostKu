<?php
// Cek jika session belum dimulai, lalu start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KostKu</title>

  <!-- Menambahkan Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  
  <!-- Link CSS Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    body {
      margin: 0;
      padding: 0;
    }
    .navbar {
      background-color: #1E56C5;
    }
    .bg-kostku {
      background-color: #1E56C5;
      color: white;
      padding: 4rem 0;
    }
    .kost-card img {
      height: 130px;
      object-fit: cover;
    }
    .dropdown-menu {
      left: auto;
      right: 0;
    }

    /* Menyembunyikan navbar untuk tampilan desktop */
    @media (min-width: 768px) {
      .navbar-toggler {
        display: none;
      }
      .offcanvas-end {
        display: none;
      }
    }

    /* Agar item menu berada di kanan pada desktop */
    .navbar-nav {
      margin-left: auto; /* Untuk memindahkan item menu ke kanan */
    }

    /* Styling untuk button logout */
    .btn-logout {
      margin-left: 20px; /* Memberi jarak antara logout dan menu lainnya */
      padding: 8px 15px;
      background-color: #dc3545;
      border: none;
      color: white;
      font-size: 14px;
    }

    .btn-logout:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/kostku/pages/home_pencari.php">
      <img src="/kostku/assets/img/logo-kostku.png" alt="KostKu" style="height: 30px;" class="me-2">
      <span class="fw-bold">KostKu</span>
    </a>

    <!-- Tombol Hamburger untuk Mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu Navbar untuk Mobile dan Desktop -->
    <div class="offcanvas offcanvas-end" id="offcanvasNavbar" tabindex="-1">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">KostKu</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <a href="/kostku/pages/home_pencari.php" class="d-block text-dark mb-3">Home</a> <!-- Home button -->
        <a href="/kostku/pages/favorit.php" class="d-block text-dark mb-3">Favorit</a>
        <a href="/kostku/pages/dashboard_pencari.php" class="d-block text-dark mb-3">Dashboard</a> <!-- Menu Dashboard Pencari Kost -->
        <a href="notifikasi.php" class="d-block text-dark mb-3">Notifikasi</a>
        <a href="#" class="d-block text-dark mb-3"><?= isset($_SESSION['user']['nama_lengkap']) ? $_SESSION['user']['nama_lengkap'] : 'User' ?></a>
        <form method="POST" action="logout.php" class="d-block text-dark mb-3">
          <button type="submit" class="btn btn-danger w-100">Logout</button> <!-- Logout button -->
        </form>
      </div>
    </div>

    <!-- Menu Navbar untuk Desktop -->
    <div class="collapse navbar-collapse ms-auto" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="/kostku/pages/home_pencari.php" class="nav-link text-white me-3">Home</a></li> <!-- Home button -->
        <li class="nav-item"><a href="/kostku/pages/favorit.php" class="nav-link text-white me-3">Favorit</a></li>
        <li class="nav-item"><a href="/kostku/pages/dashboard_pencari.php" class="nav-link text-white me-3">Dashboard</a></li> <!-- Menu Dashboard -->
        <li class="nav-item"><a href="notifikasi.php" class="nav-link text-white me-3">Notifikasi</a></li>

        <li class="nav-item"><a href="#" class="nav-link text-white me-3">Halo, <?= isset($_SESSION['user']['nama_lengkap']) ? $_SESSION['user']['nama_lengkap'] : 'User' ?></a></li>
        <li class="nav-item">
          <form method="POST" action="logout.php">
            <button type="submit" class="btn btn-danger btn-sm btn-logout">Logout</button> <!-- Logout button -->
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Konten lainnya di sini -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
