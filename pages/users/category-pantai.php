<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/destination-repository.php";
require_once __DIR__ . "/../../config/view.php";
$destinations = getDestinationList('', 'Pantai');
$userName = 'User';
$activePage = 'kategori';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="stylesheet" href="../../styles/typography.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaJelajah - Home</title>

    <link rel="stylesheet" href="../../styles/users/category-pantai.css">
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

            <div class="category">
                <a href="category-pantai.php" style="background-color: #A7F3D0;" >PANTAI</a>
                <a href="category-gunung.php">GUNUNG</a>
                <a href="category-danau.php">DANAU</a>
                <a href="category-budaya.php">BUDAYA</a>
                <a href="category-alam.php">ALAM</a>
            </div>
        </div>
    </div>

    <div class="title">
        <h3>Destinasi Pantai</h3>
        <a href="home.php">Back</a>
    </div>

    <?php include '../../components/user-destination-cards.php'; ?>

    <?php include '../../components/user-footer.php'; ?>

</body>
</html>