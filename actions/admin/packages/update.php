<?php
require_once __DIR__ . "/../../../middleware/auth.php";
require_once __DIR__ . "/../../../config/database.php";
require_once __DIR__ . "/../../../repositories/package-repository.php";
require_once __DIR__ . "/../../../validations/package-validation.php";

requireRole(['admin']);

if (isset($_POST['update']) &&
    $_SERVER['REQUEST_METHOD'] === "POST") {
  try {
    $pdo->beginTransaction();

    $request = getPackageRequest($_POST);
    $current = getPackage($request['id']);
    $errors = validatePackage($request, $_FILES['gambar']);

    if (count($errors) > 0) {
      $_SESSION['errors'] = $errors;
      $_SESSION['old'] = $request;

      header('Location: ../../../pages/admins/edit-package.php'
        . '?id=' . urlencode($request['id']));
      exit;
    }

    // Foto lama dipakai terus, kecuali ada foto baru
    $gambar = $current['gambar'];
    $newImage = false;
    if ($_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
      $extension = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
      $gambar = uniqid() . '.' . $extension;
      $newImage = true;
    } elseif ($request['gambar_url'] !== '') {
      // Tidak ada file diunggah: pakai link foto dari web
      $gambar = $request['gambar_url'];
    }

    $query = "update tb_paket
              set nama_paket = :nama_paket,
                  durasi = :durasi,
                  kategori_paket = :kategori_paket,
                  harga = :harga,
                  deskripsi = :deskripsi,
                  gambar = :gambar
              where id_paket = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
      'nama_paket' => $request['nama_paket'],
      'durasi' => $request['durasi'],
      'kategori_paket' => $request['kategori_paket'],
      'harga' => $request['harga'],
      'deskripsi' => $request['deskripsi'] === '' ? null : $request['deskripsi'],
      'gambar' => $gambar,
      'id' => $request['id']
    ]);

    $pdo->commit();

    // Simpan foto baru (jika diunggah), lalu hapus foto lama yang sudah tidak dipakai
    if ($newImage) {
      move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        __DIR__ . "/../../../images/uploads/packages/" . $gambar
      );
    }

    if ($gambar !== $current['gambar'] && !preg_match('#^https?://#i', (string) $current['gambar'])) {
      $oldFile = __DIR__ . "/../../../images/uploads/packages/" . basename((string) $current['gambar']);
      if ($current['gambar'] && is_file($oldFile)) {
        unlink($oldFile);
      }
    }

    $_SESSION['success'] = "Paket berhasil diperbarui";

    header('Location: ../../../pages/admins/packages.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}

header('Location: ../../../pages/admins/packages.php');
exit;
