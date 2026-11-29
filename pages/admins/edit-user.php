<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);

require_once __DIR__ . "/../../repositories/user-repository.php";

$user = getUser($_GET['id'] ?? 0);

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$data = $old ?: $user;
$isSelf = (int) $user['id_user'] === (int) getAuthUser()['id'];
$success = null;

$activePage = 'users';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <?php include __DIR__ . "/../../components/admin/sidebar.php"; ?>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Edit User</h2>
    <div class="card-box">
      <?php include __DIR__ . "/../../components/admin/flash.php"; ?>

      <form class="form-box" action="../../actions/admin/users/update.php" method="POST">

        <input type="hidden" name="id" value="<?= $user['id_user'] ?>">

        <label for="nama_user">Nama User</label>
        <input type="text" id="nama_user" name="nama_user" value="<?= $data['nama_user'] ?? '' ?>">
        <?php if (isset($errors['nama_user'])): ?>
        <p class="error-text"><?= $errors['nama_user'] ?></p>
        <?php endif ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= $data['email'] ?? '' ?>">
        <?php if (isset($errors['email'])): ?>
        <p class="error-text"><?= $errors['email'] ?></p>
        <?php endif ?>

        <label>Role</label>
        <div>
          <label class="check-label"><input type="radio" name="role" value="user" <?= ($data['role'] ?? '') === 'user' ? 'checked' : '' ?> <?= $isSelf ? 'disabled' : '' ?>> User</label><br>
          <label class="check-label"><input type="radio" name="role" value="admin" <?= ($data['role'] ?? '') === 'admin' ? 'checked' : '' ?> <?= $isSelf ? 'disabled' : '' ?>> Admin</label>
        </div>
        <?php if (isset($errors['role'])): ?>
        <p class="error-text"><?= $errors['role'] ?></p>
        <?php endif ?>

        <label>Status</label>
        <div>
          <label class="check-label"><input type="radio" name="status" value="aktif" <?= ($data['status'] ?? '') === 'aktif' ? 'checked' : '' ?> <?= $isSelf ? 'disabled' : '' ?>> Aktif</label><br>
          <label class="check-label"><input type="radio" name="status" value="banned" <?= ($data['status'] ?? '') === 'banned' ? 'checked' : '' ?> <?= $isSelf ? 'disabled' : '' ?>> Banned</label>
        </div>
        <?php if (isset($errors['status'])): ?>
        <p class="error-text"><?= $errors['status'] ?></p>
        <?php endif ?>

        <p class="form-hint">* Kalau status Banned, user ga bisa login lagi tapi datanya ga kehapus.</p>
        <?php if ($isSelf): ?>
          <p class="form-hint">* Ini akun kamu sendiri, jadi role dan status tidak bisa diubah.</p>
        <?php endif ?>

        <div class="btn-row">
          <button type="submit" name="update" class="btn btn-green">Simpan</button>
          <a href="users.php" class="btn btn-grey">Batal</a>
        </div>

      </form>
    </div>
  </div>

</body>
</html>
