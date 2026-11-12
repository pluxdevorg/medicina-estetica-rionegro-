<?php
/**
 * Últimos pedidos que usaron un cupón (se muestra debajo del formulario del cupón).
 * @var array $orders
 * @var int $count   pedidos no cancelados con el cupón
 * @var array $coupon
 */
?>
<section class="panel form-section">
  <header class="section-head">
    <h2 class="section-title">Pedidos con este cupón</h2>
    <p class="section-help"><?= $count ?> <?= $count === 1 ? 'pedido lo ha usado' : 'pedidos lo han usado' ?> (sin contar cancelados).<?= $orders ? ' Estos son los más recientes.' : '' ?></p>
  </header>
  <?php if ($orders): ?>
    <ul class="order-list">
      <?php foreach ($orders as $o): ?>
        <li>
          <a href="<?= e(url('/admin/pedidos/' . $o['id'] . '/')) ?>">
            <span class="ol-main"><strong><?= e($o['order_number']) ?></strong> <span class="muted"><?= e($o['customer_name']) ?></span></span>
            <span class="ol-meta"><small class="muted"><?= e(format_date($o['created_at'], true)) ?> · descuento <?= money($o['discount']) ?></small> <?= Orders::statusBadge($o['status']) ?></span>
            <strong class="ol-total"><?= money($o['total']) ?></strong>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p class="muted">Todavía nadie ha usado el cupón <strong><?= e($coupon['code']) ?></strong>.</p>
  <?php endif; ?>
</section>
