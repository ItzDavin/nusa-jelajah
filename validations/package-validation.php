<?php
require_once __DIR__ . "/image-validation.php";

// Pilihan dropdown (sama dengan yang dipakai di form dan divalidasi di server)
function getPackageDurations()
{
  return ['1 Hari', '2 Hari 1 Malam', '3 Hari 2 Malam', '4 Hari 3 Malam', '1 Hari 2 Malam'];
}

function getPackageCategories()
{
  return ['Keluarga', 'Petualangan', 'Budaya', 'Alam', 'Pantai', 'Gunung', 'Danau'];
}

function getPackageRequest($request)
{
  return [
    'id' => trim(htmlspecialchars($request['id'] ?? '')),
    'nama_paket' => trim(htmlspecialchars($request['nama_paket'] ?? '')),
    'durasi' => trim(htmlspecialchars($request['durasi'] ?? '')),
    'kategori_paket' => trim(htmlspecialchars($request['kategori_paket'] ?? '')),
    'harga' => trim(htmlspecialchars($request['harga'] ?? '')),
    'deskripsi' => trim(htmlspecialchars($request['deskripsi'] ?? '')),
    'gambar_url' => trim($request['gambar_url'] ?? ''),
  ];
}

function validatePackage($request, $file)
{
  $errors = [];

  if ($request['nama_paket'] === '') {
    $errors['nama_paket'] = "Nama paket wajib diisi";
  } elseif (mb_strlen($request['nama_paket']) > 100) {
    $errors['nama_paket'] = "Nama paket maksimal 100 karakter";
  }

  if ($request['durasi'] === '') {
    $errors['durasi'] = "Durasi wajib dipilih";
  } elseif (!in_array($request['durasi'], getPackageDurations(), true)) {
    $errors['durasi'] = "Durasi tidak valid";
  }

  if ($request['kategori_paket'] === '') {
    $errors['kategori_paket'] = "Kategori paket wajib dipilih";
  } elseif (!in_array($request['kategori_paket'], getPackageCategories(), true)) {
    $errors['kategori_paket'] = "Kategori paket tidak valid";
  }

  if ($request['harga'] === '') {
    $errors['harga'] = "Harga wajib diisi";
  } elseif (!is_numeric($request['harga']) || $request['harga'] < 0) {
    $errors['harga'] = "Harga harus berupa angka 0 atau lebih";
  } elseif ($request['harga'] > 9999999999) {
    $errors['harga'] = "Harga terlalu besar";
  }

  if (mb_strlen($request['deskripsi']) > 1000) {
    $errors['deskripsi'] = "Deskripsi maksimal 1000 karakter";
  }

  if ($request['gambar_url'] !== '' && !isValidImageUrl($request['gambar_url'])) {
    $errors['gambar_url'] = "Link foto harus diawali http:// atau https:// dan maksimal 255 karakter";
  }

  $imageError = validateImage($file);
  if ($imageError !== '') {
    $errors['gambar'] = $imageError;
  }

  return $errors;
}
