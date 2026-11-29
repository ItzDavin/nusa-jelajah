<?php
require_once __DIR__ . "/../config/database.php";

// $rating = 0 berarti semua rating. $sort: 'terbaru' | 'terlama'
function getReviews($destinationId, $rating = 0, $sort = 'terbaru')
{
  global $pdo;

  $order = $sort === 'terlama' ? 'asc' : 'desc';
  $filter = $rating > 0 ? "and r.rating = :rating" : "";

  $query = "select r.id_review, r.rating, r.komentar, u.nama_user
            from tb_review r
            join tb_user u on u.id_user = r.id_user
            where r.id_destinasi = :id $filter
            order by r.id_review $order";
  $stmt = $pdo->prepare($query);
  $stmt->bindValue(':id', intval($destinationId), PDO::PARAM_INT);
  if ($rating > 0) {
    $stmt->bindValue(':rating', intval($rating), PDO::PARAM_INT);
  }
  $stmt->execute();

  return $stmt->fetchAll();
}

// Total ulasan, rata-rata, dan jumlah per bintang (1-5)
function getReviewSummary($destinationId)
{
  global $pdo;

  $query = "select rating, count(id_review) as total
            from tb_review
            where id_destinasi = :id and rating is not null
            group by rating";
  $stmt = $pdo->prepare($query);
  $stmt->execute(['id' => intval($destinationId)]);

  $stars = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
  $total = 0;
  $sum = 0;

  foreach ($stmt->fetchAll() as $row) {
    $stars[(int) $row['rating']] = (int) $row['total'];
    $total += (int) $row['total'];
    $sum += (int) $row['rating'] * (int) $row['total'];
  }

  return [
    'total' => $total,
    'average' => $total > 0 ? round($sum / $total, 1) : 0,
    'stars' => $stars
  ];
}

// Satu user hanya punya satu ulasan per destinasi: kalau sudah ada, diperbarui.
// Mengembalikan 'created' atau 'updated'.
function saveReview($userId, $destinationId, $rating, $comment)
{
  global $pdo;

  $stmt = $pdo->prepare("select id_review from tb_review where id_user = :user and id_destinasi = :destinasi");
  $stmt->execute(['user' => $userId, 'destinasi' => $destinationId]);
  $existingId = $stmt->fetchColumn();

  if ($existingId) {
    $stmt = $pdo->prepare("update tb_review set rating = :rating, komentar = :komentar where id_review = :id");
    $stmt->execute(['rating' => $rating, 'komentar' => $comment, 'id' => $existingId]);

    return 'updated';
  }

  $stmt = $pdo->prepare("insert into tb_review (id_user, id_destinasi, rating, komentar)
                         values (:user, :destinasi, :rating, :komentar)");
  $stmt->execute([
    'user' => $userId,
    'destinasi' => $destinationId,
    'rating' => $rating,
    'komentar' => $comment
  ]);

  return 'created';
}
