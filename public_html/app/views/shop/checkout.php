<?php
/**
 * Finalizar compra (los nombres de los campos y las reglas del servidor no cambian).
 * Pasos: datos → entrega (domicilio con cotización por municipio / recoger) → pago.
 * Los errores del servidor se muestran junto a cada campo (y en un resumen arriba).
 * @var array $summary
 * @var array $summaryShip
 * @var array $summaryPickup
 * @var ?array $destination
 * @var array $methods
 * @var ?array $user
 */
require_once APP_PATH . '/views/shop/_ui.php';
shop_assets();
$s = $summary;
$u = $user ?? [];
$val = fn (string $field, string $userKey) => old($field, $u[$userKey] ?? '');
$pickupEnabled = setting('pickup_enabled', '1') === '1';
$delivery = old('entrega', 'envio') === 'recoger' && $pickupEnabled ? 'recoger' : 'envio';
$dest = $destination ?? null;
$shipKnown = $summaryShip['shipping_known'];
$shipQuote = $summaryShip['shipping_quote'];
$shipText = !$shipKnown ? __('Se calcula al elegir tu ciudad') : ($summaryShip['shipping'] > 0 ? money($summaryShip['shipping']) : __('Gratis'));
$shipTag = !$shipKnown ? __('Según tu ciudad') : $shipText; // versión corta para la tarjeta de entrega
$codBlocked = $s['needs_shipping'] && $shipKnown && $shipQuote && !$shipQuote['cod'];
$selectedMethod = old('pago', array_key_first($methods) ?? '');
if ($codBlocked && $delivery === 'envio' && $selectedMethod === 'contraentrega') {
    $selectedMethod = array_key_first(array_diff_key($methods, ['contraentrega' => 1])) ?? '';
}

