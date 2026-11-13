<?php
/**
 * @var array $order
 * @var array $items     con image/slug del producto (si aún existe)
 * @var ?array $customer cliente registrado (id, name) o null
 * @var int $customerOrders
 * @var array $history
 * @var array $shipOld   datos de un intento fallido de registrar la guía
 */
$o = $order;
$details = $o['payment_details'] ? json_decode($o['payment_details'], true) : null;
$phoneDigits = preg_replace('/\D+/', '', (string) $o['customer_phone']);
$phoneDigits = strlen($phoneDigits) === 10 ? '57' . $phoneDigits : $phoneDigits;
$waMsg = 'Hola ' . explode(' ', $o['customer_name'])[0] . ', te escribimos de Medicina Estética Rionegro sobre tu pedido ' . $o['order_number'] . '.';
$action = url('/admin/pedidos/' . $o['id'] . '/');
$units = array_sum(array_map(fn ($i) => (int) $i['quantity'], $items));

// Siguiente paso natural del pedido según el tipo de entrega
$next = match ($o['status']) {
    'nuevo' => 'procesando',
    'procesando' => match ($o['delivery_method']) {
        'envio' => 'enviado',
        'recoger' => 'listo',
        default => 'completado',
    },
    'enviado', 'listo' => 'completado',
    default => null,
};
$deliveryText = match ($o['delivery_method']) {
    'envio' => 'Envío a domicilio',
    'recoger' => 'Recoge en el consultorio',
    default => 'Paquete de tratamiento (sin envío)',
};
?>
<div class="form-top">
  <a class="back-link" href="<?= e(url('/admin/pedidos/')) ?>"><?= icon('arrow-left') ?> Pedidos</a>
  <div class="form-actions">
    <a class="btn btn-light btn-sm" href="<?= e(url('/admin/pedidos/' . $o['id'] . '/imprimir/')) ?>" target="_blank" rel="noopener"><?= icon('printer') ?> Imprimir hoja de empaque</a>
    <?php if ($phoneDigits): ?><a class="btn btn-whatsapp btn-sm" href="https://wa.me/<?= e($phoneDigits) ?>?text=<?= rawurlencode($waMsg) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a><?php endif; ?>
    <a class="btn btn-light btn-sm" href="<?= e(url(Orders::orderUrl($o))) ?>" target="_blank" rel="noopener" title="Así ve el cliente su pedido"><?= icon('eye') ?> Vista del cliente</a>
  </div>
</div>

<section class="panel order-summary">
  <div class="os-main">
    <div>
      <span class="os-label">Pedido</span>
      <h2><?= e($o['order_number']) ?></h2>
      <p class="muted small">Creado el <?= e(format_date($o['created_at'], true)) ?><?= $o['paid_at'] ? ' · Pagado el ' . e(format_date($o['paid_at'], true)) : '' ?><?= ($o['lang'] ?? 'es') === 'en' ? ' · <span class="badge badge-info">Compra en inglés</span>' : '' ?></p>
    </div>
    <div class="os-total">
      <span class="os-label">Total</span>
      <strong><?= money($o['total']) ?></strong>
      <small class="muted"><?= $units ?> <?= $units === 1 ? 'artículo' : 'artículos' ?></small>
    </div>
  </div>
  <dl class="os-facts">
    <div><dt>Estado</dt><dd><?= Orders::statusBadge($o['status']) ?></dd></div>
    <div><dt>Pago</dt><dd><?= Orders::paymentBadge($o['payment_status']) ?> <small class="muted"><?= e(Orders::paymentLabel($o['payment_method'])) ?></small></dd></div>
    <div><dt>Entrega</dt><dd><?= e($deliveryText) ?><?= $o['delivery_method'] === 'envio' && $o['city'] ? ' · ' . e($o['city']) : '' ?></dd></div>
  </dl>
  <?php if ($next || ($o['payment_status'] === 'pendiente' && $o['status'] !== 'cancelado' && $o['payment_method'] !== 'wompi')): ?>
    <div class="os-quick">
      <?php if ($o['payment_status'] === 'pendiente' && $o['status'] !== 'cancelado' && $o['payment_method'] !== 'wompi'): ?>
        <form method="post" action="<?= e($action) ?>" data-confirm="¿Confirmas que recibiste el pago de <?= e(money($o['total'])) ?>? El cliente recibirá un correo de pago aprobado.">
          <?= csrf_field() ?>
          <input type="hidden" name="payment_status" value="aprobado">
          <button class="btn btn-sm" type="submit"><?= icon('check-circle') ?> Marcar pago recibido</button>
        </form>
      <?php endif; ?>
      <?php if ($next === 'enviado' && !$o['tracking_number']): ?>
        <a class="btn btn-light btn-sm" href="#envio" data-focus="f-guia"><?= icon('truck') ?> Registrar guía y pasar a “Enviado”</a>
        <form method="post" action="<?= e($action) ?>" data-confirm="¿Marcar como enviado SIN número de guía? El cliente recibirá el aviso sin enlace de rastreo.">
          <?= csrf_field() ?>
          <input type="hidden" name="status" value="enviado">
          <input type="hidden" name="notificar" value="1">
          <button class="btn-link small" type="submit">Marcar enviado sin guía</button>
        </form>
      <?php elseif ($next): ?>
        <form method="post" action="<?= e($action) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="status" value="<?= e($next) ?>">
          <input type="hidden" name="notificar" value="1">
          <button class="btn btn-light btn-sm" type="submit" title="Se avisa al cliente por correo"><?= icon('arrow-right') ?> Pasar a “<?= e(Orders::STATUSES[$next]) ?>”</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</section>

