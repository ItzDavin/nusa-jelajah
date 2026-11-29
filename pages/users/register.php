<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireGuest();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../../styles/typography.css">
    <title>Register Page</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../styles/users/register.css">
</head>
<body>

    <div class="register-container">

        <div class="pictures">
            <h3>
                Selamat Datang!<br>
                Silahkan buat akun<br>
                anda untukmu<br>
                supaya bisa<br>
                mengakses dari<br>
                layanan kami!
            </h3>
        </div>

        <div class="form-register">

            <a href="../../index.php" class="back">Back to Home</a>

            <h2>Register your account</h2>

            <form action="../../actions/auth/register.php" method="POST">

                <input type="text" name="name" placeholder="Username" value="<?= $old['name'] ?? '' ?>">
                <?php if (isset($errors['name'])): ?><small class="error-text"><?= $errors['name'] ?></small><?php endif ?>

                <input type="email" name="email" placeholder="Email Address" value="<?= $old['email'] ?? '' ?>">
                <?php if (isset($errors['email'])): ?><small class="error-text"><?= $errors['email'] ?></small><?php endif ?>

                <input type="password" name="password" placeholder="Password (minimal 8 karakter)">
                <?php if (isset($errors['password'])): ?><small class="error-text"><?= $errors['password'] ?></small><?php endif ?>

                <input type="password" name="password_confirmation" placeholder="Confirm Password">
                <?php if (isset($errors['password_confirmation'])): ?><small class="error-text"><?= $errors['password_confirmation'] ?></small><?php endif ?>

                <div class="agreement">
                    <input type="checkbox" name="agree" value="1" <?= !empty($old['agree']) ? 'checked' : '' ?>>
                    <span>I Agree All the Statements in Terms of service</span>
                </div>
                <?php if (isset($errors['agree'])): ?><small class="error-text"><?= $errors['agree'] ?></small><?php endif ?>

                <button type="submit" name="register">SIGN UP</button>

            </form>

            <div class="or">
                <span></span>
                Or Register With
                <span></span>
            </div>

            <div class="social">
                <button type="button">f</button>
                <button type="button">G</button>
                <button type="button">X</button>
            </div>

        </div>

    </div>

</body>
</html>
