<?php
/**
 * Hoja de empaque imprimible de un pedido (sin menú ni botones del panel).
 * @var array $order
 * @var array $items
 * @var array $meta
 */
$o = $order;
$units = array_sum(array_map(fn ($i) => (int) $i['quantity'], $items));
$deliveryText = match ($o['delivery_method']) {
    'envio' => 'Envío a domicilio',
    'recoger' => 'Recoge en el consultorio',
    default => 'Servicio en el consultorio (sin envío)',
};
?><!DOCTYPE html>
<html lang="es-CO">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($meta['title']) ?> · Hoja de empaque</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Yeseva+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="print-page">
<div class="print-tools">
  <a class="btn btn-light btn-sm" href="<?= e(url('/admin/pedidos/' . $o['id'] . '/')) ?>"><?= icon('arrow-left') ?> Volver al pedido</a>
  <button class="btn btn-sm" type="button" data-print><?= icon('printer') ?> Imprimir</button>
</div>

<article class="print-sheet">
  <header class="ps-head">
    <img src="<?= asset('img/logo.png') ?>" alt="" class="ps-logo">
    <div class="ps-business">
      <strong><?= e(setting('business_name', 'Medicina Estética Rionegro')) ?></strong>
      <span><?= e(setting('address', '')) ?></span>
      <span><?= e(setting('phone', '')) ?><?= setting('email') ? ' · ' . e(setting('email')) : '' ?></span>
    </div>
    <div class="ps-number">
      <span>Pedido</span>
      <strong><?= e($o['order_number']) ?></strong>
      <span><?= e(format_date($o['created_at'], true)) ?></span>
    </div>
  </header>

  <section class="ps-grid">
    <div class="ps-box">
      <h2>Cliente</h2>
      <p><strong><?= e($o['customer_name']) ?></strong><br>
        Cel. <?= e($o['customer_phone']) ?><br>
        <?= e($o['customer_email']) ?>
        <?= $o['customer_document'] ? '<br>Doc. ' . e($o['customer_document']) : '' ?></p>
    </div>
    <div class="ps-box ps-ship">
      <h2><?= e($deliveryText) ?></h2>
      <?php if ($o['delivery_method'] === 'envio'): ?>
        <p class="ps-address"><?= e($o['customer_name']) ?><br><?= e($o['address']) ?><br><?= e($o['city']) ?>, <?= e($o['department']) ?><br>Cel. <?= e($o['customer_phone']) ?></p>
        <p class="ps-guide"><?= $o['tracking_number'] ? 'Guía ' . e($o['shipping_carrier']) . ': <strong>' . e($o['tracking_number']) . '</strong>' : 'Guía: ______________________' ?><?= $o['shipping_zone'] ? '<br><small>Zona: ' . e($o['shipping_zone']) . '</small>' : '' ?></p>
      <?php else: ?>
        <p>Entregar en el consultorio a <?= e($o['customer_name']) ?>.</p>
      <?php endif; ?>
    </div>
  </section>

  <table class="ps-items">
    <thead><tr><th class="ps-check">Listo</th><th>Producto</th><th>Ref.</th><th class="num">Cant.</th><th class="num">Valor</th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td class="ps-check"><span class="ps-box-check"></span></td>
          <td><?= e($it['product_name']) ?><?= $it['product_type'] === 'servicio' ? ' <small>(servicio)</small>' : '' ?></td>
          <td><?= e($it['sku'] ?: '—') ?></td>
          <td class="num"><strong><?= (int) $it['quantity'] ?></strong></td>
          <td class="num"><?= money($it['line_total']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr><td colspan="3"><?= $units ?> <?= $units === 1 ? 'unidad' : 'unidades' ?></td><td class="num">Subtotal</td><td class="num"><?= money($o['subtotal']) ?></td></tr>
      <?php if ((float) $o['discount'] > 0): ?><tr><td colspan="3"></td><td class="num">Descuento<?= $o['coupon_code'] ? ' (' . e($o['coupon_code']) . ')' : '' ?></td><td class="num">−<?= money($o['discount']) ?></td></tr><?php endif; ?>
      <tr><td colspan="3"></td><td class="num">Envío</td><td class="num"><?= money($o['shipping']) ?></td></tr>
      <tr class="ps-total"><td colspan="3"></td><td class="num">Total</td><td class="num"><?= money($o['total']) ?></td></tr>
    </tfoot>
  </table>

  <section class="ps-grid">
    <div class="ps-box">
      <h2>Pago</h2>
      <p><?= e(Orders::paymentLabel($o['payment_method'])) ?> · <strong><?= e(Orders::PAYMENT_STATUSES[$o['payment_status']] ?? $o['payment_status']) ?></strong>
        <?php if ($o['payment_method'] === 'contraentrega' && $o['payment_status'] !== 'aprobado'): ?><br><strong>Cobrar al entregar: <?= money($o['total']) ?></strong><?php endif; ?></p>
    </div>
    <div class="ps-box">
      <h2>Notas</h2>
      <p><?= $o['notes'] ? nl2br(e($o['notes'])) : '<span class="ps-muted">Sin notas del cliente.</span>' ?></p>
    </div>
  </section>
  <footer class="ps-foot">Empacado por: ______________________ &nbsp;&nbsp; Fecha: ____________</footer>
</article>
<script nonce="<?= csp_nonce() ?>">document.querySelector('[data-print]').addEventListener('click', function () { window.print(); });</script>
</body>
</html>
