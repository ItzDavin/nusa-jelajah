<?php
// Halaman lama (duplikat overview dengan foto lokal yang tidak ada). Dialihkan ke overview.
$id = trim($_GET['id'] ?? '');

header('Location: overview.php' . ($id !== '' ? '?id=' . urlencode($id) : ''));
exit;
