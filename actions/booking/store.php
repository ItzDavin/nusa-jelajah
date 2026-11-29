<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../repositories/destination-repository.php";

// Dipanggil lewat fetch() dari halaman booking, jawabannya JSON
header('Content-Type: application/json');

function respond($ok, $message = '', $extra = [])
{
  echo json_encode(array_merge(['ok' => $ok, 'message' => $message], $extra));
  exit;
}

if (!isLoggedIn()) {
  http_response_code(401);
  respond(false, "Silakan login dulu");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  respond(false, "Metode tidak diizinkan");
}

$destination = findDestination($_POST['id_destinasi'] ?? 0);
$days = intval($_POST['jumlah_hari'] ?? 0);
$persons = intval($_POST['jumlah_orang'] ?? 0);
$dateText = trim($_POST['tgl_berangkat'] ?? '');

$date = DateTime::createFromFormat('Y-m-d', $dateText);
$validDate = $date && $date->format('Y-m-d') === $dateText;

if (!$destination) {
  respond(false, "Destinasi tidak ditemukan");
}

if (!$validDate || $dateText < date('Y-m-d')) {
  respond(false, "Tanggal berangkat tidak valid atau sudah lewat");
}

if ($days < 1 || $days > 30) {
  respond(false, "Jumlah hari harus 1 sampai 30");
}

if ($persons < 1 || $persons > 100) {
  respond(false, "Jumlah orang harus 1 sampai 100");
}

// Total dihitung di server, bukan dipercaya dari browser
$total = $destination['harga'] * $days * $persons;

if ($total > 9999999999.99) {
  respond(false, "Total harga terlalu besar");
}

try {
  $pdo->beginTransaction();

  $query = "insert into tb_booking
              (id_user, id_paket, id_destinasi, tgl_berangkat, jumlah_orang, total_harga)
            values
              (:id_user, null, :id_destinasi, :tgl_berangkat, :jumlah_orang, :total_harga)";
  $stmt = $pdo->prepare($query);
  $stmt->execute([
    'id_user' => getAuthUser()['id'],
    'id_destinasi' => $destination['id_destinasi'],
    'tgl_berangkat' => $dateText,
    'jumlah_orang' => $persons,
    'total_harga' => $total
  ]);

  $pdo->commit();

  respond(true, "Booking berhasil", ['total' => $total]);
} catch (PDOException $e) {
  $pdo->rollBack();
  http_response_code(500);
  respond(false, "Booking gagal disimpan");
}
