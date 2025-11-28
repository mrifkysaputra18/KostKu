<?php
include '../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pencari') {
    header('Location: login.php');
    exit;
}

// Ambil user_id dari session
$user_id = $_SESSION['user']['user_id'];

// Get statistics
$total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pemesanan WHERE user_id = '$user_id'"))['total'];
$pesanan_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pemesanan WHERE user_id = '$user_id' AND status = 'pending'"))['total'];
$pesanan_approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pemesanan WHERE user_id = '$user_id' AND status = 'disetujui'"))['total'];
$total_favorit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM favorit WHERE user_id = '$user_id'"))['total'];

// Handle delete
if (isset($_GET['delete'])) {
    $id_pemesanan = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM pemesanan WHERE pemesanan_id = '$id_pemesanan' AND user_id = '$user_id' AND status IN ('selesai', 'ditolak')";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Riwayat pemesanan berhasil dihapus.'); window.location.href = 'dashboard_pencari.php';</script>";
    }
}

// Query untuk mengambil data pesanan
$query = "SELECT p.*, k.nama_kost, k.alamat, k.harga_per_bulan, u.nama_lengkap as pemilik_nama 
          FROM pemesanan p 
          JOIN kost k ON p.kost_id = k.kost_id 
          JOIN user u ON k.pemilik_id = u.user_id
          WHERE p.user_id = '$user_id'
          ORDER BY p.tanggal_pemesanan DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pencari - KostKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .stat-card {
            border-radius: 15px;
            padding: 1.5rem;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border: none;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .timeline-item {
            position: relative;
            padding-left: 40px;
            margin-bottom: 2rem;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 40px;
            height: calc(100% + 1rem);
            width: 2px;
            background: #e9ecef;
        }
        .timeline-item:last-child::before {
            display: none;
        }
        .timeline-dot {
            position: absolute;
            left: 0;
            top: 5px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: white;
            border: 3px solid #007bff;
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.85rem;
        }
        .quick-action-card {
            border: 2px dashed #dee2e6;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        .quick-action-card:hover {
            border-color: #007bff;
            background: #f8f9fa;
            transform: translateY(-5px);
        }
    </style>
</head>
<body style="background: #f8f9fa;">

<?php include '../includes/header_modern.php'; ?>

<div class="container mt-4">
    <div class="row">
        <!-- Welcome Section -->
        <div class="col-12 mb-4">
            <h3 class="fw-bold">Halo, <?= $_SESSION['user']['nama_lengkap'] ?>! 👋</h3>
            <p class="text-muted">Kelola pemesanan dan temukan kost impian Anda.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="col-12 mb-4">
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 me-3">
                                <i class="bi bi-cart-check fs-4"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 small">Total Pesanan</p>
                                <h3 class="mb-0"><?= $total_pesanan ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 me-3">
                                <i class="bi bi-clock-history fs-4"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 small">Pending</p>
                                <h3 class="mb-0"><?= $pesanan_pending ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 me-3">
                                <i class="bi bi-check-circle fs-4"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 small">Disetujui</p>
                                <h3 class="mb-0"><?= $pesanan_approved ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 me-3">
                                <i class="bi bi-heart-fill fs-4"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 small">Favorit</p>
                                <h3 class="mb-0"><?= $total_favorit ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-12 mb-4">
            <h5 class="fw-bold mb-3">Aksi Cepat</h5>
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="home_pencari.php" class="quick-action-card d-block">
                        <i class="bi bi-search fs-1 text-primary mb-2"></i>
                        <h6>Cari Kost</h6>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="favorit.php" class="quick-action-card d-block">
                        <i class="bi bi-heart fs-1 text-danger mb-2"></i>
                        <h6>Lihat Favorit</h6>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="notifikasi.php" class="quick-action-card d-block">
                        <i class="bi bi-bell fs-1 text-warning mb-2"></i>
                        <h6>Notifikasi</h6>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="#" class="quick-action-card d-block">
                        <i class="bi bi-person fs-1 text-info mb-2"></i>
                        <h6>Edit Profil</h6>
                    </a>
                </div>
            </div>
        </div>

        <!-- Riwayat Pemesanan -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Riwayat Pemesanan</h5>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary active" data-filter="all">Semua</button>
                            <button type="button" class="btn btn-outline-primary" data-filter="pending">Pending</button>
                            <button type="button" class="btn btn-outline-primary" data-filter="approved">Disetujui</button>
                            <button type="button" class="btn btn-outline-primary" data-filter="rejected">Ditolak</button>
                        </div>
                    </div>

                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <div class="timeline">
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php
                                $status_class = '';
                                $status_text = '';
                                $status_icon = '';
                                
                                switch($row['status']) {
                                    case 'pending':
                                        $status_class = 'warning';
                                        $status_text = 'Menunggu Konfirmasi';
                                        $status_icon = 'clock-history';
                                        break;
                                    case 'disetujui':
                                        $status_class = 'success';
                                        $status_text = 'Disetujui';
                                        $status_icon = 'check-circle';
                                        break;
                                    case 'ditolak':
                                        $status_class = 'danger';
                                        $status_text = 'Ditolak';
                                        $status_icon = 'x-circle';
                                        break;
                                    case 'selesai':
                                        $status_class = 'info';
                                        $status_text = 'Selesai';
                                        $status_icon = 'check-all';
                                        break;
                                }
                                ?>
                                <div class="timeline-item" data-status="<?= $row['status'] ?>">
                                    <div class="timeline-dot bg-<?= $status_class ?>"></div>
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($row['nama_kost']) ?></h6>
                                                    <p class="text-muted small mb-2">
                                                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($row['alamat']) ?>
                                                    </p>
                                                    <p class="text-muted small mb-2">
                                                        <i class="bi bi-person me-1"></i>Pemilik: <?= htmlspecialchars($row['pemilik_nama']) ?>
                                                    </p>
                                                    <div class="d-flex gap-3 text-muted small">
                                                        <span><i class="bi bi-calendar me-1"></i><?= date('d/m/Y', strtotime($row['tanggal_mulai'])) ?></span>
                                                        <span><i class="bi bi-clock me-1"></i><?= $row['durasi_sewa'] ?> bulan</span>
                                                        <span class="fw-bold text-dark">Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <span class="status-badge bg-<?= $status_class ?> bg-opacity-10 text-<?= $status_class ?>">
                                                        <i class="bi bi-<?= $status_icon ?> me-1"></i><?= $status_text ?>
                                                    </span>
                                                    <?php if ($row['status'] == 'ditolak' || $row['status'] == 'selesai'): ?>
                                                        <div class="mt-2">
                                                            <a href="?delete=<?= $row['pemesanan_id'] ?>" 
                                                               class="btn btn-sm btn-outline-danger"
                                                               onclick="return confirm('Hapus riwayat ini?')">
                                                                <i class="bi bi-trash"></i> Hapus
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if ($row['status'] == 'disetujui'): ?>
                                                        <div class="mt-2">
                                                            <a href="https://wa.me/628123456789" class="btn btn-sm btn-success">
                                                                <i class="bi bi-whatsapp"></i> Hubungi Pemilik
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <h6 class="mt-3 text-muted">Belum ada pemesanan</h6>
                            <p class="text-muted small">Mulai cari kost impian Anda sekarang!</p>
                            <a href="home_pencari.php" class="btn btn-primary mt-2">
                                <i class="bi bi-search me-2"></i>Cari Kost
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer_modern.php'; ?>

<script>
// Filter functionality
document.querySelectorAll('[data-filter]').forEach(button => {
    button.addEventListener('click', function() {
        const filter = this.getAttribute('data-filter');
        
        // Update active button
        document.querySelectorAll('[data-filter]').forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
        
        // Filter items
        document.querySelectorAll('.timeline-item').forEach(item => {
            if (filter === 'all') {
                item.style.display = 'block';
            } else {
                const status = item.getAttribute('data-status');
                if (filter === 'approved' && status === 'disetujui') {
                    item.style.display = 'block';
                } else if (filter === 'rejected' && status === 'ditolak') {
                    item.style.display = 'block';
                } else if (filter === status) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            }
        });
    });
});
</script>

</body>
</html>
