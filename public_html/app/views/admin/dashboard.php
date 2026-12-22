<?php
/**
 * @var array $stats
 * @var array $salesByDay
 * @var array $setup
 * @var array $recentOrders
 * @var array $lowStock
 * @var array $topProducts
 */
$max = max($salesByDay) ?: 0;
$total30 = array_sum($salesByDay);
$daysWithSales = count(array_filter($salesByDay));
$link = fn (string $path) => e(url($path));
?>
<div class="kpis">
  <a class="kpi" href="<?= $link('/admin/pedidos/?pago=aprobado') ?>">
    <span class="kpi-label">Ventas de hoy</span>
    <strong><?= money($stats['sales_today']) ?></strong>
    <small>Pagos aprobados</small>
  </a>
  <a class="kpi" href="<?= $link('/admin/pedidos/?pago=aprobado&desde=' . date('Y-m-d', strtotime('-6 days'))) ?>">
    <span class="kpi-label">Últimos 7 días</span>
    <strong><?= money($stats['sales_week']) ?></strong>
    <small>Pagos aprobados</small>
  </a>
  <a class="kpi" href="<?= $link('/admin/pedidos/?pago=aprobado&desde=' . date('Y-m-01')) ?>">
    <span class="kpi-label">Ventas del mes</span>
    <strong><?= money($stats['sales_month']) ?></strong>
    <small><?= $stats['orders_month'] ?> <?= $stats['orders_month'] === 1 ? 'pedido pagado' : 'pedidos pagados' ?></small>
  </a>
  <div class="kpi">
    <span class="kpi-label">Ticket promedio</span>
    <strong><?= $stats['orders_month'] ? money($stats['avg_ticket']) : '—' ?></strong>
    <small>Por pedido pagado este mes</small>
  </div>
  <a class="kpi<?= $stats['to_manage'] ? ' kpi-alert' : '' ?>" href="<?= $link('/admin/pedidos/?estado=gestionar') ?>">
    <span class="kpi-label">Pedidos por gestionar</span>
    <strong><?= $stats['to_manage'] ?></strong>
    <small><?= $stats['to_manage'] ? $stats['new_orders'] . ' nuevos · ' . $stats['unpaid'] . ' sin pago confirmado' : 'Todo al día' ?></small>
  </a>
  <a class="kpi" href="<?= $link('/admin/clientes/?orden=registro&dir=desc') ?>">
    <span class="kpi-label">Clientes nuevos del mes</span>
    <strong><?= $stats['new_customers'] ?></strong>
    <small><?= $stats['customers'] ?> <?= (int) $stats['customers'] === 1 ? 'cliente' : 'clientes' ?> en total</small>
  </a>
</div>

