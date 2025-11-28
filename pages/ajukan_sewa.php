<?php
include '../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Cek login
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pencari') {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$kost_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// Get kost details
$query = "SELECT k.*, u.nama_lengkap as nama_pemilik, u.nomor_telepon as telepon_pemilik 
          FROM kost k 
          JOIN user u ON k.pemilik_id = u.user_id 
          WHERE k.kost_id = '$kost_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: home_pencari.php');
    exit;
}

$kost = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal_mulai = mysqli_real_escape_string($conn, $_POST['tanggal_mulai']);
    $durasi = intval($_POST['durasi']);
    $total_harga = $kost['harga_per_bulan'] * $durasi;
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    $query = "INSERT INTO pemesanan (user_id, kost_id, tanggal_mulai, durasi_sewa, total_harga, status, catatan) 
              VALUES ('$user_id', '$kost_id', '$tanggal_mulai', '$durasi', '$total_harga', 'pending', '$catatan')";
    
    if (mysqli_query($conn, $query)) {
        // Send notification to owner
        $pemilik_id = $kost['pemilik_id'];
        $notif_title = "Pemesanan Baru";
        $notif_message = "Ada pemesanan baru untuk kost " . $kost['nama_kost'];
        mysqli_query($conn, "INSERT INTO notifikasi (user_id, judul, pesan, tipe) VALUES ('$pemilik_id', '$notif_title', '$notif_message', 'pemesanan')");
        
        echo "<script>alert('Pemesanan berhasil diajukan! Silakan tunggu konfirmasi dari pemilik.'); window.location.href = 'dashboard_pencari.php';</script>";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Sewa - KostKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .booking-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .kost-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .price-breakdown {
            background: #e8f4fd;
            border-radius: 10px;
            padding: 1.5rem;
            border-left: 4px solid #007bff;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.1);
        }
        .timeline {
            position: relative;
            padding: 0;
            list-style: none;
        }
        .timeline-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .timeline-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
    </style>
</head>
<body style="background: #f8f9fa;">

<?php include '../includes/header_modern.php'; ?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="home_pencari.php">Beranda</a></li>
            <li class="breadcrumb-item"><a href="detail_kost.php?id=<?= $kost_id ?>">Detail Kost</a></li>
            <li class="breadcrumb-item active">Ajukan Sewa</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="booking-card">
                <h4 class="fw-bold mb-4">
                    <i class="bi bi-calendar-check me-2"></i>Form Pengajuan Sewa
                </h4>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Kost Summary -->
                <div class="kost-summary">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="fw-bold"><?= htmlspecialchars($kost['nama_kost']) ?></h5>
                            <p class="text-muted mb-1">
                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($kost['alamat']) ?>, <?= htmlspecialchars($kost['kota']) ?>
                            </p>
                            <p class="text-muted mb-0">
                                <i class="bi bi-person me-1"></i>Pemilik: <?= htmlspecialchars($kost['nama_pemilik']) ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <h4 class="text-primary mb-0">Rp<?= number_format($kost['harga_per_bulan'], 0, ',', '.') ?></h4>
                            <small class="text-muted">per bulan</small>
                        </div>
                    </div>
                </div>

                <!-- Booking Form -->
                <form method="POST" id="bookingForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="bi bi-calendar me-1"></i>Tanggal Mulai Sewa <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control" name="tanggal_mulai" required
                                   min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="bi bi-clock me-1"></i>Durasi Sewa <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="durasi" id="durasi" required>
                                <option value="1">1 Bulan</option>
                                <option value="3" selected>3 Bulan</option>
                                <option value="6">6 Bulan</option>
                                <option value="12">12 Bulan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-chat-text me-1"></i>Catatan Tambahan
                        </label>
                        <textarea class="form-control" name="catatan" rows="3" 
                                  placeholder="Informasi tambahan atau permintaan khusus (opsional)"></textarea>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="price-breakdown">
                        <h6 class="fw-bold mb-3">Rincian Pembayaran</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Harga per bulan</span>
                            <span>Rp<?= number_format($kost['harga_per_bulan'], 0, ',', '.') ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Durasi sewa</span>
                            <span id="durasiText">3 bulan</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total Pembayaran</strong>
                            <strong class="text-primary" id="totalHarga">Rp<?= number_format($kost['harga_per_bulan'] * 3, 0, ',', '.') ?></strong>
                        </div>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label" for="terms">
                            Saya setuju dengan <a href="#">syarat dan ketentuan</a> yang berlaku
                        </label>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="detail_kost.php?id=<?= $kost_id ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-check-circle me-2"></i>Ajukan Sewa
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <!-- Process Timeline -->
            <div class="booking-card mb-3">
                <h5 class="fw-bold mb-4">Proses Pemesanan</h5>
                <ul class="timeline">
                    <li class="timeline-item">
                        <div class="timeline-icon bg-primary">
                            <i class="bi bi-pencil"></i>
                        </div>
                        <div>
                            <strong>Isi Form</strong>
                            <p class="text-muted small mb-0">Lengkapi data pemesanan</p>
                        </div>
                    </li>
                    <li class="timeline-item">
                        <div class="timeline-icon bg-secondary">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div>
                            <strong>Tunggu Konfirmasi</strong>
                            <p class="text-muted small mb-0">Pemilik akan mengkonfirmasi</p>
                        </div>
                    </li>
                    <li class="timeline-item">
                        <div class="timeline-icon bg-secondary">
                            <i class="bi bi-cash"></i>
                        </div>
                        <div>
                            <strong>Lakukan Pembayaran</strong>
                            <p class="text-muted small mb-0">Bayar sesuai instruksi</p>
                        </div>
                    </li>
                    <li class="timeline-item">
                        <div class="timeline-icon bg-secondary">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <strong>Selesai</strong>
                            <p class="text-muted small mb-0">Kost siap ditempati</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="booking-card">
                <h5 class="fw-bold mb-3">Butuh Bantuan?</h5>
                <p class="text-muted small mb-3">Hubungi pemilik kost untuk informasi lebih lanjut</p>
                <a href="https://wa.me/62<?= substr($kost['telepon_pemilik'], 1) ?>" class="btn btn-success w-100" target="_blank">
                    <i class="bi bi-whatsapp me-2"></i>Chat WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer_modern.php'; ?>

<script>
// Update price calculation
const hargaPerBulan = <?= $kost['harga_per_bulan'] ?>;
document.getElementById('durasi').addEventListener('change', function() {
    const durasi = this.value;
    const total = hargaPerBulan * durasi;
    document.getElementById('durasiText').textContent = durasi + ' bulan';
    document.getElementById('totalHarga').textContent = 'Rp' + total.toLocaleString('id-ID');
});
</script>

</body>
</html>
