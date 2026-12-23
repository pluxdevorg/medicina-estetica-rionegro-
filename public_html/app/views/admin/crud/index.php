<?php
/**
 * Listado genérico: búsqueda, filtros, orden por columna, selección múltiple con acciones en lote,
 * interruptores sí/no en la fila y paginación. En celulares la tabla se muestra como tarjetas.
 * @var AdminCrud $crud
 * @var array $rows
 * @var int $total
 * @var int $page
 * @var int $pages
 * @var int $perPage
 * @var string $q
 * @var string $sort
 * @var string $dir
 * @var array $activeFilters
 */
$cfg = $crud->config();
$base = $crud->base();
$columns = $crud->listColumns();
$hasImage = $columns && $columns[0]['kind'] === 'image';
$canDuplicate = $crud->canDuplicate();
$bulkLabels = $cfg['bulk'] ?? ['on' => 'Mostrar', 'off' => 'Ocultar'];

// Parámetros actuales de la URL (para conservar filtros al ordenar, paginar o volver de una acción)
$state = ['q' => $q, 'orden' => $sort, 'dir' => $sort !== '' ? $dir : ''];
foreach ($activeFilters as $k => $v) {
    $state['f_' . $k] = $v;
}
$qs = function (array $extra = []) use ($state): string {
    $params = array_filter(array_merge($state, $extra), fn ($v) => $v !== '' && $v !== null);
    return $params ? '?' . http_build_query($params) : '';
};
$returnTo = $base . $qs($page > 1 ? ['pagina' => $page] : []);
$hasFilters = $q !== '' || $activeFilters;
$sortLink = function (array $col) use ($sort, $dir, $base, $qs): string {
    if (!$col['sort']) {
        return e($col['label']);
    }
    $isOn = $sort === $col['name'];
    $next = $isOn && $dir === 'asc' ? 'desc' : 'asc';
    $arrow = $isOn ? ($dir === 'asc' ? ' <span class="sort-arrow" aria-hidden="true">▲</span>' : ' <span class="sort-arrow" aria-hidden="true">▼</span>') : '';
    $title = 'Ordenar por ' . mb_strtolower($col['label']) . ($next === 'asc' ? ' (de menor a mayor)' : ' (de mayor a menor)');
    return '<a class="sort-link' . ($isOn ? ' is-on' : '') . '" href="' . e(url($base) . $qs(['orden' => $col['name'], 'dir' => $next, 'pagina' => null])) . '" title="' . e($title) . '">' . e($col['label']) . $arrow . '</a>';
};
$labelOf = fn (array $row) => (string) ($row['name'] ?? $row['title'] ?? $row['code'] ?? ('#' . $row['id']));
?>
<div class="toolbar">
  <form class="filters" method="get" action="<?= e(url($base)) ?>" role="search">
    <?php if (!empty($cfg['search'])): ?>
      <label class="search-field"><?= icon('search') ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar <?= e(mb_strtolower($cfg['title'])) ?>…" aria-label="Buscar"></label>
    <?php endif; ?>
    <?php foreach ($cfg['filters'] ?? [] as $col => $filter): ?>
      <select name="f_<?= e($col) ?>" aria-label="<?= e($filter['label']) ?>" data-autosubmit>
        <option value=""><?= e($filter['label']) ?>: todos</option>
        <?php foreach (AdminCrud::options($filter) as $val => $label): ?>
          <option value="<?= e($val) ?>" <?= (string) ($activeFilters[$col] ?? '') === (string) $val ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    <?php endforeach; ?>
    <?php if ($sort !== ''): ?><input type="hidden" name="orden" value="<?= e($sort) ?>"><input type="hidden" name="dir" value="<?= e($dir) ?>"><?php endif; ?>
    <?php if (!empty($cfg['search']) || !empty($cfg['filters'])): ?>
      <button class="btn btn-light" type="submit">Buscar</button>
    <?php endif; ?>
    <?php if ($hasFilters): ?><a class="link-clear" href="<?= e(url($base)) ?>"><?= icon('close') ?> Limpiar</a><?php endif; ?>
  </form>
  <a class="btn" href="<?= e(url($base . 'nuevo/')) ?>"><?= icon('plus') ?> <?= e($crud->g('Nuevo') . ' ' . $cfg['singular']) ?></a>