<div class="dash-grid">
  <div class="dash-main">
  <section class="panel">
    <div class="panel-head">
      <h2>Ventas de los últimos 30 días</h2>
      <span class="panel-figure"><?= money($total30) ?></span>
    </div>
    <?php if ($total30 > 0): ?>
      <div class="chart">
        <div class="chart-scale" aria-hidden="true"><span><?= money($max) ?></span><span><?= money($max / 2) ?></span><span>$0</span></div>
        <div class="bars" role="img" aria-label="Ventas diarias de los últimos 30 días: <?= e(money($total30)) ?> en <?= $daysWithSales ?> días con ventas">
          <?php foreach ($salesByDay as $day => $amount): ?>
            <div class="bar<?= $day === date('Y-m-d') ? ' is-today' : '' ?>" style="--h: <?= $max > 0 ? round($amount * 100 / $max, 1) : 0 ?>%" title="<?= e(format_date($day)) ?>: <?= e(money($amount)) ?>"><span></span></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="bars-legend"><span><?= e(format_date(array_key_first($salesByDay))) ?></span><span>Hoy</span></div>
    <?php else: ?>
      <div class="chart-empty">
        <?= icon('chart') ?>
        <p><strong>Aún no hay ventas pagadas en los últimos 30 días.</strong><br>Cuando apruebes el primer pago, aquí verás las ventas de cada día.</p>
      </div>
    <?php endif; ?>
  </section>

  <section class="panel">
    <div class="panel-head"><h2>Últimos pedidos</h2><a href="<?= $link('/admin/pedidos/') ?>">Ver todos →</a></div>
    <?php if ($recentOrders): ?>
      <ul class="order-list">
        <?php foreach ($recentOrders as $o): ?>
          <li>
            <a href="<?= $link('/admin/pedidos/' . $o['id'] . '/') ?>">
              <span class="ol-main"><strong><?= e($o['order_number']) ?></strong> <span class="muted"><?= e($o['customer_name']) ?></span></span>
              <span class="ol-meta"><small class="muted"><?= e(format_date($o['created_at'], true)) ?></small> <?= Orders::paymentBadge($o['payment_status']) ?> <?= Orders::statusBadge($o['status']) ?></span>
              <strong class="ol-total"><?= money($o['total']) ?></strong>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <div class="empty empty-sm"><?= icon('cart') ?><p>Todavía no hay pedidos. Comparte tu tienda: <a href="<?= $link('/tienda/') ?>" target="_blank" rel="noopener"><?= e(absolute_url('/tienda/')) ?></a></p></div>
    <?php endif; ?>
  </section>
  </div>

  <div class="dash-side">
    <?php $todo = array_filter([
        ['alert', $stats['payment_issues'], $stats['payment_issues'] === 1 ? 'pago por revisar en Wompi' : 'pagos por revisar en Wompi', '/admin/transacciones/?estado=revisar'],
        ['credit-card', $stats['payments_pending'], $stats['payments_pending'] === 1 ? 'pago en línea en proceso' : 'pagos en línea en proceso', '/admin/transacciones/?estado=PENDING'],
        ['cart', $stats['new_orders'], $stats['new_orders'] === 1 ? 'pedido nuevo por revisar' : 'pedidos nuevos por revisar', '/admin/pedidos/?estado=nuevo'],
        ['truck', $stats['paid_no_guide'], $stats['paid_no_guide'] === 1 ? 'pedido pagado sin guía de envío' : 'pedidos pagados sin guía de envío', '/admin/pedidos/?guia=pendiente'],
        ['star', $stats['reviews_pending'], $stats['reviews_pending'] === 1 ? 'reseña por moderar' : 'reseñas por moderar', '/admin/resenas/'],
        ['inbox', $stats['messages'], $stats['messages'] === 1 ? 'mensaje sin leer' : 'mensajes sin leer', '/admin/mensajes/'],
    ], fn ($t) => $t[1] > 0); ?>
    <section class="panel">
      <div class="panel-head"><h2>Por hacer</h2></div>
      <?php if ($todo): ?>
        <ul class="todo-list">
          <?php foreach ($todo as [$ic, $n, $label, $href]): ?>
            <li><a href="<?= $link($href) ?>"><?= icon($ic) ?><strong><?= (int) $n ?></strong><span><?= e($label) ?></span><?= icon('arrow-right', 'todo-go') ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="muted ok-line"><?= icon('check-circle') ?> Todo al día.</p>
      <?php endif; ?>
    </section>

    <?php if ($setup): ?>
      <section class="panel">
        <div class="panel-head"><h2>Pendientes de configuración</h2><span class="badge badge-warning"><?= count($setup) ?></span></div>
        <ul class="setup-list">
          <?php foreach ($setup as $s): ?>
            <li class="setup-<?= e($s['level']) ?>">
              <?= icon($s['icon']) ?>
              <div>
                <strong><?= e($s['title']) ?></strong>
                <small><?= e($s['text']) ?></small>
                <?php if ($s['links']): ?>
                  <span class="setup-links"><?php foreach ($s['links'] as [$label, $href]): ?><a href="<?= $link($href) ?>"><?= e($label) ?> →</a><?php endforeach; ?></span>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <section class="panel">
      <div class="panel-head"><h2>Accesos rápidos</h2></div>
      <div class="quick-grid">
        <a href="<?= $link('/admin/productos/nuevo/') ?>"><?= icon('plus') ?><span>Nuevo producto</span></a>
        <a href="<?= $link('/admin/servicios/nuevo/') ?>"><?= icon('gift') ?><span>Nuevo servicio</span></a>
        <a href="<?= $link('/admin/inventario/') ?>"><?= icon('box') ?><span>Actualizar inventario</span></a>
        <a href="<?= $link('/admin/cupones/nuevo/') ?>"><?= icon('tag') ?><span>Crear cupón</span></a>
        <a href="<?= $link('/admin/mensajes/') ?>"><?= icon('inbox') ?><span>Mensajes<?= $stats['messages'] ? ' (' . $stats['messages'] . ')' : '' ?></span></a>
        <a href="<?= $link('/admin/blog/nuevo/') ?>"><?= icon('edit') ?><span>Escribir en el blog</span></a>
      </div>
    </section>
    <section class="panel">
      <div class="panel-head"><h2>Inventario bajo</h2><a href="<?= $link('/admin/inventario/?estado=bajo') ?>">Inventario →</a></div>
      <?php if ($lowStock): ?>
        <ul class="list">
          <?php foreach ($lowStock as $p): ?>
            <li>
              <a href="<?= $link(admin_product_url($p['id'], $p['product_type'] ?? 'fisico')) ?>"><?= e($p['name']) ?></a>
              <span class="badge <?= (int) $p['stock'] <= 0 ? 'badge-danger' : 'badge-warning' ?>"><?= (int) $p['stock'] <= 0 ? 'Agotado' : (int) $p['stock'] . ' und.' ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="muted ok-line"><?= icon('check-circle') ?> Todo el inventario está en buen nivel.</p>
      <?php endif; ?>
    </section>

    <section class="panel">
      <div class="panel-head"><h2>Más vendidos</h2><span class="muted small">Últimos 90 días</span></div>
      <?php if ($topProducts): ?>
        <ol class="top-list">
          <?php foreach ($topProducts as $tp): ?>
            <li><span><?= e($tp['product_name']) ?></span><small class="muted"><?= (int) $tp['qty'] ?> und. · <?= money($tp['revenue']) ?></small></li>
          <?php endforeach; ?>
        </ol>
      <?php else: ?>
        <p class="muted">Aún no hay ventas aprobadas.</p>
      <?php endif; ?>
    </section>
  </div>
</div>
