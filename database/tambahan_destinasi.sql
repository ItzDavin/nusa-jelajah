-- Tambahan data untuk db_nusajelajah
-- Destinasi yang sebelumnya hanya ada di halaman statis (Putri Island, Raja Ampat, Bali,
-- Pulau Sugi, Karimunjawa) dimasukkan ke database supaya punya halaman detail sendiri.
-- Aman dijalankan lebih dari sekali (tidak membuat data ganda).
-- Harga di bawah hanya contoh, silakan ubah lewat panel admin (Kelola Destinasi).
-- Kolom gambar dikosongkan: foto diambil otomatis dari folder images/ sesuai nama destinasi (lihat config/view.php), atau isi dengan link foto lewat admin.

INSERT INTO `tb_destinasi` (`id_kategori`, `nama_destinasi`, `lokasi`, `deskripsi`, `harga`, `rating`, `gambar`, `is_populer`, `is_rekomendasi`)
SELECT 5, 'Raja Ampat', 'Papua Barat Daya', 'Surga bawah laut dengan air sebening kaca dan pulau-pulau karst yang menakjubkan. Rumah bagi ribuan jenis ikan dan terumbu karang terbaik di dunia.', 3500000.00, 4.7, NULL, 1, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tb_destinasi` WHERE `nama_destinasi` = 'Raja Ampat');

INSERT INTO `tb_destinasi` (`id_kategori`, `nama_destinasi`, `lokasi`, `deskripsi`, `harga`, `rating`, `gambar`, `is_populer`, `is_rekomendasi`)
SELECT 3, 'Karimunjawa', 'Jepara, Jawa Tengah', 'Kepulauan dengan laut turquoise dan pasir putih yang halus. Snorkeling dan diving di sini seru banget, dengan banyak pulau kecil yang bisa dikunjungi dalam sehari.', 1500000.00, 4.7, NULL, 0, 1
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tb_destinasi` WHERE `nama_destinasi` = 'Karimunjawa');

INSERT INTO `tb_destinasi` (`id_kategori`, `nama_destinasi`, `lokasi`, `deskripsi`, `harga`, `rating`, `gambar`, `is_populer`, `is_rekomendasi`)
SELECT 3, 'Pulau Sugi', 'Kepulauan Riau', 'Pulau tersembunyi dengan pantai yang sepi dan pemandangan yang masih alami, cocok untuk melepas penat dari keramaian kota.', 600000.00, 4.6, NULL, 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tb_destinasi` WHERE `nama_destinasi` = 'Pulau Sugi');

INSERT INTO `tb_destinasi` (`id_kategori`, `nama_destinasi`, `lokasi`, `deskripsi`, `harga`, `rating`, `gambar`, `is_populer`, `is_rekomendasi`)
SELECT 1, 'Bali', 'Bali', 'Pulau Dewata yang selalu punya cerita. Pantai, pura, sawah hijau, dan sunset yang bikin betah berlama-lama.', 800000.00, 4.7, NULL, 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tb_destinasi` WHERE `nama_destinasi` = 'Bali');

INSERT INTO `tb_destinasi` (`id_kategori`, `nama_destinasi`, `lokasi`, `deskripsi`, `harga`, `rating`, `gambar`, `is_populer`, `is_rekomendasi`)
SELECT 3, 'Putri Island Tropical', 'Kepulauan Seribu, DKI Jakarta', 'Putri Island Resort merupakan destinasi wisata bahari yang menawarkan keindahan alam laut, pantai yang memukau, serta suasana yang tenang dan menyegarkan. Pengunjung dapat menikmati pemandangan laut yang jernih, menjelajahi keindahan bawah laut, serta melakukan berbagai aktivitas menarik seperti snorkeling dan bersantai bersama keluarga atau teman. Dengan pesona alamnya yang menawan, Putri Island Resort menjadi pilihan yang tepat bagi wisatawan yang ingin menikmati liburan yang menyenangkan dan berkesan.', 500000.00, 4.6, NULL, 0, 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tb_destinasi` WHERE `nama_destinasi` = 'Putri Island Tropical');

-- Bagian "Rekomendasi" di beranda
UPDATE `tb_destinasi` SET `is_rekomendasi` = 1 WHERE `nama_destinasi` = 'Komodo National Park';
