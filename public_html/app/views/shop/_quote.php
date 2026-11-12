<?php
/**
 * Cotizador de envío por ciudad (departamento + municipio → costo y tiempo).
 * Sin JS hace POST a /envios/cotizar/ y vuelve a la página con el resultado en un aviso;
 * con JS (shop.js) responde en el lugar y sugiere los municipios del departamento.
 * @var string $qid      prefijo único de ids
 * @var ?array $dest     Shipping::destination()
 * @var ?array $quote    Shipping::quote() del destino (opcional)
 * @var bool   $compact  versión compacta (ficha / carrito)
 */
$qid = $qid ?? 'sq';
$dest = $dest ?? Shipping::destination();
$compact = !empty($compact);
$deptValue = $dest['department'] ?? '';
if ($deptValue === '') {
    $deptValue = 'Antioquia';
}
$cityValue = $dest['city'] ?? '';
$quote = $quote ?? null;
?>
<form class="ship-quote<?= $compact ? ' is-compact' : '' ?>" action="<?= e(url('/envios/cotizar/')) ?>" method="post" data-ship-quote data-colombia="<?= e(asset('data/colombia.json')) ?>">
  <?= csrf_field() ?>
  <div class="sq-fields">
    <div class="field">
      <label for="<?= e($qid) ?>-depto"><?= e(__('Departamento')) ?></label>
      <select id="<?= e($qid) ?>-depto" name="departamento" autocomplete="address-level1" data-sq-dept>
        <?php foreach (Shipping::departments() as $name): ?>
          <option<?= $deptValue === $name ? ' selected' : '' ?>><?= e($name) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="<?= e($qid) ?>-ciudad"><?= e(__('Ciudad o municipio')) ?></label>
      <input id="<?= e($qid) ?>-ciudad" type="text" name="ciudad" value="<?= e($cityValue) ?>" list="<?= e($qid) ?>-ciudades" autocomplete="address-level2" placeholder="<?= e(__('Ej: Rionegro')) ?>" required data-sq-city>
      <datalist id="<?= e($qid) ?>-ciudades"></datalist>
    </div>
    <button class="btn btn-morado sq-btn" type="submit"><?= icon('truck') ?> <span><?= e(__('Calcular')) ?></span></button>
  </div>
  <div class="sq-result" aria-live="polite" data-sq-result<?= ($quote && $quote['known']) ? '' : ' hidden' ?>>
    <?php if ($quote && $quote['known']): ?>
      <p class="sq-main"><strong><?= e($quote['free']
          ? __('Envío gratis a {ciudad} · {eta}.', ['ciudad' => $cityValue, 'eta' => $quote['eta']])
          : __('Envío a {ciudad}: {costo} · {eta}.', ['ciudad' => $cityValue, 'costo' => money($quote['cost']), 'eta' => $quote['eta']])) ?></strong></p>
      <?php if (!empty($quote['zone']['name'])): ?><p class="sq-note"><?= e(__('Zona: {zona}', ['zona' => __($quote['zone']['name'])])) ?></p><?php endif; ?>
      <?php if (!$quote['cod']): ?><p class="sq-note"><?= e(__('Para este destino no hay pago contra entrega.')) ?></p><?php endif; ?>
      <?php if ($quote['missing_for_free'] > 0 && Cart::count() > 0): ?><p class="sq-note"><?= e(__('Te faltan {monto} para el envío gratis.', ['monto' => money($quote['missing_for_free'])])) ?></p><?php endif; ?>
    <?php endif; ?>
  </div>
  <p class="sq-hint"><?= e(__('Escribe el municipio; el barrio o la vereda van en la dirección.')) ?></p>
</form>
