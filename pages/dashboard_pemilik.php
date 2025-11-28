<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Cek apakah user login dan role-nya pemilik
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pemilik') {
  header('Location: /kostku/pages/login.php');
  exit;
}

require '../config/koneksi.php';
$id_pemilik = $_SESSION['user']['user_id'];

// Get statistics
$total_kost = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kost WHERE pemilik_id = '$id_pemilik'"))['total'];
$total_tersedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kost WHERE pemilik_id = '$id_pemilik' AND status = 'aktif'"))['total'];
$total_pemesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pemesanan p JOIN kost k ON p.kost_id = k.kost_id WHERE k.pemilik_id = '$id_pemilik'"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(p.total_harga) as total FROM pemesanan p JOIN kost k ON p.kost_id = k.kost_id WHERE k.pemilik_id = '$id_pemilik' AND p.status = 'disetujui'"))['total'] ?? 0;

// Query untuk mengambil data kost milik pemilik
$query_kost = mysqli_query($conn, "SELECT * FROM kost WHERE pemilik_id = '$id_pemilik' ORDER BY tanggal_dibuat DESC");

// Query untuk mengambil pemesanan pending
$query_pemesanan = "
  SELECT p.*, u.nama_lengkap as nama_pemesan, u.nomor_telepon, k.nama_kost
  FROM pemesanan p
  JOIN user u ON p.user_id = u.user_id
  JOIN kost k ON p.kost_id = k.kost_id
  WHERE k.pemilik_id = '$id_pemilik' 
  AND p.status = 'pending'
  ORDER BY p.tanggal_pemesanan DESC
";
$result_pemesanan = mysqli_query($conn, $query_pemesanan);

