<?php
/**
 * @var array $customers
 * @var int $total
 * @var int $page
 * @var int $pages
 * @var int $perPage
 * @var string $sort
 * @var string $dir
 * @var int $optInCount
 */
$params = array_filter(['q' => input('q'), 'ofertas' => input('ofertas'), 'compras' => input('compras'), 'orden' => $sort, 'dir' => $sort !== '' ? $dir : ''], fn ($v) => $v !== '');
$filtered = input('q') !== '' || input('ofertas') !== '' || input('compras') !== '';
$sortLink = function (string $key, string $label) use ($params, $sort, $dir): string {
    $isOn = $sort === $key;
    $next = $isOn && $dir === 'desc' ? 'asc' : 'desc';
    $arrow = $isOn ? ' <span class="sort-arrow" aria-hidden="true">' . ($dir === 'asc' ? '▲' : '▼') . '</span>' : '';
    $url = url('/admin/clientes/') . '?' . http_build_query(array_merge($params, ['orden' => $key, 'dir' => $next]));
    return '<a class="sort-link' . ($isOn ? ' is-on' : '') . '" href="' . e($url) . '">' . e($label) . $arrow . '</a>';
};
?>
<div class="toolbar">
  <form class="filters" method="get" action="<?= e(url('/admin/clientes/')) ?>" role="search">
    <label class="search-field"><?= icon('search') ?><input type="search" name="q" value="<?= e(input('q')) ?>" placeholder="Nombre, correo, celular o documento" aria-label="Buscar cliente"></label>
    <select name="ofertas" aria-label="Ofertas por correo" data-autosubmit>
      <option value="">Ofertas: todos</option>
      <option value="si" <?= input('ofertas') === 'si' ? 'selected' : '' ?>>Aceptan ofertas</option>
      <option value="no" <?= input('ofertas') === 'no' ? 'selected' : '' ?>>No aceptan ofertas</option>
    </select>
    <select name="compras" aria-label="Compras" data-autosubmit>
      <option value="">Con y sin compras</option>
      <option value="si" <?= input('compras') === 'si' ? 'selected' : '' ?>>Solo con pedidos</option>
    </select>
    <?php if ($sort !== ''): ?><input type="hidden" name="orden" value="<?= e($sort) ?>"><input type="hidden" name="dir" value="<?= e($dir) ?>"><?php endif; ?>
    <button class="btn btn-light" type="submit">Buscar</button>
    <?php if ($filtered): ?><a class="link-clear" href="<?= e(url('/admin/clientes/')) ?>"><?= icon('close') ?> Limpiar</a><?php endif; ?>
  </form>
  <a class="btn btn-light" href="<?= e(url('/admin/clientes/exportar/')) ?>" title="Solo clientes que aceptaron recibir ofertas por correo"><?= icon('download') ?> Exportar con ofertas (<?= $optInCount ?>)</a>
</div>

<p class="muted small page-note"><?= icon('lock') ?><span>Aquí están las cuentas de clientes de la tienda. Los accesos al panel se gestionan en <a href="<?= e(url('/admin/administradores/')) ?>">Configuración → Administradores</a>.</span></p>

<section class="panel panel-list">
  <?php if ($customers): ?>
    <div class="table-wrap">
      <table class="table table-cards customers-table">
        <thead>
          <tr>
            <th><?= $sortLink('nombre', 'Cliente') ?></th>
            <th class="col-p2">Celular</th>
            <th class="num"><?= $sortLink('pedidos', 'Pedidos') ?></th>
            <th class="num"><?= $sortLink('total', 'Total comprado') ?></th>
            <th><?= $sortLink('ultimo', 'Último pedido') ?></th>
            <th>Ofertas</th>
            <th class="col-p2"><?= $sortLink('registro', 'Registro') ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($customers as $c): $href = url('/admin/clientes/' . $c['id'] . '/'); ?>
            <tr data-href="<?= e($href) ?>">
              <td class="col-primary">
                <a class="row-title" href="<?= e($href) ?>"><?= e($c['name'] ?: 'Sin nombre') ?></a>
                <small class="row-sub"><?= e($c['email']) ?></small>
              </td>
              <td class="col-p2" data-label="Celular"><?= e($c['phone'] ?: '—') ?></td>
              <td class="num" data-label="Pedidos"><?= (int) $c['orders_count'] ?></td>
              <td class="num" data-label="Total comprado"><?= (float) $c['spent'] > 0 ? '<strong>' . money($c['spent']) . '</strong>' : '<span class="muted">$0</span>' ?></td>
              <td data-label="Último pedido"><?= $c['last_order'] ? e(format_date($c['last_order'])) : '<span class="muted">—</span>' ?></td>
              <td data-label="Ofertas"><?= (int) $c['marketing_opt_in'] ? '<span class="badge badge-success">Acepta</span>' : '<span class="badge badge-muted">No</span>' ?></td>
              <td class="col-p2" data-label="Registro"><?= e(format_date($c['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= render_partial('admin/partials/pagination', [
        'page' => $page, 'pages' => $pages, 'total' => $total, 'perPage' => $perPage,
        'href' => fn (int $n) => url('/admin/clientes/') . '?' . http_build_query($params + ['pagina' => $n]),
    ]) ?>
  <?php elseif ($filtered): ?>
    <div class="empty"><?= icon('search') ?><p>No encontramos clientes con esa búsqueda.</p><a class="btn btn-light" href="<?= e(url('/admin/clientes/')) ?>">Ver todos</a></div>
  <?php else: ?>
    <div class="empty"><?= icon('users') ?><p>Todavía no hay clientes registrados. Se crean solos cuando alguien abre su cuenta en la tienda.</p></div>
  <?php endif; ?>
</section>
