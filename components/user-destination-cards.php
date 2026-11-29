<?php
// Kartu destinasi (dipakai beranda, semua destinasi, dan halaman kategori)
// Variabel: $destinations
require_once __DIR__ . '/../config/view.php';
?>
<?php if (count($destinations) === 0): ?>
    <p style="padding: 30px 40px; color: #718096;">Belum ada destinasi yang cocok.</p>
<?php else: ?>
    <div class="destination">
        <?php foreach ($destinations as $item): ?>
            <?php $link = 'overview.php?id=' . (int) $item['id_destinasi']; ?>
            <div class="card" onclick="window.location.href='<?= $link ?>'" style="cursor: pointer;">
                <img src="<?= e(destinationImage($item, 0, 780, 500)) ?>"
                    alt="<?= e($item['nama_destinasi']) ?>"
                    loading="lazy"
                    <?= photoOnError((int) $item['id_destinasi'], 780, 500) ?>>
                <div class="card-info">
                    <h4>
                        <a href="<?= $link ?>" style="color: inherit; text-decoration: none;"><?= e($item['nama_destinasi']) ?></a>
                        <span class="heart">&hearts;</span>
                    </h4>
                    <p><?= e(excerpt($item['deskripsi'], 75)) ?></p>
                    <small>&#9733; <?= e($item['rating']) ?></small>
                </div>
            </div>
        <?php endforeach ?>
    </div>
<?php endif ?>
