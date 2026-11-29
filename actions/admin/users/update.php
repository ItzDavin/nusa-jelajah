<?php
require_once __DIR__ . "/../../../middleware/auth.php";
require_once __DIR__ . "/../../../config/database.php";
require_once __DIR__ . "/../../../validations/user-validation.php";

requireRole(['admin']);

if (isset($_POST['update']) &&
    $_SERVER['REQUEST_METHOD'] === "POST") {
  try {
    $pdo->beginTransaction();

    $request = getUserRequest($_POST);
    $current = getUser($request['id']);

    // Admin tidak boleh mengubah role / status akunnya sendiri (mencegah terkunci)
    if ((int) $current['id_user'] === (int) getAuthUser()['id']) {
      $request['role'] = $current['role'];
      $request['status'] = $current['status'];
    }

    $errors = validateUser($request, $current['id_user']);

    if (count($errors) > 0) {
      $_SESSION['errors'] = $errors;
      $_SESSION['old'] = $request;

      header('Location: ../../../pages/admins/edit-user.php'
        . '?id=' . urlencode($request['id']));
      exit;
    }

    $query = "update tb_user
              set nama_user = :nama_user,
                  email = :email,
                  role = :role,
                  status = :status
              where id_user = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
      'nama_user' => $request['nama_user'],
      'email' => $request['email'],
      'role' => $request['role'],
      'status' => $request['status'],
      'id' => $current['id_user']
    ]);

    $pdo->commit();

    $_SESSION['success'] = "Data user berhasil diperbarui";

    header('Location: ../../../pages/admins/users.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}

header('Location: ../../../pages/admins/users.php');
exit;
