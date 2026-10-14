<?php
/**
 * Finalizar compra.
 * @var array $summary
 * @var array $summaryShip
 * @var array $summaryPickup
 * @var array $methods
 * @var ?array $user
 */
$s = $summary;
$u = $user ?? [];
$val = fn (string $field, string $userKey) => old($field, $u[$userKey] ?? '');
$delivery = old('entrega', 'envio') === 'recoger' ? 'recoger' : 'envio';
$pickupEnabled = setting('pickup_enabled', '1') === '1';
if (!$pickupEnabled) {
    $delivery = 'envio';
}
$selectedMethod = old('pago', array_key_first($methods) ?? '');
?>
<section class="section" style="padding-top:60px">
  <div class="container">
    <h1 style="font-size:clamp(2rem,4vw,3rem)"><?= e(__('Finalizar compra')) ?></h1>
    <?php if (!$user): ?>
      <p><?= e(__('¿Ya tienes cuenta?')) ?> <a href="<?= e(url('/mi-cuenta/ingresar/?volver=/finalizar-compra/')) ?>"><?= e(__('Ingresa aquí')) ?></a> <?= e(__('para llenar tus datos más rápido. También puedes comprar como invitada(o).')) ?></p>
    <?php endif; ?>

    <?php if (!$methods): ?>
      <div class="alert alert-inline alert-error"><?= icon('alert') ?><span><?= e(__('La tienda no tiene métodos de pago activos en este momento. Escríbenos por WhatsApp para completar tu compra.')) ?></span></div>
    <?php endif; ?>

    <div class="checkout-layout mt-2">
      <form id="checkout-form" action="<?= e(url('/finalizar-compra/')) ?>" method="post" data-checkout novalidate>
        <?= csrf_field() ?>

        <div class="checkout-block">
          <h3><span class="step">1</span> <?= e(__('Tus datos')) ?></h3>
          <div class="form-grid">
            <div class="field full">
              <label for="co-nombre"><?= e(__('Nombre completo *')) ?></label>
              <input id="co-nombre" type="text" name="nombre" value="<?= e($val('nombre', 'name')) ?>" required autocomplete="name">
            </div>
            <div class="field">
              <label for="co-email"><?= e(__('Correo electrónico *')) ?></label>
              <input id="co-email" type="email" name="email" value="<?= e($val('email', 'email')) ?>" required autocomplete="email">
              <span class="hint"><?= e(__('Aquí te enviaremos la confirmación del pedido.')) ?></span>
            </div>
            <div class="field">
              <label for="co-tel"><?= e(__('Celular / WhatsApp *')) ?></label>
              <input id="co-tel" type="tel" name="telefono" value="<?= e($val('telefono', 'phone')) ?>" required autocomplete="tel">
            </div>
            <div class="field">
              <label for="co-doc"><?= e(__('Cédula / NIT')) ?></label>
              <input id="co-doc" type="text" name="documento" value="<?= e($val('documento', 'document')) ?>" autocomplete="off">
              <span class="hint"><?= e(__('Necesaria para la factura electrónica.')) ?></span>
            </div>
          </div>
        </div>

        <?php if ($s['needs_shipping']): ?>
          <div class="checkout-block">
            <h3><span class="step">2</span> <?= e(__('Entrega')) ?></h3>
            <div class="option-cards">
              <label class="option-card">
                <input type="radio" name="entrega" value="envio" <?= $delivery === 'envio' ? 'checked' : '' ?> data-delivery>
                <div><strong><?= e(__('Envío a domicilio')) ?></strong><span><?= e(__('Entrega en 2 a 6 días hábiles a toda Colombia.')) ?></span></div>
                <span class="price-tag"><?= $summaryShip['shipping'] > 0 ? money($summaryShip['shipping']) : e(__('Gratis')) ?></span>
              </label>
              <?php if ($pickupEnabled): ?>
                <label class="option-card">
                  <input type="radio" name="entrega" value="recoger" <?= $delivery === 'recoger' ? 'checked' : '' ?> data-delivery>
                  <div><strong><?= e(__('Recoger en el consultorio')) ?></strong><span><?= e(setting_l('address')) ?>, <?= e(setting('city')) ?>.</span></div>
                  <span class="price-tag"><?= e(__('Gratis')) ?></span>
                </label>
              <?php endif; ?>
            </div>
            <div class="form-grid mt-2" data-address-fields <?= $delivery === 'recoger' ? 'hidden' : '' ?>>
              <div class="field full">
                <label for="co-dir"><?= e(__('Dirección *')) ?></label>
                <input id="co-dir" type="text" name="direccion" value="<?= e($val('direccion', 'address')) ?>" placeholder="<?= e(__('Calle, número, apartamento, barrio')) ?>" autocomplete="street-address">
              </div>
              <div class="field">
                <label for="co-ciudad"><?= e(__('Ciudad / municipio *')) ?></label>
                <input id="co-ciudad" type="text" name="ciudad" value="<?= e($val('ciudad', 'city')) ?>" autocomplete="address-level2">
              </div>
              <div class="field">
                <label for="co-depto"><?= e(__('Departamento *')) ?></label>
                <select id="co-depto" name="departamento" autocomplete="address-level1">
                  <option value=""><?= e(__('Selecciona…')) ?></option>
                  <?php $dep = $val('departamento', 'department') ?: 'Antioquia'; ?>
                  <?php foreach (colombia_departments() as $d): ?>
                    <option <?= $dep === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
        <?php else: ?>
          <input type="hidden" name="entrega" value="recoger">
        <?php endif; ?>

        <div class="checkout-block">
          <h3><span class="step"><?= $s['needs_shipping'] ? 3 : 2 ?></span> <?= e(__('Método de pago')) ?></h3>
          <div class="option-cards">
            <?php foreach ($methods as $key => $m): ?>
              <label class="option-card">
                <input type="radio" name="pago" value="<?= e($key) ?>" <?= $selectedMethod === $key ? 'checked' : '' ?> data-payment>
                <div><strong><?= e($m['label']) ?></strong><span><?= e($m['description']) ?></span></div>
              </label>
            <?php endforeach; ?>
          </div>
          <div class="field mt-2">
            <label for="co-notas"><?= e(__('Notas del pedido (opcional)')) ?></label>
            <textarea id="co-notas" name="notas" rows="3" style="min-height:90px" placeholder="<?= e(__('Indicaciones para la entrega, horario preferido para tus sesiones…')) ?>"><?= e(old('notas')) ?></textarea>
          </div>
          <label class="check mt-2">
            <input type="checkbox" name="terminos" value="1" required>
            <span><?= e(__('He leído y acepto los')) ?> <a href="<?= e(url('/terminos-y-condiciones/')) ?>" target="_blank"><?= e(__('términos y condiciones')) ?></a> <?= e(__('y la')) ?> <a href="<?= e(url('/politica-de-privacidad/')) ?>" target="_blank"><?= e(__('política de tratamiento de datos')) ?></a>.</span>
          </label>
        </div>
      </form>

      <aside class="summary-card">
        <h3><?= e(__('Tu pedido')) ?></h3>
        <div class="mini-lines">
          <?php foreach ($s['lines'] as $line): $p = $line['product']; ?>
            <div class="mini-line">
              <img src="<?= e(media($p['image'], 'img/producto.svg')) ?>" alt="" width="56" height="56">
              <div><?= e(tr($p, 'name')) ?><div class="qty-badge"><?= e(__('Cantidad:')) ?> <?= (int) $line['quantity'] ?></div></div>
              <strong><?= money($line['line_total']) ?></strong>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (!$s['coupon']): ?>
          <form class="coupon-form" action="<?= e(url('/carrito/cupon/')) ?>" method="post">
            <?= csrf_field() ?><input type="hidden" name="volver" value="checkout">
            <label class="sr-only" for="cupon-co"><?= e(__('Cupón')) ?></label>
            <input id="cupon-co" type="text" name="cupon" placeholder="<?= e(__('Código de cupón')) ?>" autocomplete="off">
            <button class="btn btn-morado" type="submit"><?= e(__('Aplicar')) ?></button>
          </form>
        <?php endif; ?>

        <div class="summary-row"><span><?= e(__('Subtotal')) ?></span><span><?= money($s['subtotal']) ?></span></div>
        <?php if ($s['coupon']): ?>
          <div class="summary-row"><span><?= e(__('Cupón')) ?> <?= e($s['coupon']['code']) ?></span><span class="discount">−<?= money($s['discount']) ?></span></div>
        <?php endif; ?>
        <?php if ($s['needs_shipping']): ?>
          <div class="summary-row"><span><?= e(__('Envío')) ?></span>
            <span data-shipping-label data-ship="<?= e($summaryShip['shipping'] > 0 ? money($summaryShip['shipping']) : __('Gratis')) ?>" data-pickup="<?= e(__('Gratis')) ?>"><?= $delivery === 'recoger' || $summaryShip['shipping'] <= 0 ? e(__('Gratis')) : money($summaryShip['shipping']) ?></span>
          </div>
        <?php endif; ?>
        <div class="summary-row total"><span><?= e(__('Total')) ?></span>
          <span data-total-label data-ship="<?= e(money($summaryShip['total'])) ?>" data-pickup="<?= e(money($summaryPickup['total'])) ?>"><?= money($delivery === 'recoger' ? $summaryPickup['total'] : $summaryShip['total']) ?></span>
        </div>
        <button class="btn btn-block btn-lg mt-2" type="submit" form="checkout-form" data-checkout-submit <?= !$methods ? 'disabled' : '' ?>><?= e(__('Confirmar pedido')) ?></button>
        <p class="secure-note"><?= icon('lock') ?> <?= e(__('Tus datos están protegidos')) ?></p>
      </aside>
    </div>
  </div>
</section>
