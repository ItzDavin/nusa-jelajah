<?php
require_once __DIR__ . "/../repositories/user-repository.php";

function getUserRequest($request)
{
  return [
    'id' => trim(htmlspecialchars($request['id'] ?? '')),
    'nama_user' => trim(htmlspecialchars($request['nama_user'] ?? '')),
    'email' => trim(htmlspecialchars($request['email'] ?? '')),
    'role' => trim(htmlspecialchars($request['role'] ?? '')),
    'status' => trim(htmlspecialchars($request['status'] ?? '')),
  ];
}

function validateUser($request, $ignoreId = 0)
{
  $errors = [];

  if ($request['nama_user'] === '') {
    $errors['nama_user'] = "Nama wajib diisi";
  } elseif (mb_strlen($request['nama_user']) > 100) {
    $errors['nama_user'] = "Nama maksimal 100 karakter";
  }

  if ($request['email'] === '') {
    $errors['email'] = "Email wajib diisi";
  } elseif (!filter_var($request['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Format email tidak valid";
  } elseif (mb_strlen($request['email']) > 100) {
    $errors['email'] = "Email maksimal 100 karakter";
  } elseif (isEmailTaken($request['email'], $ignoreId)) {
    $errors['email'] = "Email sudah terdaftar";
  }

  if (!in_array($request['role'], ['admin', 'user'], true)) {
    $errors['role'] = "Role tidak valid";
  }

  if (!in_array($request['status'], ['aktif', 'banned'], true)) {
    $errors['status'] = "Status tidak valid";
  }

  return $errors;
}
