<?php
/**
 * @var array $orders
 * @var int $total
 * @var int $page
 * @var int $pages
 */
$params = array_filter(['estado' => input('estado'), 'pago' => input('pago'), 'q' => input('q'), 'desde' => input('desde'), 'hasta' => input('hasta')], fn ($v) => $v !== '');
?>
<div class="toolbar">
  <form class="filters" method="get" action="<?= e(url('/admin/pedidos/')) ?>">
    <input type="search" name="q" value="<?= e(input('q')) ?>" placeholder="N.º de pedido, cliente, correo…" aria-label="Buscar pedido">
    <select name="estado" aria-label="Estado" data-autosubmit>
      <option value="">Estado: todos</option>
      <?php foreach (Orders::STATUSES as $k => $v): ?><option value="<?= e($k) ?>" <?= input('estado') === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
    </select>
    <select name="pago" aria-label="Pago" data-autosubmit>
      <option value="">Pago: todos</option>
      <?php foreach (Orders::PAYMENT_STATUSES as $k => $v): ?><option value="<?= e($k) ?>" <?= input('pago') === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
    </select>
    <input type="date" name="desde" value="<?= e(input('desde')) ?>" aria-label="Desde">
    <input type="date" name="hasta" value="<?= e(input('hasta')) ?>" aria-label="Hasta">
    <button class="btn btn-light" type="submit"><?= icon('search') ?> Filtrar</button>
    <?php if ($params): ?><a class="muted small" href="<?= e(url('/admin/pedidos/')) ?>">Limpiar</a><?php endif; ?>
  </form>
  <a class="btn btn-light" href="<?= e(url('/admin/pedidos/exportar/') . ($params ? '?' . http_build_query($params) : '')) ?>"><?= icon('download') ?> Exportar a Excel (CSV)</a>
</div>

<section class="panel">
  <p class="muted small"><?= $total ?> pedido<?= $total === 1 ? '' : 's' ?></p>
  <?php if ($orders): ?>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Pedido</th><th>Fecha</th><th>Cliente</th><th>Entrega</th><th>Método</th><th class="num">Total</th><th>Pago</th><th>Estado</th></tr></thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td><a href="<?= e(url('/admin/pedidos/' . $o['id'] . '/')) ?>"><strong><?= e($o['order_number']) ?></strong></a></td>
              <td class="nowrap"><?= e(format_date($o['created_at'], true)) ?></td>
              <td><?= e($o['customer_name']) ?><br><small class="muted"><?= e($o['customer_phone']) ?></small></td>
              <td><?= e(['envio' => 'Envío', 'recoger' => 'Recoger', 'no_aplica' => 'Consultorio'][$o['delivery_method']] ?? $o['delivery_method']) ?><?= $o['city'] ? '<br><small class="muted">' . e($o['city']) . '</small>' : '' ?></td>
              <td><?= e(Orders::paymentLabel($o['payment_method'])) ?></td>
              <td class="num"><strong><?= money($o['total']) ?></strong></td>
              <td><?= Orders::paymentBadge($o['payment_status']) ?></td>
              <td><?= Orders::statusBadge($o['status']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if ($pages > 1): ?>
      <nav class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <?php if ($i === $page): ?><span class="is-current"><?= $i ?></span><?php else: ?><a href="<?= e(url('/admin/pedidos/') . '?' . http_build_query($params + ['pagina' => $i])) ?>"><?= $i ?></a><?php endif; ?>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  <?php else: ?>
    <div class="empty"><?= icon('bag') ?><p>No hay pedidos con estos filtros.</p></div>
  <?php endif; ?>
</section>
