<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/destination-repository.php";
require_once __DIR__ . "/../../config/view.php";
$destination = findDestinationOrRedirect($_GET['id'] ?? 0);
$mapQuery = html_entity_decode($destination['nama_destinasi'] . ', ' . $destination['lokasi']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($destination['nama_destinasi']) ?> - Lokasi</title>
  <link rel="stylesheet" href="../../styles/users/location.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
 
  <!-- Navbar -->
    <?php
    $activePage = 'destinasi';
    $userName = 'User';
    include '../../components/user-header.php';
    ?>
 
  <?php $activeTab = 'location'; include '../../components/user-destination-hero.php'; ?>
  <!-- Location Content -->
  <main class="location-container">
    <div class="map-box">
      <iframe
        src="https://maps.google.com/maps?q=<?= urlencode($mapQuery) ?>&amp;z=8&amp;output=embed"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

    <div class="info-column">
      <div class="info-item">
        <h3 class="info-title">Lokasi</h3>
        <p class="info-text"><?= e($destination['lokasi']) ?></p>
      </div>

      <div class="info-item">
        <h3 class="info-title">Kategori</h3>
        <p class="info-text"><?= e($destination['nama_kategori']) ?></p>
      </div>

      <div class="info-item">
        <h3 class="info-title">Harga Mulai</h3>
        <p class="info-text"><?= formatRupiah($destination['harga']) ?> / orang</p>
      </div>

      <div class="info-item">
        <h3 class="info-title">Rating</h3>
        <p class="info-text">&#9733; <?= e($destination['rating']) ?></p>
      </div>
    </div>
  </main>
 
</body>
</html>