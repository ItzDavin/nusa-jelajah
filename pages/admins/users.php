<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);

require_once __DIR__ . "/../../repositories/user-repository.php";

$perPage = 5;
$totalPages = max(1, (int) ceil(countUsers() / $perPage));
$page = min(max(1, (int) ($_GET['page'] ?? 1)), $totalPages);

$users = getUsers($page, $perPage);

$success = $_SESSION['success'] ?? null;
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['success'], $_SESSION['errors']);

$activePage = 'users';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <title>Panel Admin: Kelola User</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <?php include __DIR__ . "/../../components/admin/sidebar.php"; ?>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Panel Admin: Kelola User</h2>
    <div class="card-box">
      <h3>Daftar Pengguna</h3><br>

      <?php include __DIR__ . "/../../components/admin/flash.php"; ?>

      <?php foreach ($users as $user): ?>
        <?php $isBanned = $user['status'] === 'banned'; ?>
        <div class="list-item">
          <div class="info">
            <div>
              <b><?= $user['nama_user'] ?></b><br>
              <small><?= $user['email'] ?> | <?= $user['role'] === 'admin' ? 'Admin' : 'User' ?></small><br>
              <span class="<?= $isBanned ? 'status-banned' : 'status-active' ?>"><?= $isBanned ? 'Di-ban' : 'Aktif' ?></span>
            </div>
          </div>
          <div class="actions">
            <a href="edit-user.php?id=<?= $user['id_user'] ?>" class="btn btn-green">Edit</a>
            <?php if ($user['role'] !== 'admin'): ?>
              <?php if ($isBanned): ?>
                <a href="../../actions/admin/users/toggle-status.php?id=<?= $user['id_user'] ?>"
                  class="btn btn-green"
                  onclick="return confirm('Yakin ingin meng-unban user ini?')">Unban</a>
              <?php else: ?>
                <a href="../../actions/admin/users/toggle-status.php?id=<?= $user['id_user'] ?>"
                  class="btn btn-red"
                  onclick="return confirm('Yakin ingin mem-ban user ini?')">Ban User</a>
              <?php endif ?>
            <?php endif ?>
          </div>
        </div>
      <?php endforeach ?>

      <?php if (count($users) === 0): ?>
        <p class="empty-text">Belum ada user.</p>
      <?php endif ?>

      <?php include __DIR__ . "/../../components/admin/pagination.php"; ?>
    </div>
  </div>

</body>
</html>