<div class="grid-2 order-admin">
  <div>
    <section class="panel">
      <h2 class="panel-title">Productos</h2>
      <ul class="order-items">
        <?php foreach ($items as $it): ?>
          <li>
            <?= $it['image'] ? '<img class="thumb" src="' . e(media($it['image'])) . '" alt="" loading="lazy">' : '<span class="thumb thumb-empty">' . icon('image') . '</span>' ?>
            <div class="oi-name">
              <?php if ($it['product_id'] && $it['slug'] !== null): ?><a href="<?= e(url(admin_product_url($it['product_id'], $it['product_type'] ?? 'fisico'))) ?>"><?= e($it['product_name']) ?></a><?php else: ?><?= e($it['product_name']) ?><?php endif; ?>
              <small class="muted"><?= $it['sku'] ? 'Ref. ' . e($it['sku']) . ' · ' : '' ?><?= money($it['unit_price']) ?> c/u<?= $it['product_type'] === 'servicio' ? ' · <span class="badge badge-primary">Paquete</span>' : '' ?></small>
            </div>
            <span class="oi-qty">× <?= (int) $it['quantity'] ?></span>
            <strong class="oi-total"><?= money($it['line_total']) ?></strong>
          </li>
        <?php endforeach; ?>
      </ul>
      <dl class="totals">
        <dt>Subtotal</dt><dd><?= money($o['subtotal']) ?></dd>
        <?php if ((float) $o['discount'] > 0): ?><dt>Descuento<?= $o['coupon_code'] ? ' <span class="badge">' . e($o['coupon_code']) . '</span>' : '' ?></dt><dd>−<?= money($o['discount']) ?></dd><?php endif; ?>
        <dt>Envío</dt><dd><?= (float) $o['shipping'] > 0 ? money($o['shipping']) : ($o['delivery_method'] === 'envio' ? 'Gratis' : '—') ?></dd>
        <dt class="total">Total</dt><dd class="total"><?= money($o['total']) ?></dd>
      </dl>
    </section>

    <section class="panel">
      <h2 class="panel-title">Cliente y entrega</h2>
      <dl class="dl">
        <dt>Nombre</dt>
        <dd>
          <?= e($o['customer_name']) ?>
          <?php if ($customer): ?> · <a href="<?= e(url('/admin/clientes/' . $customer['id'] . '/')) ?>">Ver ficha del cliente</a><?php else: ?> <span class="badge badge-muted">Compró como invitado</span><?php endif; ?>
          <?php if ($customerOrders > 1): ?><br><small class="muted"><?= $customerOrders ?> pedidos con este correo</small><?php endif; ?>
        </dd>
        <dt>Correo</dt><dd><a href="mailto:<?= e($o['customer_email']) ?>"><?= e($o['customer_email']) ?></a></dd>
        <dt>Celular</dt><dd><a href="tel:<?= e($o['customer_phone']) ?>"><?= e($o['customer_phone']) ?></a></dd>
        <dt>Documento</dt><dd><?= e($o['customer_document'] ?: '—') ?></dd>
        <dt>Entrega</dt>
        <dd>
          <strong><?= e($deliveryText) ?></strong>
          <?php if ($o['delivery_method'] === 'envio'): ?><br><?= e($o['address']) ?><br><?= e($o['city']) ?>, <?= e($o['department']) ?><?php endif; ?>
        </dd>
        <?php if ($o['notes']): ?><dt>Notas del cliente</dt><dd class="note-box"><?= nl2br(e($o['notes'])) ?></dd><?php endif; ?>
      </dl>
    </section>
  </div>

  <div>
    <?php if ($o['delivery_method'] === 'envio'):
        $carrierKey = Shipping::carrierKey($o['shipping_carrier']) ?? ($o['shipping_carrier'] ? 'otra' : '');
        $sv = fn (string $k, string $fallback = '') => e($shipOld[$k] ?? $fallback);
        $selKey = $shipOld['transportadora'] ?? $carrierKey;
        $templates = array_map(fn ($c) => $c['url'], Shipping::CARRIERS);
    ?>
      <section class="panel ship-panel" id="envio">
        <div class="panel-head"><h2>Envío</h2><?= $o['tracking_number'] ? '<span class="badge badge-success">Guía registrada</span>' : '<span class="badge badge-warning">Sin guía</span>' ?></div>
        <dl class="dl">
          <dt>Zona</dt><dd><?= e($o['shipping_zone'] ?: 'Sin zona (tarifa fija)') ?> · <?= (float) $o['shipping'] > 0 ? money($o['shipping']) : 'envío gratis' ?></dd>
          <?php if ($o['tracking_number']): ?>
            <dt>Transportadora</dt><dd><?= e(Shipping::carrierName($o['shipping_carrier'])) ?></dd>
            <dt>Guía</dt><dd><code><?= e($o['tracking_number']) ?></code></dd>
            <?php if ($o['tracking_url']): ?><dt>Rastreo</dt><dd><a href="<?= e($o['tracking_url']) ?>" target="_blank" rel="noopener noreferrer"><?= icon('external') ?> Abrir rastreo</a></dd><?php endif; ?>
            <?php if ($o['shipped_at']): ?><dt>Enviado el</dt><dd><?= e(format_date($o['shipped_at'], true)) ?></dd><?php endif; ?>
          <?php endif; ?>
        </dl>
        <details class="ship-form"<?= !$o['tracking_number'] || $shipOld ? ' open' : '' ?>>
          <summary><?= $o['tracking_number'] ? 'Corregir la guía' : 'Registrar la guía de envío' ?></summary>
          <form class="form" method="post" action="<?= e(url('/admin/pedidos/' . $o['id'] . '/envio/')) ?>" data-ship-form data-templates="<?= e(json_encode($templates, JSON_UNESCAPED_SLASHES)) ?>">
            <?= csrf_field() ?>
            <div class="form-row">
              <label class="field"><span>Transportadora</span>
                <select name="transportadora" data-ship-carrier required>
                  <option value="">— Elegir —</option>
                  <?php foreach (Shipping::CARRIERS as $k => $c): ?><option value="<?= e($k) ?>" <?= $selKey === $k ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
                  <option value="otra" <?= $selKey === 'otra' ? 'selected' : '' ?>>Otra…</option>
                </select>
              </label>
              <label class="field"><span>Número de guía</span><input type="text" id="f-guia" name="guia" value="<?= $sv('guia', (string) $o['tracking_number']) ?>" maxlength="80" required autocomplete="off" data-ship-guide></label>
            </div>
            <label class="field" data-ship-other<?= $selKey === 'otra' ? '' : ' hidden' ?>><span>Nombre de la transportadora</span><input type="text" name="transportadora_otra" value="<?= $sv('transportadora_otra', $carrierKey === 'otra' ? (string) $o['shipping_carrier'] : '') ?>" maxlength="80"></label>
            <label class="field"><span>Enlace de rastreo (opcional)</span><input type="url" name="rastreo" value="<?= $sv('rastreo', $carrierKey === 'otra' ? (string) $o['tracking_url'] : '') ?>" maxlength="255" placeholder="Se completa solo según la transportadora" data-ship-url>
              <small class="help" data-ship-hint>Coordinadora y 4-72 enlazan directo a la guía; las demás, a su página de rastreo.</small>
            </label>
            <label class="switch"><input type="checkbox" name="notificar" value="1" <?= ($shipOld ? !empty($shipOld['notificar']) : true) ? 'checked' : '' ?>><span></span>Avisar al cliente por correo (con la guía y el enlace)</label>
            <button class="btn btn-block" type="submit"><?= icon('truck') ?> <?= $o['tracking_number'] ? 'Guardar guía' : 'Registrar envío' ?></button>
            <?php if (!in_array($o['status'], ['enviado', 'completado', 'cancelado'], true)): ?><small class="help">Al registrar la guía el pedido pasa a “Enviado”.</small><?php endif; ?>
          </form>
        </details>
      </section>
    <?php endif; ?>

    <section class="panel">
      <h2 class="panel-title">Gestionar pedido</h2>
      <form class="form" action="<?= e($action) ?>" method="post">
        <?= csrf_field() ?>
        <label class="field"><span>Estado del pedido</span>
          <select name="status">
            <?php foreach (Orders::STATUSES as $k => $v): ?><option value="<?= e($k) ?>" <?= $o['status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
          </select>
          <small class="help">Si lo cancelas, las unidades vuelven al inventario.</small>
        </label>
        <label class="field"><span>Estado del pago</span>
          <select name="payment_status">
            <?php foreach (Orders::PAYMENT_STATUSES as $k => $v): ?><option value="<?= e($k) ?>" <?= $o['payment_status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
          </select>
          <small class="help">Marca “Aprobado” cuando confirmes una transferencia o un pago en efectivo: el cliente recibirá un correo.</small>
        </label>
        <label class="switch"><input type="checkbox" name="notificar" value="1" checked><span></span>Avisar al cliente por correo si cambia el estado</label>
        <label class="field"><span>Notas internas</span><textarea name="admin_notes" rows="3" placeholder="Solo las ve el equipo. Ej: empacado por Laura, guía 123…"><?= e($o['admin_notes']) ?></textarea></label>
        <button class="btn btn-block" type="submit">Guardar cambios</button>
      </form>
    </section>

    <section class="panel">
      <h2 class="panel-title">Pago</h2>
      <dl class="dl">
        <dt>Método</dt><dd><?= e(Orders::paymentLabel($o['payment_method'])) ?></dd>
        <dt>Estado</dt><dd><?= Orders::paymentBadge($o['payment_status']) ?></dd>
        <?php if ($o['payment_reference']): ?><dt>Referencia</dt><dd><code><?= e($o['payment_reference']) ?></code></dd><?php endif; ?>
        <?php if ($o['payment_transaction_id']): ?><dt>Transacción</dt><dd><code><?= e($o['payment_transaction_id']) ?></code></dd><?php endif; ?>
        <?php if (!empty($details['payment_method_type'])): ?><dt>Medio</dt><dd><?= e($details['payment_method_type']) ?></dd><?php endif; ?>
        <?php if (!empty($details['status'])): ?><dt>Estado Wompi</dt><dd><?= e($details['status']) ?><?= !empty($details['status_message']) ? ' · ' . e($details['status_message']) : '' ?></dd><?php endif; ?>
      </dl>
    </section>

    <section class="panel">
      <h2 class="panel-title">Historial</h2>
      <?php if ($history): ?>
        <ol class="timeline-admin">
          <?php foreach ($history as $i => $h): ?>
            <li class="<?= $i === 0 ? 'is-latest' : '' ?>">
              <strong><?= e($h['message']) ?></strong>
              <small><?= e(format_date($h['created_at'], true)) ?><?= $h['created_by'] ? ' · ' . e($h['created_by']) : '' ?></small>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php else: ?>
        <p class="muted">Sin movimientos registrados.</p>
      <?php endif; ?>
    </section>
  </div>
</div>
