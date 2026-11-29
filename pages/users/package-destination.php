<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/destination-repository.php";
require_once __DIR__ . "/../../repositories/package-repository.php";
require_once __DIR__ . "/../../config/view.php";
$destination = findDestinationOrRedirect($_GET['id'] ?? 0);
$packages = getRelatedPackages($destination['nama_kategori'], 3);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($destination['nama_destinasi']) ?> - Paket Wisata</title>
  <link rel="stylesheet" href="../../styles/users/package-destination.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
 
  <!-- Navbar -->
    <?php
    $activePage = 'destinasi';
    $userName = 'User';
    include '../../components/user-header.php';
    ?>
 
  <?php $activeTab = 'package'; include '../../components/user-destination-hero.php'; ?>
 
  <!-- Package Content -->
  <main class="package-container">
    <div class="package-header">
      <h2 class="section-title">Paket Wisata</h2>
      <a href="package-main.php" class="see-all">Lihat Semua</a>
    </div>

    <?php if (count($packages) === 0): ?>
      <p style="color: #718096;">Belum ada paket wisata.</p>
    <?php endif ?>

    <div class="package-grid">
      <?php foreach ($packages as $package): ?>
      <div class="package-card">
        <div class="card-img">
          <img src="<?= e(packageImage($package, 600, 400)) ?>" alt="<?= e($package['nama_paket']) ?>" <?= photoOnError(900 + (int) $package['id_paket'], 600, 400) ?>>
        </div>
        <div class="card-body">
          <h3 class="package-title"><?= e($package['nama_paket']) ?></h3>
          <ul class="package-features">
            <li><?= e($package['durasi']) ?></li>
            <li>Kategori <?= e($package['kategori_paket']) ?></li>
            <li><?= e(excerpt($package['deskripsi'], 60)) ?></li>
          </ul>
          <div class="package-price"><?= formatRupiah($package['harga']) ?> <span class="per-pax">/ orang</span></div>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </main>
 
</body>
</html>