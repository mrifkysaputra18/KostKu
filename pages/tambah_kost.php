<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Cek apakah user login dan role-nya pemilik
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pemilik') {
  header('Location: login.php');
  exit;
}

require '../config/koneksi.php';
$pemilik_id = $_SESSION['user']['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kost = mysqli_real_escape_string($conn, $_POST['nama_kost']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kota = mysqli_real_escape_string($conn, $_POST['kota']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $tipe_kost = mysqli_real_escape_string($conn, $_POST['tipe_kost']);
    $jumlah_kamar = mysqli_real_escape_string($conn, $_POST['jumlah_kamar']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $fasilitas = isset($_POST['fasilitas']) ? implode(',', $_POST['fasilitas']) : '';
    
    // Handle file upload
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $foto = time() . '_' . $filename;
            $upload_path = '../assets/img/kost/' . $foto;
            move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path);
        }
    }
    
    $query = "INSERT INTO kost (pemilik_id, nama_kost, alamat, kota, harga_per_bulan, tipe_kost, 
              deskripsi, fasilitas, jumlah_kamar, kamar_tersedia, foto, status) 
              VALUES ('$pemilik_id', '$nama_kost', '$alamat', '$kota', '$harga', '$tipe_kost', 
              '$deskripsi', '$fasilitas', '$jumlah_kamar', '$jumlah_kamar', '$foto', 'aktif')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Kost berhasil ditambahkan!'); window.location.href = 'dashboard_pemilik.php';</script>";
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
    <title>Tambah Kost - KostKu</title>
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
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        .step {
            flex: 1;
            text-align: center;
            padding: 1rem;
            background: #f8f9fa;
            position: relative;
        }
        .step.active {
            background: #007bff;
            color: white;
        }
        .step.completed {
            background: #28a745;
            color: white;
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
            <h3 class="fw-bold mb-4">Tambah Kost Baru</h3>
            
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
                               placeholder="Contoh: Kost Sejahtera">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipe Kost <span class="text-danger">*</span></label>
                            <select class="form-select" name="tipe_kost" required>
                                <option value="">Pilih Tipe</option>
                                <option value="putra">Putra</option>
                                <option value="putri">Putri</option>
                                <option value="campur">Campur</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Kamar <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="jumlah_kamar" min="1" required
                                   placeholder="Contoh: 10">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Harga per Bulan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" name="harga" required
                                   placeholder="Contoh: 1500000">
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
                        <textarea class="form-control" name="alamat" rows="3" required
                                  placeholder="Jl. Contoh No. 123, RT 01/RW 02"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kota <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="kota" required
                               placeholder="Contoh: Bandung">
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
                        ?>
                        <input type="checkbox" name="fasilitas[]" value="<?= $facility ?>" 
                               id="facility_<?= str_replace(' ', '_', $facility) ?>" class="facility-checkbox">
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
                        <textarea class="form-control" name="deskripsi" rows="5"
                                  placeholder="Deskripsikan kost Anda, lokasi strategis, peraturan, dll"></textarea>
                    </div>
                </div>

                <!-- Upload Foto -->
                <div class="form-card">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-image me-2"></i>Foto Kost
                    </h5>
                    
                    <div class="upload-area" onclick="document.getElementById('foto').click()">
                        <i class="bi bi-cloud-upload fs-1 text-muted"></i>
                        <p class="mt-2 mb-0">Klik untuk upload foto</p>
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
                        <i class="bi bi-check-circle me-2"></i>Simpan Kost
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
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
