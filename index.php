<?php
session_start();

// Cek apakah user sudah login
if (isset($_SESSION['user'])) {
    // Redirect sesuai role jika sudah login
    if ($_SESSION['user']['role'] == 'pencari') {
        header('Location: pages/home_pencari.php');
    } elseif ($_SESSION['user']['role'] == 'pemilik') {
        header('Location: pages/dashboard_pemilik.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KostKu - Platform Pencari Kost Terbaik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="animated-bg">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="text-center text-white">
            <img src="assets/img/logo-kostku.png" alt="KostKu" style="height: 80px;" class="mb-4 fade-in">
            <h1 class="display-3 fw-bold mb-3 fade-in">Selamat Datang di KostKu</h1>
            <p class="lead mb-5 fade-in">Platform terpercaya untuk mencari kost impian Anda</p>
            
            <div class="d-flex gap-3 justify-content-center flex-wrap slide-up">
                <a href="pages/login.php" class="btn btn-warning-modern btn-modern btn-lg px-5">
                    <i class="bi bi-box-arrow-in-right"></i> MASUK
                </a>
                <a href="pages/register.php" class="btn btn-light btn-lg px-5">
                    <i class="bi bi-person-plus"></i> DAFTAR
                </a>
            </div>
            
            <div class="mt-5 slide-up">
                <p class="text-white-50">Atau jelajahi sebagai tamu</p>
                <a href="pages/home_pencari.php" class="text-white text-decoration-none">
                    Lihat Daftar Kost <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
