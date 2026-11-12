<?php
/**
 * Inventario: existencias y precios de todos los productos y servicios con inventario controlado.
 * Se editan en línea y se guardan todos juntos (un solo envío).
 * @var array $products
 * @var int $untracked
 * @var array $counts ['todos','bajo','agotado']
 * @var int $low
 * @var string $estado
 * @var string $tipo
 * @var string $q
 * @var array $old        valores enviados en un intento fallido
 * @var array $rowErrors  id => mensaje
 */
$params = array_filter(['estado' => $estado, 'tipo' => $tipo, 'q' => $q], fn ($v) => $v !== '');
$tabUrl = fn (string $e) => url('/admin/inventario/') . (($p = array_filter(['estado' => $e] + $params, fn ($v) => $v !== '')) ? '?' . http_build_query($p) : '');
$tabs = ['' => ['Todos', $counts['todos']], 'bajo' => ['Bajo', $counts['bajo']], 'agotado' => ['Agotados', $counts['agotado']]];
$fmt = fn ($v) => floor((float) $v) == (float) $v ? number_format((float) $v, 0, ',', '.') : number_format((float) $v, 2, ',', '.');
?>
<nav class="status-tabs" aria-label="Filtrar por existencias">
  <?php foreach ($tabs as $key => [$label, $n]): ?>
    <a class="<?= $estado === $key ? 'is-active' : '' ?> <?= $key !== '' && $n ? 'has-pending' : '' ?>" href="<?= e($tabUrl($key)) ?>"<?= $estado === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?> <em><?= (int) $n ?></em></a>
  <?php endforeach; ?>
</nav>

<div class="toolbar">
  <form class="filters" method="get" action="<?= e(url('/admin/inventario/')) ?>" role="search">
    <?php if ($estado !== ''): ?><input type="hidden" name="estado" value="<?= e($estado) ?>"><?php endif; ?>
    <label class="search-field"><?= icon('search') ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Nombre, referencia o marca" aria-label="Buscar en el inventario"></label>
    <select name="tipo" aria-label="Tipo" data-autosubmit>
      <option value="">Productos y servicios</option>
      <option value="fisico" <?= $tipo === 'fisico' ? 'selected' : '' ?>>Solo productos</option>
      <option value="servicio" <?= $tipo === 'servicio' ? 'selected' : '' ?>>Solo servicios</option>
    </select>
    <button class="btn btn-light" type="submit">Buscar</button>
    <?php if ($q !== '' || $tipo !== ''): ?><a class="link-clear" href="<?= e($tabUrl($estado)) ?>"><?= icon('close') ?> Limpiar</a><?php endif; ?>
  </form>
</div>

<p class="muted small page-note"><?= icon('alert') ?><span>“Bajo” = <?= $low ?> unidades o menos (cámbialo en <a href="<?= e(url('/admin/ajustes/#tienda')) ?>">Ajustes → Tienda</a>). <?= $untracked ? $untracked . ' productos o servicios no controlan inventario y no aparecen aquí.' : '' ?></span></p>

