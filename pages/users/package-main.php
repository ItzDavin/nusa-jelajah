<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/package-repository.php";
require_once __DIR__ . "/../../config/view.php";
$packages = getPackageList();
$userName = 'User';
$activePage = 'paket';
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


    <!-- NAVBAR -->
    <?php include '../../components/user-header.php'; ?>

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
        </div>
    </div>

    <div class="title">
        <h3>Rekomendasi Paket</h3>
        <a href="package-main.php">Lihat Semua</a>
    </div>

    <?php include '../../components/user-package-cards.php'; ?>

    <?php include '../../components/user-footer.php'; ?>

</body>
</html>