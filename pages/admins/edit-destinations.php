<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Panel Admin: Kelola Destinasi</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <div class="sidebar">
    <h2>Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="destinations.php" class="active">Kelola Destinasi</a>
    <a href="packages.php">Kelola Paket</a>
    <a href="users.php">Kelola User</a>
    <a href="#">Log Out</a>
  </div>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Panel Admin: Kelola Destinasi</h2>
    <div class="card-box">
      <h3>Daftar Destinasi</h3><br>

      <!-- DATA 1 -->
      <div class="list-item">
        <div class="info">
          <img src="../img/desa-adat-ratenggaro.png">
          <div><b>Desa Adat Ratenggaro</b><br><small>Budaya | Sumba, NTT | Rp 300.000 | ★ 4.6</small></div>
        </div>
        <div><button class="btn btn-green">Edit</button> <button class="btn btn-red">Hapus</button></div>
      </div>

      <!-- DATA 2 -->
      <div class="list-item">
        <div class="info">
          <img src="../img/bromo.png">
          <div><b>Gunung Bromo</b><br><small>Gunung | Jawa Timur | Rp 750.000 | ★ 4.9</small></div>
        </div>
        <div><button class="btn btn-green">Edit</button> <button class="btn btn-red">Hapus</button></div>
      </div>

      <!-- DATA 3 -->
      <div class="list-item">
        <div class="info">
          <img src="../img/pink-beach.png">
          <div><b>Pink Beach</b><br><small>Pantai | Labuan Bajo, NTT | Rp 600.000 | ★ 4.8</small></div>
        </div>
        <div><button class="btn btn-green">Edit</button> <button class="btn btn-red">Hapus</button></div>
      </div>

      <!-- DATA 4 -->
      <div class="list-item">
        <div class="info">
          <img src="../img/danau-toba.png">
          <div><b>Danau Toba</b><br><small>Danau | Sumatera Utara | Rp 1.200.000 | ★ 4.8</small></div>
        </div>
        <div><button class="btn btn-green">Edit</button> <button class="btn btn-red">Hapus</button></div>
      </div>

      <!-- DATA 5 -->
      <div class="list-item">
        <div class="info">
          <img src="../img/wae-rebo.png">
          <div><b>Wae Rebo</b><br><small>Alam | Flores, NTT | Rp 500.000 | ★ 4.9</small></div>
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