<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../validations/profile-validation.php";

requireAuth();

if (isset($_POST['update']) &&
    $_SERVER['REQUEST_METHOD'] === "POST") {
  try {
    $pdo->beginTransaction();

    $request = getProfileRequest($_POST);
    $errors = validateProfile($request);

    if (count($errors) > 0) {
      $_SESSION['errors'] = $errors;
      $_SESSION['old'] = $request;

      header('Location: ../../pages/users/edit.php');
      exit;
    }

    $name = trim($request['first_name'] . ' ' . $request['last_name']);

    // id diambil dari session, bukan dari form, supaya hanya bisa mengubah akun sendiri
    $query = "update tb_user
              set nama_user = :nama_user
              where id_user = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
      'nama_user' => $name,
      'id' => getAuthUser()['id']
    ]);

    $pdo->commit();

    $_SESSION['user']['name'] = $name;
    $_SESSION['success'] = "Profil berhasil diperbarui";

    header('Location: ../../pages/users/profile.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}

header('Location: ../../pages/users/edit.php');
exit;