</div>

<section class="panel panel-list">
  <?php if ($rows): ?>
    <form class="bulkbar" id="bulk-form" method="post" action="<?= e(url($base . 'lote/')) ?>" data-bulk>
      <?= csrf_field() ?>
      <input type="hidden" name="_volver" value="<?= e($returnTo) ?>">
      <label class="check-all"><input type="checkbox" data-check-all aria-label="Seleccionar todos los de esta página"> <span data-bulk-count>Seleccionar todos</span></label>
      <div class="bulk-actions">
        <select name="accion" aria-label="Acción para los seleccionados" data-bulk-action>
          <option value="">Con los seleccionados…</option>
          <?php if ($crud->hasActiveFlag()): ?>
            <option value="mostrar"><?= e($bulkLabels['on']) ?></option>
            <option value="ocultar"><?= e($bulkLabels['off']) ?></option>
          <?php endif; ?>
          <?php if (!empty($cfg['bulk_offers'])): ?>
            <option value="oferta">Aplicar oferta…</option>
            <option value="quitar_oferta">Quitar oferta</option>
          <?php endif; ?>
          <option value="eliminar">Eliminar</option>
        </select>
        <?php if (!empty($cfg['bulk_offers'])): ?>
          <span class="bulk-offer" data-bulk-offer>
            <label><span>Descuento</span><input type="number" name="oferta_pct" min="1" max="90" step="1" placeholder="20" inputmode="numeric"> %</label>
            <label><span>Hasta</span><input type="date" name="oferta_fin" min="<?= date('Y-m-d') ?>" title="Opcional: último día de la oferta"></label>
          </span>
        <?php endif; ?>
        <button class="btn btn-light btn-sm" type="submit">Aplicar</button>
      </div>
      <span class="bulk-total muted small"><?= $total ?> <?= $total === 1 ? 'registro' : 'registros' ?><?= $hasFilters ? ' con estos filtros' : '' ?></span>
    </form>

    <div class="table-wrap">
      <table class="table table-cards crud-table">
        <thead>
          <tr>
            <th class="col-check"><span class="sr-only">Seleccionar</span></th>
            <?php foreach ($columns as $col): ?>
              <th class="<?= trim(($col['kind'] === 'image' ? 'col-thumb' : '') . (in_array($col['field']['type'], ['money', 'number'], true) ? ' num' : '') . ($col['kind'] === 'toggle' ? ' col-toggle' : '') . ($col['priority'] > 1 ? ' col-p2' : '')) ?>">
                <?= $col['kind'] === 'image' ? '<span class="sr-only">' . e($col['label']) . '</span>' : $sortLink($col) ?>
              </th>
            <?php endforeach; ?>
            <th class="actions-col"><span class="sr-only">Acciones</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): $editUrl = url($base . $row['id'] . '/editar/'); ?>
            <tr>
              <td class="col-check"><input type="checkbox" name="ids[]" value="<?= (int) $row['id'] ?>" form="bulk-form" data-check-row aria-label="Seleccionar <?= e($labelOf($row)) ?>"></td>
              <?php foreach ($columns as $col): $value = $row[$col['column']] ?? null; ?>
                <?php if ($col['kind'] === 'image'): ?>
                  <td class="col-thumb"><a href="<?= e($editUrl) ?>" tabindex="-1" aria-hidden="true"><?= AdminCrud::cell($col['field'], $value, $row) ?></a></td>
                <?php elseif ($col['kind'] === 'primary'): ?>
                  <td class="col-primary">
                    <a class="row-title" href="<?= e($editUrl) ?>"><?= AdminCrud::cell($col['field'], $value, $row) ?: '<em class="muted">Sin nombre</em>' ?></a>
                    <?php if (isset($cfg['subtitle']) && ($sub = trim((string) ($cfg['subtitle'])($row))) !== ''): ?><small class="row-sub"><?= e($sub) ?></small><?php endif; ?>
                  </td>
                <?php elseif ($col['kind'] === 'toggle'): $on = (int) $value === 1; ?>
                  <td class="col-toggle<?= $col['priority'] > 1 ? ' col-p2' : '' ?>" data-label="<?= e($col['label']) ?>">
                    <form method="post" action="<?= e(url($base . $row['id'] . '/alternar/')) ?>" data-toggle>
                      <?= csrf_field() ?>
                      <input type="hidden" name="campo" value="<?= e($col['name']) ?>">
                      <input type="hidden" name="_volver" value="<?= e($returnTo) ?>">
                      <button class="toggle<?= $on ? ' is-on' : '' ?>" type="submit" role="switch" aria-checked="<?= $on ? 'true' : 'false' ?>" aria-label="<?= e($col['label'] . ': ' . $labelOf($row)) ?>" title="<?= e($col['label']) ?>: <?= $on ? 'sí (clic para cambiar)' : 'no (clic para cambiar)' ?>"><span></span></button>
                    </form>
                  </td>
                <?php else: ?>
                  <td class="<?= trim((in_array($col['field']['type'], ['money', 'number'], true) ? 'num' : '') . ($col['priority'] > 1 ? ' col-p2' : '')) ?>" data-label="<?= e($col['label']) ?>"><?= AdminCrud::cell($col['field'], $value, $row) ?></td>
                <?php endif; ?>
              <?php endforeach; ?>
              <td class="actions">
                <a class="icon-btn" href="<?= e($editUrl) ?>" title="Editar" aria-label="Editar <?= e($labelOf($row)) ?>"><?= icon('edit') ?></a>
                <?php if (isset($cfg['view_url']) && (int) ($row['is_active'] ?? 1) && (int) ($row['has_page'] ?? 1)): ?>
                  <a class="icon-btn" href="<?= e(url(($cfg['view_url'])($row))) ?>" target="_blank" rel="noopener" title="Ver en el sitio" aria-label="Ver en el sitio"><?= icon('eye') ?></a>
                <?php endif; ?>
                <?php if ($canDuplicate): ?>
                  <form action="<?= e(url($base . $row['id'] . '/duplicar/')) ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="icon-btn" type="submit" title="Duplicar (crea una copia oculta)" aria-label="Duplicar <?= e($labelOf($row)) ?>"><?= icon('copy') ?></button>
                  </form>
                <?php endif; ?>
                <form action="<?= e(url($base . $row['id'] . '/eliminar/')) ?>" method="post" data-confirm="¿Seguro que deseas eliminar “<?= e($labelOf($row)) ?>”? Esta acción no se puede deshacer.">
                  <?= csrf_field() ?>
                  <input type="hidden" name="_volver" value="<?= e($returnTo) ?>">
                  <button class="icon-btn danger" type="submit" title="Eliminar" aria-label="Eliminar <?= e($labelOf($row)) ?>"><?= icon('trash') ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= render_partial('admin/partials/pagination', [
        'page' => $page, 'pages' => $pages, 'total' => $total, 'perPage' => $perPage,
        'href' => fn (int $n) => url($base) . $qs(['pagina' => $n > 1 ? $n : null]),
    ]) ?>
  <?php elseif ($hasFilters): ?>
    <div class="empty"><?= icon('search') ?><p>No encontramos resultados con esa búsqueda o filtros.</p><a class="btn btn-light" href="<?= e(url($base)) ?>">Ver todos</a></div>
  <?php else: ?>
    <div class="empty"><?= icon('inbox') ?><p>Todavía no hay <?= e(mb_strtolower($cfg['title'])) ?>.</p><a class="btn" href="<?= e(url($base . 'nuevo/')) ?>"><?= icon('plus') ?> <?= e($crud->g('Nuevo') . ' ' . $cfg['singular']) ?></a></div>
  <?php endif; ?>
</section>
