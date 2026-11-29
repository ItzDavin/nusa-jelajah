<?php
// Variabel opsional: $activePage = 'dashboard' | 'destinations' | 'packages' | 'users'
$activePage = $activePage ?? '';
$authUser = getAuthUser();
?>
<div class="sidebar">
  <h2>Admin</h2>
  <p class="sidebar-user">Halo, <?= $authUser['name'] ?></p>
  <a href="dashboard.php" <?= $activePage === 'dashboard' ? 'class="active"' : '' ?>>Dashboard</a>
  <a href="destinations.php" <?= $activePage === 'destinations' ? 'class="active"' : '' ?>>Kelola Destinasi</a>
  <a href="packages.php" <?= $activePage === 'packages' ? 'class="active"' : '' ?>>Kelola Paket</a>
  <a href="users.php" <?= $activePage === 'users' ? 'class="active"' : '' ?>>Kelola User</a>
  <a href="../../actions/auth/logout.php">Log Out</a>
</div>
