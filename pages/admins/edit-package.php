<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);

require_once __DIR__ . "/../../repositories/package-repository.php";
require_once __DIR__ . "/../../validations/package-validation.php";

$package = getPackage($_GET['id'] ?? 0);

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$data = $old ?: $package;
$currentImage = $package['gambar'];
$success = null;

$activePage = 'packages';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <title>Edit Paket</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <?php include __DIR__ . "/../../components/admin/sidebar.php"; ?>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Edit Paket</h2>
    <div class="card-box">
      <?php include __DIR__ . "/../../components/admin/flash.php"; ?>

      <form class="form-box" action="../../actions/admin/packages/update.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $package['id_paket'] ?>">

        <?php include __DIR__ . "/../../components/admin/package-fields.php"; ?>

        <div class="btn-row">
          <button type="submit" name="update" class="btn btn-green">Simpan</button>
          <a href="packages.php" class="btn btn-grey">Batal</a>
        </div>

      </form>
    </div>
  </div>

</body>
</html>
