<?php
// Cek jika session belum dimulai, lalu start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KostKu - Platform Pencari Kost Terbaik</title>
  
  <!-- CSS Dependencies -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="/kostku/assets/css/style.css" rel="stylesheet">
  
  <!-- Additional Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- Modern Navbar -->
<nav class="navbar navbar-expand-lg navbar-modern fixed-top">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="/kostku/pages/home_pencari.php">
      <img src="/kostku/assets/img/logo-kostku.png" alt="KostKu" style="height: 35px;" class="me-2">
      <span class="fw-bold">KostKu</span>
    </a>

    <!-- Mobile Menu Toggle -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Desktop Menu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a href="/kostku/pages/home_pencari.php" class="nav-link <?= $current_page == 'home_pencari.php' ? 'active' : '' ?>">
            <i class="bi bi-house-door me-1"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a href="/kostku/pages/favorit.php" class="nav-link <?= $current_page == 'favorit.php' ? 'active' : '' ?>">
            <i class="bi bi-heart me-1"></i> Favorit
          </a>
        </li>
        <li class="nav-item">
          <a href="/kostku/pages/dashboard_pencari.php" class="nav-link <?= $current_page == 'dashboard_pencari.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a href="/kostku/pages/notifikasi.php" class="nav-link position-relative <?= $current_page == 'notifikasi.php' ? 'active' : '' ?>">
            <i class="bi bi-bell me-1"></i> Notifikasi
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem;">
              3
            </span>
          </a>
        </li>
        
        <!-- User Dropdown -->
        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                 style="width: 35px; height: 35px;">
              <i class="bi bi-person-fill"></i>
            </div>
            <span class="d-none d-md-inline">
              <?= isset($_SESSION['user']['nama_lengkap']) ? $_SESSION['user']['nama_lengkap'] : 'User' ?>
            </span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow">
            <li>
              <a class="dropdown-item" href="/kostku/pages/profile.php">
                <i class="bi bi-person me-2"></i> Profil
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="/kostku/pages/settings.php">
                <i class="bi bi-gear me-2"></i> Pengaturan
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="/kostku/pages/logout.php">
                <button type="submit" class="dropdown-item text-danger">
                  <i class="bi bi-box-arrow-right me-2"></i> Keluar
                </button>
              </form>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Mobile Bottom Navigation -->
<nav class="mobile-menu d-flex d-md-none">
  <a href="/kostku/pages/home_pencari.php" class="mobile-menu-item <?= $current_page == 'home_pencari.php' ? 'active' : '' ?>">
    <i class="bi bi-house-door"></i>
    <span>Beranda</span>
  </a>
  <a href="/kostku/pages/favorit.php" class="mobile-menu-item <?= $current_page == 'favorit.php' ? 'active' : '' ?>">
    <i class="bi bi-heart"></i>
    <span>Favorit</span>
  </a>
  <a href="/kostku/pages/dashboard_pencari.php" class="mobile-menu-item <?= $current_page == 'dashboard_pencari.php' ? 'active' : '' ?>">
    <i class="bi bi-speedometer2"></i>
    <span>Dashboard</span>
  </a>
  <a href="/kostku/pages/notifikasi.php" class="mobile-menu-item position-relative <?= $current_page == 'notifikasi.php' ? 'active' : '' ?>">
    <i class="bi bi-bell"></i>
    <span>Notifikasi</span>
    <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
      3
    </span>
  </a>
  <a href="/kostku/pages/profile.php" class="mobile-menu-item <?= $current_page == 'profile.php' ? 'active' : '' ?>">
    <i class="bi bi-person"></i>
    <span>Profil</span>
  </a>
</nav>

<!-- Add spacing for fixed navbar -->
<div style="padding-top: 70px;"></div>

<script>
// Add scroll effect to navbar
window.addEventListener('scroll', function() {
  const navbar = document.querySelector('.navbar-modern');
  if (window.scrollY > 10) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
});
</script>
