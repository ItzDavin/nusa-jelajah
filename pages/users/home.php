<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/destination-repository.php";
require_once __DIR__ . "/../../config/view.php";

// Tiga bagian beranda: tiap destinasi hanya tampil sekali
$popular = getFeaturedDestinations('is_populer', 3);
$shownIds = array_column($popular, 'id_destinasi');
$nearby = getFeaturedDestinations('', 3, $shownIds);
$shownIds = array_merge($shownIds, array_column($nearby, 'id_destinasi'));
$recommended = getFeaturedDestinations('is_rekomendasi', 3, $shownIds);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="stylesheet" href="../../styles/typography.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaJelajah - Home</title>

    <link rel="stylesheet" href="../../styles/users/home.css">
</head>

    <?php
    $activePage = 'home';
    $userName = 'User';
    include '../../components/user-header.php';
    ?>

    <div class="banner">
        <p class="subtitle">Jelajahi keindahan indonesia</p>
        <h2>Temukan Destinasi Impianmu</h2>
        <p class="desc">
            Dari pantai ekstosis hingga yang menakjubkan<br>
            temukan berbagai destinasi wisata terbaik di seluruh indonesia
        </p>

        <div class="search-and-category">
            <div class="search-box">
                <span class="search-icon">
                    🔍
                </span>
                <input type="text" name="q" placeholder="CARI DESTINASI" value="<?= e('') ?>" onkeydown="if (event.key === 'Enter') { window.location.href = 'all.php?q=' + encodeURIComponent(this.value.trim()); }">
            </div>

            <div class="category">
                <a href="category-pantai.php">PANTAI</a>
                <a href="category-gunung.php">GUNUNG</a>
                <a href="category-danau.php">DANAU</a>
                <a href="category-budaya.php">BUDAYA</a>
                <a href="category-alam.php">ALAM</a>
            </div>
        </div>
    </div>

    <div class="title">
        <h3>Destinasi Populer</h3>
        <a href="all.php">Lihat Semua</a>
    </div>

    <?php $destinations = $popular; include '../../components/user-destination-cards.php'; ?>

    <div class="title">
        <h3>Destinasi Sekitar</h3>
        <a href="all.php">Lihat Semua</a>
    </div>

    <?php $destinations = $nearby; include '../../components/user-destination-cards.php'; ?>

    <div class="title">
        <h3>Rekomendasi</h3>
        <a href="all.php">Lihat Semua</a>
    </div>

    <?php $destinations = $recommended; include '../../components/user-destination-cards.php'; ?>

    <footer>
        <div class="left">
            <div class="logo-footer">
                <img src="../../images/footer/logo.jpg" alt="">
            </div>
            <div class="social">
                <img src="../../images/footer/youtube.png" alt="">
                <img src="../../images/footer/twitter.png" alt="">
                <img src="../../images/footer/tiktok.png" alt="">
                <img src="../../images/footer/instagram.png" alt="">
            </div>
            <div class="left-text" style="margin-left: 50px; color: white;">
                <p>2026 NusaJelajah. Semua hak dilindungi.</p>
            </div>
        </div>
        <div class="middle">
            <a href="">Bantuan</a>
            <a href="">FAQ</a>
            <a href="">Panduan</a>
            <a href="">Kebijakan Privasi</a>
            <a href="">Syarat dan Ketentuan</a>
            <a href="">Hubungi Kami</a>
        </div>
        <div class="right">
            <p>Support@nusajelajah.id</p>
            <p>+62 895 3355 93100</p>
            <p>Jl. Danau Sentarum Gg. <br>Haji Rademan Pontianak/ <br>Kalimatan Barat</p>
            <p>Ikuti Perkembangan Kami</p>
            <div class="search-box">
                <span class="search-icon">
                    🔍
                </span>
                <input type="text" placeholder="Masukan Email">
            </div>
        </div>
    </footer>

</body>
</html>