<?php
require_once __DIR__ . "/../repositories/category-repository.php";
require_once __DIR__ . "/image-validation.php";

function getDestinationRequest($request)
{
  return [
    'id' => trim(htmlspecialchars($request['id'] ?? '')),
    'id_kategori' => trim(htmlspecialchars($request['id_kategori'] ?? '')),
    'nama_destinasi' => trim(htmlspecialchars($request['nama_destinasi'] ?? '')),
    'lokasi' => trim(htmlspecialchars($request['lokasi'] ?? '')),
    'deskripsi' => trim(htmlspecialchars($request['deskripsi'] ?? '')),
    'harga' => trim(htmlspecialchars($request['harga'] ?? '')),
    'rating' => trim(htmlspecialchars($request['rating'] ?? '')),
    'is_populer' => isset($request['is_populer']) ? 1 : 0,
    'is_rekomendasi' => isset($request['is_rekomendasi']) ? 1 : 0,
    'gambar_url' => trim($request['gambar_url'] ?? ''),
  ];
}

function validateDestination($request, $file)
{
  $errors = [];

  if ($request['nama_destinasi'] === '') {
    $errors['nama_destinasi'] = "Nama destinasi wajib diisi";
  } elseif (mb_strlen($request['nama_destinasi']) > 100) {
    $errors['nama_destinasi'] = "Nama destinasi maksimal 100 karakter";
  }

  if ($request['id_kategori'] === '') {
    $errors['id_kategori'] = "Kategori wajib dipilih";
  } elseif (!ctype_digit($request['id_kategori']) || !isCategoryExists($request['id_kategori'])) {
    $errors['id_kategori'] = "Kategori tidak valid";
  }

  if ($request['lokasi'] === '') {
    $errors['lokasi'] = "Lokasi wajib diisi";
  } elseif (mb_strlen($request['lokasi']) > 100) {
    $errors['lokasi'] = "Lokasi maksimal 100 karakter";
  }

  if ($request['harga'] === '') {
    $errors['harga'] = "Harga wajib diisi";
  } elseif (!is_numeric($request['harga']) || $request['harga'] < 0) {
    $errors['harga'] = "Harga harus berupa angka 0 atau lebih";
  } elseif ($request['harga'] > 9999999999) {
    $errors['harga'] = "Harga terlalu besar";
  }

  if ($request['rating'] === '') {
    $errors['rating'] = "Rating wajib diisi";
  } elseif (!is_numeric($request['rating']) || $request['rating'] < 0 || $request['rating'] > 5) {
    $errors['rating'] = "Rating harus berupa angka 0 sampai 5";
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
