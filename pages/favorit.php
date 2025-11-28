<?php
include '../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Cek login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['user_id'];

// Handle remove favorite
if (isset($_GET['remove'])) {
    $kost_id = mysqli_real_escape_string($conn, $_GET['remove']);
    mysqli_query($conn, "DELETE FROM favorit WHERE user_id = '$user_id' AND kost_id = '$kost_id'");
    header('Location: favorit.php');
    exit;
}

// Get favorite kosts
$query = "SELECT k.*, f.tanggal_ditambahkan, u.nama_lengkap as nama_pemilik 
          FROM favorit f 
          JOIN kost k ON f.kost_id = k.kost_id 
          JOIN user u ON k.pemilik_id = u.user_id
          WHERE f.user_id = '$user_id'
          ORDER BY f.tanggal_ditambahkan DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit Saya - KostKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .favorite-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        .favorite-card:hover {
            transform: translateY(-5px);
        }
        .favorite-card .image-container {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        .favorite-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .remove-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255,255,255,0.9);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .remove-btn:hover {
            background: white;
            transform: scale(1.1);
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        .empty-state i {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }
        .filter-tabs {
            background: white;
            padding: 1rem;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }
    </style>
</head>
<body style="background: #f8f9fa;">

<?php include '../includes/header_modern.php'; ?>

<div class="container mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h3 class="fw-bold">Kost Favorit Saya</h3>
            <p class="text-muted">Kost yang telah Anda simpan untuk dilihat nanti</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="btn-group" role="group">
                <button class="btn btn-outline-primary active" data-view="grid">
                    <i class="bi bi-grid"></i>
                </button>
                <button class="btn btn-outline-primary" data-view="list">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <div class="d-flex justify-content-between align-items-center">
            <div class="btn-group" role="group">
                <button class="btn btn-sm btn-outline-primary active">Semua (<?= mysqli_num_rows($result) ?>)</button>
                <button class="btn btn-sm btn-outline-primary">Tersedia</button>
                <button class="btn btn-sm btn-outline-primary">Tidak Tersedia</button>
            </div>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-funnel me-1"></i>Urutkan
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Terbaru</a></li>
                    <li><a class="dropdown-item" href="#">Harga Terendah</a></li>
                    <li><a class="dropdown-item" href="#">Harga Tertinggi</a></li>
                    <li><a class="dropdown-item" href="#">Nama A-Z</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Favorites Grid -->
    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="row" id="favoritesGrid">
            <?php while ($kost = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="favorite-card">
                        <div class="image-container">
                            <?php if ($kost['foto']): ?>
                                <img src="../assets/img/kost/<?= $kost['foto'] ?>" alt="<?= htmlspecialchars($kost['nama_kost']) ?>">
                            <?php else: ?>
                                <img src="../assets/img/kost/kost1.jpg" alt="Default Image">
                            <?php endif; ?>
                            
                            <!-- Remove Button -->
                            <a href="?remove=<?= $kost['kost_id'] ?>" class="remove-btn" 
                               onclick="return confirm('Hapus dari favorit?')">
                                <i class="bi bi-heart-fill text-danger"></i>
                            </a>

                            <!-- Status Badge -->
                            <span class="position-absolute top-0 start-0 m-2 badge bg-<?= $kost['status'] == 'aktif' ? 'success' : 'danger' ?>">
                                <?= $kost['status'] == 'aktif' ? 'Tersedia' : 'Tidak Tersedia' ?>
                            </span>
                        </div>

                        <div class="card-body">
                            <h5 class="fw-bold mb-2"><?= htmlspecialchars($kost['nama_kost']) ?></h5>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($kost['alamat']) ?>, <?= htmlspecialchars($kost['kota']) ?>
                            </p>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-person me-1"></i>Pemilik: <?= htmlspecialchars($kost['nama_pemilik']) ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="badge bg-light text-dark me-1"><?= ucfirst($kost['tipe_kost']) ?></span>
                                    <span class="badge bg-light text-dark"><?= $kost['kamar_tersedia'] ?> Kamar</span>
                                </div>
                            </div>

                            <h5 class="text-primary mb-3">
                                Rp<?= number_format($kost['harga_per_bulan'], 0, ',', '.') ?>
                                <span class="text-muted small fw-normal">/bulan</span>
                            </h5>

                            <div class="d-flex gap-2">
                                <a href="detail_kost.php?id=<?= $kost['kost_id'] ?>" class="btn btn-primary btn-sm flex-fill">
                                    <i class="bi bi-eye me-1"></i>Lihat Detail
                                </a>
                                <?php if ($kost['status'] == 'aktif' && $_SESSION['user']['role'] == 'pencari'): ?>
                                    <a href="ajukan_sewa.php?id=<?= $kost['kost_id'] ?>" class="btn btn-success btn-sm flex-fill">
                                        <i class="bi bi-calendar-plus me-1"></i>Ajukan Sewa
                                    </a>
                                <?php endif; ?>
                            </div>

                            <p class="text-muted small mt-2 mb-0">
                                <i class="bi bi-clock me-1"></i>Ditambahkan <?= date('d M Y', strtotime($kost['tanggal_ditambahkan'])) ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="card border-0">
            <div class="card-body empty-state">
                <i class="bi bi-heart"></i>
                <h5 class="mt-3">Belum Ada Kost Favorit</h5>
                <p class="text-muted">Tambahkan kost ke favorit untuk melihatnya di sini</p>
                <a href="home_pencari.php" class="btn btn-primary mt-3">
                    <i class="bi bi-search me-2"></i>Cari Kost
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer_modern.php'; ?>

<script>
// View toggle
document.querySelectorAll('[data-view]').forEach(button => {
    button.addEventListener('click', function() {
        const view = this.dataset.view;
        document.querySelectorAll('[data-view]').forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
        
        const grid = document.getElementById('favoritesGrid');
        if (view === 'list') {
            grid.classList.remove('row');
            grid.classList.add('list-view');
        } else {
            grid.classList.add('row');
            grid.classList.remove('list-view');
        }
    });
});
</script>

</body>
</html>
