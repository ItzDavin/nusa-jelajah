<?php
require_once __DIR__ . "/../config/database.php";

function getDestinations($page = 1, $perPage = 5)
{
  global $pdo;

  $offset = ($page - 1) * $perPage;

  $query = "select d.*, k.nama_kategori
            from tb_destinasi d
            join tb_kategori k on k.id_kategori = d.id_kategori
            order by d.id_destinasi desc
            limit :limit offset :offset";
  $stmt = $pdo->prepare($query);
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();

  return $stmt->fetchAll();
}

function countDestinations()
{
  global $pdo;

  $query = "select count(id_destinasi) from tb_destinasi";
  $stmt = $pdo->prepare($query);
  $stmt->execute();

  return $stmt->fetchColumn();
}

function getDestination($id)
{
  global $pdo;

  $query = "select * from tb_destinasi where id_destinasi = :id";
  $stmt = $pdo->prepare($query);
  $stmt->execute(['id' => intval($id)]);

  $destination = $stmt->fetch();
  if (!$destination) {
    header("Location: /pages/admins/destinations.php");
    exit;
  }

  return $destination;
}

/* ---------- Dipakai halaman user ---------- */

// Satu destinasi lengkap dengan nama kategori. null jika tidak ada.
function findDestination($id)
{
  global $pdo;

  $query = "select d.*, k.nama_kategori
            from tb_destinasi d
            join tb_kategori k on k.id_kategori = d.id_kategori
            where d.id_destinasi = :id";
  $stmt = $pdo->prepare($query);
  $stmt->execute(['id' => intval($id)]);

  return $stmt->fetch() ?: null;
}

function findDestinationOrRedirect($id, $redirectTo = 'all.php')
{
  $destination = findDestination($id);

  if (!$destination) {
    header("Location: " . $redirectTo);
    exit;
  }

  return $destination;
}

// Semua destinasi, bisa dicari dengan kata kunci dan/atau dibatasi nama kategori
function getDestinationList($keyword = '', $categoryName = '')
{
  global $pdo;

  $conditions = [];
  $params = [];

  if ($keyword !== '') {
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $keyword) . '%';
    $conditions[] = "(d.nama_destinasi like :kw1 or d.lokasi like :kw2)";
    $params['kw1'] = $like;
    $params['kw2'] = $like;
  }

  if ($categoryName !== '') {
    $conditions[] = "k.nama_kategori = :kategori";
    $params['kategori'] = $categoryName;
  }

  $where = count($conditions) > 0 ? "where " . implode(" and ", $conditions) : "";

  $query = "select d.*, k.nama_kategori
            from tb_destinasi d
            join tb_kategori k on k.id_kategori = d.id_kategori
            $where
            order by d.rating desc, d.id_destinasi";
  $stmt = $pdo->prepare($query);
  $stmt->execute($params);

  return $stmt->fetchAll();
}

// Untuk beranda. $flag: 'is_populer' | 'is_rekomendasi' | '' (terbaru).
// $excludeIds: id yang sudah tampil di bagian lain supaya tidak dobel.
function getFeaturedDestinations($flag = '', $limit = 3, $excludeIds = [])
{
  global $pdo;

  $order = in_array($flag, ['is_populer', 'is_rekomendasi'], true)
    ? "d.$flag desc, d.rating desc, d.id_destinasi"
    : "d.id_destinasi desc";

  $where = "";
  if (count($excludeIds) > 0) {
    $where = "where d.id_destinasi not in (" . implode(',', array_map('intval', $excludeIds)) . ")";
  }

  $query = "select d.*, k.nama_kategori
            from tb_destinasi d
            join tb_kategori k on k.id_kategori = d.id_kategori
            $where
            order by $order
            limit :limit";
  $stmt = $pdo->prepare($query);
  $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
  $stmt->execute();

  return $stmt->fetchAll();
}
