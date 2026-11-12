<?php
/**
 * Tarjeta de producto (tienda, inicio, tratamientos, buscador, favoritos).
 * Toda la tarjeta lleva al producto; el corazón y "Agregar" quedan por encima del enlace.
 * @var array $p producto con precio efectivo (Content::priced)
 */
// Estilos y JS de la tarjeta (shop-core.css/js) los carga el layout en todas las páginas
require_once APP_PATH . '/views/shop/_ui.php';
$discount = Content::discountPercent($p);
$inStock = Content::inStock($p);
$isService = $p['product_type'] === 'servicio';
$name = tr($p, 'name');
$href = url('/producto/' . $p['slug'] . '/');
$ratingCount = (int) ($p['rating_count'] ?? 0);
$ratingAvg = (float) ($p['rating_avg'] ?? 0);
// Etiquetas coherentes: Agotado manda; luego oferta, nuevo y pocas unidades (máximo dos)
$labels = [];
if (!$inStock) {
    $labels[] = ['out', __('Agotado')];
} else {
    if ($discount) {
        $labels[] = ['sale', '-' . $discount . '%'];
    }
    if (!$isService && Content::lowStock($p)) {
        $labels[] = ['low', __('Últimas unidades')];
    }
    if (Content::isNew($p)) {
        $labels[] = ['new', __('Nuevo')];
    }
}
$labels = array_slice($labels, 0, 2);
?>
<article class="product-card pc<?= !$inStock ? ' is-out' : '' ?>">
  <div class="media">
    <?php if ($labels): ?>
      <div class="labels">
        <?php foreach ($labels as [$kind, $text]): ?><span class="pc-label pc-label-<?= $kind ?>"><?= e($text) ?></span><?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?= shop_wish_button($p, 'wish-btn pc-wish') ?>
    <img src="<?= e(media($p['image'], 'img/producto.svg')) ?>" alt="" loading="lazy" decoding="async" width="400" height="400">
    <span class="pc-type"><?= $isService ? icon('sparkle') . e(__('Paquete')) : icon('truck') . e(__('Envío')) ?></span>
  </div>
  <div class="body">
    <?php if ($cat = tr($p, 'category_name')): ?><span class="cat"><?= e($cat) ?></span><?php endif; ?>
    <h3><a href="<?= e($href) ?>"><?= e($name) ?></a></h3>
    <?php if ($ratingCount > 0): ?>
      <div class="pc-rating"><?= shop_stars($ratingAvg) ?><span class="pc-rating-n"><?= e('(' . $ratingCount . ')') ?></span></div>
    <?php endif; ?>
    <div class="price">
      <span class="now"><?= money($p['price']) ?></span>
      <?php if ($discount): ?><s class="before"><span class="sr-only"><?= e(__('Antes:')) ?> </span><?= money($p['compare_price']) ?></s><?php endif; ?>
    </div>
    <?php if ($inStock): ?>
      <form class="add-form" action="<?= e(url('/carrito/agregar/')) ?>" method="post" data-add-to-cart>
        <?= csrf_field() ?>
        <input type="hidden" name="producto" value="<?= (int) $p['id'] ?>">
        <input type="hidden" name="cantidad" value="1">
        <button class="btn btn-sm pc-add" type="submit" aria-label="<?= e(__('Agregar {producto} al carrito', ['producto' => $name])) ?>"><?= icon('bag') ?> <span><?= e(__('Agregar')) ?></span></button>
      </form>
    <?php else: ?>
      <div class="add-form"><a class="btn btn-sm btn-outline pc-add" href="<?= e(whatsapp_link(__('¡Hola! Quiero saber cuándo llega {producto}.', ['producto' => $name]))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <span><?= e(__('Avísame')) ?></span></a></div>
    <?php endif; ?>
  </div>
</article>
