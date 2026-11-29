<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);

require_once __DIR__ . "/../../repositories/category-repository.php";

$categories = getCategories();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$data = $old;
$success = null;

$activePage = 'destinations';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <title>Tambah Destinasi</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <?php include __DIR__ . "/../../components/admin/sidebar.php"; ?>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Tambah Destinasi</h2>
    <div class="card-box">
      <?php include __DIR__ . "/../../components/admin/flash.php"; ?>

      <form class="form-box" action="../../actions/admin/destinations/store.php" method="POST" enctype="multipart/form-data">

        <?php include __DIR__ . "/../../components/admin/destination-fields.php"; ?>

        <div class="btn-row">
          <button type="submit" name="store" class="btn btn-green">Simpan</button>
          <a href="destinations.php" class="btn btn-grey">Batal</a>
        </div>

      </form>
    </div>
  </div>

</body>
</html>