<form method="post" action="<?= e(url('/admin/inventario/')) ?>" class="inventory-form" data-inventory>
  <?= csrf_field() ?>
  <input type="hidden" name="_form" value="inventario">
  <input type="hidden" name="_qs" value="<?= e($params ? '?' . http_build_query($params) : '') ?>">
  <section class="panel panel-list">
    <?php if ($products): ?>
      <div class="table-wrap">
        <table class="table table-cards inventory-table">
          <thead><tr><th class="col-thumb"><span class="sr-only">Foto</span></th><th>Producto</th><th>Estado</th><th class="num">Existencias</th><th class="num">Precio</th></tr></thead>
          <tbody>
            <?php foreach ($products as $p):
                $id = (int) $p['id'];
                $stockVal = $old['stock'][$id] ?? (string) (int) $p['stock'];
                $priceVal = $old['price'][$id] ?? $fmt($p['price']);
                $origStock = $old['orig_stock'][$id] ?? (string) (int) $p['stock'];
                $origPrice = $old['orig_price'][$id] ?? (string) (float) $p['price'];
                $err = $rowErrors[$id] ?? null;
                $stock = (int) $p['stock'];
                $state = $stock <= 0 ? ['badge-danger', 'Agotado'] : ($stock <= $low ? ['badge-warning', 'Bajo'] : ['badge-success', 'Bien']);
                $edit = url(admin_product_url($id, $p['product_type']));
            ?>
              <tr class="<?= $err ? 'has-error' : '' ?>" data-inv-row>
                <td class="col-thumb"><?= $p['image'] ? '<img class="thumb" src="' . e(media($p['image'])) . '" alt="" loading="lazy">' : '<span class="thumb thumb-empty">' . icon('image') . '</span>' ?></td>
                <td class="col-primary">
                  <a class="row-title" href="<?= e($edit) ?>"><?= e($p['name']) ?></a>
                  <small class="row-sub"><?= $p['product_type'] === 'servicio' ? 'Servicio' : 'Producto' ?><?= $p['sku'] ? ' · Ref. ' . e($p['sku']) : '' ?><?= (int) $p['is_active'] ? '' : ' · <span class="badge badge-muted">Oculto</span>' ?></small>
                  <?php if ($err): ?><small class="field-error"><?= icon('alert') ?><?= e($err) ?></small><?php endif; ?>
                </td>
                <td data-label="Estado"><span class="badge <?= $state[0] ?>"><?= $state[1] ?></span></td>
                <td class="num" data-label="Existencias">
                  <input type="hidden" name="orig_stock[<?= $id ?>]" value="<?= e($origStock) ?>">
                  <div class="stepper">
                    <button type="button" class="stepper-btn" data-step="-1" aria-label="Restar una unidad" hidden>−</button>
                    <input class="inv-input" type="number" name="stock[<?= $id ?>]" value="<?= e($stockVal) ?>" min="0" step="1" inputmode="numeric" aria-label="Existencias de <?= e($p['name']) ?>" data-orig="<?= e((string) (int) $p['stock']) ?>">
                    <button type="button" class="stepper-btn" data-step="1" aria-label="Sumar una unidad" hidden>+</button>
                  </div>
                </td>
                <td class="num" data-label="Precio">
                  <input type="hidden" name="orig_price[<?= $id ?>]" value="<?= e($origPrice) ?>">
                  <div class="input-prefix input-prefix-sm"><span>$</span><input class="inv-input inv-price" type="text" name="price[<?= $id ?>]" value="<?= e($priceVal) ?>" inputmode="decimal" aria-label="Precio de <?= e($p['name']) ?>" data-money data-orig="<?= e($fmt($p['price'])) ?>" autocomplete="off"></div>
                  <?php if ($p['compare_price'] !== null): ?><small class="row-sub">Antes <?= money($p['compare_price']) ?></small><?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php elseif ($q !== '' || $tipo !== '' || $estado !== ''): ?>
      <div class="empty"><?= icon('check-circle') ?><p><?= $estado !== '' && $q === '' && $tipo === '' ? 'Nada en esta lista. ¡Bien!' : 'No hay productos con esos filtros.' ?></p><a class="btn btn-light" href="<?= e(url('/admin/inventario/')) ?>">Ver todo el inventario</a></div>
    <?php else: ?>
      <div class="empty"><?= icon('box') ?><p>Ningún producto controla inventario todavía. Actívalo en la ficha de cada producto (sección Inventario).</p></div>
    <?php endif; ?>
  </section>

  <?php if ($products): ?>
    <div class="savebar">
      <span class="savebar-status" data-inv-status>Cambia las cifras que necesites y guarda todo de una vez.</span>
      <a class="btn btn-light" href="<?= e(url('/admin/inventario/') . ($params ? '?' . http_build_query($params) : '')) ?>">Descartar</a>
      <button class="btn" type="submit"><?= icon('check') ?> Guardar cambios</button>
    </div>
  <?php endif; ?>
</form>
