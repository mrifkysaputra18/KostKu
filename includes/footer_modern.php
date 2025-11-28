<!-- Modern Footer -->
<footer class="bg-dark text-white mt-5 pt-5 pb-4">
  <div class="container">
    <div class="row">
      <!-- Company Info -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="d-flex align-items-center mb-3">
          <img src="/kostku/assets/img/logo-kostku.png" alt="KostKu" style="height: 40px;" class="me-2">
          <h4 class="mb-0">KostKu</h4>
        </div>
        <p class="text-white-50">
          Platform terpercaya untuk mencari dan menyewakan kost di Indonesia. 
          Temukan hunian nyaman dengan harga terjangkau.
        </p>
        <div class="social-links">
          <a href="#" class="text-white-50 me-3"><i class="bi bi-facebook fs-5"></i></a>
          <a href="#" class="text-white-50 me-3"><i class="bi bi-instagram fs-5"></i></a>
          <a href="#" class="text-white-50 me-3"><i class="bi bi-twitter fs-5"></i></a>
          <a href="#" class="text-white-50"><i class="bi bi-youtube fs-5"></i></a>
        </div>
      </div>
      
      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6 mb-4">
        <h5 class="mb-3">Menu</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="/kostku/pages/home_pencari.php" class="text-white-50 text-decoration-none">Beranda</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Cari Kost</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Pasang Iklan</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Promo</a></li>
        </ul>
      </div>
      
      <!-- Support -->
      <div class="col-lg-2 col-md-6 mb-4">
        <h5 class="mb-3">Bantuan</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">FAQ</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Syarat & Ketentuan</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Kebijakan Privasi</a></li>
          <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Hubungi Kami</a></li>
        </ul>
      </div>
      
      <!-- Contact Info -->
      <div class="col-lg-4 col-md-6 mb-4">
        <h5 class="mb-3">Kontak</h5>
        <ul class="list-unstyled">
          <li class="mb-2 text-white-50">
            <i class="bi bi-geo-alt me-2"></i>
            Jl. Sudirman No. 123, Jakarta Selatan
          </li>
          <li class="mb-2 text-white-50">
            <i class="bi bi-telephone me-2"></i>
            +62 21 1234 5678
          </li>
          <li class="mb-2 text-white-50">
            <i class="bi bi-envelope me-2"></i>
            info@kostku.com
          </li>
          <li class="mb-2 text-white-50">
            <i class="bi bi-whatsapp me-2"></i>
            +62 812 3456 7890
          </li>
        </ul>
      </div>
    </div>
    
    <hr class="my-4 bg-white-50">
    
    <!-- Copyright -->
    <div class="row">
      <div class="col-md-6 text-center text-md-start">
        <p class="mb-0 text-white-50">
          &copy; <?= date('Y') ?> KostKu. All rights reserved.
        </p>
      </div>
      <div class="col-md-6 text-center text-md-end">
        <p class="mb-0 text-white-50">
          Made with <i class="bi bi-heart-fill text-danger"></i> in Indonesia
        </p>
      </div>
    </div>
  </div>
</footer>

<!-- Back to Top Button -->
<button id="backToTop" class="btn btn-primary rounded-circle position-fixed bottom-0 end-0 m-4 d-none" 
        style="width: 50px; height: 50px; z-index: 999;">
  <i class="bi bi-arrow-up"></i>
</button>

<!-- JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Back to Top functionality
window.addEventListener('scroll', function() {
  const backToTop = document.getElementById('backToTop');
  if (window.scrollY > 300) {
    backToTop.classList.remove('d-none');
  } else {
    backToTop.classList.add('d-none');
  }
});

document.getElementById('backToTop').addEventListener('click', function() {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});

// Add animation on scroll
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('fade-in');
    }
  });
}, observerOptions);

// Observe all cards
document.querySelectorAll('.kost-card').forEach(card => {
  observer.observe(card);
});
</script>

</body>
</html>
