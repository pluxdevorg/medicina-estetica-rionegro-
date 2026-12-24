<?php
/**
 * @var array $order
 * @var array $items
 * @var string $event   'created' | 'paid'
 * @var bool $forAdmin
 */
$o = $order;
$h = 'style="color:#541f5c;font-family:Georgia,serif;font-weight:normal;margin:0 0 14px"';
?>
<?php if ($forAdmin): ?>
  <h1 <?= $h ?>><?= $event === 'paid' ? 'Pago aprobado' : 'Nuevo pedido' ?> <?= e($o['order_number']) ?></h1>
  <p><strong><?= e($o['customer_name']) ?></strong> · <?= e($o['customer_email']) ?> · <?= e($o['customer_phone']) ?><?= $o['customer_document'] ? ' · CC/NIT ' . e($o['customer_document']) : '' ?></p>
  <p><?= e(__('Método de pago:')) ?> <strong><?= e(Orders::paidWithLabel($o)) ?></strong><?= ($o['paid_with'] ?? '') === 'wompi' && $o['payment_method'] !== 'wompi' ? ' (eligió: ' . e(Orders::paymentLabel($o['payment_method'])) . ')' : '' ?><?= !empty($o['is_test_payment']) ? ' <strong>· PAGO DE PRUEBA, sin cobro real</strong>' : '' ?> <?= e(__('· Estado del pago:')) ?> <strong><?= e(Orders::PAYMENT_STATUSES[$o['payment_status']] ?? $o['payment_status']) ?></strong></p>
<?php else: ?>
  <h1 <?= $h ?>><?= e($event === 'paid' ? __('¡Tu pago fue aprobado!') : __('¡Gracias por tu pedido!')) ?></h1>
  <p><?= e(__('Hola')) ?> <?= e(explode(' ', $o['customer_name'])[0]) ?>,</p>
  <?php if ($event === 'paid'): ?>
    <p><?= e(__('Confirmamos el pago de tu pedido')) ?> <strong><?= e($o['order_number']) ?></strong><?= e(__('. Ya estamos preparándolo.')) ?></p>
  <?php elseif ($o['payment_method'] === 'transferencia'): ?>
    <p><?= e(__('Recibimos tu pedido')) ?> <strong><?= e($o['order_number']) ?></strong><?= e(__('. Para completarlo, realiza la transferencia por')) ?> <strong><?= money($o['total']) ?></strong> <?= e(__('con estos datos y envíanos el comprobante por WhatsApp:')) ?></p>
    <p style="white-space:pre-line;background:#fcf6f4;padding:14px 18px;border-radius:10px;color:#541f5c"><?= e(setting_l('bank_details')) ?></p>
  <?php else: ?>
    <p><?= e(__('Recibimos tu pedido')) ?> <strong><?= e($o['order_number']) ?></strong><?= e(__('. Te contactaremos muy pronto para coordinar el pago y la entrega.')) ?></p>
  <?php endif; ?>
<?php endif; ?>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:20px 0;font-size:14px">
  <?php $hasVip = in_array(Content::VIP_SKU, array_column($items, 'sku'), true); ?>
  <?php foreach ($items as $it): ?>
    <tr>
      <td style="padding:10px 0;border-bottom:1px solid #efe6ea"><?= (int) $it['quantity'] ?> × <?= e($it['product_name']) ?><?= $it['product_type'] === 'servicio' ? ' <em style="color:#e782a0">(servicio)</em>' : '' ?></td>
      <td style="padding:10px 0;border-bottom:1px solid #efe6ea;text-align:right;white-space:nowrap"><?= money($it['line_total']) ?></td>
    </tr>
  <?php endforeach; ?>
  <tr><td style="padding:8px 0"><?= e(__('Subtotal')) ?></td><td style="padding:8px 0;text-align:right"><?= money($o['subtotal']) ?></td></tr>
  <?php if ((float) $o['discount'] > 0): ?><tr><td style="padding:4px 0"><?= e(__('Descuento')) ?> <?= e($o['coupon_code']) ?></td><td style="padding:4px 0;text-align:right;color:#2e9e6a">−<?= money($o['discount']) ?></td></tr><?php endif; ?>
  <?php if ($o['delivery_method'] !== 'no_aplica'): ?><tr><td style="padding:4px 0"><?= e(__('Envío')) ?></td><td style="padding:4px 0;text-align:right"><?= (float) $o['shipping'] > 0 ? money($o['shipping']) : e(__('Gratis')) ?></td></tr><?php endif; ?>
  <tr><td style="padding:12px 0;font-weight:bold;color:#541f5c;font-size:16px;border-top:1px solid #efe6ea"><?= e(__('Total')) ?></td><td style="padding:12px 0;text-align:right;font-weight:bold;color:#541f5c;font-size:16px;border-top:1px solid #efe6ea"><?= money($o['total']) ?></td></tr>
</table>
<?php if ($hasVip && Content::vipTerms()): ?><p style="font-size:13px"><?= e(__('Conserva las condiciones de tu tarjeta:')) ?> <a href="<?= e(absolute_url('/' . Content::VIP_TERMS . '/')) ?>"><?= e(__('términos y condiciones de la Tarjeta VIP')) ?></a>.</p><?php endif; ?>

<p style="font-size:14px"><strong style="color:#541f5c"><?= e(__('Entrega:')) ?></strong>
  <?php if ($o['delivery_method'] === 'envio'): ?><?= e($o['address']) ?>, <?= e($o['city']) ?>, <?= e($o['department']) ?>
  <?php elseif ($o['delivery_method'] === 'recoger'): ?><?= e(__('Recoger en el consultorio (')) ?><?= e(setting_l('address')) ?>)
  <?php else: ?><?= e(__('Servicio en el consultorio: agenda tus sesiones por WhatsApp.')) ?><?php endif; ?>
</p>
<?php if ($o['notes']): ?><p style="font-size:14px"><strong style="color:#541f5c"><?= e(__('Notas:')) ?></strong> <?= nl2br(e($o['notes'])) ?></p><?php endif; ?>

<p style="text-align:center;margin:28px 0 6px">
  <?php if ($forAdmin): ?>
    <a href="<?= e(absolute_url('/admin/pedidos/' . $o['id'] . '/')) ?>" style="display:inline-block;background:#e782a0;color:#fff;text-decoration:none;padding:13px 28px;border-radius:30px;font-weight:bold"><?= e(__('Ver pedido en el panel')) ?></a>
  <?php else: ?>
    <a href="<?= e(absolute_url(Orders::orderUrl($o))) ?>" style="display:inline-block;background:#e782a0;color:#fff;text-decoration:none;padding:13px 28px;border-radius:30px;font-weight:bold"><?= e(__('Ver mi pedido')) ?></a>
  <?php endif; ?>
</p>
