<?php
/**
 * Ficha de producto.
 * @var array $product
 * @var array $images
 * @var ?array $treatment
 * @var array $related
 */
$p = $product;
$discount = Content::discountPercent($p);
$inStock = Content::inStock($p);
$max = Cart::maxQuantity($p);
$isService = $p['product_type'] === 'servicio';
$name = tr($p, 'name');
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $name,
    'description' => excerpt(tr($p, 'short_description') ?: tr($p, 'description_html'), 300),
    'sku' => $p['sku'] ?: (string) $p['id'],
    'image' => array_map(fn ($img) => absolute_url(media($img)), $images ?: []),
    'brand' => ['@type' => 'Brand', 'name' => $p['brand'] ?: __('Dra. Natalia Elejalde')],
    'offers' => [
        '@type' => 'Offer',
        'priceCurrency' => 'COP',
        'price' => number_format((float) $p['price'], 0, '.', ''),
        'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        'url' => absolute_url('/producto/' . $p['slug'] . '/'),
    ],
];
?>
<section class="section" style="padding-top:60px">
  <div class="container">
    <nav class="breadcrumbs" aria-label="<?= e(__('Ruta de navegación')) ?>" style="color:var(--gris)">
      <a href="<?= e(url('/')) ?>" style="color:var(--morado-texto)"><?= e(__('Inicio')) ?></a><span>/</span>
      <a href="<?= e(url('/tienda/')) ?>" style="color:var(--morado-texto)"><?= e(__('Tienda')) ?></a><span>/</span>
      <?php if ($p['category_slug']): ?><a href="<?= e(url('/tienda/categoria/' . $p['category_slug'] . '/')) ?>" style="color:var(--morado-texto)"><?= e(tr($p, 'category_name')) ?></a><span>/</span><?php endif; ?>
      <?= e($name) ?>
    </nav>

    <div class="product-detail mt-2">
      <div class="product-gallery" data-gallery>
        <div class="main">
          <img src="<?= e(media($images[0] ?? null, 'img/producto.svg')) ?>" alt="<?= e($name) ?>" data-gallery-main width="700" height="700">
        </div>
        <?php if (count($images) > 1): ?>
          <div class="thumbs">
            <?php foreach ($images as $i => $img): ?>
              <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-gallery-thumb="<?= e(media($img)) ?>" aria-label="Ver imagen <?= $i + 1 ?>">
                <img src="<?= e(media($img)) ?>" alt="" loading="lazy">
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="product-info">
        <?php if (tr($p, 'category_name')): ?><span class="eyebrow"><?= e(tr($p, 'category_name')) ?></span><?php endif; ?>
        <h1><?= e($name) ?></h1>
        <div class="price">
          <span class="now"><?= money($p['price']) ?></span>
          <?php if ($discount): ?><span class="before"><?= money($p['compare_price']) ?></span><span class="label-sale"><?= e(__('Ahorra')) ?> <?= $discount ?>%</span><?php endif; ?>
        </div>
        <?php if (tr($p, 'short_description')): ?><p class="lead"><?= nl2br(e(tr($p, 'short_description'))) ?></p><?php endif; ?>

        <?php if ($isService): ?>
          <div class="stock-line"><span class="dot"></span><?= e(__('Paquete de tratamiento · se redime en el consultorio')) ?></div>
        <?php elseif ($inStock): ?>
          <div class="stock-line"><span class="dot"></span><?= e((int) $p['manage_stock'] && (int) $p['stock'] <= 5 ? __('¡Últimas {n} unidades!', ['n' => (int) $p['stock']]) : __('Disponible')) ?></div>
        <?php else: ?>
          <div class="stock-line is-out"><span class="dot"></span><?= e(__('Agotado')) ?></div>
        <?php endif; ?>

        <?php if ($inStock): ?>
          <form class="buy-box" action="<?= e(url('/carrito/agregar/')) ?>" method="post" data-add-to-cart>
            <?= csrf_field() ?>
            <input type="hidden" name="producto" value="<?= (int) $p['id'] ?>">
            <div class="qty" data-qty>
              <button type="button" data-qty-minus aria-label="<?= e(__('Restar')) ?>"><?= icon('minus') ?></button>
              <input type="number" name="cantidad" value="1" min="1" max="<?= $max ?>" aria-label="<?= e(__('Cantidad')) ?>">
              <button type="button" data-qty-plus aria-label="<?= e(__('Sumar')) ?>"><?= icon('plus') ?></button>
            </div>
            <button class="btn btn-lg" type="submit"><?= icon('bag') ?> <?= e(__('Agregar al carrito')) ?></button>
            <button class="btn btn-lg btn-morado" type="submit" name="comprar" value="1" data-buy-now><?= e(__('Comprar ahora')) ?></button>
          </form>
        <?php else: ?>
          <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link(__('¡Hola! Quiero saber cuándo llega {producto}.', ['producto' => $name]))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Avísame cuando llegue')) ?></a>
        <?php endif; ?>

        <ul class="trust-list">
          <?php if ($isService): ?>
            <li><?= icon('calendar') ?><?= e(__('Agenda tus sesiones por WhatsApp después de la compra')) ?></li>
            <li><?= icon('shield') ?><?= e(__('Incluye valoración médica con la Dra. Natalia Elejalde')) ?></li>
          <?php else: ?>
            <li><?= icon('truck') ?><?= e(__('Envíos a toda Colombia')) ?><?= (float) setting('free_shipping_threshold') > 0 ? ' · ' . e(__('gratis desde {monto}', ['monto' => money(setting('free_shipping_threshold'))])) : '' ?></li>
            <?php if (setting('pickup_enabled', '1') === '1'): ?><li><?= icon('store') ?><?= e(__('Recoge gratis en el consultorio (Rionegro)')) ?></li><?php endif; ?>
          <?php endif; ?>
          <li><?= icon('lock') ?><?= e(__('Pago 100% seguro')) ?></li>
          <?php if ($treatment): ?><li><?= icon('sparkle') ?><span><?= e(__('Tratamiento relacionado:')) ?> <a href="<?= e(url('/' . $treatment['slug'] . '/')) ?>"><?= e(tr($treatment, 'title')) ?></a></span></li><?php endif; ?>
          <?php if ($p['sku']): ?><li class="muted small"><?= icon('tag') ?><?= e(__('Ref:')) ?> <?= e($p['sku']) ?></li><?php endif; ?>
        </ul>
      </div>
    </div>

    <?php if (trim(tr($p, 'description_html')) !== ''): ?>
      <div class="product-tabs container-sm" style="padding:0">
        <h2 style="font-size:2rem"><?= e(__('Descripción')) ?></h2>
        <div class="prose"><?= tr($p, 'description_html') ?></div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
<section class="section section-crema">
  <div class="container">
    <div class="section-head"><h2><?= e(__('También te puede gustar')) ?></h2></div>
    <div class="product-grid cols-4">
      <?php foreach ($related as $r): ?><?php partial('product-card', ['p' => $r]); ?><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
