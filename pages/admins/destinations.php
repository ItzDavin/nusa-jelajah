<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../config/view.php";

require_once __DIR__ . "/../../repositories/destination-repository.php";

$perPage = 5;
$totalPages = max(1, (int) ceil(countDestinations() / $perPage));
$page = min(max(1, (int) ($_GET['page'] ?? 1)), $totalPages);

$destinations = getDestinations($page, $perPage);

$success = $_SESSION['success'] ?? null;
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['success'], $_SESSION['errors']);

$activePage = 'destinations';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <title>Panel Admin: Kelola Destinasi</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <?php include __DIR__ . "/../../components/admin/sidebar.php"; ?>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Panel Admin: Kelola Destinasi</h2>
    <div class="card-box">
      <div class="card-head">
        <h3>Daftar Destinasi</h3>
        <a href="create-destinations.php" class="btn btn-green">+ Tambah Destinasi</a>
      </div>

      <?php include __DIR__ . "/../../components/admin/flash.php"; ?>

      <?php foreach ($destinations as $destination): ?>
        <div class="list-item">
          <div class="info">
            <img src="<?= htmlspecialchars(destinationImage($destination, 0, 200, 150)) ?>" alt="" <?= photoOnError((int) $destination['id_destinasi'], 200, 150) ?>>
            <div>
              <b><?= $destination['nama_destinasi'] ?></b>
              <?php if ($destination['is_populer']): ?><span class="badge">Populer</span><?php endif ?>
              <?php if ($destination['is_rekomendasi']): ?><span class="badge">Rekomendasi</span><?php endif ?>
              <br>
              <small><?= $destination['nama_kategori'] ?> | <?= $destination['lokasi'] ?> | Rp <?= number_format($destination['harga'], 0, ',', '.') ?> | ★ <?= $destination['rating'] ?></small>
            </div>
          </div>
          <div class="actions">
            <a href="edit-destinations.php?id=<?= $destination['id_destinasi'] ?>" class="btn btn-green">Edit</a>
            <a href="../../actions/admin/destinations/destroy.php?id=<?= $destination['id_destinasi'] ?>"
              class="btn btn-red"
              onclick="return confirm('Yakin ingin menghapus destinasi ini?')">Hapus</a>
          </div>
        </div>
      <?php endforeach ?>

      <?php if (count($destinations) === 0): ?>
        <p class="empty-text">Belum ada destinasi.</p>
      <?php endif ?>

      <?php include __DIR__ . "/../../components/admin/pagination.php"; ?>
    </div>
  </div>

</body>
</html>
