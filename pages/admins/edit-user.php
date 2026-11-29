<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body>

  <div class="sidebar">
    <h2>Admin</h2>
    <a href="dashboard.php>Dashboard</a>
    <a href="destinations.php>Kelola Destinasi</a>
    <a href="packages.php>Kelola Paket</a>
    <a href="users.php class="active">Kelola User</a>
    <a href="#">Log Out</a>
  </div>

  <div class="content">
    <h2 style="color:white; margin-bottom:15px;">Edit User</h2>
    <div class="card-box">
      <form class="form-box">

        <label>Nama User</label>
        <input type="text" value="Andi Pratama">

        <label>Email</label>
        <input type="email" value="andi@gmail.com">

        <label>Role</label>
        <div>
          <label><input type="radio" name="role" checked> User</label><br>
          <label><input type="radio" name="role"> Admin</label>
        </div>

        <label>Status</label>
        <div>
          <label><input type="radio" name="status" checked> Aktif</label><br>
          <label><input type="radio" name="status"> Banned</label>
        </div>

        <p style="font-size:13px; color:#666;">* Kalau status Banned, user ga bisa login lagi tapi datanya ga kehapus.</p>

        <div class="btn-row">
          <button type="submit" class="btn btn-green">Simpan</button>
          <a href="users.php><button type="button" class="btn btn-grey">Batal</button></a>
        </div>

      </form>
    </div>
  </div>

</body>
</html>