<?php
require_once __DIR__ . "/../../../middleware/auth.php";
require_once __DIR__ . "/../../../config/database.php";
require_once __DIR__ . "/../../../validations/destination-validation.php";

requireRole(['admin']);

if (isset($_POST['store']) &&
    $_SERVER['REQUEST_METHOD'] === "POST") {
  try {
    $pdo->beginTransaction();

    $request = getDestinationRequest($_POST);
    $errors = validateDestination($request, $_FILES['gambar']);

    if (count($errors) > 0) {
      $_SESSION['errors'] = $errors;
      $_SESSION['old'] = $request;

      header('Location: ../../../pages/admins/create-destinations.php');
      exit;
    }

    // Nama file foto (kosong jika tidak ada foto yang diunggah)
    $gambar = null;
    if ($_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
      $extension = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
      $gambar = uniqid() . '.' . $extension;
    } elseif ($request['gambar_url'] !== '') {
      // Tidak ada file diunggah: pakai link foto dari web
      $gambar = $request['gambar_url'];
    }

    $query = "insert into tb_destinasi
                (id_kategori, nama_destinasi, lokasi, deskripsi, harga, rating, gambar, is_populer, is_rekomendasi)
              values
                (:id_kategori, :nama_destinasi, :lokasi, :deskripsi, :harga, :rating, :gambar, :is_populer, :is_rekomendasi)";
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
      'is_rekomendasi' => $request['is_rekomendasi']
    ]);

    $pdo->commit();

    // Foto dipindahkan setelah data berhasil tersimpan
    if ($gambar !== null && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
      move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        __DIR__ . "/../../../images/uploads/destinations/" . $gambar
      );
    }

    $_SESSION['success'] = "Destinasi berhasil ditambahkan";

    header('Location: ../../../pages/admins/destinations.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}

header('Location: ../../../pages/admins/destinations.php');
exit;
