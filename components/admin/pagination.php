<?php
// Variabel: $page (halaman sekarang), $totalPages
?>
<div class="btn-row pagination">
  <?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>" class="btn btn-green">Previous</a>
  <?php else: ?>
    <span class="btn btn-grey btn-disabled">Previous</span>
  <?php endif ?>

  <span class="page-info">Halaman <?= $page ?> dari <?= max(1, $totalPages) ?></span>

  <?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page + 1 ?>" class="btn btn-green">Next</a>
  <?php else: ?>
    <span class="btn btn-grey btn-disabled">Next</span>
  <?php endif ?>
</div>
