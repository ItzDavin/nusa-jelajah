<?php
require_once __DIR__ . "/middleware/auth.php";

$loggedIn = isLoggedIn();
$isAdmin = hasRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="styles/typography.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indonesia Tourism</title>
    <link rel="stylesheet" href="styles/index.css">
</head>
<body>

    <div class="header">
        <div class="header-left">
            <?php if ($loggedIn): ?>
                <a href="<?= $isAdmin ? 'pages/admins/dashboard.php' : 'pages/users/home.php' ?>"><button id="login"><?= $isAdmin ? 'Dashboard' : 'Beranda' ?></button></a>
            <?php else: ?>
                <a href="pages/users/login.php"><button id="login">Login</button></a>
            <?php endif ?>
        </div>

        <div class="header-right">
            <ul>
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="pages/users/package.php">Tour Package</a></li>
                <li><a href="pages/users/about.php">About Us</a></li>
                <li><a href="pages/users/contact.php">Contact Us</a></li>
            </ul>
        </div>
    </div>

    <div class="main">
        <h1>Let's Tour The Wonder <br> Of Indonesia</h1>
        <a href="pages/users/login.php"><button class="green-btn">LET'S EXPLORE</button></a>

        <div class="white-boxes">
            <div class="white-box">
                <h3>Destinasi Menarik</h3>
                <p>Temukan tempat wisata terbaik di Indonesia, dari pantai sampai pegunungan.</p>
            </div>
            <div class="white-box">
                <h3>Rencanakan Perjalanan</h3>
                <p>Atur perjalananmu dengan mudah, tentukan destinasi dan budget.</p>
            </div>
            <div class="white-box">
                <h3>Pengalaman Lokal</h3>
                <p>Nikmati kuliner khas, budaya lokal, dan hidden gem dari warga setempat.</p>
            </div>
        </div>
    </div>

    <div class="section">
        <h2>BENEFIT</h2>
        <div class="row-3">
            <div class="light-green-card">
                <p class="icon">🎧</p>
                <h3>HELP SUPPORT</h3>
                <p>Kami siap membantu perjalananmu kapan saja.</p>
            </div>
            <div class="light-green-card">
                <p class="icon">💳</p>
                <h3>EASY PAYMENT</h3>
                <p>Pembayaran mudah, cepat, dan aman.</p>
            </div>
            <div class="light-green-card">
                <p class="icon">🏨</p>
                <h3>HOTEL STAY</h3>
                <p>Pilihan hotel nyaman di setiap destinasi.</p>
            </div>
        </div>
    </div>

    <div class="section">
        <h2>REVIEWS</h2>
        <div class="review-box">
            <p>" Layanan aplikasi ini sangat bagus, karena destinasinya bervariasi, seperti wisata alam, pantai, dan sebagainya. "</p>

            <div class="reviewer-name">
                <span class="garis"></span>
                <span>Evin Fadillah Pratama</span>
                <span class="garis"></span>
            </div>
        </div>
    </div>

    <div class="section">
        <h2 style="text-align: left;">WHY CHOOSE US?</h2>
        <div class="row-2">
            <img src="images/index/why.png" alt="">
            <div class="green-box">
                <p>Kami menghadirkan paket wisata yang fleksibel, harga transparan, dan pemandu lokal berpengalaman.</p>
                <br>
                <p>Kamu tinggal duduk santai, semua urusan tiket, hotel, dan transportasi sudah kami urus.</p>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="row-2">
            <h2 style="margin-right: 100px;">ADA BANYAK PULAU <br> YANG BERVARIASI! <br> SIAP PETUALANGAN <br> BARU?</h2>
            <img class="tilted-photo" src="images/index/island.png" alt="">
        </div>
    </div>

    <div class="section">
        <div class="row-2">
            <img class="tilted-photo" src="images/index/raja-ampat.png" alt="">
            <div style="text-align: center;">
                <h2>MULAI RENCANAKAN DI SINI!</h2>
                <br>
                <a href="pages/users/login.php"><button class="green-btn">Explore</button></a>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-left">
            <div class="logo-footer">
                <img src="images/footer/logo.jpg" alt="">
            </div>
            <div class="social">
                <img src="images/footer/youtube.png" alt="">
                <img src="images/footer/twitter.png" alt="">
                <img src="images/footer/tiktok.png" alt="">
                <img src="images/footer/instagram.png" alt="">
            </div>
            <div class="footer-left-text">
                <p>2026 NusaJelajah. Semua hak dilindungi.</p>
            </div>
        </div>
        <div class="footer-middle">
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