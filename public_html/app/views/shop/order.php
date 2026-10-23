<?php
/**
 * Confirmación / estado de un pedido.
 * @var array $order
 * @var array $items
 * @var bool $justPlaced
 */
$o = $order;
$paid = $o['payment_status'] === 'aprobado';
$failed = $o['payment_status'] === 'rechazado';
$cancelled = $o['status'] === 'cancelado';
$canRetry = $o['payment_method'] === 'wompi' && !$paid && !$cancelled && (float) $o['total'] > 0 && Wompi::enabled() && Orders::gatewayStatus($o) !== 'PENDING';

if ($paid) {
    [$iconName, $iconClass, $headline] = ['check', '', __('¡Gracias por tu compra!')];
    $text = __('Tu pago fue aprobado. Te enviamos la confirmación a {email}.', ['email' => $o['customer_email']]);
} elseif ($cancelled) {
    [$iconName, $iconClass, $headline] = ['close', 'is-failed', __('Pedido cancelado')];
    $text = __('Este pedido fue cancelado. Si tienes dudas, escríbenos por WhatsApp.');
} elseif ($failed) {
    [$iconName, $iconClass, $headline] = ['alert', 'is-failed', __('El pago no fue aprobado')];
    $text = __('No te preocupes, tu pedido sigue guardado. Puedes intentar de nuevo con otro medio de pago.');
} else {
    [$iconName, $iconClass, $headline] = ['clock', 'is-pending', __('¡Recibimos tu pedido!')];
    $text = match ($o['payment_method']) {
        'transferencia' => __('Para completarlo, realiza la transferencia con los datos de abajo y envíanos el comprobante por WhatsApp.'),
        'contraentrega' => __('Te contactaremos para coordinar la entrega. Pagas al recibir tu pedido.'),
        'whatsapp' => __('Envíanos el pedido por WhatsApp para coordinar el pago y la entrega.'),
        default => __('Tu pago está pendiente de confirmación. Te avisaremos por correo en cuanto se apruebe.'),
    };
}

