<?php
// Field form destinasi (dipakai create & edit)
// Variabel: $data, $errors, $categories, $currentImage (opsional, hanya saat edit)
?>
<?php require_once __DIR__ . '/../../config/view.php'; ?>
<label for="nama_destinasi">Nama Destinasi</label>
<input type="text" id="nama_destinasi" name="nama_destinasi" value="<?= $data['nama_destinasi'] ?? '' ?>">
<?php if (isset($errors['nama_destinasi'])): ?>
  <p class="error-text"><?= $errors['nama_destinasi'] ?></p>
<?php endif ?>

<label for="id_kategori">Kategori</label>
<select id="id_kategori" name="id_kategori">
  <option value="">-- Pilih kategori --</option>
  <?php foreach ($categories as $category): ?>
    <option value="<?= $category['id_kategori'] ?>"
      <?= ($data['id_kategori'] ?? '') == $category['id_kategori'] ? 'selected' : '' ?>>
      <?= $category['nama_kategori'] ?>
    </option>
  <?php endforeach ?>
</select>
<?php if (isset($errors['id_kategori'])): ?>
  <p class="error-text"><?= $errors['id_kategori'] ?></p>
<?php endif ?>

<label for="lokasi">Lokasi</label>
<input type="text" id="lokasi" name="lokasi" value="<?= $data['lokasi'] ?? '' ?>">
<?php if (isset($errors['lokasi'])): ?>
  <p class="error-text"><?= $errors['lokasi'] ?></p>
<?php endif ?>

<label for="harga">Harga (Rp)</label>
<input type="number" id="harga" name="harga" min="0" step="any" value="<?= $data['harga'] ?? '' ?>">
<?php if (isset($errors['harga'])): ?>
  <p class="error-text"><?= $errors['harga'] ?></p>
<?php endif ?>

<label for="rating">Rating (0 - 5)</label>
<input type="number" id="rating" name="rating" min="0" max="5" step="0.1" value="<?= $data['rating'] ?? '4.5' ?>">
<?php if (isset($errors['rating'])): ?>
  <p class="error-text"><?= $errors['rating'] ?></p>
<?php endif ?>

<label for="deskripsi">Deskripsi</label>
<textarea id="deskripsi" name="deskripsi"><?= $data['deskripsi'] ?? '' ?></textarea>
<?php if (isset($errors['deskripsi'])): ?>
  <p class="error-text"><?= $errors['deskripsi'] ?></p>
<?php endif ?>

<label>Tampilkan di</label>
<div>
  <label class="check-label">
    <input type="checkbox" name="is_populer" value="1" <?= !empty($data['is_populer']) ? 'checked' : '' ?>> Destinasi Populer
  </label><br>
  <label class="check-label">
    <input type="checkbox" name="is_rekomendasi" value="1" <?= !empty($data['is_rekomendasi']) ? 'checked' : '' ?>> Destinasi Rekomendasi
  </label>
</div>

<?php if (!empty($currentImage)): ?>
  <label>Foto Saat Ini</label>
  <img src="<?= htmlspecialchars(isset($destination) ? destinationImage($destination, 0, 400, 300) : uploadedImageSrc($currentImage, 'destinations')) ?>" alt="Foto destinasi">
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
