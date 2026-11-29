<?php
require_once __DIR__ . "/../../middleware/auth.php";
http_response_code(403);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>403 Akses Ditolak</title>
  <link rel="stylesheet" href="../../styles/admin/admin.css">
</head>
<body class="center-page">

  <div class="card-box login-box" style="text-align:center;">
    <h2>403 Akses Ditolak</h2>
    <p class="form-hint">Akun kamu tidak punya izin untuk membuka halaman ini.</p>
    <a href="../users/home.php" class="btn btn-green">Kembali ke Beranda</a>
  </div>

</body>
</html>
