<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Paket</title>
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
    <h2 style="color:white; margin-bottom:15px;">Edit Paket</h2>
    <div class="card-box">
      <form class="form-box">

        <label>Nama Paket</label>
        <input type="text" value="Paket Keluarga">

        <label>Durasi</label>
        <select>
          <option>1 Hari</option>
          <option>2 Hari 1 Malam</option>
          <option selected>3 Hari 2 Malam</option>
          <option>4 Hari 3 Malam</option>
          <option>1 Hari 2 Malam</option>
        </select>

        <label>Kategori Paket</label>
        <select>
          <option selected>Keluarga</option>
          <option>Petualangan</option>
          <option>Budaya</option>
          <option>Alam</option>
          <option>Pantai</option>
          <option>Gunung</option>
          <option>Danau</option>
        </select>

        <label>Harga</label>
        <input type="number" value="3500000">

        <label>Deskripsi</label>
        <textarea>Paket keluarga lengkap.</textarea>

        <label>Foto Saat Ini</label>
        <img src="../img/paket-3h2m-keluarga.png">

        <label>Ganti Foto</label>
        <input type="file">

        <div class="btn-row">
          <button type="submit" class="btn btn-green">Simpan</button>
          <a href="packages.php"><button type="button" class="btn btn-grey">Batal</button></a>
        </div>

      </form>
    </div>
  </div>

</body>
</html>