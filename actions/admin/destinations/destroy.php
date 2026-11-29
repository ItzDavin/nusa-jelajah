<?php
require_once __DIR__ . "/../../../middleware/auth.php";
require_once __DIR__ . "/../../../config/database.php";
require_once __DIR__ . "/../../../repositories/destination-repository.php";

requireRole(['admin']);

if (isset($_GET['id']) &&
    $_SERVER['REQUEST_METHOD'] === "GET") {
  try {
    $pdo->beginTransaction();

    $destination = getDestination($_GET['id']);

    $query = "delete from tb_destinasi where id_destinasi = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $destination['id_destinasi']]);

    $pdo->commit();

    // Hapus file foto setelah data berhasil dihapus
    $file = __DIR__ . "/../../../images/uploads/destinations/" . $destination['gambar'];
    if ($destination['gambar'] && is_file($file)) {
      unlink($file);
    }

    $_SESSION['success'] = "Destinasi berhasil dihapus";

    header('Location: ../../../pages/admins/destinations.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();

    // 23000 = destinasi masih dipakai oleh booking atau review
    if ($e->getCode() === '23000') {
      $_SESSION['errors'] = [
        'delete' => "Destinasi masih dipakai oleh data booking atau review, jadi tidak bisa dihapus"
      ];

      header('Location: ../../../pages/admins/destinations.php');
      exit;
    }

    throw $e;
  }
}

header('Location: ../../../pages/admins/destinations.php');
exit;
