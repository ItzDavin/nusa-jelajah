<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/destination-repository.php";
require_once __DIR__ . "/../../repositories/review-repository.php";
require_once __DIR__ . "/../../config/view.php";
$destination = findDestinationOrRedirect($_GET['id'] ?? 0);

$filterRating = intval($_GET['rating'] ?? 0);
$sort = ($_GET['sort'] ?? '') === 'terlama' ? 'terlama' : 'terbaru';

$summary = getReviewSummary($destination['id_destinasi']);
$reviews = getReviews($destination['id_destinasi'], $filterRating, $sort);

$success = $_SESSION['success'] ?? null;
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['success'], $_SESSION['errors'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <link rel="stylesheet" href="../../styles/typography.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($destination['nama_destinasi']) ?> - Ulasan</title>
  <link rel="stylesheet" href="../../styles/users/review.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
 
  <!-- Navbar -->
    <?php
    $activePage = 'destinasi';
    $userName = 'User';
    include '../../components/user-header.php';
    ?>
 
  <?php $activeTab = 'review'; include '../../components/user-destination-hero.php'; ?>

  <!-- Reviews Content -->
  <main class="reviews-container">
    <h2 class="section-title">Rating Dan Ulasan Pengunjung</h2>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif ?>

    <!-- Rating Summary Card -->
    <div class="summary-card">
      <div class="score-box">
        <div class="score-number"><?= $summary['total'] > 0 ? e($summary['average']) : '-' ?></div>
        <div class="stars">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <?php if ($summary['average'] >= $i): ?>
              <span>&#9733;</span>
            <?php elseif ($summary['average'] >= $i - 0.5): ?>
              <span class="half">&#9733;</span>
            <?php else: ?>
              <span style="color: #d1d5db;">&#9733;</span>
            <?php endif ?>
          <?php endfor ?>
        </div>
        <div class="total-reviews">
          <?= $summary['total'] > 0 ? 'Berdasarkan ' . number_format($summary['total'], 0, ',', '.') . ' Ulasan' : 'Belum ada ulasan' ?>
        </div>
      </div>

      <div class="bars-box">
        <?php for ($star = 5; $star >= 1; $star--): ?>
          <?php $percent = $summary['total'] > 0 ? round($summary['stars'][$star] / $summary['total'] * 100) : 0; ?>
          <div class="bar-row">
            <span class="bar-label">Bintang <?= $star ?></span>
            <div class="progress-track">
              <div class="progress-fill" style="width: <?= $percent ?>%;"></div>
            </div>
            <span class="bar-percent"><?= $percent ?>%</span>
          </div>
        <?php endfor ?>
      </div>
    </div>

    <!-- Reviews List Card -->
    <div class="reviews-list-card">
      <div class="filter-bar">
        <select class="filter-select" id="filterRating" onchange="applyFilter()">
          <option value="0">Semua Rating</option>
          <?php for ($star = 5; $star >= 1; $star--): ?>
            <option value="<?= $star ?>" <?= $filterRating === $star ? 'selected' : '' ?>>Bintang <?= $star ?></option>
          <?php endfor ?>
        </select>

        <select class="filter-select" id="filterSort" onchange="applyFilter()">
          <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
          <option value="terlama" <?= $sort === 'terlama' ? 'selected' : '' ?>>Terlama</option>
        </select>
      </div>

      <div class="review-items">
        <?php if (count($reviews) === 0): ?>
          <p style="color: #718096; padding: 10px 0;">Belum ada ulasan. Jadilah yang pertama!</p>
        <?php endif ?>

        <?php foreach ($reviews as $review): ?>
        <div class="review-item">
          <div class="reviewer-avatar">&#128100;</div>
          <div class="review-body">
            <div class="review-header">
              <span class="reviewer-name"><?= e($review['nama_user']) ?></span>
              <span class="review-time">&#9733; <?= (int) $review['rating'] ?>/5</span>
            </div>
            <p class="review-text"><?= e($review['komentar']) ?></p>
          </div>
        </div>
        <?php endforeach ?>
      </div>
    </div>

    <!-- Form tulis ulasan -->
    <div class="review-form-card">
      <h3>Tulis Ulasanmu</h3>
      <form action="../../actions/review/store.php" method="POST">
        <input type="hidden" name="id_destinasi" value="<?= (int) $destination['id_destinasi'] ?>">

        <label for="rating">Rating</label>
        <select id="rating" name="rating">
          <option value="">-- Pilih rating --</option>
          <?php for ($star = 5; $star >= 1; $star--): ?>
            <option value="<?= $star ?>" <?= (int) ($old['rating'] ?? 0) === $star ? 'selected' : '' ?>><?= str_repeat('★', $star) ?> (<?= $star ?>)</option>
          <?php endfor ?>
        </select>
        <?php if (isset($errors['rating'])): ?><p class="error-text"><?= e($errors['rating']) ?></p><?php endif ?>

        <label for="komentar">Ulasan</label>
        <textarea id="komentar" name="komentar" rows="4" placeholder="Ceritakan pengalamanmu di sini"><?= e($old['komentar'] ?? '') ?></textarea>
        <?php if (isset($errors['komentar'])): ?><p class="error-text"><?= e($errors['komentar']) ?></p><?php endif ?>

        <button type="submit" name="store">Kirim Ulasan</button>
      </form>
    </div>
  </main>

  <script>
    function applyFilter() {
      const rating = document.getElementById('filterRating').value;
      const sort = document.getElementById('filterSort').value;
      window.location.href = 'review.php?id=<?= (int) $destination['id_destinasi'] ?>&rating=' + rating + '&sort=' + sort;
    }
  </script>
 
</body>
</html>