<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../validations/auth-validation.php";

requireGuest();

if (isset($_POST['register']) &&
    $_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $pdo->beginTransaction();

    $request = getRegisterRequest($_POST);
    $errors = validateRegister($request);

    if (count($errors) > 0) {
      $_SESSION['errors'] = $errors;

      unset($request['password'], $request['password_confirmation']);

      $_SESSION['old'] = $request;

      header('Location: ../../pages/users/register.php');
      exit;
    }

    // Role ditulis langsung di kode, bukan dari form
    $query = "insert into tb_user (nama_user, email, password, role)
              values (:nama_user, :email, :password, :role)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
      'nama_user' => $request['name'],
      'email' => $request['email'],
      'password' => password_hash($request['password'], PASSWORD_BCRYPT),
      'role' => 'user'
    ]);

    $pdo->commit();

    $_SESSION['success'] = "Registrasi berhasil, silakan login";

    header('Location: ../../pages/users/login.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}

header('Location: ../../pages/users/register.php');
exit;