// Errores del último envío: se sacan de los avisos flotantes y se ubican junto a su campo
$fieldErrors = [];
$generalErrors = [];
$notices = [];
$keep = [];
$known = [
    __('Escribe tu nombre completo.') => 'nombre',
    __('Escribe un correo electrónico válido.') => 'email',
    __('Escribe un número de celular válido.') => 'telefono',
    __('Completa la dirección, ciudad y departamento de envío.') => 'direccion',
    __('Elige el departamento de la lista.') => 'departamento',
    __('Selecciona un método de pago.') => 'pago',
    __('Debes aceptar los términos y condiciones y la política de datos.') => 'terminos',
    __('Debes aceptar los términos y condiciones de la Tarjeta VIP.') => 'terminos_vip',
];
foreach ($_SESSION['_flash'] ?? [] as $f) {
    if ($f['type'] === 'error') {
        $field = $known[$f['message']] ?? null;
        if ($field === null && preg_match('/municipio|municipality/i', $f['message'])) {
            $field = 'ciudad';
        }
        if ($field === null && preg_match('/contra entrega|cash on delivery|pago en línea|online payment/i', $f['message'])) {
            $field = 'pago';
        }
        if ($field !== null) {
            $fieldErrors[$field] = $f['message'];
        } else {
            $generalErrors[] = $f['message'];
        }
    } elseif ($f['type'] === 'info') {
        $notices[] = $f['message'];
    } else {
        $keep[] = $f;
    }
}
$_SESSION['_flash'] = $keep;
if (isset($fieldErrors['direccion']) && trim((string) old('direccion')) !== '') {
    // El aviso habla de dirección, ciudad y departamento: se ubica en el que falte
    $fieldErrors[trim((string) old('ciudad')) === '' ? 'ciudad' : 'departamento'] = $fieldErrors['direccion'];
    unset($fieldErrors['direccion']);
}
$err = function (string $field) use ($fieldErrors): string {
    return isset($fieldErrors[$field])
        ? '<p class="field-error" id="err-' . e($field) . '" data-error-for="' . e($field) . '">' . icon('alert') . '<span>' . e($fieldErrors[$field]) . '</span></p>'
        : '<p class="field-error" id="err-' . e($field) . '" data-error-for="' . e($field) . '" hidden></p>';
};
$inv = fn (string $field) => isset($fieldErrors[$field]) ? ' aria-invalid="true" aria-describedby="err-' . $field . '"' : ' aria-describedby="err-' . $field . '"';
$step = 1;
$methodIcons = ['wompi' => 'credit-card', 'transferencia' => 'store', 'contraentrega' => 'bag', 'whatsapp' => 'whatsapp'];
$totalShip = money($summaryShip['total']);
$totalPickup = money($summaryPickup['total']);
?>
<?= shop_texts() ?>
<section class="section co-section">
  <div class="container">
    <ol class="co-steps" aria-label="<?= e(__('Pasos de la compra')) ?>">
      <li class="is-done"><a href="<?= e(url('/carrito/')) ?>"><span><?= icon('check') ?></span><?= e(__('Carrito')) ?></a></li>
      <li class="is-current" aria-current="step"><span>2</span><?= e(__('Datos y entrega')) ?></li>
      <li><span>3</span><?= e(__('Pago')) ?></li>
    </ol>
    <h1 class="co-title"><?= e(__('Finalizar compra')) ?></h1>
    <?php if (!$user): ?>
      <p class="co-login"><?= icon('user') ?><span><?= e(__('¿Ya tienes cuenta?')) ?> <a href="<?= e(url('/mi-cuenta/ingresar/?volver=/finalizar-compra/')) ?>"><?= e(GoogleLogin::configured() ? __('Ingresa con Google o con un código') : __('Ingresa')) ?></a> <?= e(__('para llenar tus datos más rápido. También puedes comprar como invitada(o).')) ?></span></p>
    <?php endif; ?>

    <?php if (!$methods): ?>
      <div class="alert alert-inline alert-error"><?= icon('alert') ?><span><?= e(__('La tienda no tiene métodos de pago activos en este momento. Escríbenos por WhatsApp para completar tu compra.')) ?></span></div>
    <?php endif; ?>
    <?php foreach ($notices as $n): ?>
      <div class="alert alert-inline alert-info" role="status"><?= icon('sparkle') ?><span><?= e($n) ?></span></div>
    <?php endforeach; ?>
    <?php if ($fieldErrors || $generalErrors): ?>
      <div class="alert alert-inline alert-error co-errors" role="alert" tabindex="-1" data-co-errors>
        <?= icon('alert') ?>
        <div>
          <strong><?= e(__('Revisa estos datos para continuar:')) ?></strong>
          <ul><?php foreach (array_merge(array_values($fieldErrors), $generalErrors) as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
        </div>
      </div>
    <?php endif; ?>

    <div class="co-layout">
      <aside class="co-aside" aria-labelledby="co-sum-title">
        <details class="co-summary" open data-co-summary>
          <summary>
            <span class="co-sum-head"><?= icon('bag') ?><span id="co-sum-title"><?= e(__('Tu pedido')) ?></span><span class="co-sum-toggle-text"><?= e(__('Ver detalle')) ?></span><?= icon('chevron-down') ?></span>
            <strong class="co-sum-total" data-total-label data-ship="<?= e($totalShip) ?>" data-pickup="<?= e($totalPickup) ?>"><?= $delivery === 'recoger' ? $totalPickup : $totalShip ?></strong>
          </summary>
          <div class="co-sum-body">
            <ul class="mini-lines">
              <?php foreach ($s['lines'] as $line): $p = $line['product']; ?>
                <li class="mini-line">
                  <span class="mini-img"><img src="<?= e(media($p['image'], 'img/producto.svg')) ?>" alt="" width="56" height="56" loading="lazy"><span class="mini-qty"><?= (int) $line['quantity'] ?></span></span>
                  <span><?= e(tr($p, 'name')) ?><span class="qty-badge"><?= e($p['product_type'] === 'servicio' ? __('Servicio') : __('Producto')) ?> · <?= money($p['price']) ?></span></span>
                  <strong><?= money($line['line_total']) ?></strong>
                </li>
              <?php endforeach; ?>
            </ul>
            <a class="small co-edit" href="<?= e(url('/carrito/')) ?>"><?= icon('edit') ?> <?= e(__('Editar carrito')) ?></a>

            <?php if (!$s['coupon']): ?>
              <form class="coupon-box" action="<?= e(url('/carrito/cupon/')) ?>" method="post">
                <?= csrf_field() ?><input type="hidden" name="volver" value="checkout">
                <label for="cupon-co"><?= e(__('¿Tienes un código promocional?')) ?></label>
                <div class="coupon-row">
                  <input id="cupon-co" type="text" name="cupon" placeholder="<?= e(__('Código')) ?>" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="40" required>
                  <button class="btn btn-morado" type="submit" data-submit-loading><?= e(__('Aplicar')) ?></button>
                </div>
              </form>
            <?php endif; ?>

            <div class="summary-row"><span><?= e(__('Subtotal')) ?></span><span><?= money($s['subtotal']) ?></span></div>
            <?php if ($s['savings'] > 0): ?><div class="summary-row"><span><?= e(__('Ahorras con las ofertas')) ?></span><span class="discount"><?= money($s['savings']) ?></span></div><?php endif; ?>
            <?php if ($s['coupon']): ?>
              <div class="summary-row coupon-applied">
                <span class="coupon-chip"><?= icon('tag') ?><?= e($s['coupon']['code']) ?>
                  <form action="<?= e(url('/carrito/cupon/')) ?>" method="post">
                    <?= csrf_field() ?><input type="hidden" name="quitar" value="1"><input type="hidden" name="volver" value="checkout">
                    <button type="submit" aria-label="<?= e(__('Quitar cupón {code}', ['code' => $s['coupon']['code']])) ?>" data-submit-loading><?= icon('close') ?></button>
                  </form>
                </span>
                <span class="discount"><?= $s['free_shipping_coupon'] && $s['discount'] <= 0 ? e(__('Envío gratis')) : '−' . money($s['discount']) ?></span>
              </div>
            <?php endif; ?>
            <?php if ($s['needs_shipping']): ?>
              <div class="summary-row"><span><?= e(__('Envío')) ?></span>
                <span data-shipping-label data-ship="<?= e($shipText) ?>" data-pickup="<?= e(__('Gratis')) ?>"><?= e($delivery === 'recoger' ? __('Gratis') : $shipText) ?></span>
              </div>
              <?php $fp = $summaryShip['free_shipping_progress']; ?>
              <p class="small muted co-free" data-free-ship-note<?= ($fp && $fp['missing'] > 0 && $delivery === 'envio') ? '' : ' hidden' ?>><?= $fp && $fp['missing'] > 0 ? e(__('Te faltan {monto} para el envío gratis.', ['monto' => money($fp['missing'])])) : '' ?></p>
            <?php endif; ?>
            <div class="summary-row total"><span><?= e(__('Total')) ?></span>
              <span data-total-label data-ship="<?= e($totalShip) ?>" data-pickup="<?= e($totalPickup) ?>"><?= $delivery === 'recoger' ? $totalPickup : $totalShip ?></span>
            </div>
          </div>
        </details>
        <div class="co-place co-place-desk">
          <button class="btn btn-block btn-lg" type="submit" form="checkout-form" data-co-submit <?= !$methods ? 'disabled' : '' ?>><?= icon('lock') ?> <span data-co-submit-text><?= e(__('Confirmar pedido')) ?></span></button>
          <p class="secure-note"><?= icon('shield') ?> <?= e(__('Tus datos están protegidos')) ?></p>
        </div>
      </aside>

      <form id="checkout-form" class="co-form" action="<?= e(url('/finalizar-compra/')) ?>" method="post" data-co-form data-quote-url="<?= e(url('/envios/cotizar/')) ?>" data-colombia="<?= e(asset('data/colombia.json')) ?>" data-cod-blocked="<?= $codBlocked ? '1' : '0' ?>" novalidate>
        <?= csrf_field() ?>

        <fieldset class="checkout-block">
          <legend class="co-legend"><span class="step"><?= $step++ ?></span> <?= e(__('Tus datos')) ?></legend>
          <div class="form-grid">
            <div class="field full">
              <label for="co-nombre"><?= e(__('Nombre completo *')) ?></label>
              <input id="co-nombre" type="text" name="nombre" value="<?= e($val('nombre', 'name')) ?>" required minlength="3" autocomplete="name"<?= $inv('nombre') ?>>
              <?= $err('nombre') ?>
            </div>
            <div class="field">
              <label for="co-email"><?= e(__('Correo electrónico *')) ?></label>
              <input id="co-email" type="email" name="email" value="<?= e($val('email', 'email')) ?>" required autocomplete="email" inputmode="email"<?= $inv('email') ?>>
              <span class="hint"><?= e(__('Aquí te enviaremos la confirmación del pedido.')) ?></span>
              <?= $err('email') ?>
            </div>
            <div class="field">
              <label for="co-tel"><?= e(__('Celular / WhatsApp *')) ?></label>
              <input id="co-tel" type="tel" name="telefono" value="<?= e($val('telefono', 'phone')) ?>" required autocomplete="tel" inputmode="tel"<?= $inv('telefono') ?>>
              <?= $err('telefono') ?>
            </div>
            <div class="field full">
              <label for="co-doc"><?= e(__('Cédula / NIT')) ?></label>
              <input id="co-doc" type="text" name="documento" value="<?= e($val('documento', 'document')) ?>" autocomplete="off" inputmode="numeric">
              <span class="hint"><?= e(__('Necesaria para la factura electrónica.')) ?></span>
            </div>
          </div>
        </fieldset>

        <?php if ($s['needs_shipping']): ?>
          <fieldset class="checkout-block">
            <legend class="co-legend"><span class="step"><?= $step++ ?></span> <?= e(__('Entrega')) ?></legend>
            <div class="option-cards co-cards">
              <label class="option-card">
                <input type="radio" name="entrega" value="envio" <?= $delivery === 'envio' ? 'checked' : '' ?> data-delivery>
                <span class="oc-ico"><?= icon('truck') ?></span>
                <span class="oc-text"><strong><?= e(__('Envío a domicilio')) ?></strong><span data-ship-eta><?= $shipKnown && $shipQuote ? e(__('Llega en {eta} a {ciudad}.', ['eta' => $shipQuote['eta'], 'ciudad' => $dest['city'] ?? ''])) : e(__('A toda Colombia. El costo depende de tu ciudad.')) ?></span></span>
                <span class="price-tag" data-ship-price><?= e($shipTag) ?></span>
              </label>
              <?php if ($pickupEnabled): ?>
                <label class="option-card">
                  <input type="radio" name="entrega" value="recoger" <?= $delivery === 'recoger' ? 'checked' : '' ?> data-delivery>
                  <span class="oc-ico"><?= icon('store') ?></span>
                  <span class="oc-text"><strong><?= e(__('Recoger en el consultorio')) ?></strong><span><?= e(setting_l('address')) ?>, <?= e(setting('city')) ?>.</span></span>
                  <span class="price-tag"><?= e(__('Gratis')) ?></span>
                </label>
              <?php endif; ?>
            </div>
            <div class="form-grid co-address" data-address-fields <?= $delivery === 'recoger' ? 'hidden' : '' ?>>
              <div class="field">
                <label for="co-depto"><?= e(__('Departamento *')) ?></label>
                <select id="co-depto" name="departamento" autocomplete="address-level1" data-ship-dept<?= $inv('departamento') ?>>
                  <option value=""><?= e(__('Selecciona…')) ?></option>
                  <?php $dep = old('departamento', $dest['department'] ?? ($u['department'] ?? '')) ?: 'Antioquia'; ?>
                  <?php foreach (colombia_departments() as $d): ?>
                    <option <?= $dep === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                  <?php endforeach; ?>
                </select>
                <?= $err('departamento') ?>
              </div>
              <div class="field">
                <label for="co-ciudad"><?= e(__('Ciudad / municipio *')) ?></label>
                <input id="co-ciudad" type="text" name="ciudad" value="<?= e(old('ciudad', $dest['city'] ?? ($u['city'] ?? ''))) ?>" autocomplete="address-level2" list="co-ciudades" data-ship-city<?= $inv('ciudad') ?>>
                <datalist id="co-ciudades"></datalist>
                <span class="hint"><?= e(__('Escribe el municipio; el barrio o la vereda van en la dirección.')) ?></span>
                <?= $err('ciudad') ?>
              </div>
              <div class="field full">
                <label for="co-dir"><?= e(__('Dirección *')) ?></label>
                <input id="co-dir" type="text" name="direccion" value="<?= e($val('direccion', 'address')) ?>" placeholder="<?= e(__('Calle, número, apartamento, barrio')) ?>" autocomplete="street-address"<?= $inv('direccion') ?>>
                <?= $err('direccion') ?>
              </div>
              <div class="co-quote full" aria-live="polite" data-ship-hint<?= $shipKnown && $shipQuote ? '' : ' hidden' ?>>
                <?php if ($shipKnown && $shipQuote): ?>
                  <?= icon('truck') ?><span><?= e($shipQuote['free']
                      ? __('Envío gratis a {ciudad} · {eta}.', ['ciudad' => $dest['city'] ?? '', 'eta' => $shipQuote['eta']])
                      : __('Envío a {ciudad}: {costo} · {eta}.', ['ciudad' => $dest['city'] ?? '', 'costo' => money($shipQuote['cost']), 'eta' => $shipQuote['eta']])) ?></span>
                <?php endif; ?>
              </div>
            </div>
          </fieldset>
        <?php else: ?>
          <input type="hidden" name="entrega" value="recoger">
        <?php endif; ?>

        <fieldset class="checkout-block">
          <legend class="co-legend"><span class="step"><?= $step++ ?></span> <?= e(__('Método de pago')) ?></legend>
          <?php if (!$s['needs_shipping']): ?><p class="small muted"><?= e(__('Tu pedido es de paquetes de tratamiento: se redimen en el consultorio y no requieren envío.')) ?></p><?php endif; ?>
          <div class="option-cards co-cards co-pay" role="radiogroup" aria-describedby="err-pago">
            <?php foreach ($methods as $key => $m): ?>
              <?php $hide = $key === 'contraentrega' && $codBlocked && $delivery === 'envio'; ?>
              <label class="option-card" data-method="<?= e($key) ?>"<?= $hide ? ' hidden' : '' ?>>
                <input type="radio" name="pago" value="<?= e($key) ?>" <?= $selectedMethod === $key ? 'checked' : '' ?> data-payment<?= $hide ? ' disabled' : '' ?>>
                <span class="oc-ico"><?= icon($methodIcons[$key] ?? 'credit-card') ?></span>
                <span class="oc-text"><strong><?= e($m['label']) ?></strong><span><?= e($m['description']) ?></span></span>
              </label>
            <?php endforeach; ?>
          </div>
          <?php if (isset($methods['contraentrega']) && $s['needs_shipping']): ?>
            <p class="small muted co-cod-note" data-cod-note<?= ($codBlocked && $delivery === 'envio') ? '' : ' hidden' ?>><?= icon('alert') ?> <?= e(__('El pago contra entrega no está disponible para envíos a tu ciudad (sí al recoger en el consultorio).')) ?></p>
          <?php endif; ?>
          <?= $err('pago') ?>
          <div class="field mt-2">
            <label for="co-notas"><?= e(__('Notas del pedido (opcional)')) ?></label>
            <textarea id="co-notas" name="notas" rows="3" maxlength="1000" placeholder="<?= e(__('Indicaciones para la entrega, horario preferido para tus sesiones…')) ?>"><?= e(old('notas')) ?></textarea>
          </div>
          <label class="check co-terms mt-2">
            <input type="checkbox" name="terminos" value="1" required<?= $inv('terminos') ?>>
            <span><?= e(__('He leído y acepto los')) ?> <a href="<?= e(url('/terminos-y-condiciones/')) ?>" target="_blank"><?= e(__('términos y condiciones')) ?></a> <?= e(__('y la')) ?> <a href="<?= e(url('/politica-de-privacidad/')) ?>" target="_blank"><?= e(__('política de tratamiento de datos')) ?></a>.</span>
          </label>
          <?= $err('terminos') ?>
          <?php if (in_array(Content::VIP_SKU, array_column(array_column($s['lines'], 'product'), 'sku'), true) && ($vipTerms = Content::vipTerms())): ?>
            <label class="check co-terms mt-2">
              <input type="checkbox" name="terminos_vip" value="1" required<?= $inv('terminos_vip') ?>>
              <span><?= e(__('He leído y acepto los')) ?> <a href="<?= e(url('/' . $vipTerms['slug'] . '/')) ?>" target="_blank"><?= e(__('términos y condiciones de la Tarjeta VIP')) ?></a>.</span>
            </label>
            <?= $err('terminos_vip') ?>
          <?php endif; ?>
        </fieldset>

        <div class="co-place co-place-mobile">
          <div class="co-place-total"><span><?= e(__('Total a pagar')) ?></span><strong data-total-label data-ship="<?= e($totalShip) ?>" data-pickup="<?= e($totalPickup) ?>"><?= $delivery === 'recoger' ? $totalPickup : $totalShip ?></strong></div>
          <button class="btn btn-block btn-lg" type="submit" data-co-submit <?= !$methods ? 'disabled' : '' ?>><?= icon('lock') ?> <span data-co-submit-text><?= e(__('Confirmar pedido')) ?></span></button>
          <p class="secure-note"><?= icon('shield') ?> <?= e(__('Tus datos están protegidos')) ?></p>
        </div>
      </form>
    </div>
  </div>
</section>
