<?php
// Menampilkan pesan sukses / error umum.
// Halaman yang meng-include harus sudah menyiapkan $success dan $errors.
?>
<?php if (!empty($success)): ?>
  <div class="alert alert-success"><?= $success ?></div>
<?php endif ?>
<?php if (isset($errors['delete'])): ?>
  <div class="alert alert-error"><?= $errors['delete'] ?></div>
<?php endif ?>
<?php if (isset($errors['general'])): ?>
  <div class="alert alert-error"><?= $errors['general'] ?></div>
<?php endif ?>
<?php if (isset($errors['login'])): ?>
  <div class="alert alert-error"><?= $errors['login'] ?></div>
<?php endif ?>
