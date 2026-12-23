<?php
/**
 * Franja de la Tarjeta VIP (tienda e inicio): lleva a su sección /tarjeta-vip/.
 * @var array $card  Content::vipCard()
 */
?>
<section class="vip-band-wrap">
  <div class="container">
    <a class="vip-band" href="<?= e(url('/tarjeta-vip/')) ?>">
      <?php partial('vip-card'); ?>
      <span class="vip-band-text">
        <span class="vip-band-title"><?= e(tr($card, 'name')) ?></span>
        <span class="vip-band-desc"><?= e(tr($card, 'short_description')) ?></span>
      </span>
      <span class="vip-band-side">
        <?php if ($card['sale_mode'] !== 'consultar'): ?><strong><?= money($card['price']) ?></strong><?php endif; ?>
        <span class="btn btn-sm"><?= e(__('Conocer la tarjeta')) ?> <?= icon('arrow-right') ?></span>
      </span>
    </a>
  </div>
</section>
