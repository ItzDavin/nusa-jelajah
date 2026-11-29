<?php
require_once __DIR__ . "/../../../middleware/auth.php";
require_once __DIR__ . "/../../../config/database.php";
require_once __DIR__ . "/../../../repositories/destination-repository.php";
require_once __DIR__ . "/../../../validations/destination-validation.php";

requireRole(['admin']);

if (isset($_POST['update']) &&
    $_SERVER['REQUEST_METHOD'] === "POST") {
  try {
    $pdo->beginTransaction();

    $request = getDestinationRequest($_POST);
    $current = getDestination($request['id']);
    $errors = validateDestination($request, $_FILES['gambar']);

    if (count($errors) > 0) {
      $_SESSION['errors'] = $errors;
      $_SESSION['old'] = $request;

      header('Location: ../../../pages/admins/edit-destinations.php'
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

    $query = "update tb_destinasi
              set id_kategori = :id_kategori,
                  nama_destinasi = :nama_destinasi,
                  lokasi = :lokasi,
                  deskripsi = :deskripsi,
                  harga = :harga,
                  rating = :rating,
                  gambar = :gambar,
                  is_populer = :is_populer,
                  is_rekomendasi = :is_rekomendasi
              where id_destinasi = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
      'id_kategori' => $request['id_kategori'],
      'nama_destinasi' => $request['nama_destinasi'],
      'lokasi' => $request['lokasi'],
      'deskripsi' => $request['deskripsi'] === '' ? null : $request['deskripsi'],
      'harga' => $request['harga'],
      'rating' => $request['rating'],
      'gambar' => $gambar,
      'is_populer' => $request['is_populer'],
      'is_rekomendasi' => $request['is_rekomendasi'],
      'id' => $request['id']
    ]);

    $pdo->commit();

    // Simpan foto baru (jika diunggah), lalu hapus foto lama yang sudah tidak dipakai
    if ($newImage) {
      move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        __DIR__ . "/../../../images/uploads/destinations/" . $gambar
      );
    }

    if ($gambar !== $current['gambar'] && !preg_match('#^https?://#i', (string) $current['gambar'])) {
      $oldFile = __DIR__ . "/../../../images/uploads/destinations/" . basename((string) $current['gambar']);
      if ($current['gambar'] && is_file($oldFile)) {
        unlink($oldFile);
      }
    }

    $_SESSION['success'] = "Destinasi berhasil diperbarui";

    header('Location: ../../../pages/admins/destinations.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}

header('Location: ../../../pages/admins/destinations.php');
exit;
