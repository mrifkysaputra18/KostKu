<?php
include '../config/database.php';

$nama     = $_POST['nama'];
$telepon  = $_POST['telepon'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);
$role     = $_POST['role'];

// Cek apakah nomor telepon sudah digunakan
$cekNomor = mysqli_query($conn, "SELECT * FROM user WHERE nomor_telepon = '$telepon'");
if (mysqli_num_rows($cekNomor) > 0) {
    echo "❌ Nomor telepon sudah terdaftar. Gunakan nomor lain.";
    exit;
}

// Cek apakah email sudah digunakan
$cekEmail = mysqli_query($conn, "SELECT * FROM user WHERE email = '$email'");
if (mysqli_num_rows($cekEmail) > 0) {
    echo "❌ Email sudah digunakan. Gunakan email lain.";
    exit;
}

// Insert data jika valid
$query = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role)
          VALUES ('$nama', '$telepon', '$email', '$password', '$role')";

if (mysqli_query($conn, $query)) {
    // Redirect ke halaman login yang sama untuk semua user
    header("Location: ../pages/login.php");
    exit;
} else {
    echo "Gagal mendaftar: " . mysqli_error($conn);
}
?>
