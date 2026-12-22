<?php
/**
 * Confirmación / estado de un pedido: línea de tiempo, rastreo, pago y "Volver a comprar".
 * @var array $order
 * @var array $items
 * @var bool $justPlaced
 * @var ?string $payBlock  motivo por el que no se puede pagar en línea (null = sí se puede)
 */
require_once APP_PATH . '/views/shop/_ui.php';
shop_assets();
$o = $order;
$paid = $o['payment_status'] === 'aprobado';
$failed = $o['payment_status'] === 'rechazado';
$cancelled = $o['status'] === 'cancelado';
$canPay = $payBlock === null;
$processing = $payBlock === 'proceso';
$linkExpired = $payBlock === 'vencido';
// Quien eligió otro método paga en línea solo si quiere (salvo que el consultorio le haya enviado el enlace)
$payFirst = $o['payment_method'] === 'wompi' || $o['pay_expires_at'] !== null;
$hasServices = (bool) array_filter($items, fn ($i) => $i['product_type'] === 'servicio');

if ($paid) {
    [$iconName, $iconClass, $headline] = ['check', '', $justPlaced ? __('¡Gracias por tu compra!') : __('Pedido confirmado')];
    $text = __('Tu pago fue aprobado. Te enviamos la confirmación a {email}.', ['email' => $o['customer_email']]);
} elseif ($cancelled) {
    [$iconName, $iconClass, $headline] = ['close', 'is-failed', __('Pedido cancelado')];
    $text = __('Este pedido fue cancelado. Si tienes dudas, escríbenos por WhatsApp.');
} elseif ($processing) {
    [$iconName, $iconClass, $headline] = ['clock', 'is-pending', __('Tu pago está en proceso')];
    $text = __('Algunos medios, como PSE, tardan unos minutos en confirmar. Te avisaremos por correo; no necesitas pagar de nuevo.');
} elseif ($linkExpired) {
    [$iconName, $iconClass, $headline] = ['clock', 'is-pending', __('El plazo para pagar en línea terminó')];
    $text = __('Escríbenos por WhatsApp y te enviamos un enlace nuevo.');
} elseif ($failed) {
    [$iconName, $iconClass, $headline] = ['alert', 'is-failed', __('El pago no fue aprobado')];
    $text = __('No te preocupes, tu pedido sigue guardado. Puedes intentar de nuevo con otro medio de pago.');
} else {
    [$iconName, $iconClass, $headline] = ['clock', 'is-pending', __('¡Recibimos tu pedido!')];
    $text = match ($canPay && $payFirst ? 'wompi_pendiente' : $o['payment_method']) {
        'wompi_pendiente' => __('Para confirmarlo, completa el pago en línea de forma segura.'),
        'transferencia' => __('Para completarlo, realiza la transferencia con los datos de abajo y envíanos el comprobante por WhatsApp.'),
        'contraentrega' => __('Te contactaremos para coordinar la entrega. Pagas al recibir tu pedido.'),
        'whatsapp' => __('Envíanos el pedido por WhatsApp para coordinar el pago y la entrega.'),
        default => __('Tu pago está pendiente de confirmación. Te avisaremos por correo en cuanto se apruebe.'),
    };
}

// Línea de tiempo según la entrega
$delivery = $o['delivery_method'];
$st = $o['status'];
$rank = ['nuevo' => 0, 'procesando' => 1, 'enviado' => 2, 'listo' => 2, 'completado' => 3][$st] ?? 0;
$steps = [
    ['label' => __('Pedido recibido'), 'date' => $o['created_at'], 'done' => true],
    ['label' => $o['payment_method'] === 'contraentrega' && !$paid ? __('Pago al recibir') : __('Pago confirmado'), 'date' => $o['paid_at'] ?? null, 'done' => $paid || $rank >= 1],
    ['label' => __('En preparación'), 'date' => null, 'done' => $rank >= 1],
];
if ($delivery === 'envio') {
    $steps[] = ['label' => __('Enviado'), 'date' => $o['shipped_at'] ?? null, 'done' => $rank >= 2];
    $steps[] = ['label' => __('Entregado'), 'date' => null, 'done' => $rank >= 3];
} elseif ($delivery === 'recoger') {
    $steps[] = ['label' => __('Listo para recoger'), 'date' => null, 'done' => $rank >= 2];
    $steps[] = ['label' => __('Entregado'), 'date' => null, 'done' => $rank >= 3];
} else {
    $steps[] = ['label' => __('Listo para agendar tus sesiones'), 'date' => null, 'done' => $rank >= 2 || $paid];
}
$currentIdx = 0;
foreach ($steps as $i => $stp) {
    if ($stp['done']) {
        $currentIdx = $i;
    }
}
$trackUrl = ($o['tracking_url'] ?? '') ?: Shipping::trackingUrl($o['shipping_carrier'] ?? null, $o['tracking_number'] ?? null);

