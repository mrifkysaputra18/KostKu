<?php
session_start();
include '../config/database.php'; 

// Proses login jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $telepon = $_POST['telepon'];
    $password = $_POST['password'];
    $role = $_POST['role'];  // 'pencari' atau 'pemilik'

    // Query untuk mencari user berdasarkan telepon dan role
    $query = "SELECT * FROM user WHERE nomor_telepon = '$telepon' AND role = '$role'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password yang diinput dengan yang di database
        if (password_verify($password, $user['kata_sandi'])) {
            // Simpan informasi user ke session
            $_SESSION['user'] = $user;

            // Redirect sesuai dengan role
            if ($role == 'pencari') {
                header('Location: home_pencari.php'); // Halaman untuk Pencari Kost
            } elseif ($role == 'pemilik') {
                header('Location: dashboard_pemilik.php'); // Halaman untuk Pemilik Kost
            }
            exit;
        } else {
            $error_message = "Nomor Telepon atau Kata Sandi salah!";
        }
    } else {
        $error_message = "Nomor Telepon atau Kata Sandi salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - KostKu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="animated-bg">
  <div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
            <div class="glass-card p-4 p-md-5 fade-in">
                <!-- Logo -->
                <div class="text-center mb-4">
                    <img src="../assets/img/logo-kostku.png" alt="KostKu" style="height: 50px;" class="mb-3">
                    <h4 class="fw-bold text-gradient">Selamat Datang Kembali</h4>
                    <p class="text-muted">Masuk ke akun KostKu Anda</p>
                </div>

                <!-- Tampilkan pesan error jika ada -->
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= $error_message ?>
                    </div>
                <?php endif; ?>

                <!-- Form Login -->
                <form action="" method="POST">
                    <div class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-telephone text-muted"></i>
                            </span>
                            <input type="text" class="form-control modern-input border-start-0" 
                                   id="telepon" name="telepon" placeholder="Nomor Telepon" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input type="password" class="form-control modern-input border-start-0" 
                                   id="password" name="password" placeholder="Kata Sandi" required>
                        </div>
                    </div>

                    <!-- Pilihan Role -->
                    <div class="mb-4">
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="role" id="pencari" value="pencari" checked>
                            <label class="btn btn-outline-primary" for="pencari">
                                <i class="bi bi-search"></i> Pencari Kost
                            </label>
                            <input type="radio" class="btn-check" name="role" id="pemilik" value="pemilik">
                            <label class="btn btn-outline-primary" for="pemilik">
                                <i class="bi bi-house-door"></i> Pemilik Kost
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning-modern btn-modern w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> MASUK
                    </button>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember">
                            <label class="form-check-label text-muted small" for="remember">
                                Ingat saya
                            </label>
                        </div>
                        <a href="#" class="text-decoration-none small">Lupa kata sandi?</a>
                    </div>
                </form>

                <hr class="my-4">
                
                <div class="text-center">
                    <p class="mb-0 text-muted">
                        Belum punya akun? 
                        <a href="register.php" class="text-decoration-none fw-bold">Daftar Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
