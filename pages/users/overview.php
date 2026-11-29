<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/destination-repository.php";
require_once __DIR__ . "/../../config/view.php";
$destination = findDestinationOrRedirect($_GET['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($destination['nama_destinasi']) ?></title>
  <link rel="stylesheet" href="../../styles/users/overview.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
 
  <!-- Navbar -->
    <?php
    $activePage = 'destinasi';
    $userName = 'User';
    include '../../components/user-header.php';
    ?>
 
  <?php $activeTab = 'overview'; include '../../components/user-destination-hero.php'; ?>
 
  <!-- Main Content -->
  <main class="main-content">
    <div class="left-column">
      <a href="all.php" class="back-link">Back</a>
      <h1 class="title"><?= e($destination['nama_destinasi']) ?></h1>
      <p class="description">
        <?= nl2br(e($destination['deskripsi'] ?: 'Belum ada deskripsi untuk destinasi ini.')) ?>
      </p>

      <div class="tags">
        <span class="tag"><?= e(strtoupper($destination['nama_kategori'])) ?></span>
        <span class="tag"><?= e(strtoupper($destination['lokasi'])) ?></span>
        <span class="tag">&#9733; <?= e($destination['rating']) ?></span>
        <span class="tag"><?= formatRupiah($destination['harga']) ?></span>
      </div>

      <a href="booking.php?id=<?= (int) $destination['id_destinasi'] ?>"><button class="btn-booking">BOOKING NOW</button></a>
    </div>

    <div class="right-column">
      <?php $extraPhotos = array_slice(destinationImages($destination), 1, 2); ?>
      <?php if (!$extraPhotos): ?>
        <?php $extraPhotos = [destinationImage($destination, 0)]; ?>
      <?php endif ?>
      <?php foreach ($extraPhotos as $photo): ?>
        <div class="image-card">
          <img src="<?= e($photo) ?>" alt="<?= e($destination['nama_destinasi']) ?>" <?= photoOnError(0, 0, 0, destinationImage($destination, 0)) ?>>
        </div>
      <?php endforeach ?>
    </div>
  </main>
 
</body>
</html>