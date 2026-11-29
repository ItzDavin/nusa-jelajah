<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../config/view.php";

require_once __DIR__ . "/../../repositories/destination-repository.php";
require_once __DIR__ . "/../../repositories/category-repository.php";
require_once __DIR__ . "/../../repositories/package-repository.php";
require_once __DIR__ . "/../../repositories/user-repository.php";

$totalDestinations = countDestinations();
$totalCategories = countCategories();
$totalPackages = countPackages();
$totalUsers = countUsers();
$latestDestinations = getDestinations(1, 5);

$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <title>Panel Admin: Dashboard</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <?php include __DIR__ . "/../../components/admin/sidebar.php"; ?>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Panel Admin: Dashboard</h2>
    <div class="card-box">
      <h3 style="margin-bottom:15px;">RINGKASAN DATA</h3>
      <div class="top-cards">
        <div class="top-card"><span>Total Destinasi</span><b><?= $totalDestinations ?></b></div>
        <div class="top-card"><span>Total Kategori</span><b><?= $totalCategories ?></b></div>
        <div class="top-card"><span>Total Paket</span><b><?= $totalPackages ?></b></div>
        <div class="top-card"><span>Total User</span><b><?= $totalUsers ?></b></div>
      </div>

      <h3>Destinasi Baru</h3><br>

      <?php foreach ($latestDestinations as $destination): ?>
        <div class="list-item">
          <div class="info">
            <img src="<?= htmlspecialchars(destinationImage($destination, 0, 200, 150)) ?>" alt="" <?= photoOnError((int) $destination['id_destinasi'], 200, 150) ?>>
            <div><b><?= $destination['nama_destinasi'] ?></b><br><small><?= $destination['lokasi'] ?></small></div>
          </div>
          <span>★ <?= $destination['rating'] ?></span>
        </div>
      <?php endforeach ?>

      <?php if (count($latestDestinations) === 0): ?>
        <p class="empty-text">Belum ada destinasi.</p>
      <?php endif ?>
    </div>
  </div>

</body>
</html>
