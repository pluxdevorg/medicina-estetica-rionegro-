<?php
/**
 * @var array $orders
 * @var array $counts  estado => cantidad (con los demás filtros aplicados)
 * @var int $total
 * @var int $page
 * @var int $pages
 * @var int $perPage
 */
$estado = (string) input('estado');
$params = array_filter(['estado' => $estado, 'pago' => input('pago'), 'metodo' => input('metodo'), 'guia' => input('guia') === 'pendiente' ? 'pendiente' : '', 'q' => input('q'), 'desde' => input('desde'), 'hasta' => input('hasta')], fn ($v) => $v !== '');
$withoutStatus = array_diff_key($params, ['estado' => 1]);
$tabUrl = fn (string $s) => url('/admin/pedidos/') . (($p = array_filter($withoutStatus + ['estado' => $s], fn ($v) => $v !== '')) ? '?' . http_build_query($p) : '');
$allCount = array_sum($counts);
$tabs = ['' => ['Todos', $allCount], 'gestionar' => ['Por gestionar', ($counts['nuevo'] ?? 0) + ($counts['procesando'] ?? 0)]];
foreach (Orders::STATUSES as $k => $v) {
    $tabs[$k] = [$v, $counts[$k] ?? 0];
}
$delivery = ['envio' => 'Envío', 'recoger' => 'Recoge', 'no_aplica' => 'Consultorio'];
$moreOpen = input('pago') !== '' || input('metodo') !== '' || input('desde') !== '' || input('hasta') !== '';
?>
<?php if (isset($params['guia'])): ?><p class="page-note muted small"><?= icon('truck') ?><span>Mostrando pedidos pagados con envío a domicilio que aún no tienen guía. <a href="<?= e(url('/admin/pedidos/')) ?>">Ver todos</a></span></p><?php endif; ?>
<nav class="status-tabs" aria-label="Filtrar por estado">
  <?php foreach ($tabs as $key => [$label, $n]): ?>
    <a class="<?= $estado === (string) $key ? 'is-active' : '' ?> <?= $key === 'gestionar' && $n ? 'has-pending' : '' ?>" href="<?= e($tabUrl((string) $key)) ?>"<?= $estado === (string) $key ? ' aria-current="page"' : '' ?>><?= e($label) ?> <em><?= (int) $n ?></em></a>
  <?php endforeach; ?>
</nav>

<div class="toolbar">
  <form class="filters" method="get" action="<?= e(url('/admin/pedidos/')) ?>" role="search">
    <?php if ($estado !== ''): ?><input type="hidden" name="estado" value="<?= e($estado) ?>"><?php endif; ?>
    <?php if (isset($params['guia'])): ?><input type="hidden" name="guia" value="pendiente"><?php endif; ?>
    <label class="search-field"><?= icon('search') ?><input type="search" name="q" value="<?= e(input('q')) ?>" placeholder="N.º de pedido, nombre, correo o celular" aria-label="Buscar pedido"></label>
    <details class="more-filters"<?= $moreOpen ? ' open' : '' ?>>
      <summary>Más filtros</summary>
      <div class="more-filters-body">
        <label><span>Pago</span>
          <select name="pago">
            <option value="">Todos</option>
            <?php foreach (Orders::PAYMENT_STATUSES as $k => $v): ?><option value="<?= e($k) ?>" <?= input('pago') === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
          </select>
        </label>
        <label><span>Método</span>
          <select name="metodo">
            <option value="">Todos</option>
            <?php foreach (['wompi' => 'Wompi', 'transferencia' => 'Transferencia', 'contraentrega' => 'Contra entrega', 'whatsapp' => 'WhatsApp'] as $k => $v): ?><option value="<?= e($k) ?>" <?= input('metodo') === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
          </select>
        </label>
        <label><span>Desde</span><input type="date" name="desde" value="<?= e(input('desde')) ?>"></label>
        <label><span>Hasta</span><input type="date" name="hasta" value="<?= e(input('hasta')) ?>"></label>
      </div>
    </details>
    <button class="btn btn-light" type="submit">Buscar</button>
    <?php if ($params): ?><a class="link-clear" href="<?= e(url('/admin/pedidos/')) ?>"><?= icon('close') ?> Limpiar</a><?php endif; ?>
  </form>
  <a class="btn btn-light" href="<?= e(url('/admin/pedidos/exportar/') . ($params ? '?' . http_build_query($params) : '')) ?>" title="Descarga los pedidos de esta vista para abrirlos en Excel"><?= icon('download') ?> Exportar a Excel</a>
