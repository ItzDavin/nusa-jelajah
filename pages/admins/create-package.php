<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);

require_once __DIR__ . "/../../validations/package-validation.php";

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$data = $old;
$success = null;

$activePage = 'packages';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <title>Tambah Paket</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <?php include __DIR__ . "/../../components/admin/sidebar.php"; ?>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Tambah Paket</h2>
    <div class="card-box">
      <?php include __DIR__ . "/../../components/admin/flash.php"; ?>

      <form class="form-box" action="../../actions/admin/packages/store.php" method="POST" enctype="multipart/form-data">

        <?php include __DIR__ . "/../../components/admin/package-fields.php"; ?>

        <div class="btn-row">
          <button type="submit" name="store" class="btn btn-green">Simpan</button>
          <a href="packages.php" class="btn btn-grey">Batal</a>
        </div>

      </form>
    </div>
  </div>

</body>
</html>
