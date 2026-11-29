<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Panel Admin: Kelola Paket</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <div class="sidebar">
    <h2>Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="destinations.php">Kelola Destinasi</a>
    <a href="packages.php" class="active">Kelola Paket</a>
    <a href="users.php">Kelola User</a>
    <a href="#">Log Out</a>
  </div>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Panel Admin: Kelola Paket</h2>
    <div class="card-box">
      <h3>Daftar Paket</h3><br>

      <!-- DATA 1 -->
      <div class="list-item">
        <div class="info">
          <img src="../img/paket-3h2m-keluarga.png">
          <div><b>Paket Keluarga</b><br><small>3 Hari 2 Malam | Keluarga | Rp 3.500.000</small></div>
        </div>
        <div><button class="btn btn-green">Edit</button> <button class="btn btn-red">Hapus</button></div>
      </div>

      <!-- DATA 2 -->
      <div class="list-item">
        <div class="info">
          <img src="../img/paket-2h1m.png">
          <div><b>Paket Petualangan</b><br><small>2 Hari 1 Malam | Petualangan | Rp 2.800.000</small></div>
        </div>
        <div><button class="btn btn-green">Edit</button> <button class="btn btn-red">Hapus</button></div>
      </div>

      <!-- DATA 3 -->
      <div class="list-item">
        <div class="info">
          <img src="../img/paket-1hari.png">
          <div><b>Paket One Day Trip</b><br><small>1 Hari | Budaya | Rp 500.000</small></div>
        </div>
        <div><button class="btn btn-green">Edit</button> <button class="btn btn-red">Hapus</button></div>
      </div>

      <div class="btn-row">
        <button class="btn btn-green">Previous</button>
        <button class="btn btn-green">Next</button>
      </div>
    </div>
  </div>

</body>
</html>