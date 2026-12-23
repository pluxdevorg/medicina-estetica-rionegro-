<?php
/**
 * Banner de la tienda: título, beneficios, cupón de bienvenida y una vitrina con productos reales
 * de la tienda (los destacados que tienen foto), en lugar de una foto de fondo repetida.
 * No depende de los filtros (solo de la categoría), así no cambia al pasar de Servicios a Productos.
 *
 * @var ?array $category
 */
$category = $category ?? null;
$title = $category ? tr($category, 'name') : __('Tienda');
$subtitle = ($category ? tr($category, 'description') : '') ?: __('Paquetes de tratamientos y productos recomendados por la Dra. Natalia Elejalde.');
$crumbs = $category
    ? [[__('Inicio'), '/'], [__('Tienda'), '/tienda/'], [tr($category, 'name')]]
    : [[__('Inicio'), '/'], [__('Tienda')]];

// Vitrina: hasta 3 productos con foto. Primero los destacados (de la categoría, si hay), luego el resto.
$catId = $category['id'] ?? null;
$sources = $catId
    ? [['category_id' => $catId, 'featured' => 1], ['category_id' => $catId], ['featured' => 1], []]
    : [['featured' => 1], []];
$showcase = [];
foreach ($sources as $source) {
    foreach (Content::products($source, 12) as $p) {
        if (!empty($p['image']) && !isset($showcase[$p['id']])) {
            $showcase[$p['id']] = $p;
        }
    }
    if (count($showcase) >= 3) {
        break;
    }
}
$showcase = array_slice(array_values($showcase), 0, 3);
// El primero (el más destacado) va al centro y al frente
$slots = match (count($showcase)) {
    3 => [['is-left', $showcase[1]], ['is-center', $showcase[0]], ['is-right', $showcase[2]]],
    2 => [['is-left', $showcase[1]], ['is-center', $showcase[0]]],
    1 => [['is-center', $showcase[0]]],
    default => [],
};

// Beneficios (según lo configurado en el panel)
$freeFrom = (float) setting('free_shipping_threshold', 0);
$perks = [
    ['truck', $freeFrom > 0 ? __('Envío gratis desde {monto}', ['monto' => money($freeFrom)]) : __('Envíos a toda Colombia')],
];
if (setting('pickup_enabled', '1') === '1') {
    $perks[] = ['store', __('Recoge gratis en el consultorio')];
}
$perks[] = ['shield', __('Compra segura')];

// Cupón de bienvenida (Ajustes → Oferta): solo si existe, está activo, vigente y con usos disponibles
$coupon = null;
$couponCode = trim((string) setting('offer_coupon'));
if ($couponCode !== '' && ($row = Coupons::find($couponCode))) {
    $now = now();
    $live = (!$row['starts_at'] || $row['starts_at'] <= $now) && (!$row['expires_at'] || $row['expires_at'] >= $now)
        && ($row['max_uses'] === null || (int) $row['used_count'] < (int) $row['max_uses']);
    if ($live) {
        $what = match ($row['discount_type']) {
            'percent' => __('{n}% de descuento', ['n' => rtrim(rtrim(number_format((float) $row['discount_value'], 1, ',', ''), '0'), ',')]),
            'free_shipping' => __('Envío gratis'),
            default => __('{monto} de descuento', ['monto' => money($row['discount_value'])]),
        };
        $coupon = ['code' => $row['code'], 'text' => $what . ((int) $row['first_order_only'] ? ' ' . __('en tu primera compra') : '')];
    }
}
?>
<section class="page-hero shop-hero<?= $slots ? ' has-showcase is-' . count($slots) : ' no-showcase' ?>">
  <div class="container">
    <div class="sh-copy">
      <nav class="breadcrumbs" aria-label="<?= e(__('Ruta de navegación')) ?>">
        <?php foreach ($crumbs as $i => $crumb): ?>
          <?php if ($i > 0): ?><span>/</span><?php endif; ?>
          <?php if (isset($crumb[1])): ?><a href="<?= e(url($crumb[1])) ?>"><?= e($crumb[0]) ?></a><?php else: ?><?= e($crumb[0]) ?><?php endif; ?>
        <?php endforeach; ?>
      </nav>
      <?php if (!$category): ?><span class="sh-eyebrow"><?= icon('sparkle') ?><?= e(__('Tienda en línea')) ?></span><?php endif; ?>
      <h1><?= e($title) ?></h1>
      <p class="sh-sub"><?= e($subtitle) ?></p>
      <ul class="sh-perks">
        <?php foreach ($perks as [$ico, $text]): ?>
          <li><?= icon($ico) ?><span><?= e($text) ?></span></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($coupon): ?>
        <div class="sh-coupon">
          <span class="sh-coupon-ico"><?= icon('gift') ?></span>
          <span class="sh-coupon-text"><?= e($coupon['text']) ?></span>
          <strong class="sh-coupon-code" data-copy-source><?= e($coupon['code']) ?></strong>
          <button class="sh-coupon-copy" type="button" data-copy-btn aria-label="<?= e(__('Copiar cupón')) ?>"><?= icon('copy') ?></button>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($slots): ?>
      <div class="sh-showcase" aria-label="<?= e(__('Destacados de la tienda')) ?>">
        <?php foreach ($slots as [$slot, $p]): ?>
          <?php $off = Content::discountPercent($p); ?>
          <a class="sh-card <?= $slot ?>" href="<?= e(url('/producto/' . $p['slug'] . '/')) ?>">
            <span class="sh-card-img">
              <img src="<?= e(media($p['image'])) ?>" alt="" width="320" height="400" <?= $slot === 'is-center' ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async">
              <?php if ($off): ?><span class="sh-card-off">-<?= $off ?>%</span><?php endif; ?>
            </span>
            <span class="sh-card-body">
              <span class="sh-card-name"><?= e(tr($p, 'name')) ?></span>
              <span class="sh-card-price"><?php [$fromPrice, $isFrom] = Variants::from($p); ?><strong><?= e(($p['sale_mode'] ?? 'linea') === 'consultar' ? __('Consultar valor') : ($isFrom ? __('Desde {monto}', ['monto' => money($fromPrice)]) : money($p['price']))) ?></strong><?php if ($off && !$isFrom): ?> <s><?= money($p['compare_price']) ?></s><?php endif; ?></span>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <?php partial('wave'); ?>
</section>
