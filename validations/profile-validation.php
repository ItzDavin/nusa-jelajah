<?php
function getProfileRequest($request)
{
  return [
    'first_name' => trim(htmlspecialchars($request['first_name'] ?? '')),
    'last_name' => trim(htmlspecialchars($request['last_name'] ?? '')),
    'about' => trim(htmlspecialchars($request['about'] ?? '')),
  ];
}

function validateProfile($request)
{
  $errors = [];

  if ($request['first_name'] === '') {
    $errors['first_name'] = "Nama depan wajib diisi";
  } elseif (mb_strlen($request['first_name']) > 45) {
    $errors['first_name'] = "Nama depan maksimal 45 karakter";
  }

  // Nama belakang opsional
  if (mb_strlen($request['last_name']) > 45) {
    $errors['last_name'] = "Nama belakang maksimal 45 karakter";
  }

  if (mb_strlen($request['about']) > 500) {
    $errors['about'] = "Tentang kamu maksimal 500 karakter";
  }

  return $errors;
}
