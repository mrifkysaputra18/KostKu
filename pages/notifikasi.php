<?php
include '../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Cek login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['user_id'];

// Mark notification as read
if (isset($_GET['read'])) {
    $notif_id = mysqli_real_escape_string($conn, $_GET['read']);
    mysqli_query($conn, "UPDATE notifikasi SET dibaca = TRUE WHERE notifikasi_id = '$notif_id' AND user_id = '$user_id'");
    header('Location: notifikasi.php');
    exit;
}

// Mark all as read
if (isset($_GET['read_all'])) {
    mysqli_query($conn, "UPDATE notifikasi SET dibaca = TRUE WHERE user_id = '$user_id'");
    header('Location: notifikasi.php');
    exit;
}

// Delete notification
if (isset($_GET['delete'])) {
    $notif_id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM notifikasi WHERE notifikasi_id = '$notif_id' AND user_id = '$user_id'");
    header('Location: notifikasi.php');
    exit;
}

// Get notifications
$query = "SELECT * FROM notifikasi WHERE user_id = '$user_id' ORDER BY tanggal_dibuat DESC";
$result = mysqli_query($conn, $query);

// Count unread
$unread_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM notifikasi WHERE user_id = '$user_id' AND dibaca = FALSE"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - KostKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .notification-item {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid transparent;
            transition: all 0.3s;
            position: relative;
        }
        .notification-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transform: translateX(5px);
        }
        .notification-item.unread {
            background: #f0f8ff;
            border-left-color: #007bff;
        }
        .notification-item.success {
            border-left-color: #28a745;
        }
        .notification-item.warning {
            border-left-color: #ffc107;
        }
        .notification-item.danger {
            border-left-color: #dc3545;
        }
        .notification-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .notification-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #007bff;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        .filter-pills {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        .filter-pill {
            padding: 0.5rem 1rem;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .filter-pill:hover {
            background: #f8f9fa;
        }
        .filter-pill.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }
    </style>
</head>
<body style="background: #f8f9fa;">

<?php include '../includes/header_modern.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold">Notifikasi</h3>
                    <p class="text-muted mb-0"><?= $unread_count ?> notifikasi belum dibaca</p>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="?read_all=1">
                            <i class="bi bi-check-all me-2"></i>Tandai Semua Dibaca
                        </a></li>
                        <li><a class="dropdown-item text-danger" href="#">
                            <i class="bi bi-trash me-2"></i>Hapus Semua
                        </a></li>
                    </ul>
                </div>
            </div>

            <!-- Filters -->
            <div class="filter-pills">
                <div class="filter-pill active">Semua</div>
                <div class="filter-pill">Belum Dibaca</div>
                <div class="filter-pill">Pemesanan</div>
                <div class="filter-pill">Pembayaran</div>
                <div class="filter-pill">Sistem</div>
            </div>

            <!-- Notifications List -->
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($notif = mysqli_fetch_assoc($result)): ?>
                    <?php
                    $type_class = '';
                    $icon = 'bell';
                    $icon_bg = 'bg-primary';
                    
                    if ($notif['tipe'] == 'disetujui') {
                        $type_class = 'success';
                        $icon = 'check-circle';
                        $icon_bg = 'bg-success';
                    } elseif ($notif['tipe'] == 'ditolak') {
                        $type_class = 'danger';
                        $icon = 'x-circle';
                        $icon_bg = 'bg-danger';
                    } elseif ($notif['tipe'] == 'pemesanan') {
                        $type_class = 'warning';
                        $icon = 'calendar-check';
                        $icon_bg = 'bg-warning';
                    }
                    ?>
                    <div class="notification-item <?= $type_class ?> <?= !$notif['dibaca'] ? 'unread' : '' ?>">
                        <?php if (!$notif['dibaca']): ?>
                            <div class="notification-badge"></div>
                        <?php endif; ?>
                        
                        <div class="d-flex">
                            <div class="notification-icon <?= $icon_bg ?> bg-opacity-10 text-<?= str_replace('bg-', '', $icon_bg) ?> me-3">
                                <i class="bi bi-<?= $icon ?>"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($notif['judul']) ?></h6>
                                <p class="text-muted mb-2"><?= htmlspecialchars($notif['pesan']) ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        <?= date('d M Y H:i', strtotime($notif['tanggal_dibuat'])) ?>
                                    </small>
                                    <div class="btn-group btn-group-sm">
                                        <?php if (!$notif['dibaca']): ?>
                                            <a href="?read=<?= $notif['notifikasi_id'] ?>" class="btn btn-outline-primary">
                                                <i class="bi bi-check"></i> Tandai Dibaca
                                            </a>
                                        <?php endif; ?>
                                        <a href="?delete=<?= $notif['notifikasi_id'] ?>" class="btn btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- Empty State -->
                <div class="card border-0">
                    <div class="card-body empty-state">
                        <i class="bi bi-bell fs-1 text-muted"></i>
                        <h5 class="mt-3">Belum Ada Notifikasi</h5>
                        <p class="text-muted">Notifikasi akan muncul di sini ketika ada update</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer_modern.php'; ?>

<script>
// Filter functionality
document.querySelectorAll('.filter-pill').forEach(pill => {
    pill.addEventListener('click', function() {
        document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>

</body>
</html>
