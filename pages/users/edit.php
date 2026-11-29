<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../repositories/user-repository.php";
requireAuth();

$user = getUser(getAuthUser()['id']);

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

// Nama depan = kata pertama, nama belakang = sisanya
$names = explode(' ', $user['nama_user'], 2);

$data = $old ?: [
    'first_name' => $names[0],
    'last_name' => $names[1] ?? '',
    'about' => $user['tentang'] ?? '',
];
?>
<!DOCTYPE html>
<html lang="id">
 
<head>
    <link rel="stylesheet" href="../../styles/typography.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaJelajah - Edit Profile</title>
    <link rel="stylesheet" href="../../styles/users/edit.css">
</head>
 
<body>
 
    <div class="edit-container">
 
        <div class="edit-header">
            <h1>USER INFORMATION</h1>
            <a href="profile.php" class="back-btn">Back</a>
        </div>
 
        <div class="edit-content">
 
            <div class="profile-picture">
                <img src="../../images/home/user.png" alt="User Profile">
            </div>
 
            <form action="../../actions/profile/update.php" method="POST" class="edit-form">
 
                <div class="name-inputs">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            placeholder="..."
                            value="<?= $data['first_name'] ?? '' ?>"
                        >
                        <?php if (isset($errors['first_name'])): ?>
                            <p class="error-text"><?= $errors['first_name'] ?></p>
                        <?php endif ?>
                    </div>
 
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            placeholder="..."
                            value="<?= $data['last_name'] ?? '' ?>"
                        >
                        <?php if (isset($errors['last_name'])): ?>
                            <p class="error-text"><?= $errors['last_name'] ?></p>
                        <?php endif ?>
                    </div>
                </div>
 
                <div class="form-group about-group">
                    <label for="about">About You</label>
                    <textarea
                        id="about"
                        name="about"
                        placeholder="..."
                    ><?= $data['about'] ?? '' ?></textarea>
                    <?php if (isset($errors['about'])): ?>
                        <p class="error-text"><?= $errors['about'] ?></p>
                    <?php endif ?>
                </div>
 
                <div class="form-buttons">
                    <a href="profile.php" class="cancel-btn">Cancel</a>
                    <button type="submit" name="update" class="save-btn">Save</button>
                </div>
 
            </form>
 
        </div>
 
    </div>
 
</body>
</html>
