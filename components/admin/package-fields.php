<?php
// Field form paket (dipakai create & edit)
// Variabel: $data, $errors, $currentImage (opsional, hanya saat edit)
?>
<?php require_once __DIR__ . '/../../config/view.php'; ?>
<label for="nama_paket">Nama Paket</label>
<input type="text" id="nama_paket" name="nama_paket" value="<?= $data['nama_paket'] ?? '' ?>">
<?php if (isset($errors['nama_paket'])): ?>
  <p class="error-text"><?= $errors['nama_paket'] ?></p>
<?php endif ?>

<label for="durasi">Durasi</label>
<select id="durasi" name="durasi">
  <option value="">-- Pilih durasi --</option>
  <?php foreach (getPackageDurations() as $durasi): ?>
    <option value="<?= $durasi ?>" <?= ($data['durasi'] ?? '') === $durasi ? 'selected' : '' ?>><?= $durasi ?></option>
  <?php endforeach ?>
</select>
<?php if (isset($errors['durasi'])): ?>
  <p class="error-text"><?= $errors['durasi'] ?></p>
<?php endif ?>

<label for="kategori_paket">Kategori Paket</label>
<select id="kategori_paket" name="kategori_paket">
  <option value="">-- Pilih kategori --</option>
  <?php foreach (getPackageCategories() as $kategori): ?>
    <option value="<?= $kategori ?>" <?= ($data['kategori_paket'] ?? '') === $kategori ? 'selected' : '' ?>><?= $kategori ?></option>
  <?php endforeach ?>
</select>
<?php if (isset($errors['kategori_paket'])): ?>
  <p class="error-text"><?= $errors['kategori_paket'] ?></p>
<?php endif ?>

<label for="harga">Harga (Rp)</label>
<input type="number" id="harga" name="harga" min="0" step="any" value="<?= $data['harga'] ?? '' ?>">
<?php if (isset($errors['harga'])): ?>
  <p class="error-text"><?= $errors['harga'] ?></p>
<?php endif ?>

<label for="deskripsi">Deskripsi</label>
<textarea id="deskripsi" name="deskripsi"><?= $data['deskripsi'] ?? '' ?></textarea>
<?php if (isset($errors['deskripsi'])): ?>
  <p class="error-text"><?= $errors['deskripsi'] ?></p>
<?php endif ?>

<?php if (!empty($currentImage)): ?>
  <label>Foto Saat Ini</label>
  <img src="<?= htmlspecialchars(isset($package) ? packageImage($package, 400, 300) : uploadedImageSrc($currentImage, 'packages')) ?>" alt="Foto paket">
<?php endif ?>

<label for="gambar"><?= !empty($currentImage) ? 'Ganti Foto' : 'Foto' ?> (JPG/PNG/WEBP, maks 2 MB)</label>
<input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp">
<?php if (isset($errors['gambar'])): ?>
  <p class="error-text"><?= $errors['gambar'] ?></p>
<?php endif ?>

<label for="gambar_url">atau Link Foto dari Web (opsional)</label>
<input type="url" id="gambar_url" name="gambar_url" placeholder="https://..."
  value="<?= htmlspecialchars($data['gambar_url'] ?? (isImageUrl($currentImage ?? '') ? $currentImage : '')) ?>">
<?php if (isset($errors['gambar_url'])): ?>
  <p class="error-text"><?= $errors['gambar_url'] ?></p>
<?php endif ?>
