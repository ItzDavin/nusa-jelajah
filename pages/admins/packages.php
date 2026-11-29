<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../config/view.php";

require_once __DIR__ . "/../../repositories/package-repository.php";

$perPage = 5;
$totalPages = max(1, (int) ceil(countPackages() / $perPage));
$page = min(max(1, (int) ($_GET['page'] ?? 1)), $totalPages);

$packages = getPackages($page, $perPage);

$success = $_SESSION['success'] ?? null;
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['success'], $_SESSION['errors']);

$activePage = 'packages';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <title>Panel Admin: Kelola Paket</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <?php include __DIR__ . "/../../components/admin/sidebar.php"; ?>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Panel Admin: Kelola Paket</h2>
    <div class="card-box">
      <div class="card-head">
        <h3>Daftar Paket</h3>
        <a href="create-package.php" class="btn btn-green">+ Tambah Paket</a>
      </div>

      <?php include __DIR__ . "/../../components/admin/flash.php"; ?>

      <?php foreach ($packages as $package): ?>
        <div class="list-item">
          <div class="info">
            <img src="<?= htmlspecialchars(packageImage($package, 200, 150)) ?>" alt="" <?= photoOnError(900 + (int) $package['id_paket'], 200, 150) ?>>
            <div>
              <b><?= $package['nama_paket'] ?></b><br>
              <small><?= $package['durasi'] ?> | <?= $package['kategori_paket'] ?> | Rp <?= number_format($package['harga'], 0, ',', '.') ?></small>
            </div>
          </div>
          <div class="actions">
            <a href="edit-package.php?id=<?= $package['id_paket'] ?>" class="btn btn-green">Edit</a>
            <a href="../../actions/admin/packages/destroy.php?id=<?= $package['id_paket'] ?>"
              class="btn btn-red"
              onclick="return confirm('Yakin ingin menghapus paket ini?')">Hapus</a>
          </div>
        </div>
      <?php endforeach ?>

      <?php if (count($packages) === 0): ?>
        <p class="empty-text">Belum ada paket.</p>
      <?php endif ?>

      <?php include __DIR__ . "/../../components/admin/pagination.php"; ?>
    </div>
  </div>

</body>
</html>
