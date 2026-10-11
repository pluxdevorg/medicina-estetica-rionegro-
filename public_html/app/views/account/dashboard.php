<?php
/**
 * @var array $user
 * @var array $orders
 */
?>
<section class="section" style="padding-top:60px">
  <div class="container">
    <h1 style="font-size:clamp(2rem,4vw,3rem)"><?= e(__('Hola, {nombre}', ['nombre' => explode(' ', $user['name'])[0]])) ?></h1>
    <div class="account-layout mt-2">
      <?= render_partial('account/nav', ['active' => 'pedidos']) ?>
      <div>
        <h2 style="font-size:1.8rem"><?= e(__('Mis pedidos')) ?></h2>
        <?php if (!$orders): ?>
          <div class="empty-state">
            <?= icon('bag') ?>
            <h3><?= e(__('Aún no tienes pedidos')) ?></h3>
            <p><?= e(__('Cuando compres en la tienda, aquí podrás ver el estado de tus pedidos.')) ?></p>
            <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ir a la tienda')) ?></a>
          </div>
        <?php else: ?>
          <div class="table-wrap">
            <table class="data-table">
              <thead><tr><th><?= e(__('Pedido')) ?></th><th><?= e(__('Fecha')) ?></th><th><?= e(__('Total')) ?></th><th><?= e(__('Pago')) ?></th><th><?= e(__('Estado')) ?></th><th></th></tr></thead>
              <tbody>
                <?php foreach ($orders as $o): ?>
                  <tr>
                    <td><strong><?= e($o['order_number']) ?></strong></td>
                    <td><?= e(format_date($o['created_at'])) ?></td>
                    <td><?= money($o['total']) ?></td>
                    <td><?= Orders::paymentBadge($o['payment_status']) ?></td>
                    <td><?= Orders::statusBadge($o['status']) ?></td>
                    <td><a class="link-arrow" href="<?= e(url(Orders::publicUrl($o))) ?>"><?= e(__('Ver')) ?> <?= icon('arrow-right') ?></a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
