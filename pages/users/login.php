<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireGuest();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? null;
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../../styles/typography.css">
    <title>Login Page</title>
    <link rel="stylesheet" href="../../styles/users/login.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <div class="login-container">

        <div class="pictures">
            <h3>Jelajahi Keindahan<br>
                Indonesia Bersama<br>
                Kami
            </h3>
        </div>

        <div class="form-login">
            
            <a href="../../index.php" class="back">Back to Home</a>

            <h2>Login Back To Your<br>Account</h2>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif ?>
            <?php if (isset($errors['login'])): ?>
                <div class="alert alert-error"><?= $errors['login'] ?></div>
            <?php endif ?>

            <form action="../../actions/auth/login.php" method="POST">
                <input type="email" name="email" placeholder="Email Address" value="<?= $old['email'] ?? '' ?>">
                <?php if (isset($errors['email'])): ?><small class="error-text"><?= $errors['email'] ?></small><?php endif ?>

                <input type="password" name="password" placeholder="Password">
                <?php if (isset($errors['password'])): ?><small class="error-text"><?= $errors['password'] ?></small><?php endif ?>

                <p>Forgot Password</p>

                <button type="submit" name="login">LOGIN</button>

                <div class="or">
                    <span></span>
                    Or Use
                    <span></span>
                </div>

                <div class="social">
                    <button type="button">f</button>
                    <button type="button">G</button>
                    <button type="button">X</button>
                </div>

                <div class="register">
                   Don't Have An Account? <a href="register.php">Sign Up</a>
                </div>
            </form>

        </div>

    </div>

</body>
</html>