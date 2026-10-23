<?php
/** @var array $summary */
$s = $summary;
?>
<?php partial('page-hero', [
    'title' => __('Carrito de compras'),
    'image' => '2025/10/home-2-scaled.jpg',
    'variant' => 'lila',
    'crumbs' => [[__('Inicio'), '/'], [__('Tienda'), '/tienda/'], [__('Carrito de compras')]],
]); ?>

<section class="section">
  <div class="container">

    <?php if (!$s['lines']): ?>
      <div class="empty-state mt-4">
        <?= icon('bag') ?>
        <h3><?= e(__('Tu carrito está vacío')) ?></h3>
        <p><?= e(__('Descubre nuestros paquetes de tratamientos y productos recomendados.')) ?></p>
        <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ir a la tienda')) ?></a>
      </div>
    <?php else: ?>
      <div class="cart-layout mt-2">
        <form action="<?= e(url('/carrito/actualizar/')) ?>" method="post" data-cart-form>
          <?= csrf_field() ?>
          <div class="table-wrap">
            <table class="cart-table">
              <thead>
                <tr><th><?= e(__('Producto')) ?></th><th class="col-price"><?= e(__('Precio')) ?></th><th><?= e(__('Cantidad')) ?></th><th><?= e(__('Subtotal')) ?></th><th><span class="sr-only"><?= e(__('Quitar')) ?></span></th></tr>
              </thead>
              <tbody>
                <?php foreach ($s['lines'] as $line): $p = $line['product']; ?>
                  <tr>
                    <td class="col-product">
                      <div class="cart-product">
                        <img src="<?= e(media($p['image'], 'img/producto.svg')) ?>" alt="" width="84" height="84">
                        <div>
                          <a href="<?= e(url('/producto/' . $p['slug'] . '/')) ?>"><?= e(tr($p, 'name')) ?></a>
                          <div class="type"><?= e($p['product_type'] === 'servicio' ? __('Paquete de tratamiento') : __('Producto')) ?> · <?= money($p['price']) ?></div>
                        </div>
                      </div>
                    </td>
                    <td class="col-price"><?= money($p['price']) ?></td>
                    <td>
                      <div class="qty" data-qty>
                        <button type="button" data-qty-minus aria-label="<?= e(__('Restar')) ?>"><?= icon('minus') ?></button>
                        <input type="number" name="cantidades[<?= (int) $p['id'] ?>]" value="<?= (int) $line['quantity'] ?>" min="0" max="<?= Cart::maxQuantity($p) ?>" aria-label="<?= e(__('Cantidad')) ?>" data-cart-qty>
                        <button type="button" data-qty-plus aria-label="<?= e(__('Sumar')) ?>"><?= icon('plus') ?></button>
                      </div>
                    </td>
                    <td><strong><?= money($line['line_total']) ?></strong></td>
                    <td>
                      <button class="remove-btn" type="submit" form="remove-<?= (int) $p['id'] ?>" aria-label="<?= e(__('Quitar {producto}', ['producto' => tr($p, 'name')])) ?>"><?= icon('trash') ?></button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="cart-actions">
            <a class="link-arrow" href="<?= e(url('/tienda/')) ?>"><?= icon('arrow-left') ?> <?= e(__('Seguir comprando')) ?></a>
            <button class="btn btn-outline" type="submit"><?= e(__('Actualizar carrito')) ?></button>
          </div>
        </form>
        <?php foreach ($s['lines'] as $line): ?>
          <form id="remove-<?= (int) $line['product']['id'] ?>" action="<?= e(url('/carrito/eliminar/')) ?>" method="post" class="hidden">
            <?= csrf_field() ?><input type="hidden" name="producto" value="<?= (int) $line['product']['id'] ?>">
          </form>
        <?php endforeach; ?>

        <aside class="summary-card">
          <h3><?= e(__('Resumen')) ?></h3>
          <div class="summary-row"><span><?= e(__('Subtotal')) ?></span><span><?= money($s['subtotal']) ?></span></div>
          <?php if ($s['coupon']): ?>
            <div class="summary-row">
              <span><?= e(__('Cupón')) ?> <strong><?= e($s['coupon']['code']) ?></strong>
                <form action="<?= e(url('/carrito/cupon/')) ?>" method="post" style="display:inline">
                  <?= csrf_field() ?><input type="hidden" name="quitar" value="1">
                  <button class="remove-btn small" type="submit" aria-label="<?= e(__('Quitar cupón')) ?>">×</button>
                </form>
              </span>
              <span class="discount">−<?= money($s['discount']) ?></span>
            </div>
          <?php else: ?>
            <form class="coupon-form" action="<?= e(url('/carrito/cupon/')) ?>" method="post">
              <?= csrf_field() ?>
              <label class="sr-only" for="cupon"><?= e(__('Cupón')) ?></label>
              <input id="cupon" type="text" name="cupon" placeholder="<?= e(__('Código de cupón')) ?>" autocomplete="off">
              <button class="btn btn-morado" type="submit"><?= e(__('Aplicar')) ?></button>
            </form>
          <?php endif; ?>
          <?php if ($s['needs_shipping']): ?>
            <div class="summary-row"><span><?= e(__('Envío')) ?></span><span class="small muted"><?= e(__('Se calcula en el siguiente paso')) ?></span></div>
          <?php endif; ?>
          <div class="summary-row total"><span><?= e(__('Total')) ?></span><span><?= money($s['subtotal'] - $s['discount']) ?></span></div>
          <a class="btn btn-block btn-lg mt-2" href="<?= e(url('/finalizar-compra/')) ?>"><?= e(__('Finalizar compra')) ?> <?= icon('arrow-right') ?></a>
          <p class="secure-note"><?= icon('lock') ?> <?= e(__('Compra segura')) ?></p>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</section>
