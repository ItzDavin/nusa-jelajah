NUSA JELAJAH

Dibuat oleh: 
Davin Johasna Cung
Evin Fadilah Pratama
Gleen Louis Wijaya


DESKRIPSI APLIKASI

Nusa Jelajah adalah website wisata Indonesia berbasis PHP Native dan MySQL. Pengguna dapat menjelajahi destinasi wisata, melihat paket tur, memesan perjalanan, menulis ulasan, dan merencanakan liburan. Admin mengelola destinasi, paket, dan pengguna lewat panel admin.

Aplikasi ini dibuat untuk memudahkan wisatawan menemukan destinasi (pantai, gunung, danau, budaya, dan alam), membandingkan paket tur, lalu memesannya secara online.

Aplikasi memiliki tiga jenis pengguna:
- Tamu (belum login): melihat landing page, tour package, about us, dan contact us, serta register dan login.
- User: menjelajahi destinasi, booking, memberi ulasan, membuat rencana perjalanan, dan mengelola profil.
- Admin: mengelola dashboard, destinasi, paket, dan user.


FITUR UTAMA

Autentikasi dan otorisasi:
- Register dengan validasi (nama, email unik, password minimal 8 karakter, konfirmasi password, persetujuan syarat dan ketentuan).
- Login dan logout berbasis session, dengan password yang di-hash.
- Akun yang di-ban tidak bisa login.
- Middleware penjaga halaman berdasarkan login dan role.
- Halaman 403 (Akses Ditolak) untuk user yang membuka halaman admin.

Fitur user:
- Beranda dengan destinasi populer dan rekomendasi.
- Daftar destinasi dengan pencarian dan filter kategori (Budaya, Gunung, Pantai, Danau, Alam).
- Detail destinasi: overview, galeri foto, lokasi dengan Google Maps, dan ulasan.
- Ulasan dan rating destinasi, dengan ringkasan rating, filter, dan pengurutan.
- Paket wisata per kategori dan durasi.
- Booking: pilih tanggal berangkat, jumlah hari, dan jumlah orang. Total harga dihitung di server.
- Alat rencana perjalanan: Itinerary Generator dan Budget Calculator.
- Profil dan Edit Profil (nama depan, nama belakang, dan About You).
- Halaman Notifikasi, Appearance, About Us, dan Contact Us.

Fitur admin:
- Dashboard berisi ringkasan total destinasi, kategori, paket, dan user, serta destinasi terbaru.
- Tambah, ubah, dan hapus destinasi, dengan upload foto, penanda populer dan rekomendasi, serta pagination.
- Tambah, ubah, dan hapus paket wisata, dengan upload foto dan pagination.
- Kelola user: ubah data, role, dan status, serta ban dan unban user.
- Destinasi atau paket yang masih dipakai booking atau review tidak bisa dihapus.


TEKNOLOGI

- Bahasa: PHP Native (tanpa framework)
- Database: MySQL, diakses lewat PDO dan prepared statement
- Frontend: HTML, CSS, dan JavaScript
- Font: Poppins untuk heading dan Inter untuk teks
- Server: server bawaan PHP, atau Laragon / XAMPP


STRUKTUR FOLDER

index.php : landing page
actions : proses form (validasi, query, redirect), berisi admin, auth, booking, profile, review
components : potongan tampilan seperti header, footer, sidebar, dan kartu
config : koneksi database
database : file SQL tambahan
images : gambar dan folder upload
middleware : penjaga halaman (login dan role)
pages : tampilan, berisi admins, users, errors
repositories : query SELECT
styles : file CSS
validations : aturan validasi input

Pola yang dipakai: page menampilkan, action memproses, repository mengambil data, validation memeriksa input, dan middleware menjaga akses.


DATABASE

Nama database: db_nusajelajah

Tabel yang dipakai:
- tb_user: akun pengguna (role admin atau user, status aktif atau banned)
- tb_kategori: kategori destinasi
- tb_destinasi: data destinasi wisata
- tb_paket: data paket tur
- tb_booking: pemesanan oleh user
- tb_review: ulasan dan rating destinasi


Server harus dijalankan dari folder project karena alamat halaman diawali /pages/.

Akun contoh:
- Admin: admin@nusajelajah.id, password admin123
- User: thedavin69@gmail.com, password 12345678


KEAMANAN

- Prepared statement PDO untuk semua query yang memakai input, untuk mencegah SQL injection.
- Password di-hash dengan bcrypt.
- Input dibersihkan dengan htmlspecialchars untuk mencegah XSS.
- Validasi dilakukan di server, bukan hanya di browser.
- Middleware dipasang di page dan action, jadi request langsung ke action tetap ditolak.
- Transaksi database (beginTransaction, commit, rollBack) pada proses simpan, ubah, dan hapus.
- Role tidak diambil dari form, dan user hanya bisa mengubah profilnya sendiri.
- Upload foto dibatasi tipe (JPG, PNG, WEBP) dan ukuran (maksimal 2 MB).

Note: Kami Jarang menggunakan Gitclone karena menurut saya ribet dan filenya sering nabrak jadi kami sering kerjanya lewat chat teams bukti ada di folder bukti