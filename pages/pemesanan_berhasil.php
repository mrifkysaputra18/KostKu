<?php
session_start();
include '../config/database.php';
include '../includes/header.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Mendapatkan ID kost dan durasi dari URL
$id_kost = isset($_GET['id_kost']) ? $_GET['id_kost'] : null;
$durasi_bulan = isset($_GET['durasi']) ? $_GET['durasi'] : null;
$total_pembayaran = isset($_GET['total']) ? $_GET['total'] : null;

// Pastikan parameter yang diperlukan ada
if (!$id_kost || !$durasi_bulan || !$total_pembayaran) {
    echo "Data pemesanan tidak valid.";
    exit;
}

// Ambil data kost berdasarkan id
$query = "SELECT * FROM kost WHERE id_kost = '$id_kost'";
$result = mysqli_query($conn, $query);
$kost = mysqli_fetch_assoc($result);

// Pastikan data kost ditemukan
if (!$kost) {
    echo "Kost tidak ditemukan.";
    exit;
}

// Ambil nama lengkap pemesan dari session
$nama_lengkap = $_SESSION['user']['nama_lengkap'];
?>

<!-- Halaman Pemesanan Berhasil -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="text-center">
                <i class="bi bi-check-circle-fill" style="font-size: 50px; color:rgb(46, 72, 188);"></i>
            </div>
            <h4 class="text-center mb-4">Pemesanan Berhasil</h4>
            <div class="card shadow-sm">
                <div class="card-body">
                    <p><strong>Nama Pemesan</strong>: <?= htmlspecialchars($nama_lengkap) ?></p> <!-- Menambahkan nama pemesan -->
                    <p><strong>Kost</strong>: <?= htmlspecialchars($kost['nama_kost']) ?></p>
                    <p><strong>Durasi Sewa /bulan</strong>: <?= $durasi_bulan ?> bulan</p>
                    <p><strong>Total Pembayaran</strong>: Rp <?= number_format($total_pembayaran, 0, ',', '.') ?></p>
                    <!-- Ubah tautan 'href' untuk mengarahkan ke home_pencari.php -->
                    <a href="home_pencari.php" class="btn btn-warning w-100 mt-3">Selesai</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