$waLines = [__('¡Hola! Acabo de hacer el pedido *{n}* en la tienda en línea:', ['n' => $o['order_number']])];
foreach ($items as $it) {
    $waLines[] = '• ' . $it['quantity'] . ' x ' . $it['product_name'];
}
$waLines[] = __('Total:') . ' ' . money($o['total']);
$waLines[] = __('Pago:') . ' ' . Orders::paymentLabel($o['payment_method']);
$waMessage = implode("\n", $waLines);
?>
<section class="section" style="padding-top:60px">
  <div class="container">
    <div class="order-status">
      <div class="status-icon <?= $iconClass ?>"><?= icon($iconName) ?></div>
      <span class="eyebrow"><?= e(__('Pedido')) ?> <?= e($o['order_number']) ?></span>
      <h1 style="font-size:clamp(2rem,4vw,3rem)"><?= e($headline) ?></h1>
      <p><?= e($text) ?></p>
      <div class="btn-row" style="justify-content:center">
        <?php if ($canRetry): ?>
          <form action="<?= e(url('/pedido/' . $o['order_number'] . '/pagar/')) ?>" method="post">
            <?= csrf_field() ?>
            <button class="btn btn-lg" type="submit"><?= icon('credit-card') ?> <?= e($failed ? __('Intentar de nuevo') : __('Pagar ahora')) ?></button>
          </form>
        <?php endif; ?>
        <?php if (!$paid && !$cancelled && in_array($o['payment_method'], ['whatsapp', 'transferencia', 'contraentrega'], true)): ?>
          <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link($waMessage)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Enviar pedido por WhatsApp')) ?></a>
        <?php endif; ?>
        <?php if ($paid && array_filter($items, fn ($i) => $i['product_type'] === 'servicio')): ?>
          <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link(__('¡Hola! Compré el pedido {n} y quiero agendar mi valoración/sesiones.', ['n' => $o['order_number']]))) ?>" target="_blank" rel="noopener"><?= icon('calendar') ?> <?= e(__('Agendar mis sesiones')) ?></a>
        <?php endif; ?>
      </div>
    </div>

    <div class="order-grid">
      <div class="info-card">
        <h3><?= e(__('Detalle del pedido')) ?></h3>
        <div class="mini-lines">
          <?php foreach ($items as $it): ?>
            <div class="mini-line" style="grid-template-columns:1fr auto">
              <div><?= e($it['product_name']) ?><div class="qty-badge"><?= (int) $it['quantity'] ?> x <?= money($it['unit_price']) ?><?= $it['product_type'] === 'servicio' ? ' · ' . e(__('Paquete')) : '' ?></div></div>
              <strong><?= money($it['line_total']) ?></strong>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="summary-row"><span><?= e(__('Subtotal')) ?></span><span><?= money($o['subtotal']) ?></span></div>
        <?php if ((float) $o['discount'] > 0): ?><div class="summary-row"><span><?= e(__('Descuento')) ?><?= $o['coupon_code'] ? ' (' . e($o['coupon_code']) . ')' : '' ?></span><span class="discount">−<?= money($o['discount']) ?></span></div><?php endif; ?>
        <?php if ($o['delivery_method'] !== 'no_aplica'): ?><div class="summary-row"><span><?= e(__('Envío')) ?></span><span><?= (float) $o['shipping'] > 0 ? money($o['shipping']) : e(__('Gratis')) ?></span></div><?php endif; ?>
        <div class="summary-row total"><span><?= e(__('Total')) ?></span><span><?= money($o['total']) ?></span></div>
      </div>

      <div style="display:grid;gap:24px">
        <div class="info-card">
          <h3><?= e(__('Información')) ?></h3>
          <dl>
            <dt><?= e(__('Fecha')) ?></dt><dd><?= e(format_date($o['created_at'], true)) ?></dd>
            <dt><?= e(__('Estado')) ?></dt><dd><?= Orders::statusBadge($o['status']) ?></dd>
            <dt><?= e(__('Pago')) ?></dt><dd><?= Orders::paymentBadge($o['payment_status']) ?> <span class="small"><?= e(Orders::paymentLabel($o['payment_method'])) ?></span></dd>
            <dt><?= e(__('Cliente')) ?></dt><dd><?= e($o['customer_name']) ?></dd>
            <dt><?= e(__('Contacto')) ?></dt><dd><?= e($o['customer_email']) ?><br><?= e($o['customer_phone']) ?></dd>
            <dt><?= e(__('Entrega')) ?></dt>
            <dd>
              <?php if ($o['delivery_method'] === 'envio'): ?>
                <?= e($o['address']) ?><br><?= e($o['city']) ?>, <?= e($o['department']) ?>
              <?php elseif ($o['delivery_method'] === 'recoger'): ?>
                <?= e(__('Recoger en el consultorio:')) ?> <?= e(setting_l('address')) ?>
              <?php else: ?>
                <?= e(__('Se redime en el consultorio')) ?>
              <?php endif; ?>
            </dd>
          </dl>
        </div>
        <?php if ($o['payment_method'] === 'transferencia' && !$paid && !$cancelled): ?>
          <div class="info-card">
            <h3><?= e(__('Datos para la transferencia')) ?></h3>
            <div class="bank-box"><?= e(setting_l('bank_details')) ?></div>
            <p class="small mt-2"><?= e(__('Valor a transferir:')) ?> <strong><?= money($o['total']) ?></strong> <?= e(__('· Referencia:')) ?> <strong><?= e($o['order_number']) ?></strong></p>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="text-center mt-4">
      <a class="link-arrow" href="<?= e(url('/tienda/')) ?>"><?= icon('arrow-left') ?> <?= e(__('Volver a la tienda')) ?></a>
    </div>
  </div>
</section>