$waLines = [__('¡Hola! Acabo de hacer el pedido *{n}* en la tienda en línea:', ['n' => $o['order_number']])];
foreach ($items as $it) {
    $waLines[] = '• ' . $it['quantity'] . ' x ' . $it['product_name'];
}
$waLines[] = __('Total:') . ' ' . money($o['total']);
$payState = match (true) {
    $processing => __('en proceso'),
    $failed => __('no aprobado'),
    default => __('pendiente'),
};
$waLines[] = __('Pago:') . ' ' . Orders::paymentLabel($o['payment_method']) . ' (' . $payState . ')';
$waMessage = implode("\n", $waLines);
?>
<?= shop_texts() ?>
<section class="section od-section">
  <div class="container">
    <div class="order-status">
      <div class="status-icon <?= $iconClass ?>"><?= icon($iconName) ?></div>
      <span class="eyebrow"><?= e(__('Pedido')) ?> <?= e($o['order_number']) ?></span>
      <h1 class="od-title"><?= e($headline) ?></h1>
      <p><?= e($text) ?></p>
      <div class="order-chips od-chips">
        <span class="order-chip"><span class="chip-label"><?= e(__('Pedido')) ?></span><?= Orders::statusBadge($o['status']) ?></span>
        <span class="order-chip"><span class="chip-label"><?= e(__('Pago')) ?></span><?= Orders::paymentBadge($o['payment_status']) ?></span>
      </div>
      <div class="btn-row od-actions">
        <?php if ($canPay): ?>
          <form action="<?= e(url('/pedido/' . $o['order_number'] . '/pagar/')) ?>" method="post">
            <?= csrf_field() ?>
            <button class="btn btn-lg<?= $payFirst ? '' : ' btn-outline' ?>" type="submit" data-submit-loading><?= icon('credit-card') ?> <?= e($failed ? __('Intentar de nuevo') : ($payFirst ? __('Pagar ahora') : __('Pagar en línea'))) ?></button>
          </form>
        <?php endif; ?>
        <?php if ($processing): ?>
          <a class="btn btn-outline btn-lg" href="<?= e(url(Orders::publicUrl($o))) ?>"><?= icon('clock') ?> <?= e(__('Actualizar estado')) ?></a>
        <?php endif; ?>
        <?php if (!$paid && !$cancelled && !$processing && ($linkExpired || in_array($o['payment_method'], ['whatsapp', 'transferencia', 'contraentrega'], true))): ?>
          <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link($linkExpired ? __('¡Hola! Quiero pagar mi pedido {n} y el enlace de pago ya venció.', ['n' => $o['order_number']]) : $waMessage)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e($linkExpired ? __('Pedir un enlace nuevo') : __('Enviar pedido por WhatsApp')) ?></a>
        <?php endif; ?>
        <?php if ($paid && $hasServices): ?>
          <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link(__('¡Hola! Compré el pedido {n} y quiero agendar mi valoración/sesiones.', ['n' => $o['order_number']]))) ?>" target="_blank" rel="noopener"><?= icon('calendar') ?> <?= e(__('Agendar mis sesiones')) ?></a>
        <?php endif; ?>
      </div>
      <?php if ($canPay && $o['pay_expires_at']): ?><p class="small muted" style="margin-top:14px"><?= icon('lock') ?> <?= e(__('Pago seguro con Wompi. Disponible hasta el {fecha}.', ['fecha' => format_date($o['pay_expires_at'], true)])) ?></p><?php endif; ?>
      <?php if ((int) $o['is_test_payment'] && $paid): ?><p class="small muted"><?= e(__('Pago de prueba: no se hizo ningún cobro real.')) ?></p><?php endif; ?>
    </div>

    <?php if (!$cancelled): ?>
      <ol class="od-timeline" aria-label="<?= e(__('Estado del pedido')) ?>">
        <?php foreach ($steps as $i => $stp): ?>
          <li class="<?= $stp['done'] ? 'is-done' : '' ?><?= $i === $currentIdx ? ' is-current' : '' ?>"<?= $i === $currentIdx ? ' aria-current="step"' : '' ?>>
            <span class="od-dot"><?= $stp['done'] ? icon('check') : '' ?></span>
            <span class="od-step"><strong><?= e($stp['label']) ?></strong><?php if ($stp['date']): ?><span class="small muted"><?= e(format_date($stp['date'], true)) ?></span><?php endif; ?></span>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>

    <div class="order-grid od-grid">
      <div class="od-col">
        <?php if (!empty($o['tracking_number']) || (!empty($o['shipping_carrier']) && $st === 'enviado')): ?>
          <div class="info-card od-track">
            <h2 class="od-h2"><?= icon('truck') ?> <?= e(__('Seguimiento del envío')) ?></h2>
            <?php $carrierName = Shipping::carrierName($o['shipping_carrier'] ?? null); ?>
            <?php // Mismo bloque de guía que "Mis pedidos" (account/order-card.php), con botón para copiar ?>
            <div class="order-track">
              <?= icon('truck') ?>
              <div class="guide">
                <small><?= e(__('Guía de envío')) ?><?= $carrierName !== '' ? ' · ' . e($carrierName) : '' ?><?= !empty($o['shipped_at']) ? ' · ' . e(__('despachado el {fecha}', ['fecha' => format_date($o['shipped_at'])])) : '' ?></small>
                <?php if (!empty($o['tracking_number'])): ?>
                  <span class="od-guide"><strong data-copy-source><?= e($o['tracking_number']) ?></strong>
                    <button class="btn-copy" type="button" data-copy-btn aria-label="<?= e(__('Copiar número de guía')) ?>"><?= icon('copy') ?><span><?= e(__('Copiar')) ?></span></button></span>
                <?php else: ?>
                  <strong><?= e(__('Pronto te enviaremos el número de guía.')) ?></strong>
                <?php endif; ?>
              </div>
            </div>
            <?php if ($trackUrl && preg_match('#^https?://#i', $trackUrl)): ?>
              <a class="btn btn-morado btn-block mt-2" href="<?= e($trackUrl) ?>" target="_blank" rel="noopener"><?= icon('external') ?> <?= e(__('Rastrear envío')) ?></a>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <div class="info-card">
          <h2 class="od-h2"><?= e(__('Detalle del pedido')) ?></h2>
          <ul class="mini-lines">
            <?php foreach ($items as $it): ?>
              <li class="mini-line od-line">
                <span><?= e($it['product_name']) ?><span class="qty-badge"><?= (int) $it['quantity'] ?> × <?= money($it['unit_price']) ?><?= $it['product_type'] === 'servicio' ? ' · ' . e(__('Paquete')) : '' ?></span></span>
                <strong><?= money($it['line_total']) ?></strong>
              </li>
            <?php endforeach; ?>
          </ul>
          <div class="summary-row"><span><?= e(__('Subtotal')) ?></span><span><?= money($o['subtotal']) ?></span></div>
          <?php if ((float) $o['discount'] > 0): ?><div class="summary-row"><span><?= e(__('Descuento')) ?><?= $o['coupon_code'] ? ' (' . e($o['coupon_code']) . ')' : '' ?></span><span class="discount">−<?= money($o['discount']) ?></span></div><?php endif; ?>
          <?php if ($o['delivery_method'] !== 'no_aplica'): ?><div class="summary-row"><span><?= e(__('Envío')) ?><?= !empty($o['shipping_zone']) ? ' <span class="small muted">(' . e(__($o['shipping_zone'])) . ')</span>' : '' ?></span><span><?= (float) $o['shipping'] > 0 ? money($o['shipping']) : e(__('Gratis')) ?></span></div><?php endif; ?>
          <div class="summary-row total"><span><?= e(__('Total')) ?></span><span><?= money($o['total']) ?></span></div>
          <?php if (array_filter($items, fn ($i) => !empty($i['product_id']))): ?>
            <form class="mt-2" action="<?= e(url('/pedido/' . $o['order_number'] . '/repetir/')) ?>" method="post" data-reorder>
              <?= csrf_field() ?>
              <button class="btn btn-outline btn-block" type="submit"><?= icon('bag') ?> <span><?= e(__('Volver a comprar')) ?></span></button>
              <p class="small muted text-center mt-0"><?= e(__('Agregamos al carrito lo que siga disponible, con el precio de hoy.')) ?></p>
            </form>
          <?php endif; ?>
        </div>
      </div>

      <div class="od-col">
        <?php if ($o['payment_method'] === 'transferencia' && !$paid && !$cancelled && !$processing): ?>
          <div class="info-card od-bank">
            <h2 class="od-h2"><?= icon('store') ?> <?= e(__('Datos para la transferencia')) ?></h2>
            <div class="bank-box"><?= e(setting_l('bank_details')) ?></div>
            <dl class="od-dl mt-2">
              <dt><?= e(__('Valor a transferir')) ?></dt><dd><strong><?= money($o['total']) ?></strong></dd>
              <dt><?= e(__('Referencia')) ?></dt>
              <dd class="od-guide"><code data-copy-source><?= e($o['order_number']) ?></code>
                <button class="btn-copy" type="button" data-copy-btn aria-label="<?= e(__('Copiar referencia')) ?>"><?= icon('copy') ?><span><?= e(__('Copiar')) ?></span></button></dd>
            </dl>
            <p class="small mt-2 mb-0"><?= e(__('Envíanos el comprobante por WhatsApp indicando tu número de pedido.')) ?></p>
          </div>
        <?php endif; ?>
        <div class="info-card">
          <h2 class="od-h2"><?= e(__('Información')) ?></h2>
          <dl class="od-dl">
            <dt><?= e(__('Fecha')) ?></dt><dd><?= e(format_date($o['created_at'], true)) ?></dd>
            <dt><?= e(__('Medio de pago')) ?></dt><dd><?= e(Orders::paidWithLabel($o)) ?></dd>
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
      </div>
    </div>

    <div class="text-center mt-4">
      <a class="link-arrow" href="<?= e(url('/tienda/')) ?>"><?= icon('arrow-left') ?> <?= e(__('Volver a la tienda')) ?></a>
    </div>
  </div>
</section>
