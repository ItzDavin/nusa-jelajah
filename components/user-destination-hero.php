<?php
// Banner foto + tab menu halaman detail destinasi (dipakai semua destinasi)
// Variabel: $destination, $activeTab = overview|galery|location|package|review|booking|plan
require_once __DIR__ . '/../config/view.php';

$destinationId = (int) $destination['id_destinasi'];

$tabs = [
  'overview' => ['Overview', 'overview.php'],
  'galery' => ['Galeri', 'galery.php'],
  'location' => ['Lokasi', 'location.php'],
  'package' => ['Paket', 'package-destination.php'],
  'review' => ['Ulasan', 'review.php'],
  'booking' => ['Booking', 'booking.php'],
  'plan' => ['Alat Rencana', 'plan.php'],
];
?>
  <!-- Hero Banner -->
  <section class="hero-banner">
    <img src="<?= e(destinationImage($destination, 0, 1400, 460)) ?>"
      alt="<?= e($destination['nama_destinasi']) ?>"
      <?= photoOnError($destinationId, 1400, 460) ?>>
  </section>

  <!-- Sub-Navigation Tabs -->
  <div class="tabs-wrapper">
    <div class="tabs-container">
      <?php foreach ($tabs as $key => $tab): ?>
        <a href="<?= $tab[1] ?>?id=<?= $destinationId ?>" class="tab <?= $activeTab === $key ? 'active' : '' ?>"><?= $tab[0] ?></a>
      <?php endforeach ?>
    </div>
  </div>
