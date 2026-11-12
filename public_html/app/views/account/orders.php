<?php
/**
 * Mis pedidos.
 * @var array $user @var array $orders @var array $summary @var array $packages
 * @var int $total @var int $show
 */
include __DIR__ . '/_assets.php';
?>
<section class="section account-section">
  <div class="container">
    <div class="account-head">
      <h1><?= e(__('Mis pedidos')) ?></h1>
      <p><?= e(__('Consulta el estado de tus compras, su guía de envío y vuelve a comprar con un clic.')) ?></p>
    </div>
    <div class="account-layout">
      <?= render_partial('account/nav', ['active' => 'pedidos']) ?>
      <div class="account-main">
        <?= render_partial('account/flash') ?>
        <?php if (!$orders): ?>
          <div class="empty-state">
            <?= icon('bag') ?>
            <h3><?= e(__('Aún no tienes pedidos')) ?></h3>
            <p><?= e(__('Cuando compres en la tienda, aquí podrás ver el estado de tus pedidos.')) ?></p>
            <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ir a la tienda')) ?></a>
          </div>
        <?php else: ?>
          <div class="order-list">
            <?php foreach ($orders as $o): ?>
              <?= render_partial('account/order-card', ['o' => $o, 'names' => $summary[$o['id']] ?? [], 'hasPackage' => !empty($packages[$o['id']])]) ?>
            <?php endforeach; ?>
          </div>
          <p class="orders-count"><?= e(__('Mostrando {n} de {total} pedidos', ['n' => count($orders), 'total' => $total])) ?></p>
          <?php if ($total > count($orders)): ?>
            <div class="orders-more"><a class="btn btn-outline" href="<?= e(url('/mi-cuenta/pedidos/?mostrar=' . ($show + 10))) ?>"><?= e(__('Ver más pedidos')) ?></a></div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
