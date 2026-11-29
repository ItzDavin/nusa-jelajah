<?php
// Kartu paket wisata (dipakai halaman paket)
// Variabel: $packages
require_once __DIR__ . '/../config/view.php';
?>
<?php if (count($packages) === 0): ?>
    <p style="padding: 30px 40px; color: #718096;">Belum ada paket wisata.</p>
<?php else: ?>
    <div class="destination">
        <?php foreach ($packages as $item): ?>
            <div class="card">
                <img src="<?= e(packageImage($item, 780, 500)) ?>"
                    alt="<?= e($item['nama_paket']) ?>"
                    loading="lazy"
                    <?= photoOnError(900 + (int) $item['id_paket'], 780, 500) ?>>
                <div class="card-info">
                    <h4><?= e($item['nama_paket']) ?></h4>
                    <p class="destination-name">Kategori: <?= e($item['kategori_paket']) ?></p>
                    <ul class="card-list">
                        <li><p><?= e($item['durasi']) ?></p></li>
                        <li><p><?= e(excerpt($item['deskripsi'], 45)) ?></p></li>
                    </ul>
                    <p class="price"><?= formatRupiah($item['harga']) ?></p>
                </div>
            </div>
        <?php endforeach ?>
    </div>
<?php endif ?>
