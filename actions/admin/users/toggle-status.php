<?php
require_once __DIR__ . "/../../../middleware/auth.php";
require_once __DIR__ . "/../../../config/database.php";
require_once __DIR__ . "/../../../repositories/user-repository.php";

requireRole(['admin']);

if (isset($_GET['id']) &&
    $_SERVER['REQUEST_METHOD'] === "GET") {
  try {
    $pdo->beginTransaction();

    $user = getUser($_GET['id']);

    // Akun admin (termasuk diri sendiri) tidak bisa di-ban
    if ($user['role'] === 'admin') {
      $pdo->rollBack();

      $_SESSION['errors'] = ['general' => "Akun admin tidak bisa di-ban"];

      header('Location: ../../../pages/admins/users.php');
      exit;
    }

    $newStatus = $user['status'] === 'banned' ? 'aktif' : 'banned';

    $query = "update tb_user set status = :status where id_user = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
      'status' => $newStatus,
      'id' => $user['id_user']
    ]);

    $pdo->commit();

    $_SESSION['success'] = $newStatus === 'banned'
      ? "User berhasil di-ban"
      : "User berhasil di-unban";

    header('Location: ../../../pages/admins/users.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}

header('Location: ../../../pages/admins/users.php');
exit;
