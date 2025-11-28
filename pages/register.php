<?php
include '../config/database.php'; 

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = $_POST['role'];  // 'pencari' atau 'pemilik'

    // Periksa apakah nomor telepon sudah terdaftar
    $check_query = "SELECT * FROM user WHERE nomor_telepon = '$telepon'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Jika telepon sudah terdaftar, tampilkan error
        $error_message = "Nomor Telepon sudah terdaftar. Gunakan nomor lain.";
    } else {
        // Jika nomor telepon belum terdaftar, lanjutkan dengan proses pendaftaran
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Enkripsi password
        $insert_query = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role) 
                         VALUES ('$nama', '$telepon', '$email', '$hashed_password', '$role')";

        if (mysqli_query($conn, $insert_query)) {
            header('Location: login.php');
            exit;
        } else {
            $error_message = "Terjadi kesalahan saat mendaftar. Coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - KostKu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="animated-bg">

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
            <div class="glass-card p-4 p-md-5 fade-in">
                <!-- Logo -->
                <div class="text-center mb-4">
                    <img src="../assets/img/logo-kostku.png" alt="KostKu" style="height: 50px;" class="mb-3">
                    <h4 class="fw-bold text-gradient">Buat Akun Baru</h4>
                    <p class="text-muted">Daftar dan temukan kost impianmu</p>
                </div>

                <!-- Tampilkan pesan error jika ada -->
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= $error_message ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-person text-muted"></i>
                                </span>
                                <input type="text" name="nama" id="nama" class="form-control modern-input border-start-0" 
                                       placeholder="Nama Lengkap" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-telephone text-muted"></i>
                                </span>
                                <input type="text" name="telepon" id="telepon" class="form-control modern-input border-start-0" 
                                       placeholder="Nomor Telepon" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-envelope text-muted"></i>
                            </span>
                            <input type="email" name="email" id="email" class="form-control modern-input border-start-0" 
                                   placeholder="Email" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input type="password" name="password" id="password" class="form-control modern-input border-start-0" 
                                   placeholder="Kata Sandi" required>
                        </div>
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>
                    
                    <!-- Pilihan Role -->
                    <div class="mb-4">
                        <label class="form-label text-muted small">Daftar Sebagai:</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="role" id="reg_pencari" value="pencari" checked>
                            <label class="btn btn-outline-primary" for="reg_pencari">
                                <i class="bi bi-search"></i> Pencari Kost
                            </label>
                            <input type="radio" class="btn-check" name="role" id="reg_pemilik" value="pemilik">
                            <label class="btn btn-outline-primary" for="reg_pemilik">
                                <i class="bi bi-house-door"></i> Pemilik Kost
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label text-muted small" for="terms">
                            Saya setuju dengan <a href="#">Syarat & Ketentuan</a>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-modern btn-modern w-100">
                        <i class="bi bi-person-plus"></i> DAFTAR SEKARANG
                    </button>
                </form>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <p class="mb-0 text-muted">
                        Sudah punya akun? 
                        <a href="login.php" class="text-decoration-none fw-bold">Masuk Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
