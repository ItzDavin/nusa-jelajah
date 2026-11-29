<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../repositories/destination-repository.php";
require_once __DIR__ . "/../../repositories/review-repository.php";

requireAuth();

if (isset($_POST['store']) &&
    $_SERVER['REQUEST_METHOD'] === "POST") {
  try {
    $pdo->beginTransaction();

    $destination = findDestinationOrRedirect($_POST['id_destinasi'] ?? 0, '../../pages/users/all.php');
    $reviewUrl = '../../pages/users/review.php?id=' . $destination['id_destinasi'];

    $request = [
      'rating' => intval($_POST['rating'] ?? 0),
      'komentar' => trim(htmlspecialchars($_POST['komentar'] ?? '')),
    ];

    $errors = [];

    if ($request['rating'] < 1 || $request['rating'] > 5) {
      $errors['rating'] = "Pilih rating 1 sampai 5";
    }

    if ($request['komentar'] === '') {
      $errors['komentar'] = "Ulasan wajib diisi";
    } elseif (mb_strlen($request['komentar']) > 500) {
      $errors['komentar'] = "Ulasan maksimal 500 karakter";
    }

    if (count($errors) > 0) {
      $_SESSION['errors'] = $errors;
      $_SESSION['old'] = $request;

      header('Location: ' . $reviewUrl);
      exit;
    }

    $result = saveReview(
      getAuthUser()['id'],
      $destination['id_destinasi'],
      $request['rating'],
      $request['komentar']
    );

    $pdo->commit();

    $_SESSION['success'] = $result === 'updated'
      ? "Ulasanmu berhasil diperbarui"
      : "Terima kasih, ulasanmu berhasil dikirim";

    header('Location: ' . $reviewUrl);
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}

header('Location: ../../pages/users/all.php');
exit;
