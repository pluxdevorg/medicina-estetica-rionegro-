<?php
/**
 * Carrito: líneas con cantidad editable (sin recargar con JS; con "Actualizar" sin JS), cupón,
 * cotizador de envío, ahorro por ofertas y resumen fijo (escritorio) / barra inferior (móvil).
 * @var array $summary Cart::summary('envio')
 */
require_once APP_PATH . '/views/shop/_ui.php';
shop_assets();
$s = $summary;
$fp = $s['free_shipping_progress'];
$shipLabel = !$s['needs_shipping'] ? __('No aplica')
    : (!$s['shipping_known'] ? __('Se calcula al elegir tu ciudad') : ($s['shipping'] > 0 ? money($s['shipping']) : __('Gratis')));
?>
<?= shop_texts() ?>
<?php partial('page-hero', [
    'title' => __('Carrito de compras'),
    'image' => '2025/10/home-2-scaled.jpg',
    'variant' => 'lila',
    'crumbs' => [[__('Inicio'), '/'], [__('Tienda'), '/tienda/'], [__('Carrito de compras')]],
]); ?>

<section class="section cart-section">
  <div class="container">
    <?php if (!$s['lines']): ?>
      <div class="empty-state shop-empty">
        <?= icon('bag') ?>
        <h2><?= e(__('Tu carrito está vacío')) ?></h2>
        <p><?= e(__('Descubre nuestros paquetes de tratamientos y productos recomendados.')) ?></p>
        <div class="btn-row" style="justify-content:center">
          <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ir a la tienda')) ?></a>
          <a class="link-arrow" href="<?= e(url('/favoritos/')) ?>"><?= e(__('Ver mis favoritos')) ?> <?= icon('arrow-right') ?></a>
        </div>
      </div>
    <?php else: ?>
      <ol class="co-steps" aria-label="<?= e(__('Pasos de la compra')) ?>">
        <li class="is-current" aria-current="step"><span>1</span><?= e(__('Carrito')) ?></li>
        <li><span>2</span><?= e(__('Datos y entrega')) ?></li>
        <li><span>3</span><?= e(__('Pago')) ?></li>
      </ol>

      <div class="cart-page" data-cart-page>
        <div class="cart-main">
          <div class="free-ship" data-free-ship<?= $fp ? '' : ' hidden' ?>>
            <p data-free-ship-text><?= $fp ? e($fp['missing'] > 0 ? __('Te faltan {monto} para el envío gratis.', ['monto' => money($fp['missing'])]) : __('¡Tu pedido tiene envío gratis!')) : '' ?></p>
            <div class="free-ship-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int) ($fp['percent'] ?? 0) ?>" aria-label="<?= e(__('Progreso hacia el envío gratis')) ?>"><span data-free-ship-fill style="width:<?= (int) ($fp['percent'] ?? 0) ?>%"></span></div>
          </div>

          <form id="cart-form" action="<?= e(url('/carrito/actualizar/')) ?>" method="post" data-cart-lines>
            <?= csrf_field() ?>
            <ul class="cart-lines">
              <?php foreach ($s['lines'] as $line): $p = $line['product']; $pid = (int) $p['id']; $name = tr($p, 'name'); ?>
                <li class="cart-line" data-line="<?= $pid ?>">
                  <a class="cl-img" href="<?= e(url('/producto/' . $p['slug'] . '/')) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e(media($p['image'], 'img/producto.svg')) ?>" alt="" width="96" height="96" loading="lazy"></a>
                  <div class="cl-info">
                    <a class="cl-name" href="<?= e(url('/producto/' . $p['slug'] . '/')) ?>"><?= e($name) ?></a>
                    <span class="cl-type"><?= $p['product_type'] === 'servicio' ? icon('sparkle') . e(__('Servicio · se realiza en el consultorio')) : icon('truck') . e(__('Producto con envío')) ?></span>
                    <span class="cl-unit"><?= money($p['price']) ?><?php if ($p['compare_price']): ?> <s><?= money($p['compare_price']) ?></s><?php endif; ?></span>
                  </div>
                  <div class="cl-qty">
                    <div class="qty qty-sm" data-qty>
                      <button type="button" data-qty-minus aria-label="<?= e(__('Restar')) ?>"><?= icon('minus') ?></button>
                      <input type="number" name="cantidades[<?= $pid ?>]" value="<?= (int) $line['quantity'] ?>" min="1" max="<?= Cart::maxQuantity($p) ?>" inputmode="numeric" aria-label="<?= e(__('Cantidad de {producto}', ['producto' => $name])) ?>" data-cl-qty="<?= $pid ?>">
                      <button type="button" data-qty-plus aria-label="<?= e(__('Sumar')) ?>"><?= icon('plus') ?></button>
                    </div>
                  </div>
                  <strong class="cl-total" data-cl-total><?= money($line['line_total']) ?></strong>
                  <button class="cl-remove" type="submit" form="remove-<?= $pid ?>" data-cl-remove="<?= $pid ?>" aria-label="<?= e(__('Quitar {producto}', ['producto' => $name])) ?>"><?= icon('trash') ?></button>
                </li>
              <?php endforeach; ?>
            </ul>
            <div class="cart-actions">
              <a class="link-arrow" href="<?= e(url('/tienda/')) ?>"><?= icon('arrow-left') ?> <?= e(__('Seguir comprando')) ?></a>
              <button class="btn btn-outline btn-sm no-js-only" type="submit"><?= e(__('Actualizar carrito')) ?></button>
            </div>
          </form>
          <?php foreach ($s['lines'] as $line): ?>
            <form id="remove-<?= (int) $line['product']['id'] ?>" action="<?= e(url('/carrito/eliminar/')) ?>" method="post" hidden>
              <?= csrf_field() ?><input type="hidden" name="producto" value="<?= (int) $line['product']['id'] ?>">
            </form>
          <?php endforeach; ?>
        </div>

        <aside class="cart-summary" aria-labelledby="cart-sum-title">
          <h2 id="cart-sum-title"><?= e(__('Resumen del pedido')) ?></h2>
          <div class="summary-row"><span><?= e(__('Subtotal')) ?> <span class="muted small" data-sum-count>(<?= e($s['count'] === 1 ? __('1 producto') : __('{n} productos', ['n' => $s['count']])) ?>)</span></span><span data-sum="subtotal"><?= money($s['subtotal']) ?></span></div>
          <div class="summary-row" data-sum-row="savings"<?= $s['savings'] > 0 ? '' : ' hidden' ?>><span><?= e(__('Ahorras con las ofertas')) ?></span><span class="discount" data-sum="savings"><?= money($s['savings']) ?></span></div>

          <?php if ($s['coupon']): ?>
            <div class="summary-row coupon-applied">
              <span class="coupon-chip"><?= icon('tag') ?><?= e($s['coupon']['code']) ?>
                <form action="<?= e(url('/carrito/cupon/')) ?>" method="post">
                  <?= csrf_field() ?><input type="hidden" name="quitar" value="1">
                  <button type="submit" aria-label="<?= e(__('Quitar cupón {code}', ['code' => $s['coupon']['code']])) ?>" data-submit-loading><?= icon('close') ?></button>
                </form>
              </span>
              <span class="discount" data-sum="discount"><?= $s['free_shipping_coupon'] && $s['discount'] <= 0 ? e(__('Envío gratis')) : '−' . money($s['discount']) ?></span>
            </div>
          <?php else: ?>
            <form class="coupon-box" action="<?= e(url('/carrito/cupon/')) ?>" method="post">
              <?= csrf_field() ?>
              <label for="cupon"><?= e(__('¿Tienes un código promocional?')) ?></label>
              <div class="coupon-row">
                <input id="cupon" type="text" name="cupon" placeholder="<?= e(__('Código')) ?>" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="40" required>
                <button class="btn btn-morado" type="submit" data-submit-loading><?= e(__('Aplicar')) ?></button>
              </div>
            </form>
          <?php endif; ?>

          <?php if ($s['needs_shipping']): ?>
            <div class="summary-row"><span><?= e(__('Envío')) ?><?php if ($s['shipping_known'] && !empty($s['destination']['city'])): ?> <span class="small muted" data-sum="city">(<?= e($s['destination']['city']) ?>)</span><?php endif; ?></span>
              <span data-sum="shipping" class="<?= $s['shipping_known'] ? '' : 'small muted' ?>"><?= e($shipLabel) ?></span>
            </div>
            <details class="cart-ship"<?= $s['shipping_known'] ? '' : ' open' ?>>
              <summary><?= icon('truck') ?><span><?= e($s['shipping_known'] ? __('Cambiar ciudad de envío') : __('Calcular envío')) ?></span><?= icon('chevron-down') ?></summary>
              <?php echo render_partial('shop/_quote', ['qid' => 'cart-sq', 'dest' => $s['destination'], 'quote' => $s['shipping_quote'], 'compact' => true]); ?>
            </details>
          <?php endif; ?>

          <div class="summary-row total"><span><?= e(__('Total')) ?></span><span data-sum="total"><?= money($s['total']) ?></span></div>
          <a class="btn btn-block btn-lg" href="<?= e(url('/finalizar-compra/')) ?>"><?= e(__('Finalizar compra')) ?> <?= icon('arrow-right') ?></a>
          <p class="secure-note"><?= icon('lock') ?> <?= e(__('Compra segura')) ?></p>
          <?php if ($s['needs_shipping']): ?><p class="small text-center mb-0"><a href="<?= e(url('/envios/')) ?>"><?= e(__('Ver costos y tiempos de envío')) ?></a></p><?php endif; ?>
        </aside>
      </div>

      <div class="cart-sticky" data-cart-sticky>
        <div><span class="small"><?= e(__('Total')) ?></span><strong data-sum="total"><?= money($s['total']) ?></strong></div>
        <a class="btn" href="<?= e(url('/finalizar-compra/')) ?>"><?= e(__('Finalizar compra')) ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>
