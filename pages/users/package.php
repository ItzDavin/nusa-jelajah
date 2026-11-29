<?php
require_once __DIR__ . "/../../repositories/package-repository.php";
require_once __DIR__ . "/../../config/view.php";
$packages = getPackageList();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="stylesheet" href="../../styles/typography.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaJelajah - package</title>
    <link rel="stylesheet" href="../../styles/users/package.css">
    <link rel="stylesheet" href="../../styles/users/footer.css">
</head>

<body>

    <div class="header">
        <div class="left">
            <a href="login.php"><button id="login">Login</button></a>
        </div>

        <div class="right">
            <ul>
                <li><a href="../../index.php">Home</a></li>
                <li><a href="package.php" class="active">Tour Package</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>
    </div>

    <div class="title">
        <h3>Rekomendasi Paket</h3>
    </div>

    <?php include '../../components/user-package-cards.php'; ?>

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
            <div class="left-text">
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
        <div class="footer-right">
            <p>Support@nusajelajah.id</p>
            <p>+62 895 3355 93100</p>
            <p>Jl. Danau Sentarum Gg. <br>Haji Rademan Pontianak/ <br>Kalimatan Barat</p>
            <p>Ikuti Perkembangan Kami</p>
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Masukan Email">
            </div>
        </div>
    </footer>

</body>
</html>