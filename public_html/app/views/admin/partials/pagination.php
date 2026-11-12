<?php
/**
 * Paginación del panel: "Mostrando 31–60 de 84" + anterior/siguiente + números con saltos.
 * @var int $page
 * @var int $pages
 * @var int $total
 * @var int $perPage
 * @var callable $href   fn (int $page): string  URL ya completa (con url())
 */
if ($total <= 0) {
    return;
}
$from = ($page - 1) * $perPage + 1;
$to = min($total, $page * $perPage);
// Números visibles: primera, última y dos alrededor de la actual
$show = array_unique(array_filter([1, $pages, $page - 2, $page - 1, $page, $page + 1, $page + 2], fn ($n) => $n >= 1 && $n <= $pages));
sort($show);
?>
<div class="pager">
  <p class="pager-info">Mostrando <strong><?= $from ?>–<?= $to ?></strong> de <strong><?= $total ?></strong></p>
  <?php if ($pages > 1): ?>
    <nav class="pagination" aria-label="Páginas">
      <?php if ($page > 1): ?>
        <a class="pager-step" href="<?= e($href($page - 1)) ?>" rel="prev"><?= icon('arrow-left') ?> <span>Anterior</span></a>
      <?php else: ?>
        <span class="pager-step is-disabled"><?= icon('arrow-left') ?> <span>Anterior</span></span>
      <?php endif; ?>
      <?php $prev = 0; foreach ($show as $n): ?>
        <?php if ($n - $prev > 1): ?><span class="pager-gap">…</span><?php endif; ?>
        <?php if ($n === $page): ?><span class="is-current" aria-current="page"><?= $n ?></span><?php else: ?><a href="<?= e($href($n)) ?>"><?= $n ?></a><?php endif; ?>
      <?php $prev = $n; endforeach; ?>
      <?php if ($page < $pages): ?>
        <a class="pager-step" href="<?= e($href($page + 1)) ?>" rel="next"><span>Siguiente</span> <?= icon('arrow-right') ?></a>
      <?php else: ?>
        <span class="pager-step is-disabled"><span>Siguiente</span> <?= icon('arrow-right') ?></span>
      <?php endif; ?>
    </nav>
  <?php endif; ?>
</div>
