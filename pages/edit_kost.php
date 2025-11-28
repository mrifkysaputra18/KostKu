<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Cek apakah user login dan role-nya pemilik
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pemilik') {
  header('Location: login.php');
  exit;
}

require '../config/koneksi.php';
$pemilik_id = $_SESSION['user']['user_id'];
$kost_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// Get kost data
$query = "SELECT * FROM kost WHERE kost_id = '$kost_id' AND pemilik_id = '$pemilik_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: dashboard_pemilik.php');
    exit;
}

$kost = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kost = mysqli_real_escape_string($conn, $_POST['nama_kost']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kota = mysqli_real_escape_string($conn, $_POST['kota']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $tipe_kost = mysqli_real_escape_string($conn, $_POST['tipe_kost']);
    $jumlah_kamar = mysqli_real_escape_string($conn, $_POST['jumlah_kamar']);
    $kamar_tersedia = mysqli_real_escape_string($conn, $_POST['kamar_tersedia']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $fasilitas = isset($_POST['fasilitas']) ? implode(',', $_POST['fasilitas']) : '';
    
    // Handle file upload
    $foto = $kost['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $foto = time() . '_' . $filename;
            $upload_path = '../assets/img/kost/' . $foto;
            move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path);
            
            // Delete old photo if exists
            if ($kost['foto'] && file_exists('../assets/img/kost/' . $kost['foto'])) {
                unlink('../assets/img/kost/' . $kost['foto']);
            }
        }
    }
    
    $query = "UPDATE kost SET 
              nama_kost = '$nama_kost',
              alamat = '$alamat',
              kota = '$kota',
              harga_per_bulan = '$harga',
              tipe_kost = '$tipe_kost',
              deskripsi = '$deskripsi',
              fasilitas = '$fasilitas',
              jumlah_kamar = '$jumlah_kamar',
              kamar_tersedia = '$kamar_tersedia',
              foto = '$foto',
              status = '$status'
              WHERE kost_id = '$kost_id' AND pemilik_id = '$pemilik_id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Kost berhasil diperbarui!'); window.location.href = 'dashboard_pemilik.php';</script>";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Parse facilities
$current_facilities = $kost['fasilitas'] ? explode(',', $kost['fasilitas']) : [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kost - KostKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-area:hover {
            border-color: #007bff;
            background: #f8f9fa;
        }
        .facility-checkbox {
            display: none;
        }
        .facility-label {
            display: inline-block;
            padding: 0.5rem 1rem;
            margin: 0.25rem;
            border: 2px solid #dee2e6;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .facility-checkbox:checked + .facility-label {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }
        .current-photo {
            max-width: 300px;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body style="background: #f8f9fa;">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="dashboard_pemilik.php">
            <img src="/kostku/assets/img/logo-kostku.png" alt="KostKu" style="height: 35px;" class="me-2">
            <span class="fw-bold">KostKu</span>
        </a>
        <div class="navbar-nav ms-auto">
            <a href="dashboard_pemilik.php" class="btn btn-outline-light">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h3 class="fw-bold mb-4">Edit Kost</h3>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <!-- Informasi Dasar -->
                <div class="form-card">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-info-circle me-2"></i>Informasi Dasar
                    </h5>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Kost <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_kost" required 
                               value="<?= htmlspecialchars($kost['nama_kost']) ?>">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tipe Kost <span class="text-danger">*</span></label>
                            <select class="form-select" name="tipe_kost" required>
                                <option value="putra" <?= $kost['tipe_kost'] == 'putra' ? 'selected' : '' ?>>Putra</option>
                                <option value="putri" <?= $kost['tipe_kost'] == 'putri' ? 'selected' : '' ?>>Putri</option>
                                <option value="campur" <?= $kost['tipe_kost'] == 'campur' ? 'selected' : '' ?>>Campur</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Kamar <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="jumlah_kamar" min="1" required
                                   value="<?= $kost['jumlah_kamar'] ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kamar Tersedia <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="kamar_tersedia" min="0" required
                                   value="<?= $kost['kamar_tersedia'] ?>" max="<?= $kost['jumlah_kamar'] ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Harga per Bulan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" name="harga" required
                                       value="<?= $kost['harga_per_bulan'] ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" required>
                                <option value="aktif" <?= $kost['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="nonaktif" <?= $kost['status'] == 'nonaktif' ? 'selected' : '' ?>>Non-Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Lokasi -->
                <div class="form-card">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-geo-alt me-2"></i>Lokasi
                    </h5>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="alamat" rows="3" required><?= htmlspecialchars($kost['alamat']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kota <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="kota" required
                               value="<?= htmlspecialchars($kost['kota']) ?>">
                    </div>
                </div>

                <!-- Fasilitas -->
                <div class="form-card">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-star me-2"></i>Fasilitas
                    </h5>
                    
                    <div class="facility-grid">
                        <?php
                        $facilities = [
                            'WiFi' => 'wifi',
                            'AC' => 'snow',
                            'Kamar Mandi Dalam' => 'droplet',
                            'Kasur' => 'lamp-fill',
                            'Lemari' => 'archive',
                            'Meja' => 'table',
                            'Parkir Motor' => 'bicycle',
                            'Parkir Mobil' => 'car-front',
                            'CCTV' => 'camera-video',
                            'Dapur Bersama' => 'cup-hot',
                            'Mesin Cuci' => 'droplet-half',
                            'Kulkas' => 'snow2'
                        ];
                        
                        foreach ($facilities as $facility => $icon):
                            $checked = in_array($facility, $current_facilities) ? 'checked' : '';
                        ?>
                        <input type="checkbox" name="fasilitas[]" value="<?= $facility ?>" 
                               id="facility_<?= str_replace(' ', '_', $facility) ?>" 
                               class="facility-checkbox" <?= $checked ?>>
                        <label for="facility_<?= str_replace(' ', '_', $facility) ?>" class="facility-label">
                            <i class="bi bi-<?= $icon ?> me-1"></i><?= $facility ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="form-card">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-card-text me-2"></i>Deskripsi
                    </h5>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Kost</label>
                        <textarea class="form-control" name="deskripsi" rows="5"><?= htmlspecialchars($kost['deskripsi']) ?></textarea>
                    </div>
                </div>

                <!-- Upload Foto -->
                <div class="form-card">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-image me-2"></i>Foto Kost
                    </h5>
                    
                    <?php if ($kost['foto']): ?>
                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label><br>
                            <img src="../assets/img/kost/<?= $kost['foto'] ?>" alt="Current Photo" class="current-photo img-fluid">
                        </div>
                    <?php endif; ?>
                    
                    <div class="upload-area" onclick="document.getElementById('foto').click()">
                        <i class="bi bi-cloud-upload fs-1 text-muted"></i>
                        <p class="mt-2 mb-0">Klik untuk upload foto baru</p>
                        <small class="text-muted">JPG, PNG, GIF (Max. 5MB)</small>
                        <input type="file" name="foto" id="foto" accept="image/*" style="display: none;">
                    </div>
                    <div id="preview-container" class="mt-3"></div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="dashboard_pemilik.php" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Preview image
document.getElementById('foto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-container').innerHTML = 
                '<img src="' + e.target.result + '" class="img-fluid rounded" style="max-height: 300px;">';
        }
        reader.readAsDataURL(file);
    }
});

// Update available rooms max
document.querySelector('[name="jumlah_kamar"]').addEventListener('change', function() {
    document.querySelector('[name="kamar_tersedia"]').max = this.value;
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
