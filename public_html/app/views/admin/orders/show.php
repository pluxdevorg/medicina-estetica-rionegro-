<?php
// Estados que la persona está viendo: el servidor los compara antes de guardar (ver Orders::setPaymentStatus)
$seen = '<input type="hidden" name="orig_status" value="' . e($order['status']) . '"><input type="hidden" name="orig_payment_status" value="' . e($order['payment_status']) . '">';
/**
 * @var array $order
 * @var array $items     con image/slug del producto (si aún existe)
 * @var ?array $customer cliente registrado (id, name) o null
 * @var int $customerOrders
 * @var array $history
 * @var array $transactions  intentos de pago en Wompi
 * @var ?string $payBlock     motivo por el que no se puede cobrar en línea (null = sí se puede)
 * @var array $shipOld   datos de un intento fallido de registrar la guía
 */
$o = $order;
$phoneDigits = Orders::customerWhatsapp($o);
$waMsg = Orders::customerMessage($o); // según el estado real del pedido y del pago
$payLink = I18n::with($o['lang'] ?? 'es', fn () => absolute_url(Orders::orderUrl($o)));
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
    default => 'Servicio en el consultorio (sin envío)',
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
    <div><dt>Pago</dt><dd><?= Orders::paymentBadge($o['payment_status']) ?> <small class="muted"><?= e(Orders::paidWithLabel($o)) ?></small></dd></div>
    <div><dt>Entrega</dt><dd><?= e($deliveryText) ?><?= $o['delivery_method'] === 'envio' && $o['city'] ? ' · ' . e($o['city']) : '' ?></dd></div>
  </dl>
  <?php if ($next || ($o['payment_status'] === 'pendiente' && $o['status'] !== 'cancelado' && $o['payment_method'] !== 'wompi')): ?>
    <div class="os-quick">
      <?php if ($o['payment_status'] === 'pendiente' && $o['status'] !== 'cancelado' && $o['payment_method'] !== 'wompi'): ?>
        <form method="post" action="<?= e($action) ?>" data-confirm="¿Confirmas que recibiste el pago de <?= e(money($o['total'])) ?>? El cliente recibirá un correo de pago aprobado.">
          <?= csrf_field() ?><?= $seen ?>
          <input type="hidden" name="payment_status" value="aprobado">
          <button class="btn btn-sm" type="submit"><?= icon('check-circle') ?> Marcar pago recibido</button>
        </form>
      <?php endif; ?>
      <?php if ($next === 'enviado' && !$o['tracking_number']): ?>
        <a class="btn btn-light btn-sm" href="#envio" data-focus="f-guia"><?= icon('truck') ?> Registrar guía y pasar a “Enviado”</a>
        <form method="post" action="<?= e($action) ?>" data-confirm="¿Marcar como enviado SIN número de guía? El cliente recibirá el aviso sin enlace de rastreo.">
          <?= csrf_field() ?><?= $seen ?>
          <input type="hidden" name="status" value="enviado">
          <input type="hidden" name="notificar" value="1">
          <button class="btn-link small" type="submit">Marcar enviado sin guía</button>
        </form>
      <?php elseif ($next): ?>
        <form method="post" action="<?= e($action) ?>">
          <?= csrf_field() ?><?= $seen ?>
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
        <?= csrf_field() ?><?= $seen ?>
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
          <small class="help">Marca “Aprobado” solo cuando confirmes una transferencia o un pago en efectivo: el cliente recibirá un correo. Los pagos con Wompi se actualizan solos.</small>
        </label>
        <label class="switch"><input type="checkbox" name="notificar" value="1" checked><span></span>Avisar al cliente por correo si cambia el estado</label>
        <label class="field"><span>Notas internas</span><textarea name="admin_notes" rows="3" placeholder="Solo las ve el equipo. Ej: empacado por Laura, guía 123…"><?= e($o['admin_notes']) ?></textarea></label>
        <button class="btn btn-block" type="submit">Guardar cambios</button>
      </form>
    </section>

    <section class="panel pay-panel" id="pago">
      <div class="panel-head"><h2>Pago</h2><?= Orders::paymentBadge($o['payment_status']) ?></div>
      <?php if ((int) $o['is_test_payment']): ?><div class="notice"><?= icon('alert') ?><div><strong>Pago de prueba.</strong> No se cobró dinero real y no cuenta en las ventas.</div></div><?php endif; ?>
      <dl class="dl">
        <dt>Método elegido</dt><dd><?= e(Orders::paymentLabel($o['payment_method'])) ?></dd>
        <?php if ($o['payment_status'] === 'aprobado' && $o['paid_with']): ?><dt>Confirmado por</dt><dd><?= $o['paid_with'] === 'wompi' ? 'Wompi' : 'Una persona en el panel <small class="muted">(no lo confirmó Wompi)</small>' ?></dd><?php endif; ?>
        <?php if ($o['payment_reference'] && ($transactions || $o['payment_method'] === 'wompi')): ?><dt>Referencia</dt><dd><code><?= e($o['payment_reference']) ?></code></dd><?php endif; ?>
      </dl>

      <?php if (in_array($payBlock, [null, 'vencido', 'inactivo'], true)): $linkOn = $payBlock === null && $o['pay_expires_at']; ?>
        <div class="pay-link">
          <strong>Enlace de pago</strong>
          <?php if ($linkOn): ?>
            <small class="muted">Activo hasta el <?= e(format_date($o['pay_expires_at'], true)) ?></small>
            <div class="pay-link-row">
              <input type="text" readonly value="<?= e($payLink) ?>" aria-label="Enlace de pago" data-copy-value>
              <button class="btn btn-light btn-sm" type="button" data-copy-link><?= icon('copy') ?> Copiar</button>
            </div>
          <?php else: ?>
            <small class="muted"><?= $payBlock === 'vencido' ? 'Venció el ' . e(format_date($o['pay_expires_at'], true)) . '. Actívalo de nuevo para que el cliente pueda pagar.' : 'El cliente paga con tarjeta, PSE o Nequi en la página segura de Wompi.' ?></small>
          <?php endif; ?>
          <div class="pay-link-actions">
            <?php if ($phoneDigits): ?>
              <form method="post" action="<?= e(url('/admin/pedidos/' . $o['id'] . '/enlace-pago/')) ?>" target="_blank" rel="noopener">
                <?= csrf_field() ?><input type="hidden" name="accion" value="whatsapp">
                <button class="btn btn-whatsapp btn-sm" type="submit" title="Abre WhatsApp con el mensaje escrito. Deja el enlace activo por <?= Orders::payWindowHours() ?> horas."><?= icon('whatsapp') ?> Enviar por WhatsApp</button>
              </form>
            <?php endif; ?>
            <form method="post" action="<?= e(url('/admin/pedidos/' . $o['id'] . '/enlace-pago/')) ?>">
              <?= csrf_field() ?>
              <button class="btn btn-light btn-sm" type="submit"><?= icon('clock') ?> <?= $linkOn ? 'Renovar' : 'Activar' ?> por <?= Orders::payWindowHours() ?> h</button>
            </form>
          </div>
        </div>
      <?php elseif ($payBlock === 'desactivado' && $o['payment_status'] !== 'aprobado'): ?>
        <p class="muted small">Para enviar un enlace de pago, activa Wompi en <a href="<?= e(url('/admin/ajustes/#pagos')) ?>">Ajustes → Métodos de pago</a>.</p>
      <?php elseif ($payBlock === 'proceso'): ?>
        <p class="small"><?= icon('clock') ?> Hay un pago en proceso. El enlace vuelve a estar disponible si no se aprueba.</p>
      <?php endif; ?>

      <?php if ($transactions): ?>
        <h3 class="pay-sub">Intentos en Wompi</h3>
        <ul class="tx-list">
          <?php foreach ($transactions as $tx): ?>
            <li>
              <div class="tx-top"><?= Wompi::statusBadge($tx['status']) ?><?= $tx['environment'] === 'test' ? ' <span class="badge badge-muted">Prueba</span>' : '' ?><strong><?= money($tx['amount_in_cents'] / 100) ?></strong></div>
              <small class="muted"><?= e(Wompi::methodLabel($tx['payment_method_type'])) ?> · <?= e(format_date($tx['created_at'], true)) ?></small>
              <code><?= e($tx['transaction_id']) ?></code>
              <?php if ($tx['status_message']): ?><small><?= e($tx['status_message']) ?></small><?php endif; ?>
              <?php if ($tx['issue']): ?>
                <div class="tx-issue<?= $tx['issue_resolved_at'] ? ' is-done' : '' ?>"><?= icon($tx['issue_resolved_at'] ? 'check-circle' : 'alert') ?><span><?= e(Wompi::ISSUES[$tx['issue']] ?? $tx['issue']) ?><?= $tx['issue_resolved_at'] ? ' · revisado por ' . e($tx['issue_resolved_by']) : '' ?></span>
                  <?php if (!$tx['issue_resolved_at']): ?>
                    <form method="post" action="<?= e(url('/admin/transacciones/' . $tx['id'] . '/revisada/')) ?>"><?= csrf_field() ?><input type="hidden" name="volver" value="pedido"><button class="btn-link small" type="submit">Marcar revisado</button></form>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if (Wompi::enabled() && ($transactions || $o['pay_expires_at'])): ?>
        <form class="pay-check" method="post" action="<?= e(url('/admin/pedidos/' . $o['id'] . '/consultar-pago/')) ?>">
          <?= csrf_field() ?>
          <details><summary>Buscar por ID de transacción</summary><input type="text" name="transaccion" maxlength="80" placeholder="Ej: 1132-903100443-27458" aria-label="ID de la transacción en Wompi" autocomplete="off"></details>
          <button class="btn btn-light btn-sm btn-block" type="submit"><?= icon('search') ?> Consultar estado en Wompi</button>
        </form>
      <?php endif; ?>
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
