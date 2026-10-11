<?php
/** @var array $t tratamiento */
$name = tr($t, 'card_title') ?: tr($t, 'title');
$href = (int) $t['has_page'] ? url('/' . $t['slug'] . '/') : whatsapp_link(__('¡Hola! Quiero más información sobre {tratamiento}.', ['tratamiento' => tr($t, 'title')]));
$external = !(int) $t['has_page'];
$category = tr($t, 'category_name');
?>
<article class="treatment-card reveal" data-search-item="<?= e(mb_strtolower($name . ' ' . tr($t, 'title') . ' ' . $t['title'] . ' ' . $category)) ?>">
  <div class="media">
    <?php if ($category !== ''): ?><span class="tag"><?= e($category) ?></span><?php endif; ?>
    <?php if ($t['image']): ?>
      <img src="<?= e(media($t['image'])) ?>" alt="<?= e(tr($t, 'title')) ?>" loading="lazy" width="400" height="500">
    <?php else: ?>
      <span class="placeholder"><?= icon('leaf') ?></span>
    <?php endif; ?>
  </div>
  <div class="body">
    <h3><a href="<?= e($href) ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?>><?= e($name) ?></a></h3>
    <span class="more"><?= e($external ? __('Consultar por WhatsApp') : __('Ver más')) ?> <?= icon('arrow-right') ?></span>
  </div>
</article>
