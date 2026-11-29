<?php
// Foto bersifat opsional. Mengembalikan pesan error, atau '' jika valid / tidak diunggah.
function validateImage($file)
{
  if ($file['error'] === UPLOAD_ERR_NO_FILE) {
    return '';
  }

  if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2097152) {
    return "Foto gagal diunggah atau lebih dari 2 MB";
  }

  $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
    return "Foto harus berformat JPG, PNG, atau WEBP";
  }

  return '';
}

// Link foto dari web (opsional): harus http/https dan maksimal 255 karakter
function isValidImageUrl($url)
{
  return strlen($url) <= 255
    && preg_match('#^https?://#i', $url) === 1
    && filter_var($url, FILTER_VALIDATE_URL) !== false;
}
