<?php
// Fungsi bantu tampilan: escape, format rupiah, dan foto dari folder images/

function e($value): string
{
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8', false);
}

function formatRupiah($amount): string
{
  return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

// Potong deskripsi untuk kartu
function excerpt($text, $length = 75): string
{
  $text = trim(html_entity_decode((string) $text));

  if ($text === '') {
    return 'Belum ada deskripsi.';
  }

  return mb_strlen($text) > $length ? mb_substr($text, 0, $length) . '...' : $text;
}

function isImageUrl($value): bool
{
  return is_string($value) && preg_match('#^https?://#i', $value) === 1;
}

/* ---------- Foto (semua dari folder images/, tanpa foto random dari internet) ---------- */

// Folder foto per kategori (id_kategori => folder di images/)
const CATEGORY_FOLDERS = [
  1 => 'cultures',   // Budaya
  2 => 'mountains',  // Gunung
  3 => 'beaches',    // Pantai
  4 => 'lakes',      // Danau
  5 => 'natures',    // Alam
];

// Foto cadangan kalau destinasi baru belum punya foto
const FALLBACK_IMAGE = 'images/index/island.png';

// Nama destinasi (huruf kecil) => foto di folder images/
const DESTINATION_IMAGES = [
  // Budaya
  'desa adat ratenggaro'       => ['cultures/ratenggaro.png'],
  'istana tirta gangga'        => ['cultures/gangga.png'],
  'museum ullen sentalu'       => ['cultures/sentalu.png'],
  'desa penglipuran'           => ['cultures/penglipuran.png'],
  'taman mini indonesia indah' => ['cultures/indah.png'],
  // Gunung
  'gunung bromo'               => ['mountains/bromo.png'],
  'gunung krakatau'            => ['mountains/krakatau.png'],
  'gunung rinjani'             => ['mountains/rinjani.png'],
  'gunung jayawijaya'          => ['mountains/jayawijaya.png'],
  'gunung semeru'              => ['mountains/semeru.png'],
  'gunung kerinci'             => ['mountains/kerinci.png'],
  // Pantai
  'komodo national park'       => ['beaches/komodo.png'],
  'pulau belitung'             => ['beaches/belitung.png'],
  'bunaken'                    => ['beaches/bunaken.png'],
  'pantai batu panjang'        => ['beaches/batu-panjang.png'],
  'pink beach'                 => ['beaches/pink.png'],
  'pantai nihiwatu'            => ['beaches/nihiwatu.png'],
  // Danau
  'danau toba'                 => ['lakes/toba.png'],
  'the twin lake'              => ['lakes/twin.png'],
  'danau talang'               => ['lakes/talang.png'],
  'danau laguna'               => ['lakes/laguna.png'],
  // Alam
  'pulau weh'                  => ['natures/weh.png'],
  'pulau komodo'               => ['natures/komodo.png'],
  'mentawai'                   => ['natures/mentawai.png'],
  'wae rebo'                   => ['natures/wae.png'],
  // Destinasi tambahan (database/tambahan_destinasi.sql)
  'raja ampat'                 => ['all/raja.png'],
  'karimunjawa'                => ['all/karimunjawa.png'],
  'pulau sugi'                 => ['all/sugi.png'],
  'bali'                       => ['all/bali.png'],
  'putri island tropical'      => ['all/putri.png', 'overview/gambar1.png', 'overview/gambar2.png', 'overview/putri.png', 'galery/kolam.png'],
];

// Foto tambahan dari internet (opsional). Tempel link gambar di sini, per destinasi.
// Dipakai di kartu foto halaman Overview dan di Galeri. Kosong = hanya foto lokal.
// Cara ambil link: di Google Images klik gambar -> klik kanan -> "Copy image address".
// Contoh:
//   'gunung bromo' => ['https://contoh.com/foto-bromo.jpg'],
const DESTINATION_EXTRA_URLS = [
  'gunung bromo' => [],
];

// Foto paket (kolom gambar di tb_paket, mis. Picture1.png) ada di images/package/
function imageFileExists(string $relativePath): bool
{
  return is_file(__DIR__ . '/../images/' . $relativePath);
}

// Lokasi folder images/ dilihat dari halaman di pages/users atau pages/admins
function imagePath(string $relativePath): string
{
  return '../../images/' . implode('/', array_map('rawurlencode', explode('/', $relativePath)));
}

// Foto cadangan lokal untuk atribut onerror pada <img>.
// Parameter dibiarkan supaya pemanggilan lama tetap jalan, tapi tidak dipakai lagi.
function photoOnError(int $seed = 0, int $width = 0, int $height = 0, string $fallback = ''): string
{
  $url = $fallback !== '' ? $fallback : '../../' . FALLBACK_IMAGE;

  return "onerror=\"this.onerror=null;this.src='" . e($url) . "'\"";
}

// Lokasi foto upload dilihat dari halaman di pages/users atau pages/admins
function uploadedImageSrc($gambar, string $folder): string
{
  if (isImageUrl($gambar)) {
    return $gambar;
  }

  return "../../images/uploads/{$folder}/" . rawurlencode(basename((string) $gambar));
}

// Semua foto sebuah destinasi (foto utama di urutan pertama, tanpa duplikat).
// Urutan foto utama: link dari database -> file upload -> foto di folder images/
function destinationImages(array $destination): array
{
  $photos = [];
  $gambar = $destination['gambar'] ?? '';

  if (isImageUrl($gambar)) {
    $photos[] = $gambar;
  } elseif ($gambar && is_file(__DIR__ . '/../images/uploads/destinations/' . basename($gambar))) {
    $photos[] = uploadedImageSrc($gambar, 'destinations');
  }

  // 1) Nama file di kolom gambar dicocokkan dengan folder kategorinya
  //    (penting karena nama file bisa sama di kategori berbeda, mis. komodo.png)
  if (!$photos && $gambar) {
    $folder = CATEGORY_FOLDERS[(int) ($destination['id_kategori'] ?? 0)] ?? null;
    $file = $folder ? $folder . '/' . basename($gambar) : null;

    if ($file && imageFileExists($file)) {
      $photos[] = imagePath($file);
    }
  }

  // 2) Kolom gambar kosong: cari lewat nama destinasi
  if (!$photos) {
    $name = mb_strtolower(trim(html_entity_decode($destination['nama_destinasi'] ?? '')));

    foreach (DESTINATION_IMAGES[$name] ?? [] as $file) {
      if (imageFileExists($file)) {
        $photos[] = imagePath($file);
      }
    }
  }

  if (!$photos) {
    $photos[] = '../../' . FALLBACK_IMAGE;
  }

  // Tambahkan foto dari link internet (kalau ada) setelah foto lokal
  $name = mb_strtolower(trim(html_entity_decode($destination['nama_destinasi'] ?? '')));
  foreach (DESTINATION_EXTRA_URLS[$name] ?? [] as $url) {
    if (isImageUrl($url)) {
      $photos[] = $url;
    }
  }

  return array_values(array_unique($photos));
}

// Foto destinasi. $index 0 = foto utama, 1 dst = foto tambahan.
// Kalau foto tambahan tidak ada, dipakai foto utama.
// $width dan $height tidak dipakai lagi (dibiarkan agar pemanggilan lama tetap jalan).
function destinationImage(array $destination, int $index = 0, int $width = 800, int $height = 600): string
{
  $photos = destinationImages($destination);

  return $photos[$index] ?? $photos[0];
}

// Foto paket: link dari database -> file upload -> images/package/ -> foto cadangan
function packageImage(array $package, int $width = 800, int $height = 600): string
{
  $gambar = $package['gambar'] ?? '';

  if (isImageUrl($gambar)) {
    return $gambar;
  }

  if ($gambar && is_file(__DIR__ . '/../images/uploads/packages/' . basename($gambar))) {
    return uploadedImageSrc($gambar, 'packages');
  }

  if ($gambar && imageFileExists('package/' . basename($gambar))) {
    return imagePath('package/' . basename($gambar));
  }

  return '../../' . FALLBACK_IMAGE;
}
