<?php
/**
 * Envíos: zonas y tarifas, probador de costos y ajustes generales de envío.
 * @var array $zones        con 'summary', 'places_title', 'free_text', 'eta'
 * @var bool $hasActive
 * @var bool $hasDefault
 * @var array $departments  código => nombre
 * @var array $testCities   municipios del departamento elegido en el probador
 * @var ?array $test        resultado del probador
 * @var array $settingsGroup
 */
$tDept = (string) input('probar_dep');
?>
<div class="toolbar">
  <p class="page-intro">
    <strong>Cómo se elige la zona de un pedido:</strong> primero se busca el <em>municipio exacto</em>; si no está en ninguna zona, el <em>departamento completo</em>;
    y si tampoco, la <em>zona por defecto</em> (“resto del país”). Costo = costo base + el valor por kilo adicional desde el segundo kilo.
  </p>
  <a class="btn" href="<?= e(url('/admin/envios/nueva/')) ?>"><?= icon('plus') ?> Nueva zona</a>
</div>

<?php if (!$hasActive): ?>
  <div class="notice notice-warning"><?= icon('alert') ?><div><strong>No hay zonas activas.</strong> Mientras tanto todos los envíos cuestan la tarifa fija de respaldo (<?= money(setting('shipping_cost', 0)) ?>).</div></div>
<?php elseif (!$hasDefault): ?>
  <div class="notice notice-warning"><?= icon('alert') ?><div><strong>Falta la zona por defecto.</strong> Los municipios que no estén en ninguna zona no podrán cotizar el envío. Marca una zona como “zona por defecto (resto del país)”.</div></div>
<?php endif; ?>

<section class="panel panel-list">
  <?php if ($zones): ?>
    <div class="table-wrap">
      <table class="table table-cards zones-table">
        <thead><tr><th>Zona</th><th class="num">Costo base</th><th class="num col-p2">Kilo adicional</th><th>Envío gratis</th><th>Tiempo</th><th>Contra entrega</th><th class="col-toggle">Activa</th><th class="actions-col"><span class="sr-only">Acciones</span></th></tr></thead>
        <tbody>
          <?php foreach ($zones as $z): $edit = url('/admin/envios/' . $z['id'] . '/editar/'); $on = (int) $z['is_active'] === 1; ?>
            <tr class="<?= $on ? '' : 'is-off' ?>">
              <td class="col-primary">
                <a class="row-title" href="<?= e($edit) ?>"><?= e($z['name']) ?></a><?= (int) $z['is_default'] ? ' <span class="badge badge-info">Por defecto</span>' : '' ?>
                <small class="row-sub" title="<?= e($z['places_title']) ?>"><?= icon('map-pin') ?> <?= e($z['summary']) ?></small>
              </td>
              <td class="num" data-label="Costo base"><strong><?= money($z['base_cost']) ?></strong></td>
              <td class="num col-p2" data-label="Kilo adicional"><?= (float) $z['extra_per_kg'] > 0 ? money($z['extra_per_kg']) : '<span class="muted">—</span>' ?></td>
              <td data-label="Envío gratis"><?= e($z['free_text']) ?></td>
              <td class="nowrap" data-label="Tiempo"><?= e($z['eta']) ?></td>
              <td data-label="Contra entrega"><?= (int) $z['cod_available'] ? '<span class="badge badge-success">Sí</span>' : '<span class="badge badge-muted">No</span>' ?></td>
              <td class="col-toggle" data-label="Activa">
                <form method="post" action="<?= e(url('/admin/envios/' . $z['id'] . '/alternar/')) ?>" data-toggle>
                  <?= csrf_field() ?>
                  <button class="toggle<?= $on ? ' is-on' : '' ?>" type="submit" role="switch" aria-checked="<?= $on ? 'true' : 'false' ?>" aria-label="Activa: <?= e($z['name']) ?>" title="Activa: <?= $on ? 'sí (clic para cambiar)' : 'no (clic para cambiar)' ?>"><span></span></button>
                </form>
              </td>
              <td class="actions">
                <a class="icon-btn" href="<?= e($edit) ?>" title="Editar" aria-label="Editar <?= e($z['name']) ?>"><?= icon('edit') ?></a>
                <form method="post" action="<?= e(url('/admin/envios/' . $z['id'] . '/eliminar/')) ?>" data-confirm="¿Eliminar la zona “<?= e($z['name']) ?>”? Sus municipios pasarán a la zona del departamento o a la zona por defecto.">
                  <?= csrf_field() ?>
                  <button class="icon-btn danger" type="submit" title="Eliminar" aria-label="Eliminar <?= e($z['name']) ?>"><?= icon('trash') ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="empty"><?= icon('truck') ?><p>Aún no hay zonas de envío. Crea al menos una “zona por defecto” para el resto del país.</p><a class="btn" href="<?= e(url('/admin/envios/nueva/')) ?>"><?= icon('plus') ?> Nueva zona</a></div>
  <?php endif; ?>
