<?php
/**
 * @var array $stats
 * @var array $salesByDay
 * @var array $recentOrders
 * @var array $lowStock
 * @var array $topProducts
 * @var int $demoProducts
 * @var bool $wompiReady
 */
$max = max(1, max($salesByDay));
$total30 = array_sum($salesByDay);
?>
<?php if ($demoProducts): ?>
  <div class="notice notice-warning"><?= icon('alert') ?><div><strong>Tienes <?= $demoProducts ?> productos de ejemplo visibles.</strong> Son productos con referencia “DEMO-”. Edita sus precios y fotos o desactívalos antes de anunciar la tienda. <a href="<?= e(url('/admin/servicios/?q=DEMO-')) ?>">Revisar servicios →</a> <a href="<?= e(url('/admin/productos/?q=DEMO-')) ?>">Revisar productos →</a></div></div>
<?php endif; ?>
<?php if (!$wompiReady): ?>
  <div class="notice"><?= icon('credit-card') ?><div><strong>Pagos en línea desactivados.</strong> Activa Wompi en <a href="<?= e(url('/admin/ajustes/#pagos')) ?>">Ajustes → Métodos de pago</a> para recibir tarjetas, PSE y Nequi. Mientras tanto la tienda acepta transferencia y pedidos por WhatsApp.</div></div>
<?php endif; ?>
<?php if (!config('mail.smtp_pass')): ?>
  <div class="notice"><?= icon('mail') ?><div><strong>Correo SMTP sin configurar.</strong> Para que los correos de pedidos no lleguen a spam, configura la cuenta de correo de Hostinger en <code>app/config.php</code> (sección <em>mail</em>).</div></div>
<?php endif; ?>

<div class="stats">
  <div class="stat"><span class="stat-label">Ventas del mes</span><strong><?= money($stats['sales_month']) ?></strong><small><?= $stats['orders_month'] ?> <?= $stats['orders_month'] === 1 ? 'pedido pagado' : 'pedidos pagados' ?></small></div>
  <div class="stat"><span class="stat-label">Pedidos por gestionar</span><strong><?= $stats['pending'] ?></strong><small><a href="<?= e(url('/admin/pedidos/?estado=nuevo')) ?>">Ver nuevos →</a></small></div>
  <div class="stat"><span class="stat-label">Pedidos hoy</span><strong><?= $stats['orders_today'] ?></strong><small>Todos los estados</small></div>
  <div class="stat"><span class="stat-label">Mensajes sin leer</span><strong><?= $stats['messages'] ?></strong><small><a href="<?= e(url('/admin/mensajes/')) ?>">Ver mensajes →</a></small></div>
</div>

<div class="grid-2">
  <section class="panel">
    <div class="panel-head"><h2>Ventas últimos 30 días</h2><span class="muted"><?= money($total30) ?></span></div>
    <div class="bars" role="img" aria-label="Ventas diarias de los últimos 30 días">
      <?php foreach ($salesByDay as $day => $amount): ?>
        <div class="bar" style="--h: <?= round($amount * 100 / $max, 1) ?>%" title="<?= e(format_date($day)) ?>: <?= e(money($amount)) ?>"><span></span></div>
      <?php endforeach; ?>
    </div>
    <div class="bars-legend"><span><?= e(format_date(array_key_first($salesByDay))) ?></span><span>Hoy</span></div>
  </section>

  <section class="panel">
    <div class="panel-head"><h2>Más vendidos (90 días)</h2></div>
    <?php if ($topProducts): ?>
      <table class="table">
        <thead><tr><th>Producto</th><th class="num">Unid.</th><th class="num">Ventas</th></tr></thead>
        <tbody>
          <?php foreach ($topProducts as $tp): ?>
            <tr><td><?= e($tp['product_name']) ?></td><td class="num"><?= (int) $tp['qty'] ?></td><td class="num"><?= money($tp['revenue']) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="muted">Aún no hay ventas aprobadas.</p>
    <?php endif; ?>
  </section>
</div>

<div class="grid-2">
  <section class="panel">
    <div class="panel-head"><h2>Últimos pedidos</h2><a href="<?= e(url('/admin/pedidos/')) ?>">Ver todos</a></div>
    <?php if ($recentOrders): ?>
      <table class="table">
        <thead><tr><th>Pedido</th><th>Cliente</th><th class="num">Total</th><th>Pago</th><th>Estado</th></tr></thead>
        <tbody>
          <?php foreach ($recentOrders as $o): ?>
            <tr data-href="<?= e(url('/admin/pedidos/' . $o['id'] . '/')) ?>">
              <td><a href="<?= e(url('/admin/pedidos/' . $o['id'] . '/')) ?>"><strong><?= e($o['order_number']) ?></strong></a><br><small class="muted"><?= e(format_date($o['created_at'], true)) ?></small></td>
              <td><?= e($o['customer_name']) ?></td>
              <td class="num"><?= money($o['total']) ?></td>
              <td><?= Orders::paymentBadge($o['payment_status']) ?></td>
              <td><?= Orders::statusBadge($o['status']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="muted">Todavía no hay pedidos. ¡Comparte tu tienda: <a href="<?= e(url('/tienda/')) ?>" target="_blank"><?= e(absolute_url('/tienda/')) ?></a>!</p>
    <?php endif; ?>
  </section>

  <section class="panel">
    <div class="panel-head"><h2>Inventario bajo</h2><a href="<?= e(url('/admin/productos/')) ?>">Productos</a></div>
    <?php if ($lowStock): ?>
      <ul class="list">
        <?php foreach ($lowStock as $p): ?>
          <li><a href="<?= e(url(admin_product_url($p['id'], $p['product_type'] ?? 'fisico'))) ?>"><?= e($p['name']) ?></a><span class="badge <?= (int) $p['stock'] <= 0 ? 'badge-danger' : 'badge-warning' ?>"><?= (int) $p['stock'] ?> und.</span></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="muted">Todo el inventario está en buen nivel.</p>
    <?php endif; ?>
    <div class="quick-links">
      <a class="btn btn-sm" href="<?= e(url('/admin/servicios/nuevo/')) ?>"><?= icon('plus') ?> Nuevo servicio</a>
      <a class="btn btn-sm" href="<?= e(url('/admin/productos/nuevo/')) ?>"><?= icon('plus') ?> Nuevo producto</a>
      <a class="btn btn-light btn-sm" href="<?= e(url('/admin/cupones/nuevo/')) ?>"><?= icon('tag') ?> Nuevo cupón</a>
      <a class="btn btn-light btn-sm" href="<?= e(url('/admin/tratamientos/')) ?>"><?= icon('sparkle') ?> Editar tratamientos</a>
    </div>
  </section>
</div>
