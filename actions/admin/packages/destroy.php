<?php
require_once __DIR__ . "/../../../middleware/auth.php";
require_once __DIR__ . "/../../../config/database.php";
require_once __DIR__ . "/../../../repositories/package-repository.php";

requireRole(['admin']);

if (isset($_GET['id']) &&
    $_SERVER['REQUEST_METHOD'] === "GET") {
  try {
    $pdo->beginTransaction();

    $package = getPackage($_GET['id']);

    $query = "delete from tb_paket where id_paket = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $package['id_paket']]);

    $pdo->commit();

    // Hapus file foto setelah data berhasil dihapus
    $file = __DIR__ . "/../../../images/uploads/packages/" . $package['gambar'];
    if ($package['gambar'] && is_file($file)) {
      unlink($file);
    }

    $_SESSION['success'] = "Paket berhasil dihapus";

    header('Location: ../../../pages/admins/packages.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();

    // 23000 = paket masih dipakai oleh booking
    if ($e->getCode() === '23000') {
      $_SESSION['errors'] = [
        'delete' => "Paket masih dipakai oleh data booking, jadi tidak bisa dihapus"
      ];

      header('Location: ../../../pages/admins/packages.php');
      exit;
    }

    throw $e;
  }
}

header('Location: ../../../pages/admins/packages.php');
exit;
