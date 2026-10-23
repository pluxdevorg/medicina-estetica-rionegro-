<?php
/**
 * @var array $order
 * @var array $items
 * @var array $history
 */
$o = $order;
$details = $o['payment_details'] ? json_decode($o['payment_details'], true) : null;
$phoneDigits = preg_replace('/\D+/', '', (string) $o['customer_phone']);
$phoneDigits = strlen($phoneDigits) === 10 ? '57' . $phoneDigits : $phoneDigits;
$waMsg = 'Hola ' . explode(' ', $o['customer_name'])[0] . ', te escribimos de Medicina Estética Rionegro sobre tu pedido ' . $o['order_number'] . '.';
?>
<div class="form-top">
  <a class="muted" href="<?= e(url('/admin/pedidos/')) ?>">← Pedidos</a>
  <div class="form-actions">
    <a class="btn btn-light" href="<?= e(url(Orders::orderUrl($o))) ?>" target="_blank" rel="noopener"><?= icon('eye') ?> Vista del cliente</a>
    <a class="btn btn-whatsapp" href="https://wa.me/<?= e($phoneDigits) ?>?text=<?= rawurlencode($waMsg) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Escribir al cliente</a>
    <button class="btn btn-light" type="button" onclick="window.print()"><?= icon('file') ?> Imprimir</button>
  </div>
</div>

<div class="grid-2 order-admin">
  <div>
    <section class="panel">
      <div class="panel-head">
        <h2>Pedido <?= e($o['order_number']) ?></h2>
        <span><?= Orders::paymentBadge($o['payment_status']) ?> <?= Orders::statusBadge($o['status']) ?></span>
      </div>
      <p class="muted small">Creado el <?= e(format_date($o['created_at'], true)) ?><?= $o['paid_at'] ? ' · Pagado el ' . e(format_date($o['paid_at'], true)) : '' ?></p>
      <table class="table">
        <thead><tr><th>Producto</th><th class="num">Precio</th><th class="num">Cant.</th><th class="num">Total</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td>
                <?php if ($it['product_id']): ?><a href="<?= e(url(admin_product_url($it['product_id'], $it['product_type'] ?? 'fisico'))) ?>"><?= e($it['product_name']) ?></a><?php else: ?><?= e($it['product_name']) ?><?php endif; ?>
                <?php if ($it['sku']): ?><br><small class="muted">Ref: <?= e($it['sku']) ?></small><?php endif; ?>
                <?php if ($it['product_type'] === 'servicio'): ?> <span class="badge badge-primary">Paquete</span><?php endif; ?>
              </td>
              <td class="num"><?= money($it['unit_price']) ?></td>
              <td class="num"><?= (int) $it['quantity'] ?></td>
              <td class="num"><?= money($it['line_total']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr><td colspan="3">Subtotal</td><td class="num"><?= money($o['subtotal']) ?></td></tr>
          <?php if ((float) $o['discount'] > 0): ?><tr><td colspan="3">Descuento <?= $o['coupon_code'] ? '(' . e($o['coupon_code']) . ')' : '' ?></td><td class="num">−<?= money($o['discount']) ?></td></tr><?php endif; ?>
          <tr><td colspan="3">Envío</td><td class="num"><?= money($o['shipping']) ?></td></tr>
          <tr class="total"><td colspan="3"><strong>Total</strong></td><td class="num"><strong><?= money($o['total']) ?></strong></td></tr>
        </tfoot>
      </table>
    </section>

    <section class="panel">
      <h2 class="panel-title">Cliente y entrega</h2>
      <dl class="dl">
        <dt>Nombre</dt><dd><?= e($o['customer_name']) ?><?= $o['user_id'] ? ' <span class="badge badge-info">Cliente registrado</span>' : '' ?></dd>
        <dt>Correo</dt><dd><a href="mailto:<?= e($o['customer_email']) ?>"><?= e($o['customer_email']) ?></a></dd>
        <dt>Celular</dt><dd><a href="tel:<?= e($o['customer_phone']) ?>"><?= e($o['customer_phone']) ?></a></dd>
        <dt>Documento</dt><dd><?= e($o['customer_document'] ?: '—') ?></dd>
        <dt>Entrega</dt>
        <dd>
          <?php if ($o['delivery_method'] === 'envio'): ?>
            <strong>Envío a domicilio:</strong><br><?= e($o['address']) ?><br><?= e($o['city']) ?>, <?= e($o['department']) ?>
          <?php elseif ($o['delivery_method'] === 'recoger'): ?>
            Recoge en el consultorio
          <?php else: ?>
            Paquete de tratamiento (sin envío)
          <?php endif; ?>
        </dd>
        <?php if ($o['notes']): ?><dt>Notas</dt><dd><?= nl2br(e($o['notes'])) ?></dd><?php endif; ?>
      </dl>
    </section>
  </div>

  <div>
    <section class="panel">
      <h2 class="panel-title">Gestionar pedido</h2>
      <form class="form" action="<?= e(url('/admin/pedidos/' . $o['id'] . '/')) ?>" method="post">
        <?= csrf_field() ?>
        <label class="field"><span>Estado del pedido</span>
          <select name="status">
            <?php foreach (Orders::STATUSES as $k => $v): ?><option value="<?= e($k) ?>" <?= $o['status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
          </select>
        </label>
        <label class="field"><span>Estado del pago</span>
          <select name="payment_status">
            <?php foreach (Orders::PAYMENT_STATUSES as $k => $v): ?><option value="<?= e($k) ?>" <?= $o['payment_status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
          </select>
          <small class="help">Marca “Aprobado” cuando confirmes una transferencia o un pago en efectivo: el cliente recibirá un correo.</small>
        </label>
        <label class="switch"><input type="checkbox" name="notificar" value="1" checked><span></span>Notificar al cliente por correo si cambia el estado</label>
        <label class="field"><span>Notas internas</span><textarea name="admin_notes" rows="3" placeholder="Guía de envío, observaciones…"><?= e($o['admin_notes']) ?></textarea></label>
        <button class="btn btn-block" type="submit">Guardar cambios</button>
      </form>
    </section>

    <section class="panel">
      <h2 class="panel-title">Pago</h2>
      <dl class="dl">
        <dt>Método</dt><dd><?= e(Orders::paymentLabel($o['payment_method'])) ?></dd>
        <?php if ($o['payment_reference']): ?><dt>Referencia</dt><dd><code><?= e($o['payment_reference']) ?></code></dd><?php endif; ?>
        <?php if ($o['payment_transaction_id']): ?><dt>Transacción</dt><dd><code><?= e($o['payment_transaction_id']) ?></code></dd><?php endif; ?>
        <?php if (!empty($details['payment_method_type'])): ?><dt>Medio</dt><dd><?= e($details['payment_method_type']) ?></dd><?php endif; ?>
        <?php if (!empty($details['status'])): ?><dt>Estado Wompi</dt><dd><?= e($details['status']) ?><?= !empty($details['status_message']) ? ' · ' . e($details['status_message']) : '' ?></dd><?php endif; ?>
      </dl>
    </section>

    <section class="panel">
      <h2 class="panel-title">Historial</h2>
      <ul class="timeline-admin">
        <?php foreach ($history as $h): ?>
          <li><strong><?= e($h['message']) ?></strong><small><?= e(format_date($h['created_at'], true)) ?><?= $h['created_by'] ? ' · ' . e($h['created_by']) : '' ?></small></li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
</div>
