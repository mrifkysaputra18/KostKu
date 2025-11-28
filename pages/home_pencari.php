<?php
include '../config/database.php';
include '../includes/header_modern.php';
?>

<!-- Hero Section with Search -->
<div class="hero-section">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <h1 class="display-4 fw-bold mb-3 fade-in">Temukan Kost Terbaikmu</h1>
        <p class="lead mb-5 fade-in">Cari kost sesuai harga dan fasilitas dengan mudah dan cepat</p>
      </div>
    </div>
    
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="search-box slide-up">
          <form method="GET" action="">
            <div class="row g-3">
              <div class="col-md-4">
                <div class="form-floating">
                  <input type="text" class="form-control modern-input" id="lokasi" name="lokasi" placeholder="Lokasi">
                  <label for="lokasi"><i class="bi bi-geo-alt me-2"></i>Lokasi</label>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-floating">
                  <select class="form-select modern-input" id="tipe" name="tipe">
                    <option value="">Semua</option>
                    <option value="putra">Putra</option>
                    <option value="putri">Putri</option>
                    <option value="campur">Campur</option>
                  </select>
                  <label for="tipe"><i class="bi bi-house me-2"></i>Tipe Kost</label>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-floating">
                  <select class="form-select modern-input" id="harga" name="harga">
                    <option value="">Semua</option>
                    <option value="500000">< 500rb</option>
                    <option value="1000000">< 1jt</option>
                    <option value="2000000">< 2jt</option>
                    <option value="9999999">> 2jt</option>
                  </select>
                  <label for="harga"><i class="bi bi-cash me-2"></i>Harga</label>
                </div>
              </div>
              <div class="col-md-2">
                <button class="btn btn-warning-modern btn-modern w-100 h-100" type="submit">
                  <i class="bi bi-search"></i> CARI
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Rekomendasi Kost -->
<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h3 class="fw-bold mb-1">Rekomendasi Kost</h3>
      <p class="text-muted mb-0">Pilihan terbaik untuk Anda</p>
    </div>
    <a href="#" class="btn btn-outline-primary">
      Lihat Semua <i class="bi bi-arrow-right"></i>
    </a>
  </div>

  <div class="row g-4">
    <?php
    // Query untuk mengambil 4 kost yang ditampilkan
    $query = "
    SELECT kost.*, GROUP_CONCAT(gambar_kost.url_gambar ORDER BY gambar_kost.id_gambar) AS gambar_urls
    FROM kost
    LEFT JOIN gambar_kost ON kost.id_kost = gambar_kost.id_kost
    GROUP BY kost.id_kost
    LIMIT 4";
    
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
      $gambar_urls = explode(',', $row['gambar_urls']); // Mengambil daftar gambar dari GROUP_CONCAT
    ?>
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <div class="kost-card">
        <!-- Image Section with Badge -->
        <div class="position-relative overflow-hidden">
          <?php 
          $first_image = !empty($gambar_urls[0]) ? "../assets/img/kost/{$gambar_urls[0]}" : "../assets/img/kost/kost1.jpg";
          ?>
          <img src="<?= $first_image ?>" alt="<?= htmlspecialchars($row['nama_kost']) ?>">
          
          <!-- Badges -->
          <div class="position-absolute top-0 start-0 p-3">
            <span class="badge bg-danger">Populer</span>
          </div>
          
          <!-- Favorite Button -->
          <button class="btn btn-light btn-sm position-absolute top-0 end-0 m-3 rounded-circle" style="width: 40px; height: 40px;">
            <i class="bi bi-heart"></i>
          </button>
        </div>
        
        <div class="kost-card-body">
          <!-- Title and Location -->
          <h5 class="mb-2"><?= htmlspecialchars($row['nama_kost']) ?></h5>
          <p class="kost-location">
            <i class="bi bi-geo-alt me-1"></i>
            <?= htmlspecialchars($row['alamat']) ?>
          </p>
          
          <!-- Price -->
          <div class="kost-price">
            Rp<?= number_format($row['harga_per_bulan'], 0, ',', '.') ?>
            <span class="text-muted fs-6 fw-normal">/bulan</span>
          </div>
          
          <!-- Facilities -->
          <div class="kost-facilities mt-3">
            <span class="facility-badge"><i class="bi bi-wifi"></i> WiFi</span>
            <span class="facility-badge"><i class="bi bi-car-front"></i> Parkir</span>
            <span class="facility-badge"><i class="bi bi-shield-check"></i> 24 Jam</span>
          </div>
          
          <!-- Action Buttons -->
          <div class="d-flex gap-2 mt-3">
            <a href="detail_kost.php?id=<?= $row['id_kost'] ?>" class="btn btn-primary-modern btn-sm flex-fill">
              <i class="bi bi-eye"></i> Detail
            </a>
            <a href="https://wa.me/628123456789" class="btn btn-success btn-sm flex-fill">
              <i class="bi bi-whatsapp"></i> Chat
            </a>
          </div>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>
</div>

<?php include '../includes/footer_modern.php'; ?>
