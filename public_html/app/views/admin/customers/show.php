<?php
/**
 * Ficha del cliente.
 * @var array $user
 * @var array $orders
 * @var array $old   datos de un intento fallido de edición
 */
$u = $user;
$val = fn (string $k) => e($old[$k] ?? $u[$k] ?? '');
$valid = array_filter($orders, fn ($o) => $o['status'] !== 'cancelado');
$spent = array_sum(array_map(fn ($o) => $o['payment_status'] === 'aprobado' ? (float) $o['total'] : 0, $orders));
$paidCount = count(array_filter($orders, fn ($o) => $o['payment_status'] === 'aprobado'));
$digits = preg_replace('/\D+/', '', (string) $u['phone']);
$digits = strlen($digits) === 10 ? '57' . $digits : $digits;
$method = $u['google_sub'] ? 'Google' : ($u['password_hash'] !== '' ? 'Contraseña' : 'Código por correo');
?>
<div class="form-top">
  <a class="back-link" href="<?= e(url('/admin/clientes/')) ?>"><?= icon('arrow-left') ?> Clientes</a>
  <div class="form-actions">
    <?php if ($digits): ?><a class="btn btn-whatsapp btn-sm" href="https://wa.me/<?= e($digits) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a><?php endif; ?>
    <a class="btn btn-light btn-sm" href="mailto:<?= e($u['email']) ?>"><?= icon('mail') ?> Escribir correo</a>
  </div>
</div>

<div class="kpis kpis-3">
  <div class="kpi"><span class="kpi-label">Pedidos</span><strong><?= count($valid) ?></strong><small><?= count($orders) - count($valid) ?> cancelados</small></div>
  <div class="kpi"><span class="kpi-label">Total comprado</span><strong><?= money($spent) ?></strong><small><?= $paidCount ?> <?= $paidCount === 1 ? 'pago aprobado' : 'pagos aprobados' ?></small></div>
  <div class="kpi"><span class="kpi-label">Último pedido</span><strong class="kpi-text"><?= $orders ? e(format_date($orders[0]['created_at'])) : '—' ?></strong><small>Cliente desde <?= e(format_date($u['created_at'])) ?></small></div>
</div>

<div class="grid-2">
  <div>
    <section class="panel">
      <div class="panel-head"><h2>Historial de pedidos</h2></div>
      <?php if ($orders): ?>
        <ul class="order-list">
          <?php foreach ($orders as $o): ?>
            <li>
              <a href="<?= e(url('/admin/pedidos/' . $o['id'] . '/')) ?>">
                <span class="ol-main"><strong><?= e($o['order_number']) ?></strong> <small class="muted"><?= (int) $o['items_qty'] ?> <?= (int) $o['items_qty'] === 1 ? 'artículo' : 'artículos' ?><?= $o['user_id'] ? '' : ' · como invitado' ?></small></span>
                <span class="ol-meta"><small class="muted"><?= e(format_date($o['created_at'], true)) ?></small> <?= Orders::paymentBadge($o['payment_status']) ?> <?= Orders::statusBadge($o['status']) ?></span>
                <strong class="ol-total"><?= money($o['total']) ?></strong>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <div class="empty empty-sm"><?= icon('cart') ?><p>Este cliente aún no ha hecho pedidos.</p></div>
      <?php endif; ?>
    </section>
  </div>

  <div>
    <section class="panel">
      <h2 class="panel-title">Cuenta</h2>
      <dl class="dl">
        <dt>Correo</dt><dd><a href="mailto:<?= e($u['email']) ?>"><?= e($u['email']) ?></a><?= $u['email_verified_at'] ? ' <span class="badge badge-success">Verificado</span>' : '' ?></dd>
        <dt>Ofertas</dt>
        <dd>
          <?php if ((int) $u['marketing_opt_in']): ?>
            <span class="badge badge-success">Acepta recibir ofertas</span>
            <?php if ($u['marketing_opt_in_at']): ?><br><small class="muted">Desde el <?= e(format_date($u['marketing_opt_in_at'], true)) ?></small><?php endif; ?>
          <?php else: ?>
            <span class="badge badge-muted">No acepta ofertas</span>
          <?php endif; ?>
          <br><small class="muted">Solo el cliente puede cambiarlo desde “Mis datos”.</small>
        </dd>
        <dt>Ingresa con</dt><dd><?= e($method) ?></dd>
        <dt>Último ingreso</dt><dd><?= $u['last_login_at'] ? e(format_date($u['last_login_at'], true)) : '—' ?></dd>
      </dl>
    </section>

    <section class="panel" id="datos">
      <h2 class="panel-title">Datos de contacto</h2>
      <form class="form" method="post" action="<?= e(url('/admin/clientes/' . $u['id'] . '/')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="_form" value="cliente">
        <label class="field"><span>Nombre</span><input type="text" name="name" value="<?= $val('name') ?>" maxlength="150" required></label>
        <div class="form-row">
          <label class="field"><span>Celular</span><input type="text" name="phone" value="<?= $val('phone') ?>" maxlength="40" inputmode="tel"></label>
          <label class="field"><span>Documento</span><input type="text" name="document" value="<?= $val('document') ?>" maxlength="40"></label>
        </div>
        <label class="field"><span>Dirección</span><input type="text" name="address" value="<?= $val('address') ?>" maxlength="255"></label>
        <div class="form-row">
          <label class="field"><span>Ciudad</span><input type="text" name="city" value="<?= $val('city') ?>" maxlength="100"></label>
          <label class="field"><span>Departamento</span><input type="text" name="department" value="<?= $val('department') ?>" maxlength="100"></label>
        </div>
        <button class="btn btn-light btn-block" type="submit">Guardar datos</button>
        <small class="help">El correo y la contraseña los cambia el cliente desde su cuenta. Los clientes no pueden recibir acceso al panel.</small>
      </form>
    </section>
  </div>
</div>
