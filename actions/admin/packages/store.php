<?php
require_once __DIR__ . "/../../../middleware/auth.php";
require_once __DIR__ . "/../../../config/database.php";
require_once __DIR__ . "/../../../validations/package-validation.php";

requireRole(['admin']);

if (isset($_POST['store']) &&
    $_SERVER['REQUEST_METHOD'] === "POST") {
  try {
    $pdo->beginTransaction();

    $request = getPackageRequest($_POST);
    $errors = validatePackage($request, $_FILES['gambar']);

    if (count($errors) > 0) {
      $_SESSION['errors'] = $errors;
      $_SESSION['old'] = $request;

      header('Location: ../../../pages/admins/create-package.php');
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

    $query = "insert into tb_paket
                (nama_paket, durasi, kategori_paket, harga, deskripsi, gambar)
              values
                (:nama_paket, :durasi, :kategori_paket, :harga, :deskripsi, :gambar)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
      'nama_paket' => $request['nama_paket'],
      'durasi' => $request['durasi'],
      'kategori_paket' => $request['kategori_paket'],
      'harga' => $request['harga'],
      'deskripsi' => $request['deskripsi'] === '' ? null : $request['deskripsi'],
      'gambar' => $gambar
    ]);

    $pdo->commit();

    // Foto dipindahkan setelah data berhasil tersimpan
    if ($gambar !== null && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
      move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        __DIR__ . "/../../../images/uploads/packages/" . $gambar
      );
    }

    $_SESSION['success'] = "Paket berhasil ditambahkan";

    header('Location: ../../../pages/admins/packages.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}

header('Location: ../../../pages/admins/packages.php');
exit;