</section>

<div class="grid-2">
  <section class="panel" id="probador">
    <div class="panel-head"><h2>¿Cuánto cuesta enviar a…?</h2></div>
    <form class="tester" method="get" action="<?= e(url('/admin/envios/')) ?>#probador" data-ship-tester>
      <div class="form-row">
        <label class="field"><span>Departamento</span>
          <select name="probar_dep" data-dept-select>
            <option value="">— Elegir —</option>
            <?php foreach ($departments as $code => $name): ?><option value="<?= e($code) ?>" <?= $tDept === (string) $code ? 'selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?>
          </select>
        </label>
        <label class="field"><span>Municipio</span>
          <input type="text" name="probar_ciudad" value="<?= e(input('probar_ciudad')) ?>" list="probar-ciudades" autocomplete="off" placeholder="Ej: Rionegro" data-city-input>
          <datalist id="probar-ciudades"><?php foreach ($testCities as $name): ?><option value="<?= e($name) ?>"></option><?php endforeach; ?></datalist>
        </label>
      </div>
      <div class="form-row">
        <label class="field"><span>Valor del pedido</span><div class="input-prefix"><span>$</span><input type="text" name="probar_valor" value="<?= e(input('probar_valor', '100.000')) ?>" inputmode="numeric" data-money></div></label>
        <label class="field"><span>Peso (gramos)</span><input type="number" name="probar_peso" value="<?= e(input('probar_peso', '500')) ?>" min="0" max="100000" step="50"></label>
      </div>
      <button class="btn btn-light" type="submit">Calcular</button>
    </form>
    <?php if ($test): $qt = $test['quote']; ?>
      <div class="tester-result<?= $qt['known'] ? '' : ' is-unknown' ?>" role="status">
        <?php if (!$qt['known']): ?>
          <p><?= icon('alert') ?> <strong>No se pudo cotizar.</strong> <?= !empty($qt['unavailable']) ? 'Ninguna zona activa atiende ese municipio y no hay zona por defecto: los clientes no pueden pedir envíos allí.' : ($test['dept'] ? 'No encontramos el municipio en ' . e($test['dept']) . '. Revisa la ortografía.' : 'Elige el departamento y escribe el municipio.') ?></p>
        <?php else: ?>
          <p class="tr-dest"><?= icon('map-pin') ?> <?= e(trim(($test['city'] ?? '') . ', ' . ($test['dept'] ?? ''), ', ')) ?> · pedido de <?= money($test['value']) ?> · <?= number_format($test['grams'], 0, ',', '.') ?> g</p>
          <dl class="dl">
            <dt>Zona</dt><dd><?= $qt['zone'] ? e($qt['zone']['name']) : 'Sin zona: tarifa fija de respaldo' ?></dd>
            <dt>Costo</dt><dd><strong><?= $qt['free'] ? 'Gratis' : money($qt['cost']) ?></strong><?php if (!$qt['free'] && $qt['free_from']): ?> <small class="muted">· gratis desde <?= money($qt['free_from']) ?> (faltan <?= money($qt['missing_for_free']) ?>)</small><?php endif; ?></dd>
            <dt>Tiempo</dt><dd><?= e($qt['eta']) ?></dd>
            <dt>Contra entrega</dt><dd><?= $qt['cod'] ? 'Sí' : 'No' ?></dd>
            <?php if ($qt['carrier']): ?><dt>Transportadora</dt><dd><?= e($qt['carrier']) ?></dd><?php endif; ?>
          </dl>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="panel" id="ajustes-envio">
    <div class="panel-head"><h2>Ajustes generales de envío</h2></div>
    <form class="form" method="post" action="<?= e(url('/admin/envios/ajustes/')) ?>">
      <?= csrf_field() ?>
      <div class="fields fields-1">
        <?php foreach ($settingsGroup['fields'] as $name => $f): ?>
          <?= render_partial('admin/partials/setting-field', ['name' => $name, 'f' => $f]) ?>
        <?php endforeach; ?>
      </div>
      <button class="btn btn-light" type="submit">Guardar ajustes de envío</button>
    </form>
  </section>
</div>
