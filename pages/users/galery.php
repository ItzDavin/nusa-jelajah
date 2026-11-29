<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/destination-repository.php";
require_once __DIR__ . "/../../config/view.php";
$destination = findDestinationOrRedirect($_GET['id'] ?? 0);

// Semua foto destinasi ini dari folder images/
$photos = destinationImages($destination);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($destination['nama_destinasi']) ?> - Galeri</title>
  <link rel="stylesheet" href="../../styles/users/galery.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
 
  <!-- Navbar -->
    <?php
    $activePage = 'destinasi';
    $userName = 'User';
    include '../../components/user-header.php';
    ?>
 
  <?php $activeTab = 'galery'; include '../../components/user-destination-hero.php'; ?>
 
  <!-- Gallery Section -->
  <main class="gallery-container">
    <div class="slider-wrapper">
      <button class="nav-btn prev-btn" id="prevBtn" aria-label="Sebelumnya">&#10094;</button>

      <div class="gallery-image-box">
        <img id="galleryImage" src="<?= e($photos[0]) ?>" alt="<?= e($destination['nama_destinasi']) ?>" <?= photoOnError() ?>>
      </div>

      <button class="nav-btn next-btn" id="nextBtn" aria-label="Selanjutnya">&#10095;</button>
    </div>
    <p id="galleryCounter" style="text-align: center; margin-top: 12px; color: #718096; font-size: 13px;"></p>
  </main>

  <script>
    const photos = <?= json_encode($photos, JSON_UNESCAPED_SLASHES) ?>;
    const image = document.getElementById('galleryImage');
    const counter = document.getElementById('galleryCounter');
    let current = 0;

    function show(index) {
      current = (index + photos.length) % photos.length;
      image.src = photos[current];
      counter.textContent = (current + 1) + ' / ' + photos.length;
    }

    // Kalau foto gagal dimuat, pakai foto cadangan lokal
    image.onerror = function () {
      image.onerror = null;
      image.src = '../../<?= FALLBACK_IMAGE ?>';
    };

    document.getElementById('prevBtn').onclick = function () { show(current - 1); };
    document.getElementById('nextBtn').onclick = function () { show(current + 1); };
    document.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowLeft') show(current - 1);
      if (event.key === 'ArrowRight') show(current + 1);
    });

    if (photos.length < 2) {
      document.getElementById('prevBtn').style.display = 'none';
      document.getElementById('nextBtn').style.display = 'none';
    }

    show(0);
  </script>
 
</body>
</html>