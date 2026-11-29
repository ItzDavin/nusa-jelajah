<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../repositories/user-repository.php";
requireAuth();
$authUser = getAuthUser();
$user = getUser($authUser['id']);
$success = $_SESSION['success'] ?? null;
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
 
<head>
    <link rel="stylesheet" href="../../styles/typography.css">
    <meta charset="UTF-8">
    <title>NusaJelajah - Profile</title>
 
    <link rel="stylesheet" href="../../styles/users/profile.css">
</head>
 
<body>
 
    <div class="banner">
        <a href="home.php" class="back-btn">Back</a>
    </div>
 
    <div class="profile-container">
        <?php if ($success): ?>
            <div class="alert-success"><?= $success ?></div>
        <?php endif ?>
        <div class="profile-header">
            <div class="profile-left">
                <div class="avatar">
                    <img src="../../images/home/user.png" alt="User">
                </div>
 
                <div class="user-details">
                    <div class="name-row">
                        <h2><?= $authUser['name'] ?></h2>
                        <img src="../../images/profile/verif.png" alt="Verified" class="verified-icon">
                    </div>
 
                    <div class="meta-row">
                        <span>
                            <img src="../../images/profile/email.png" alt="Email">
                            <?= $authUser['email'] ?>
                        </span>
 
                        <span>
                            <img src="../../images/profile/joined.png" alt="Joined">
                            Joined Since 2026
                        </span>
                    </div>
 
                    <p class="bio"><?= !empty($user['tentang']) ? $user['tentang'] : 'A little bit about you' ?></p>
                </div>
            </div>
 
            <a href="edit.php" class="edit-btn">
                <img src="../../images/profile/edit.png" alt="Edit">
                Edit Profile
            </a>
        </div>
 
        <div class="stats-grid">
            <div class="stat-card">
                <h3>18</h3>
                <p>Total Flights Taken</p>
            </div>
 
            <div class="stat-card">
                <h3>20</h3>
                <p>Destination Visited</p>
            </div>
 
            <div class="stat-card">
                <h3>2</h3>
                <p>Next Destination<br>Planned</p>
            </div>
 
            <div class="stat-card">
                <h3>5</h3>
                <p>Destination Liked</p>
            </div>
        </div>
    </div>
 
</body>
</html>