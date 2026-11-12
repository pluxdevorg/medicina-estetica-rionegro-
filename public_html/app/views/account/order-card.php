<?php
/**
 * Tarjeta de un pedido (Resumen y Mis pedidos).
 * @var array $o pedido   @var array $names nombres de artículos   @var bool $hasPackage tiene sesiones/paquetes
 */
$names = $names ?? [];
$total = count($names);
$list = $total ? implode(', ', array_slice($names, 0, 2)) : '';
$tracking = trim((string) ($o['tracking_number'] ?? ''));
$trackUrl = '';
if ($tracking !== '') {
    $trackUrl = (string) ($o['tracking_url'] ?: Shipping::trackingUrl($o['shipping_carrier'] ?? null, $tracking));
    if (!preg_match('#^https?://#i', $trackUrl)) {
        $trackUrl = '';
    }
}
$carrier = Shipping::carrierName($o['shipping_carrier'] ?? null);
?>
<article class="order-card">
  <div class="order-card-head">
    <div>
      <span class="num"><?= e(__('Pedido')) ?> <?= e($o['order_number']) ?></span>
      <span class="date"><?= e(format_date($o['created_at'])) ?></span>
    </div>
    <span class="total"><?= money($o['total']) ?></span>
  </div>
  <div class="badges order-chips">
    <span class="order-chip"><span class="chip-label"><?= e(__('Pedido')) ?></span><?= Orders::statusBadge($o['status']) ?></span>
    <span class="order-chip"><span class="chip-label"><?= e(__('Pago')) ?></span><?= Orders::paymentBadge($o['payment_status']) ?></span>
  </div>
  <?php if ($list !== ''): ?>
    <div class="order-card-items"><?= e($list) ?><?= $total > 2 ? ' ' . e(__('y {n} más', ['n' => $total - 2])) : '' ?></div>
  <?php endif; ?>
  <?php if ($tracking !== ''): ?>
    <div class="order-track">
      <?= icon('truck') ?>
      <div class="guide">
        <small><?= e(__('Guía de envío')) ?><?= $carrier !== '' ? ' · ' . e($carrier) : '' ?></small>
        <strong><?= e($tracking) ?></strong>
      </div>
      <?php if ($trackUrl !== ''): ?><a href="<?= e($trackUrl) ?>" target="_blank" rel="noopener"><?= e(__('Rastrear envío')) ?></a><?php endif; ?>
    </div>
  <?php endif; ?>
  <div class="btn-row">
    <a class="btn btn-sm btn-outline" href="<?= e(url(Orders::publicUrl($o))) ?>"><?= e(__('Ver detalle')) ?></a>
      <form action="<?= e(url('/pedido/' . $o['order_number'] . '/repetir/')) ?>" method="post" data-reorder>
        <?= csrf_field() ?>
        <button class="btn btn-sm" type="submit"><?= icon('cart') ?> <?= e(__('Volver a comprar')) ?></button>
      </form>
    <?php if (!empty($hasPackage) && $o['payment_status'] === 'aprobado' && $o['status'] !== 'cancelado'): ?>
      <a class="btn btn-sm btn-whatsapp" href="<?= e(whatsapp_link(__('¡Hola! Compré el pedido {n} y quiero agendar mi valoración/sesiones.', ['n' => $o['order_number']]))) ?>" target="_blank" rel="noopener"><?= icon('calendar') ?> <?= e(__('Agendar mis sesiones')) ?></a>
    <?php endif; ?>
  </div>
</article>
