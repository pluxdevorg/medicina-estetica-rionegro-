<?php
/**
 * Listado genérico.
 * @var AdminCrud $crud
 * @var array $rows
 * @var int $total
 * @var int $page
 * @var int $pages
 * @var string $q
 * @var array $activeFilters
 */
$cfg = $crud->config();
$base = '/admin/' . $crud->key() . '/';
$columns = array_filter($cfg['fields'], fn ($f) => !empty($f['list']));
$canDuplicate = in_array($crud->key(), ['productos', 'servicios', 'tratamientos', 'cupones'], true);
$qs = function (array $extra) use ($q, $activeFilters): string {
    $params = ['q' => $q];
    foreach ($activeFilters as $k => $v) {
        $params['f_' . $k] = $v;
    }
    $params = array_filter(array_merge($params, $extra), fn ($v) => $v !== '' && $v !== null);
    return $params ? '?' . http_build_query($params) : '';
};
?>
<div class="toolbar">
  <form class="filters" method="get" action="<?= e(url($base)) ?>">
    <?php if (!empty($cfg['search'])): ?>
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar…" aria-label="Buscar">
    <?php endif; ?>
    <?php foreach ($cfg['filters'] ?? [] as $col => $filter): ?>
      <select name="f_<?= e($col) ?>" aria-label="<?= e($filter['label']) ?>" data-autosubmit>
        <option value=""><?= e($filter['label']) ?>: todos</option>
        <?php foreach (AdminCrud::options($filter) as $val => $label): ?>
          <option value="<?= e($val) ?>" <?= (string) ($activeFilters[$col] ?? '') === (string) $val ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    <?php endforeach; ?>
    <button class="btn btn-light" type="submit"><?= icon('search') ?> Filtrar</button>
    <?php if ($q !== '' || $activeFilters): ?><a class="muted small" href="<?= e(url($base)) ?>">Limpiar</a><?php endif; ?>
  </form>
  <a class="btn" href="<?= e(url($base . 'nuevo/')) ?>"><?= icon('plus') ?> Nuevo <?= e($cfg['singular']) ?></a>
</div>

<section class="panel">
  <p class="muted small"><?= $total ?> registro<?= $total === 1 ? '' : 's' ?></p>
  <?php if ($rows): ?>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <?php foreach ($columns as $name => $f): ?><th class="<?= in_array($f['type'], ['money', 'number'], true) ? 'num' : '' ?>"><?= e($f['label']) ?></th><?php endforeach; ?>
            <th class="actions-col">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <?php $first = true; foreach ($columns as $name => $f): ?>
                <td class="<?= in_array($f['type'], ['money', 'number'], true) ? 'num' : '' ?>">
                  <?php if ($first && $f['type'] !== 'image'): $first = false; ?>
                    <a href="<?= e(url($base . $row['id'] . '/editar/')) ?>"><strong><?= AdminCrud::cell($f, $row[$f['column'] ?? $name] ?? null) ?></strong></a>
                  <?php else: ?>
                    <?= AdminCrud::cell($f, $row[$f['column'] ?? $name] ?? null) ?>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
              <td class="actions">
                <a class="icon-btn" href="<?= e(url($base . $row['id'] . '/editar/')) ?>" title="Editar" aria-label="Editar"><?= icon('edit') ?></a>
                <?php if (isset($cfg['view_url'])): ?>
                  <a class="icon-btn" href="<?= e(url(($cfg['view_url'])($row))) ?>" target="_blank" rel="noopener" title="Ver en el sitio" aria-label="Ver en el sitio"><?= icon('eye') ?></a>
                <?php endif; ?>
                <?php if ($canDuplicate): ?>
                  <form action="<?= e(url($base . $row['id'] . '/duplicar/')) ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="icon-btn" type="submit" title="Duplicar" aria-label="Duplicar"><?= icon('copy') ?></button>
                  </form>
                <?php endif; ?>
                <form action="<?= e(url($base . $row['id'] . '/eliminar/')) ?>" method="post" data-confirm="¿Seguro que deseas eliminar este <?= e($cfg['singular']) ?>? Esta acción no se puede deshacer.">
                  <?= csrf_field() ?>
                  <button class="icon-btn danger" type="submit" title="Eliminar" aria-label="Eliminar"><?= icon('trash') ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if ($pages > 1): ?>
      <nav class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <?php if ($i === $page): ?><span class="is-current"><?= $i ?></span><?php else: ?><a href="<?= e(url($base) . $qs(['pagina' => $i])) ?>"><?= $i ?></a><?php endif; ?>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  <?php else: ?>
    <div class="empty"><?= icon('inbox') ?><p>No hay registros todavía.</p><a class="btn" href="<?= e(url($base . 'nuevo/')) ?>">Crear el primero</a></div>
  <?php endif; ?>
</section>
