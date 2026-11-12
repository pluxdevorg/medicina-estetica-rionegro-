<?php
/**
 * Formulario de una zona de envío con selector de lugares (departamentos y municipios).
 * Sin JS: los lugares guardados son casillas (desmarcar = quitar) y se agregan con
 * departamento + "todo el departamento" o nombres de municipios separados por coma.
 * @var ?array $zone
 * @var ?array $old       datos de un intento fallido
 * @var array $errors     campo => mensaje
 * @var array $places     [['code','label','department_code','municipality_code']]
 * @var array $taken      código => nombre de la otra zona que ya lo usa
 * @var array $departments
 */
$z = $zone;
$v = function (string $k, $default = '') use ($old, $z) {
    if ($old !== null) {
        return $old[$k] ?? '';
    }
    return $z[$k] ?? $default;
};
$chk = fn (string $k, int $default) => $old !== null ? !empty($old[$k]) : (bool) (int) ($z[$k] ?? $default);
$moneyVal = function (string $k) use ($v): string {
    $val = $v($k);
    return is_numeric($val) && $val !== '' ? number_format((float) $val, 0, ',', '.') : (string) $val;
};
$err = fn (string $k) => isset($errors[$k]) ? '<small class="field-error" id="z-' . e($k) . '-err">' . icon('alert') . e($errors[$k]) . '</small>' : '';
$inv = fn (string $k) => isset($errors[$k]) ? ' is-invalid' : '';
$action = $z ? '/admin/envios/' . $z['id'] . '/editar/' : '/admin/envios/nueva/';
$carrierKey = Shipping::carrierKey($v('carrier')) ?? '';
$freeMode = (string) $v('free_mode', 'global');
$global = (float) setting('free_shipping_threshold', 0);
?>
<form class="crud-form" method="post" action="<?= e(url($action)) ?>" data-crud-form novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="_form" value="zona">
  <div class="form-top">
    <a class="back-link" href="<?= e(url('/admin/envios/')) ?>"><?= icon('arrow-left') ?> Envíos</a>
  </div>

  <?php if ($errors): ?>
    <div class="error-summary" role="alert" tabindex="-1" data-error-summary>
      <strong><?= icon('alert') ?> No se guardó. Corrige esto y vuelve a guardar:</strong>
      <ul><?php foreach ($errors as $k => $m): ?><li><a href="#z-<?= e($k) ?>"><?= e($m) ?></a></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Zona</h2><p class="section-help">El nombre lo ven los clientes en el carrito y en la página “Envíos y entregas”.</p></header>
    <div class="fields">
      <div class="field w-half<?= $inv('name') ?>"><label for="z-name">Nombre <span class="req">*</span></label><input type="text" id="z-name" name="name" value="<?= e($v('name')) ?>" maxlength="120" placeholder="Ej: Medellín y Valle de Aburrá"><?= $err('name') ?></div>
      <div class="field w-half<?= $inv('carrier') ?>"><label for="z-carrier">Transportadora habitual</label>
        <select id="z-carrier" name="carrier"><option value="">— Ninguna en particular —</option>
          <?php foreach (Shipping::CARRIERS as $k => $c): ?><option value="<?= e($k) ?>" <?= $carrierKey === $k ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
        </select><small class="help">Opcional. Se muestra como referencia.</small><?= $err('carrier') ?></div>
      <div class="field w-full<?= $inv('description') ?>"><label for="z-description">Descripción</label><input type="text" id="z-description" name="description" value="<?= e($v('description')) ?>" maxlength="255" placeholder="Ej: Medellín, Bello, Itagüí, Envigado…"><small class="help">Opcional. Ayuda al cliente a entender qué cubre la zona.</small><?= $err('description') ?></div>
      <div class="field w-third"><label class="switch"><input type="checkbox" name="is_active" value="1" <?= $chk('is_active', 1) ? 'checked' : '' ?>><span></span>Zona activa</label></div>
      <div class="field w-third<?= $inv('is_default') ?>" id="z-is_default"><label class="switch"><input type="checkbox" name="is_default" value="1" <?= $chk('is_default', 0) ? 'checked' : '' ?> data-default-box><span></span>Zona por defecto (resto del país)</label><small class="help">Atiende los municipios que no estén en ninguna otra zona. Solo puede haber una.</small><?= $err('is_default') ?></div>
      <div class="field w-third"><label for="z-sort_order">Orden</label><input type="number" id="z-sort_order" name="sort_order" value="<?= e($v('sort_order', 0)) ?>" step="1"><small class="help">Orden en la página pública. Menor = primero.</small></div>
    </div>
  </section>

  <section class="panel form-section<?= isset($errors['lugares']) ? ' has-error' : '' ?>" id="z-lugares">
    <header class="section-head"><h2 class="section-title">Lugares que cubre</h2><p class="section-help">Elige un departamento y marca “todo el departamento” o los municipios. Un municipio puede estar en una zona y su departamento completo en otra: gana el municipio.</p></header>
    <?= $err('lugares') ?>
    <div class="place-chips" data-place-chips aria-live="polite">
      <?php foreach ($places as $pl): ?>
        <label class="chip<?= $pl['municipality_code'] === null ? ' chip-dept' : '' ?>" data-chip="<?= e($pl['code']) ?>">
          <input type="checkbox" name="lugares[]" value="<?= e($pl['code']) ?>" checked> <span><?= e($pl['label']) ?></span>
          <button type="button" class="chip-x" aria-label="Quitar <?= e($pl['label']) ?>" data-chip-remove hidden>×</button>
        </label>
      <?php endforeach; ?>
      <p class="muted small place-empty" data-place-empty<?= $places ? ' hidden' : '' ?>>Aún no hay lugares. <?= 'Si es la zona por defecto puede quedar vacía.' ?></p>
    </div>
    <p class="help nojs-only">Para quitar un lugar, desmarca su casilla y guarda.</p>

    <div class="place-picker" data-place-picker data-json="<?= e(asset('data/colombia.json')) ?>" data-taken="<?= e(json_encode($taken, JSON_UNESCAPED_UNICODE)) ?>">
      <div class="form-row">
        <label class="field"><span>Departamento</span>
          <select name="agregar_dep" data-picker-dept>
            <option value="">— Elegir para agregar —</option>
            <?php foreach ($departments as $code => $name): ?><option value="<?= e($code) ?>"><?= e($name) ?><?= isset($taken[$code]) ? ' (todo: en ' . e($taken[$code]) . ')' : '' ?></option><?php endforeach; ?>
          </select>
        </label>
        <div class="field picker-whole"><span class="field-label">&nbsp;</span><label class="check-inline"><input type="checkbox" name="agregar_todo" value="1" data-picker-whole> Todo el departamento</label></div>
      </div>
      <label class="field nojs-only"><span>Municipios (separados por coma)</span><textarea name="agregar_municipios" rows="2" placeholder="Ej: Rionegro, La Ceja, El Retiro"></textarea><small class="help">Se agregan al guardar.</small></label>
      <div class="picker-cities" data-picker-cities hidden>
        <input type="search" placeholder="Buscar municipio…" aria-label="Buscar municipio" data-picker-search>
        <div class="picker-list" data-picker-list role="group" aria-label="Municipios"></div>
      </div>
    </div>
  </section>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Tarifa y tiempos</h2><p class="section-help">El costo base cubre el primer kilo. Los productos tienen su peso en la sección Inventario.</p></header>
    <div class="fields">
      <div class="field w-third<?= $inv('base_cost') ?>"><label for="z-base_cost">Costo base</label><div class="input-prefix"><span>$</span><input type="text" id="z-base_cost" name="base_cost" value="<?= e($moneyVal('base_cost')) ?>" inputmode="numeric" data-money></div><?= $err('base_cost') ?></div>
      <div class="field w-third<?= $inv('extra_per_kg') ?>"><label for="z-extra_per_kg">Por cada kilo adicional</label><div class="input-prefix"><span>$</span><input type="text" id="z-extra_per_kg" name="extra_per_kg" value="<?= e($moneyVal('extra_per_kg')) ?>" inputmode="numeric" data-money></div><small class="help">0 = mismo precio sin importar el peso.</small><?= $err('extra_per_kg') ?></div>
      <div class="field w-third"><label class="switch"><input type="checkbox" name="cod_available" value="1" <?= $chk('cod_available', 1) ? 'checked' : '' ?>><span></span>Admite pago contra entrega</label></div>
      <div class="field w-third<?= $inv('free_mode') ?>"><label for="z-free_mode">Envío gratis</label>
        <select id="z-free_mode" name="free_mode">
          <option value="global" <?= $freeMode === 'global' ? 'selected' : '' ?>>Umbral general (<?= $global > 0 ? money($global) : 'desactivado' ?>)</option>
          <option value="custom" <?= $freeMode === 'custom' ? 'selected' : '' ?>>Desde un valor propio de esta zona</option>
          <option value="never" <?= $freeMode === 'never' ? 'selected' : '' ?>>Nunca gratis</option>
        </select><?= $err('free_mode') ?></div>
      <div class="field w-third<?= $inv('free_from') ?>" data-show-when="z-free_mode" data-show-value="custom"><label for="z-free_from">Gratis desde</label><div class="input-prefix"><span>$</span><input type="text" id="z-free_from" name="free_from" value="<?= e($moneyVal('free_from')) ?>" inputmode="numeric" data-money></div><?= $err('free_from') ?></div>
      <div class="field w-third<?= $inv('eta_min_days') ?>"><label for="z-eta_min_days">Entrega: días hábiles mínimos</label><input type="number" id="z-eta_min_days" name="eta_min_days" value="<?= e($v('eta_min_days', 2)) ?>" min="0" max="60"><?= $err('eta_min_days') ?></div>
      <div class="field w-third<?= $inv('eta_max_days') ?>"><label for="z-eta_max_days">Días hábiles máximos</label><input type="number" id="z-eta_max_days" name="eta_max_days" value="<?= e($v('eta_max_days', 5)) ?>" min="0" max="60"><?= $err('eta_max_days') ?></div>
    </div>
  </section>

  <div class="savebar">
    <span class="savebar-status" data-dirty-label><?= $z ? 'Editando: ' . e($z['name']) : 'Nueva zona de envío' ?></span>
    <a class="btn btn-light" href="<?= e(url('/admin/envios/')) ?>">Cancelar</a>
    <button class="btn btn-light" type="submit" name="_continuar" value="1">Guardar y seguir</button>
    <button class="btn" type="submit"><?= icon('check') ?> Guardar</button>
  </div>
</form>
