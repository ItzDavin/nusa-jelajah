<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../validations/auth-validation.php";

requireGuest();

if (isset($_POST['login']) &&
    $_SERVER['REQUEST_METHOD'] === 'POST') {
  $request = getLoginRequest($_POST);
  $errors = validateLogin($request);

  if (count($errors) === 0) {
    $user = getUserByEmail($request['email']);

    if (!$user || !password_verify(
          $request['password'], $user['password'])) {
      // Satu pesan umum agar tidak membocorkan akun mana yang ada
      $errors['login'] = "Email atau Kata Sandi salah";
    } elseif ($user['status'] === 'banned') {
      $errors['login'] = "Akun ini telah di-ban";
    }
  }

  if (count($errors) > 0) {
    $_SESSION['errors'] = $errors;

    unset($request['password']);

    $_SESSION['old'] = $request;

    header('Location: ../../pages/users/login.php');
    exit;
  }

  session_regenerate_id(true);

  $_SESSION['user'] = [
    'id' => $user['id_user'],
    'name' => $user['nama_user'],
    'email' => $user['email'],
    'role' => $user['role']
  ];

  // admin -> dashboard admin, user -> beranda
  if ($user['role'] === 'admin') {
    header('Location: ../../pages/admins/dashboard.php');
  } else {
    header('Location: ../../pages/users/home.php');
  }
  exit;
}

header('Location: ../../pages/users/login.php');
exit;
