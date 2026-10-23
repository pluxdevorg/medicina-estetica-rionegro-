<?php
/** @var array $p producto */
$discount = Content::discountPercent($p);
$inStock = Content::inStock($p);
$name = tr($p, 'name');
?>
<article class="product-card">
  <div class="media">
    <div class="labels">
      <?php if ($discount): ?><span class="label-sale">-<?= $discount ?>%</span><?php endif; ?>
      <?php if ($p['product_type'] === 'servicio'): ?><span class="label-type"><?= icon('sparkle') ?><?= e(__('Paquete')) ?></span><?php else: ?><span class="label-type"><?= icon('truck') ?><?= e(__('Envío')) ?></span><?php endif; ?>
      <?php if (!$inStock): ?><span class="label-out"><?= e(__('Agotado')) ?></span><?php endif; ?>
    </div>
    <img src="<?= e(media($p['image'], 'img/producto.svg')) ?>" alt="<?= e($name) ?>" loading="lazy" width="400" height="400">
  </div>
  <div class="body">
    <?php if ($cat = tr($p, 'category_name')): ?><span class="cat"><?= e($cat) ?></span><?php endif; ?>
    <h3><a href="<?= e(url('/producto/' . $p['slug'] . '/')) ?>"><?= e($name) ?></a></h3>
    <div class="price">
      <span class="now"><?= money($p['price']) ?></span>
      <?php if ($discount): ?><span class="before"><?= money($p['compare_price']) ?></span><?php endif; ?>
    </div>
    <?php if ($inStock): ?>
      <form class="add-form" action="<?= e(url('/carrito/agregar/')) ?>" method="post" data-add-to-cart>
        <?= csrf_field() ?>
        <input type="hidden" name="producto" value="<?= (int) $p['id'] ?>">
        <input type="hidden" name="cantidad" value="1">
        <button class="btn btn-sm" type="submit"><?= icon('bag') ?> <?= e(__('Agregar al carrito')) ?></button>
      </form>
    <?php else: ?>
      <div class="add-form"><a class="btn btn-sm btn-outline btn-block" href="<?= e(whatsapp_link(__('¡Hola! Quiero saber cuándo llega {producto}.', ['producto' => $name]))) ?>" target="_blank" rel="noopener"><?= e(__('Avísame por WhatsApp')) ?></a></div>
    <?php endif; ?>
  </div>
</article>
