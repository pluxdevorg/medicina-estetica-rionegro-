<?php
/**
 * Historial de transacciones de Wompi.
 * @var array $rows
 * @var int $toReview
 * @var float $approved  suma aprobada (solo producción) con los filtros aplicados
 * @var int $total
 * @var int $page
 * @var int $pages
 * @var int $perPage
 */
$estado = (string) input('estado');
$params = array_filter(['estado' => $estado, 'ambiente' => input('ambiente'), 'q' => input('q'), 'desde' => input('desde'), 'hasta' => input('hasta')], fn ($v) => (string) $v !== '');
$link = fn (array $p) => url('/admin/transacciones/') . ($p ? '?' . http_build_query($p) : '');
$tabs = ['' => 'Todas', 'APPROVED' => 'Aprobadas', 'PENDING' => 'Pendientes', 'rechazadas' => 'Rechazadas', 'VOIDED' => 'Anuladas', 'revisar' => 'Por revisar'];
$moreOpen = isset($params['ambiente']) || isset($params['desde']) || isset($params['hasta']);
?>
<nav class="status-tabs" aria-label="Filtrar por estado">
  <?php foreach ($tabs as $key => $label): ?>
    <a class="<?= $estado === (string) $key ? 'is-active' : '' ?><?= $key === 'revisar' && $toReview ? ' has-pending' : '' ?>" href="<?= e($link(array_filter(['estado' => $key] + $params, fn ($v) => $v !== ''))) ?>"<?= $estado === (string) $key ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= $key === 'revisar' ? ' <em>' . $toReview . '</em>' : '' ?></a>
  <?php endforeach; ?>
</nav>

<div class="toolbar">
  <form class="filters" method="get" action="<?= e(url('/admin/transacciones/')) ?>" role="search">
    <?php if ($estado !== ''): ?><input type="hidden" name="estado" value="<?= e($estado) ?>"><?php endif; ?>
    <label class="search-field"><?= icon('search') ?><input type="search" name="q" value="<?= e(input('q')) ?>" placeholder="ID, pedido, nombre o correo" aria-label="Buscar transacción"></label>
    <details class="more-filters"<?= $moreOpen ? ' open' : '' ?>>
      <summary>Más filtros</summary>
      <div class="more-filters-body">
        <label><span>Ambiente</span>
          <select name="ambiente">
            <?php foreach (['' => 'Todos', 'prod' => 'Producción', 'test' => 'Pruebas'] as $k => $v): ?><option value="<?= e($k) ?>" <?= (string) input('ambiente') === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
          </select>
        </label>
        <label><span>Desde</span><input type="date" name="desde" value="<?= e(input('desde')) ?>"></label>
        <label><span>Hasta</span><input type="date" name="hasta" value="<?= e(input('hasta')) ?>"></label>
      </div>
    </details>
    <button class="btn btn-light" type="submit">Buscar</button>
    <?php if ($params): ?><a class="link-clear" href="<?= e($link([])) ?>"><?= icon('close') ?> Limpiar</a><?php endif; ?>
  </form>
  <a class="btn btn-light" href="<?= e(url('/admin/transacciones/exportar/') . ($params ? '?' . http_build_query($params) : '')) ?>" title="Descarga esta vista para abrirla en Excel"><?= icon('download') ?> Exportar a Excel</a>
</div>

<section class="panel panel-list">
  <?php if ($rows): ?>
    <p class="muted small list-note">Aprobado en esta vista: <strong><?= money($approved) ?></strong> (sin contar pagos de prueba)</p>
    <div class="table-wrap">
      <table class="table table-cards">
        <thead><tr><th>Transacción</th><th>Pedido</th><th>Medio</th><th class="num">Valor</th><th>Estado</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($rows as $t): $href = url('/admin/pedidos/' . $t['order_id'] . '/') . '#pago'; ?>
            <tr data-href="<?= e($href) ?>">
              <td class="col-primary"><code><?= e($t['transaction_id']) ?></code><small class="row-sub"><?= e(format_date($t['created_at'], true)) ?></small></td>
              <td data-label="Pedido"><a class="cell-strong" href="<?= e($href) ?>"><?= e($t['order_number']) ?></a><small class="row-sub"><?= e($t['customer_name']) ?></small></td>
              <td data-label="Medio"><?= e(Wompi::methodLabel($t['payment_method_type'])) ?></td>
              <td class="num" data-label="Valor"><strong><?= money($t['amount_in_cents'] / 100) ?></strong></td>
              <td data-label="Estado"><div><?= Wompi::statusBadge($t['status']) ?><?= $t['environment'] === 'test' ? ' <span class="badge badge-muted">Prueba</span>' : '' ?><?= $t['status_message'] ? '<small class="tx-note">' . e($t['status_message']) . '</small>' : '' ?><?= $t['issue'] && !$t['issue_resolved_at'] ? '<small class="tx-note is-warn">' . e(Wompi::ISSUES[$t['issue']] ?? $t['issue']) . '</small>' : '' ?></div></td>
              <td>
                <?php if ($t['issue'] && !$t['issue_resolved_at']): ?>
                  <form method="post" action="<?= e(url('/admin/transacciones/' . $t['id'] . '/revisada/')) ?>"><?= csrf_field() ?><button class="btn btn-light btn-sm" type="submit">Marcar revisada</button></form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= render_partial('admin/partials/pagination', [
        'page' => $page, 'pages' => $pages, 'total' => $total, 'perPage' => $perPage,
        'href' => fn (int $n) => url('/admin/transacciones/') . '?' . http_build_query($params + ['pagina' => $n]),
    ]) ?>
  <?php elseif ($params): ?>
    <div class="empty"><?= icon('search') ?><p>No hay transacciones con estos filtros.</p><a class="btn btn-light" href="<?= e($link([])) ?>">Ver todas</a></div>
  <?php else: ?>
    <div class="empty"><?= icon('credit-card') ?><p>Todavía no hay pagos en línea. Aquí verás cada intento de pago con Wompi.</p></div>
  <?php endif; ?>
</section>