</div>

<section class="panel panel-list">
  <?php if ($orders): ?>
    <div class="table-wrap">
      <table class="table table-cards orders-table">
        <thead><tr><th>Pedido</th><th>Cliente</th><th>Entrega</th><th class="num">Total</th><th>Pago</th><th>Estado</th></tr></thead>
        <tbody>
          <?php foreach ($orders as $o): $href = url('/admin/pedidos/' . $o['id'] . '/'); ?>
            <tr class="<?= $o['status'] === 'nuevo' ? 'is-new' : '' ?>" data-href="<?= e($href) ?>">
              <td class="col-primary">
                <a class="row-title" href="<?= e($href) ?>"><?= e($o['order_number']) ?></a>
                <small class="row-sub"><?= e(format_date($o['created_at'], true)) ?> · <?= (int) $o['items_qty'] ?> <?= (int) $o['items_qty'] === 1 ? 'artículo' : 'artículos' ?></small>
              </td>
              <td data-label="Cliente"><span class="cell-strong"><?= e($o['customer_name']) ?></span><small class="row-sub"><?= e($o['customer_email']) ?></small></td>
              <td data-label="Entrega"><?= e($delivery[$o['delivery_method']] ?? $o['delivery_method']) ?><?= $o['city'] ? '<small class="row-sub">' . e($o['city']) . '</small>' : '' ?>
                <?php if ($o['tracking_number']): ?><small class="row-sub track"><?= icon('truck') ?> <?= $o['tracking_url'] ? '<a href="' . e($o['tracking_url']) . '" target="_blank" rel="noopener noreferrer" title="Rastrear en ' . e($o['shipping_carrier']) . '">' . e($o['tracking_number']) . '</a>' : e($o['tracking_number']) ?></small>
                <?php elseif ($o['delivery_method'] === 'envio' && $o['payment_status'] === 'aprobado' && !in_array($o['status'], ['cancelado', 'completado'], true)): ?><small class="row-sub warn">Sin guía</small><?php endif; ?>
              </td>
              <td class="num" data-label="Total"><strong><?= money($o['total']) ?></strong><small class="row-sub"><?= e(Orders::paidWithLabel($o)) ?></small></td>
              <td data-label="Pago"><?= Orders::paymentBadge($o['payment_status']) ?><?= (int) $o['is_test_payment'] ? '<small class="row-sub warn">Prueba</small>' : '' ?></td>
              <td data-label="Estado"><?= Orders::statusBadge($o['status']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= render_partial('admin/partials/pagination', [
        'page' => $page, 'pages' => $pages, 'total' => $total, 'perPage' => $perPage,
        'href' => fn (int $n) => url('/admin/pedidos/') . '?' . http_build_query($params + ['pagina' => $n]),
    ]) ?>
  <?php elseif ($params): ?>
    <div class="empty"><?= icon('search') ?><p>No hay pedidos con estos filtros.</p><a class="btn btn-light" href="<?= e(url('/admin/pedidos/')) ?>">Ver todos los pedidos</a></div>
  <?php else: ?>
    <div class="empty"><?= icon('cart') ?><p>Todavía no hay pedidos. Aparecerán aquí en cuanto alguien compre en la tienda.</p></div>
  <?php endif; ?>
</section>
