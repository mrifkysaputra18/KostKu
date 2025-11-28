<?php
include '../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Get kost ID
$kost_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// Query untuk detail kost
$query = "SELECT k.*, u.nama_lengkap as nama_pemilik, u.nomor_telepon as telepon_pemilik, u.email as email_pemilik 
          FROM kost k 
          JOIN user u ON k.pemilik_id = u.user_id 
          WHERE k.kost_id = '$kost_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: home_pencari.php');
    exit;
}

$kost = mysqli_fetch_assoc($result);

// Check if user has favorited this kost
$is_favorited = false;
if (isset($_SESSION['user'])) {
    $user_id = $_SESSION['user']['user_id'];
    $fav_check = mysqli_query($conn, "SELECT * FROM favorit WHERE user_id = '$user_id' AND kost_id = '$kost_id'");
    $is_favorited = mysqli_num_rows($fav_check) > 0;
}

// Handle favorite toggle
if (isset($_POST['toggle_favorite']) && isset($_SESSION['user'])) {
    if ($is_favorited) {
        mysqli_query($conn, "DELETE FROM favorit WHERE user_id = '$user_id' AND kost_id = '$kost_id'");
    } else {
        mysqli_query($conn, "INSERT INTO favorit (user_id, kost_id) VALUES ('$user_id', '$kost_id')");
    }
    header("Location: detail_kost.php?id=$kost_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($kost['nama_kost']) ?> - KostKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .image-gallery {
            position: relative;
            height: 400px;
            border-radius: 15px;
            overflow: hidden;
        }
        .image-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .facility-item {
            display: flex;
            align-items: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        .facility-item i {
            font-size: 1.5rem;
            margin-right: 15px;
            color: #007bff;
        }
        .info-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
        }
        .sticky-booking {
            position: sticky;
            top: 20px;
        }
        .price-display {
            font-size: 2rem;
            font-weight: 700;
            color: #007bff;
        }
        .owner-info {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .owner-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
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
            <li class="breadcrumb-item active"><?= htmlspecialchars($kost['nama_kost']) ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Image Gallery -->
            <div class="image-gallery mb-4">
                <?php if ($kost['foto']): ?>
                    <img src="../assets/img/kost/<?= $kost['foto'] ?>" alt="<?= htmlspecialchars($kost['nama_kost']) ?>">
                <?php else: ?>
                    <img src="../assets/img/kost/kost1.jpg" alt="Default Kost Image">
                <?php endif; ?>
                
                <!-- Favorite Button -->
                <?php if (isset($_SESSION['user'])): ?>
                <form method="POST" style="position: absolute; top: 20px; right: 20px;">
                    <button type="submit" name="toggle_favorite" class="btn btn-light rounded-circle" style="width: 50px; height: 50px;">
                        <i class="bi bi-heart<?= $is_favorited ? '-fill text-danger' : '' ?> fs-4"></i>
                    </button>
                </form>
                <?php endif; ?>
                
                <!-- Badge -->
                <div style="position: absolute; top: 20px; left: 20px;">
                    <span class="badge bg-<?= $kost['status'] == 'aktif' ? 'success' : 'danger' ?> fs-6 px-3 py-2">
                        <?= $kost['status'] == 'aktif' ? 'Tersedia' : 'Tidak Tersedia' ?>
                    </span>
                </div>
            </div>

            <!-- Info Cards -->
            <div class="info-card">
                <h2 class="fw-bold mb-3"><?= htmlspecialchars($kost['nama_kost']) ?></h2>
                <p class="text-muted mb-3">
                    <i class="bi bi-geo-alt me-2"></i><?= htmlspecialchars($kost['alamat']) ?>, <?= htmlspecialchars($kost['kota']) ?>
                </p>
                
                <div class="row mb-3">
                    <div class="col-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-house-door fs-4 text-primary me-2"></i>
                            <div>
                                <small class="text-muted">Tipe</small>
                                <p class="mb-0 fw-bold"><?= ucfirst($kost['tipe_kost']) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-door-open fs-4 text-primary me-2"></i>
                            <div>
                                <small class="text-muted">Kamar</small>
                                <p class="mb-0 fw-bold"><?= $kost['kamar_tersedia'] ?>/<?= $kost['jumlah_kamar'] ?> Tersedia</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar-check fs-4 text-primary me-2"></i>
                            <div>
                                <small class="text-muted">Min. Sewa</small>
                                <p class="mb-0 fw-bold">1 Bulan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="info-card">
                <h4 class="fw-bold mb-3">Deskripsi</h4>
                <p><?= nl2br(htmlspecialchars($kost['deskripsi'] ?: 'Kost nyaman dan strategis dengan fasilitas lengkap. Cocok untuk mahasiswa dan pekerja.')) ?></p>
            </div>

            <!-- Fasilitas -->
            <div class="info-card">
                <h4 class="fw-bold mb-3">Fasilitas</h4>
                <div class="row">
                    <?php
                    $default_facilities = ['WiFi', 'Kamar Mandi Dalam', 'AC', 'Kasur', 'Lemari', 'Meja'];
                    $facilities = $kost['fasilitas'] ? explode(',', $kost['fasilitas']) : $default_facilities;
                    $facility_icons = [
                        'WiFi' => 'wifi',
                        'AC' => 'snow',
                        'Kamar Mandi Dalam' => 'droplet',
                        'Kasur' => 'lamp',
                        'Lemari' => 'archive',
                        'Meja' => 'table',
                        'Parkir' => 'car-front',
                        'CCTV' => 'camera-video',
                        'Dapur' => 'cup-hot'
                    ];
                    
                    foreach ($facilities as $facility):
                        $facility = trim($facility);
                        $icon = isset($facility_icons[$facility]) ? $facility_icons[$facility] : 'check-circle';
                    ?>
                    <div class="col-md-6">
                        <div class="facility-item">
                            <i class="bi bi-<?= $icon ?>"></i>
                            <span><?= htmlspecialchars($facility) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Lokasi -->
            <div class="info-card">
                <h4 class="fw-bold mb-3">Lokasi</h4>
                <p><i class="bi bi-geo-alt me-2"></i><?= htmlspecialchars($kost['alamat']) ?>, <?= htmlspecialchars($kost['kota']) ?></p>
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56211042157!2d107.64315149999999!3d-6.903449449999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a1f93d3e815b2!2sBandung%2C%20Bandung%20City%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1234567890" 
                            style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>

        <!-- Sidebar Booking -->
        <div class="col-lg-4">
            <div class="sticky-booking">
                <div class="info-card">
                    <div class="price-display mb-3">
                        Rp<?= number_format($kost['harga_per_bulan'], 0, ',', '.') ?>
                        <span class="fs-6 text-muted fw-normal">/bulan</span>
                    </div>
                    
                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'pencari'): ?>
                        <?php if ($kost['status'] == 'aktif' && $kost['kamar_tersedia'] > 0): ?>
                            <a href="ajukan_sewa.php?id=<?= $kost['kost_id'] ?>" class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="bi bi-calendar-plus me-2"></i>Ajukan Sewa
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-lg w-100 mb-3" disabled>
                                <i class="bi bi-x-circle me-2"></i>Tidak Tersedia
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login untuk Memesan
                        </a>
                    <?php endif; ?>
                    
                    <a href="https://wa.me/62<?= substr($kost['telepon_pemilik'], 1) ?>?text=Halo,%20saya%20tertarik%20dengan%20kost%20<?= urlencode($kost['nama_kost']) ?>" 
                       class="btn btn-success btn-lg w-100" target="_blank">
                        <i class="bi bi-whatsapp me-2"></i>Chat WhatsApp
                    </a>
                </div>

                <!-- Owner Info -->
                <div class="info-card">
                    <h5 class="fw-bold mb-3">Informasi Pemilik</h5>
                    <div class="owner-info">
                        <div class="owner-avatar">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <h6 class="mb-1"><?= htmlspecialchars($kost['nama_pemilik']) ?></h6>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($kost['telepon_pemilik']) ?>
                            </p>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($kost['email_pemilik']) ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Share -->
                <div class="info-card">
                    <h5 class="fw-bold mb-3">Bagikan</h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary flex-fill">
                            <i class="bi bi-facebook"></i>
                        </button>
                        <button class="btn btn-outline-info flex-fill">
                            <i class="bi bi-twitter"></i>
                        </button>
                        <button class="btn btn-outline-success flex-fill">
                            <i class="bi bi-whatsapp"></i>
                        </button>
                        <button class="btn btn-outline-secondary flex-fill">
                            <i class="bi bi-link-45deg"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer_modern.php'; ?>

</body>
</html>