// Handle accept/reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_pemesanan = mysqli_real_escape_string($conn, $_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'accept') {
        $status = 'disetujui';
        $message = 'Pemesanan berhasil diterima!';
    } elseif ($action == 'reject') {
        $status = 'ditolak';
        $message = 'Pemesanan telah ditolak.';
    }
    
    $update_query = "UPDATE pemesanan SET status = '$status' WHERE pemesanan_id = '$id_pemesanan'";
    if (mysqli_query($conn, $update_query)) {
        // Create notification for user
        $pemesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pemesanan WHERE pemesanan_id = '$id_pemesanan'"));
        $notif_title = ($status == 'disetujui') ? 'Pemesanan Disetujui' : 'Pemesanan Ditolak';
        $notif_message = ($status == 'disetujui') ? 'Selamat! Pemesanan kost Anda telah disetujui oleh pemilik.' : 'Maaf, pemesanan kost Anda ditolak oleh pemilik.';
        
        mysqli_query($conn, "INSERT INTO notifikasi (user_id, judul, pesan, tipe) VALUES ('{$pemesanan['user_id']}', '$notif_title', '$notif_message', '$status')");
        
        echo "<script>alert('$message'); window.location.href = 'dashboard_pemilik.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Pemilik - KostKu</title>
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
    .stat-icon {
      width: 60px;
      height: 60px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }
    .sidebar {
      background: white;
      border-radius: 15px;
      padding: 1.5rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      position: sticky;
      top: 20px;
    }
    .table-custom {
      background: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .badge-status {
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 500;
    }
  </style>
</head>
<body style="background: #f8f9fa;">

  <!-- Modern Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="/kostku/assets/img/logo-kostku.png" alt="KostKu" style="height: 35px;" class="me-2">
        <span class="fw-bold">Dashboard Pemilik</span>
      </a>
      <div class="d-flex align-items-center">
        <div class="dropdown">
          <button class="btn btn-primary dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
            <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center me-2" 
                 style="width: 35px; height: 35px;">
              <i class="bi bi-person-fill"></i>
            </div>
            <span class="d-none d-md-inline text-white"><?= $_SESSION['user']['nama_lengkap'] ?? 'Pemilik' ?></span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="/kostku/pages/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-lg-3 mb-4">
        <div class="sidebar">
          <h5 class="mb-4">Menu Utama</h5>
          <div class="list-group list-group-flush">
            <a href="#" class="list-group-item list-group-item-action active border-0">
              <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="tambah_kost.php" class="list-group-item list-group-item-action border-0">
              <i class="bi bi-plus-circle me-2"></i> Tambah Kost
            </a>
            <a href="#kost-saya" class="list-group-item list-group-item-action border-0">
              <i class="bi bi-house-door me-2"></i> Kost Saya
            </a>
            <a href="#pemesanan" class="list-group-item list-group-item-action border-0">
              <i class="bi bi-inbox me-2"></i> Pemesanan
            </a>
            <a href="#" class="list-group-item list-group-item-action border-0">
              <i class="bi bi-bar-chart me-2"></i> Laporan
            </a>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-lg-9">
        <!-- Welcome Section -->
        <div class="mb-4">
          <h3 class="fw-bold">Selamat Datang, <?= $_SESSION['user']['nama_lengkap'] ?>! 👋</h3>
          <p class="text-muted">Kelola kost dan pemesanan Anda dengan mudah dari dashboard ini.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
          <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
              <div class="d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                  <i class="bi bi-house-door"></i>
                </div>
                <div>
                  <p class="text-muted mb-1 small">Total Kost</p>
                  <h3 class="mb-0"><?= $total_kost ?></h3>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
              <div class="d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                  <i class="bi bi-check-circle"></i>
                </div>
                <div>
                  <p class="text-muted mb-1 small">Tersedia</p>
                  <h3 class="mb-0"><?= $total_tersedia ?></h3>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
              <div class="d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                  <i class="bi bi-inbox"></i>
                </div>
                <div>
                  <p class="text-muted mb-1 small">Pemesanan</p>
                  <h3 class="mb-0"><?= $total_pemesanan ?></h3>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
              <div class="d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                  <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                  <p class="text-muted mb-1 small">Pendapatan</p>
                  <h5 class="mb-0">Rp<?= number_format($total_pendapatan, 0, ',', '.') ?></h5>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pemesanan Pending -->
        <div class="mb-4" id="pemesanan">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">Pemesanan Pending</h4>
            <span class="badge bg-warning"><?= mysqli_num_rows($result_pemesanan) ?> Baru</span>
          </div>
          <div class="table-custom">
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Pemesan</th>
                    <th>Kost</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (mysqli_num_rows($result_pemesanan) > 0): ?>
                    <?php while ($pesanan = mysqli_fetch_assoc($result_pemesanan)): ?>
                    <tr>
                      <td>
                        <div>
                          <strong><?= htmlspecialchars($pesanan['nama_pemesan']) ?></strong><br>
                          <small class="text-muted"><?= $pesanan['nomor_telepon'] ?></small>
                        </div>
                      </td>
                      <td><?= htmlspecialchars($pesanan['nama_kost']) ?></td>
                      <td><?= $pesanan['durasi_sewa'] ?> bulan</td>
                      <td><strong>Rp<?= number_format($pesanan['total_harga'], 0, ',', '.') ?></strong></td>
                      <td><?= date('d/m/Y', strtotime($pesanan['tanggal_mulai'])) ?></td>
                      <td>
                        <a href="?action=accept&id=<?= $pesanan['pemesanan_id'] ?>" class="btn btn-success btn-sm">
                          <i class="bi bi-check"></i> Terima
                        </a>
                        <a href="?action=reject&id=<?= $pesanan['pemesanan_id'] ?>" class="btn btn-danger btn-sm">
                          <i class="bi bi-x"></i> Tolak
                        </a>
                      </td>
                    </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="6" class="text-center py-4">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Tidak ada pemesanan pending</p>
                      </td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Daftar Kost -->
        <div id="kost-saya">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">Kost Saya</h4>
            <a href="tambah_kost.php" class="btn btn-primary">
              <i class="bi bi-plus-circle me-2"></i>Tambah Kost
            </a>
          </div>
          <div class="row">
            <?php while ($kost = mysqli_fetch_assoc($query_kost)): ?>
            <div class="col-md-6 mb-3">
              <div class="card h-100 shadow-sm">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="card-title mb-0"><?= htmlspecialchars($kost['nama_kost']) ?></h5>
                    <span class="badge <?= $kost['status'] == 'aktif' ? 'bg-success' : 'bg-secondary' ?>">
                      <?= ucfirst($kost['status']) ?>
                    </span>
                  </div>
                  <p class="text-muted small mb-2">
                    <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($kost['alamat']) ?>
                  </p>
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                      <span class="badge bg-light text-dark me-1"><?= ucfirst($kost['tipe_kost']) ?></span>
                      <span class="badge bg-light text-dark"><?= $kost['kamar_tersedia'] ?>/<?= $kost['jumlah_kamar'] ?> Kamar</span>
                    </div>
                  </div>
                  <h5 class="text-primary mb-3">Rp<?= number_format($kost['harga_per_bulan'], 0, ',', '.') ?>/bulan</h5>
                  <div class="d-flex gap-2">
                    <a href="edit_kost.php?id=<?= $kost['kost_id'] ?>" class="btn btn-warning btn-sm flex-fill">
                      <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <a href="detail_kost.php?id=<?= $kost['kost_id'] ?>" class="btn btn-info btn-sm flex-fill">
                      <i class="bi bi-eye me-1"></i>Lihat
                    </a>
                    <a href="hapus_kost.php?id=<?= $kost['kost_id'] ?>" class="btn btn-danger btn-sm" 
                       onclick="return confirm('Yakin ingin menghapus kost ini?')">
                      <i class="bi bi-trash"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <?php endwhile; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
