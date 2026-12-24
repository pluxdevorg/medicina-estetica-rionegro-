<?php
/**
 * Ficha de producto: galería deslizable, precio y oferta, compra, favoritos, cotizador de envío,
 * descripción, reseñas y relacionados. En móvil, barra fija inferior de compra.
 * @var array $product
 * @var array $images
 * @var ?array $treatment
 * @var array $related
 * @var bool $inWishlist
 * @var bool $reviewsEnabled
 * @var array $reviews
 * @var array $reviewSummary ['avg','count','dist']
 * @var array $canReview [bool, ?motivo]
 * @var ?array $userReview
 * @var array $options    opciones y paquetes del servicio (Variants::options)
 * @var int $selectedId   combinación elegida (?opcion=)
 */
require_once APP_PATH . '/views/shop/_ui.php';
shop_assets();
$p = $product;
$options = $options ?? [];
$bySession = (int) $p['sessions'] > 0;
$mode = $p['sale_mode'];
$sellable = $mode === 'linea';
$rowCount = array_sum(array_map(fn ($o) => count($o['rows']), $options));
$unnamed = Variants::unnamed($options);          // hay valores sin decir a qué corresponden: solo "Desde"
$unitPrices = array_map(fn ($o) => (float) $o['rows'][0]['price'], $options);
$fromPrice = $unitPrices ? min($unitPrices) : (float) $p['price'];
$selected = $p;
foreach ($sellable ? $options : [] as $o) {
    foreach ($o['rows'] as $r) {
        if ((int) $r['id'] === ($selectedId ?? 0)) {
            $selected = $r;
        }
    }
}
$discount = Content::discountPercent($selected);
$inStock = Content::inStock($p);
$max = Cart::maxQuantity($p);
$isService = $p['product_type'] === 'servicio';
$name = tr($p, 'name');
$images = $images ?: [null];
$savingsValue = $discount ? (float) $selected['compare_price'] - (float) $selected['price'] : 0;
$sum = $reviewSummary ?? ['avg' => 0, 'count' => 0, 'dist' => []];
[$can, $cantReason] = $canReview ?? [false, null];
$user = auth_user();
$freeFrom = (float) setting('free_shipping_threshold', 0);
$pickup = setting('pickup_enabled', '1') === '1';
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $name,
    'description' => excerpt(tr($p, 'short_description') ?: tr($p, 'description_html'), 300),
    'sku' => $p['sku'] ?: (string) $p['id'],
    'image' => array_map(fn ($img) => absolute_url(media($img)), array_filter($images)),
    'brand' => ['@type' => 'Brand', 'name' => $p['brand'] ?: __('Dra. Natalia Elejalde')],
    'offers' => array_filter([
        '@type' => 'Offer',
        'priceCurrency' => 'COP',
        'price' => number_format($fromPrice, 0, '.', ''),
        'priceValidUntil' => !empty($p['sale_ends_at']) ? date('Y-m-d', strtotime($p['sale_ends_at'])) : null,
        'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        'url' => absolute_url('/producto/' . $p['slug'] . '/'),
    ]),
];
if ($mode === 'consultar') {
    unset($schema['offers']);
} elseif ($mode === 'valoracion') {
    // Para Google: es un valor "desde", no el precio final
    $schema['offers'] = ['@type' => 'AggregateOffer', 'priceCurrency' => 'COP', 'lowPrice' => number_format($fromPrice, 0, '.', ''), 'offerCount' => max(1, count($options)), 'url' => $schema['offers']['url']];
}
if ($sum['count'] > 0) {
    $schema['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => $sum['avg'], 'reviewCount' => $sum['count']];
}
$oldRating = (int) old('calificacion', 0);
?>
<?= shop_texts() ?>
<section class="section pd-section">
  <div class="container">
    <nav class="breadcrumbs pd-crumbs" aria-label="<?= e(__('Ruta de navegación')) ?>">
      <a href="<?= e(url('/')) ?>"><?= e(__('Inicio')) ?></a><span aria-hidden="true">/</span>
      <a href="<?= e(url('/tienda/')) ?>"><?= e(__('Tienda')) ?></a><span aria-hidden="true">/</span>
      <?php if ($p['category_slug']): ?><a href="<?= e(url('/tienda/categoria/' . $p['category_slug'] . '/')) ?>"><?= e(tr($p, 'category_name')) ?></a><span aria-hidden="true">/</span><?php endif; ?>
      <span aria-current="page"><?= e($name) ?></span>
    </nav>

    <div class="pd">
      <div class="pd-gallery" data-pd-gallery>
        <div class="pd-stage">
          <div class="pd-track" data-pd-track tabindex="0" role="region" aria-roledescription="<?= e(__('carrusel')) ?>" aria-label="<?= e(__('Imágenes de {producto}', ['producto' => $name])) ?>">
            <?php foreach ($images as $i => $img): ?>
              <figure class="pd-slide" data-pd-slide>
                <img src="<?= e(media($img, 'img/producto.svg')) ?>" alt="<?= e($i === 0 ? $name : __('{producto}, imagen {n}', ['producto' => $name, 'n' => $i + 1])) ?>" width="700" height="700"<?= $i > 0 ? ' loading="lazy"' : ' fetchpriority="high"' ?> decoding="async">
              </figure>
            <?php endforeach; ?>
          </div>
          <?php if ($discount && $inStock): ?><span class="pc-label pc-label-sale pd-badge"><?= e('-' . $discount . '%') ?></span><?php endif; ?>
          <?= shop_wish_button($p, 'wish-btn pd-wish') ?>
          <?php if (count($images) > 1): ?>
            <button class="pd-nav pd-prev" type="button" data-pd-prev aria-label="<?= e(__('Imagen anterior')) ?>"><?= icon('arrow-left') ?></button>
            <button class="pd-nav pd-next" type="button" data-pd-next aria-label="<?= e(__('Imagen siguiente')) ?>"><?= icon('arrow-right') ?></button>
            <span class="pd-counter" aria-hidden="true"><span data-pd-current>1</span> / <?= count($images) ?></span>
          <?php endif; ?>
        </div>
        <?php if (count($images) > 1): ?>
          <div class="pd-thumbs">
            <?php foreach ($images as $i => $img): ?>
              <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-pd-thumb="<?= $i ?>" aria-label="<?= e(__('Ver imagen {n}', ['n' => $i + 1])) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>>
                <img src="<?= e(media($img, 'img/producto.svg')) ?>" alt="" width="80" height="80" loading="lazy">
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="pd-info">
        <?php if (tr($p, 'category_name')): ?><span class="eyebrow"><?= e(tr($p, 'category_name')) ?></span><?php endif; ?>
        <h1 class="pd-title"><?= e($name) ?></h1>
        <?php if ($p['brand']): ?><p class="pd-brand"><?= e(__('Marca:')) ?> <a href="<?= e(url('/tienda/?marca=' . rawurlencode($p['brand'])) . '#catalogo') ?>"><?= e($p['brand']) ?></a></p><?php endif; ?>
        <?php if ($reviewsEnabled && $sum['count'] > 0): ?>
          <a class="pd-rating" href="#opiniones"><?= shop_stars((float) $sum['avg']) ?><span><?= e($sum['count'] === 1 ? __('1 opinión') : __('{n} opiniones', ['n' => $sum['count']])) ?></span></a>
        <?php endif; ?>

        <div class="pd-price">
          <?php if ($mode === 'consultar'): ?>
            <span class="now"><?= e(__('Consultar valor')) ?></span>
          <?php elseif ($mode === 'valoracion' || (!$sellable && count($options) > 1)): ?>
            <span class="now"><small class="pd-from"><?= e(__('Desde')) ?></small> <?= money($fromPrice) ?></span>
          <?php else: ?>
            <span class="now" data-pv-now><?= money($selected['price']) ?></span>
            <s class="before"<?= $discount ? '' : ' hidden' ?>><span class="sr-only"><?= e(__('Antes:')) ?> </span><span data-pv-before><?= $discount ? money($selected['compare_price']) : '' ?></span></s>
            <span class="pd-save" data-pv-save<?= $discount ? '' : ' hidden' ?>><?= $discount ? e(__('Ahorras {monto} ({n}%)', ['monto' => money($savingsValue), 'n' => $discount])) : '' ?></span>
          <?php endif; ?>
        </div>
        <?php if (!empty($p['on_sale']) && !empty($p['sale_ends_at'])): ?>
          <p class="pd-sale-end"><?= icon('clock') ?> <?= e(__('Oferta válida hasta el {fecha}', ['fecha' => format_date($p['sale_ends_at'])])) ?></p>
        <?php endif; ?>

        <?php if (tr($p, 'short_description')): ?><p class="pd-lead"><?= nl2br(e(tr($p, 'short_description'))) ?></p><?php endif; ?>

        <?php if ($isService): ?>
          <p class="stock-line is-service"><span class="dot"></span><?= e($bySession ? __('Servicio · se realiza en el consultorio') : __('Paquete de tratamiento · se redime en el consultorio')) ?></p>
        <?php elseif (!$inStock): ?>
          <p class="stock-line is-out"><span class="dot"></span><?= e(__('Agotado por ahora')) ?></p>
        <?php elseif (Content::lowStock($p)): ?>
          <p class="stock-line is-low"><span class="dot"></span><?= e((int) $p['stock'] === 1 ? __('¡Queda 1 unidad!') : __('¡Últimas {n} unidades!', ['n' => (int) $p['stock']])) ?></p>
        <?php else: ?>
          <p class="stock-line"><span class="dot"></span><?= e(__('Disponible · listo para despachar')) ?></p>
        <?php endif; ?>

        <?php if (!$sellable): ?>
          <?php if ($mode === 'valoracion'): ?>
            <p class="pv-note"><?= icon('sparkle') ?><span><?= e(__('Es el valor más bajo de este servicio. En la valoración, la Dra. Natalia Elejalde revisa tu caso y te confirma el valor final antes de empezar.')) ?></span></p>
          <?php elseif ($mode === 'whatsapp' && $rowCount > 1 && !$unnamed): ?>
            <?= render_partial('shop/_options', ['options' => $options, 'selected' => 0, 'buy' => false]) ?>
          <?php elseif ($mode === 'whatsapp' && $unnamed): ?>
            <p class="pv-note"><?= icon('sparkle') ?><span><?= e(__('Este servicio tiene varios valores según lo que necesites. Escríbenos y te confirmamos el tuyo antes de agendar.')) ?></span></p>
          <?php endif; ?>
          <a class="btn btn-whatsapp btn-lg btn-block" href="<?= e(!$isService ? whatsapp_link(__('¡Hola! Quiero saber el precio de {producto}.', ['producto' => $name])) : ($mode === 'valoracion' ? Variants::valuationLink($name) : whatsapp_link(__('¡Hola! Quiero información y agendar {producto}.', ['producto' => $name])))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(!$isService ? __('Consultar por WhatsApp') : ($mode === 'valoracion' ? __('Agendar valoración') : __('Agendar por WhatsApp'))) ?></a>
        <?php elseif ($inStock): ?>
          <form class="pd-buy" id="pd-buy" action="<?= e(url('/carrito/agregar/')) ?>" method="post" data-add-to-cart data-pd-buy>
            <?= csrf_field() ?>
            <?php if ($rowCount > 1): ?>
              <?= render_partial('shop/_options', ['options' => $options, 'selected' => (int) $selected['id'], 'buy' => true]) ?>
            <?php else: ?>
              <input type="hidden" name="producto" value="<?= (int) $p['id'] ?>">
            <?php endif; ?>
            <div class="pd-buy-row">
              <div class="qty" data-qty>
                <button type="button" data-qty-minus aria-label="<?= e(__('Restar')) ?>"><?= icon('minus') ?></button>
                <input type="number" name="cantidad" value="1" min="1" max="<?= $max ?>" inputmode="numeric" aria-label="<?= e(__('Cantidad')) ?>">
                <button type="button" data-qty-plus aria-label="<?= e(__('Sumar')) ?>"><?= icon('plus') ?></button>
              </div>
              <button class="btn btn-lg pd-add" type="submit"><?= icon('bag') ?> <?= e(__('Agregar al carrito')) ?></button>
            </div>
            <button class="btn btn-lg btn-morado btn-block" type="submit" name="comprar" value="1" data-buy-now><?= e(__('Comprar ahora')) ?></button>
          </form>
        <?php else: ?>
          <a class="btn btn-whatsapp btn-lg btn-block" href="<?= e(whatsapp_link(__('¡Hola! Quiero saber cuándo llega {producto}.', ['producto' => $name]))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Avísame cuando llegue')) ?></a>
        <?php endif; ?>

        <?php if (!$isService): ?>
          <details class="pd-ship"<?= Shipping::destination() ? ' open' : '' ?>>
            <summary><?= icon('truck') ?><span><?= e(__('Calcula el envío a tu ciudad')) ?></span><?= icon('chevron-down') ?></summary>
            <?php
            $dest = Shipping::destination();
            // Misma base que /envios/cotizar/: el carrito actual (el umbral de envío gratis depende del total)
            $cartNow = $dest ? Cart::summary('envio', $dest) : null;
            $quote = $dest ? Shipping::quote($dest['department'], $dest['city'], $cartNow['subtotal'] - $cartNow['discount'], max((int) $cartNow['weight'], (int) ($p['weight_grams'] ?? 0))) : null;
            echo render_partial('shop/_quote', ['qid' => 'pd-sq', 'dest' => $dest, 'quote' => $quote, 'compact' => true]);
            ?>
            <a class="pd-ship-link" href="<?= e(url('/envios/')) ?>"><?= e(__('Ver costos y tiempos de envío')) ?> <?= icon('arrow-right') ?></a>
          </details>
        <?php endif; ?>

        <ul class="pd-trust">
          <?php if ($isService): ?>
            <?php if ($sellable): ?><li><?= icon('calendar') ?><span><?= e(__('Agenda tus sesiones por WhatsApp después de la compra')) ?></span></li><?php endif; ?>
            <li><?= icon('shield') ?><span><?= e($bySession ? __('La Dra. Natalia Elejalde valora tu caso antes de iniciar') : __('Incluye valoración médica con la Dra. Natalia Elejalde')) ?></span></li>
            <li><?= icon('store') ?><span><?= e(__('Se redime en el consultorio de Rionegro: no requiere envío')) ?></span></li>
          <?php else: ?>
            <li><?= icon('truck') ?><span><?= e(__('Envíos a toda Colombia')) ?><?= $freeFrom > 0 ? ' · ' . e(__('gratis desde {monto}', ['monto' => money($freeFrom)])) : '' ?></span></li>
            <?php if ($pickup): ?><li><?= icon('store') ?><span><?= e(__('Recoge gratis en el consultorio (Rionegro)')) ?></span></li><?php endif; ?>
          <?php endif; ?>
          <?php if ($sellable): ?><li><?= icon('lock') ?><span><?= e(Wompi::enabled() ? __('Pago seguro con tarjeta, PSE, Nequi o transferencia') : (Orders::bankReady() ? __('Pago seguro por transferencia o al coordinar por WhatsApp') : __('Confirmas tu pedido y coordinas el pago por WhatsApp'))) ?></span></li><?php endif; ?>
          <?php if ($treatment): ?><li><?= icon('sparkle') ?><span><?= e(__('Tratamiento relacionado:')) ?> <a href="<?= e(url('/' . $treatment['slug'] . '/')) ?>"><?= e(tr($treatment, 'title')) ?></a></span></li><?php endif; ?>
          <?php if ($p['sku']): ?><li class="muted small"><?= icon('tag') ?><span><?= e(__('Ref:')) ?> <?= e($p['sku']) ?></span></li><?php endif; ?>
        </ul>
      </div>
    </div>

    <?php if (trim(tr($p, 'description_html')) !== ''): ?>
      <div class="pd-block pd-desc">
        <h2><?= e(__('Descripción')) ?></h2>
        <div class="prose"><?= tr($p, 'description_html') ?></div>
      </div>
    <?php endif; ?>

    <?php if ($reviewsEnabled): ?>
      <div class="pd-block pd-reviews" id="opiniones">
        <h2><?= e(__('Opiniones')) ?></h2>
        <div class="rv-layout">
          <div class="rv-summary">
            <?php if ($sum['count'] > 0): ?>
              <p class="rv-avg"><?= e(is_en() ? number_format($sum['avg'], 1) : number_format($sum['avg'], 1, ',', '')) ?></p>
              <?= shop_stars((float) $sum['avg'], 'stars-lg') ?>
              <p class="small muted"><?= e($sum['count'] === 1 ? __('Basado en 1 opinión') : __('Basado en {n} opiniones', ['n' => $sum['count']])) ?></p>
              <ul class="rv-dist">
                <?php foreach ([5, 4, 3, 2, 1] as $star): ?>
                  <?php $n = (int) ($sum['dist'][$star] ?? 0); $pct = $sum['count'] ? round($n * 100 / $sum['count']) : 0; ?>
                  <li><span class="rv-dist-label"><?= e($star === 1 ? __('1 estrella') : __('{n} estrellas', ['n' => $star])) ?></span><span class="rv-bar"><span style="width:<?= $pct ?>%"></span></span><span class="rv-dist-n"><?= $n ?></span></li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p class="rv-empty-title"><?= e(__('Aún no hay opiniones')) ?></p>
              <p class="small muted"><?= e(__('Cuando alguien que lo compró nos cuente su experiencia, la verás aquí.')) ?></p>
            <?php endif; ?>

            <div class="rv-cta">
              <?php if ($userReview): ?>
                <p class="rv-note"><?= icon('check-circle') ?><span><?= e($userReview['status'] === 'aprobada' ? __('Ya dejaste tu opinión sobre este producto. ¡Gracias!') : ($userReview['status'] === 'pendiente' ? __('Recibimos tu opinión. La publicaremos cuando la revisemos.') : __('Tu opinión no se publicó. Si tienes dudas, escríbenos.'))) ?></span></p>
              <?php elseif ($can): ?>
                <a class="btn btn-outline btn-block" href="#escribir-opinion" data-rv-open><?= icon('edit') ?> <?= e(__('Escribir una opinión')) ?></a>
              <?php elseif (!$user): ?>
                <p class="rv-note"><?= icon('user') ?><span><?= e(__('¿Compraste este producto? Inicia sesión para contarnos qué te pareció.')) ?></span></p>
                <a class="btn btn-outline btn-block" href="<?= e(url('/mi-cuenta/ingresar/?volver=/producto/' . $p['slug'] . '/')) ?>"><?= e(__('Ingresar para opinar')) ?></a>
              <?php elseif ($cantReason): ?>
                <p class="rv-note"><?= icon('alert') ?><span><?= e($cantReason) ?></span></p>
              <?php endif; ?>
            </div>
          </div>

          <div class="rv-list">
            <?php if ($can && !$userReview): ?>
              <form class="rv-form" id="escribir-opinion" action="<?= e(url('/producto/' . $p['slug'] . '/resena/')) ?>" method="post" data-rv-form novalidate>
                <?= csrf_field() ?>
                <h3><?= e(__('Tu opinión')) ?></h3>
                <fieldset class="rv-stars-input">
                  <legend><?= e(__('Tu calificación *')) ?></legend>
                  <div class="rv-stars-row">
                    <?php for ($s = 5; $s >= 1; $s--): ?>
                      <input type="radio" id="rv-star-<?= $s ?>" name="calificacion" value="<?= $s ?>"<?= $oldRating === $s ? ' checked' : '' ?> required>
                      <label for="rv-star-<?= $s ?>" title="<?= e(__('{n} de 5 estrellas', ['n' => $s])) ?>"><span class="sr-only"><?= e(__('{n} de 5 estrellas', ['n' => $s])) ?></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.5l-5.9 3.1 1.2-6.5L2.5 9.5l6.6-.9z"/></svg></label>
                    <?php endfor; ?>
                  </div>
                  <p class="field-error" data-error-for="calificacion" hidden></p>
                </fieldset>
                <div class="field">
                  <label for="rv-titulo"><?= e(__('Título (opcional)')) ?></label>
                  <input id="rv-titulo" type="text" name="titulo" maxlength="150" value="<?= e(old('titulo')) ?>">
                </div>
                <div class="field">
                  <label for="rv-comentario"><?= e(__('Tu experiencia *')) ?></label>
                  <textarea id="rv-comentario" name="comentario" rows="4" minlength="10" maxlength="2000" required placeholder="<?= e(__('¿Qué te gustó? ¿Cómo lo usaste?')) ?>"><?= e(old('comentario')) ?></textarea>
                  <p class="field-error" data-error-for="comentario" hidden></p>
                </div>
                <p class="small muted"><?= e(__('Publicamos las opiniones después de revisarlas. No incluyas enlaces ni datos personales.')) ?></p>
                <p class="form-message" data-rv-message role="status"></p>
                <button class="btn" type="submit"><?= e(__('Enviar opinión')) ?></button>
              </form>
            <?php endif; ?>

            <?php foreach ($reviews as $r): ?>
              <article class="rv-item">
                <header>
                  <?= shop_stars((float) $r['rating']) ?>
                  <?php if ($r['title']): ?><h3><?= e($r['title']) ?></h3><?php endif; ?>
                </header>
                <p><?= nl2br(e($r['comment'])) ?></p>
                <footer>
                  <strong><?= e($r['author_name']) ?></strong>
                  <?php if ((int) $r['is_verified']): ?><span class="rv-verified"><?= icon('check-circle') ?><?= e(__('Compra verificada')) ?></span><?php endif; ?>
                  <time datetime="<?= e(substr((string) ($r['approved_at'] ?: $r['created_at']), 0, 10)) ?>"><?= e(format_date($r['approved_at'] ?: $r['created_at'])) ?></time>
                </footer>
                <?php if ($r['admin_reply']): ?>
                  <div class="rv-reply"><strong><?= e(__('Respuesta de la Dra. Natalia Elejalde')) ?></strong><p><?= nl2br(e($r['admin_reply'])) ?></p></div>
                <?php endif; ?>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
<section class="section section-crema pd-related">
  <div class="container">
    <div class="section-head"><h2><?= e(__('También te puede gustar')) ?></h2></div>
    <div class="product-grid cols-4">
      <?php foreach ($related as $r): ?><?php partial('product-card', ['p' => $r]); ?><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($inStock && $sellable): ?>
  <div class="pd-sticky" data-pd-sticky aria-hidden="true">
    <div class="pd-sticky-price">
      <span class="pd-sticky-name"><?= e($name) ?></span>
      <span class="now" data-pv-now><?= money($selected['price']) ?></span> <s class="before"<?= $discount ? '' : ' hidden' ?>><span data-pv-before><?= $discount ? money($selected['compare_price']) : '' ?></span></s>
    </div>
    <button class="btn pd-sticky-btn" type="submit" form="pd-buy" tabindex="-1"><?= icon('bag') ?> <?= e(__('Agregar')) ?></button>
  </div>
<?php endif; ?>

<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
