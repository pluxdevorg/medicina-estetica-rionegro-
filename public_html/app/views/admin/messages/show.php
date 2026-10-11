<?php
/** @var array $message */
$m = $message;
$digits = preg_replace('/\D+/', '', (string) $m['phone']);
$digits = strlen($digits) === 10 ? '57' . $digits : $digits;
?>
<div class="form-top">
  <a class="muted" href="<?= e(url('/admin/mensajes/')) ?>">← Mensajes</a>
  <div class="form-actions">
    <?php if ($digits): ?><a class="btn btn-whatsapp" href="https://wa.me/<?= e($digits) ?>?text=<?= rawurlencode('Hola ' . explode(' ', $m['name'])[0] . ', te escribimos de Medicina Estética Rionegro en respuesta a tu consulta.') ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Responder por WhatsApp</a><?php endif; ?>
    <?php if ($m['email']): ?><a class="btn btn-light" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Respuesta a tu consulta') ?>"><?= icon('mail') ?> Responder por correo</a><?php endif; ?>
    <form action="<?= e(url('/admin/mensajes/' . $m['id'] . '/eliminar/')) ?>" method="post" data-confirm="¿Eliminar este mensaje?">
      <?= csrf_field() ?>
      <button class="btn btn-light danger" type="submit"><?= icon('trash') ?> Eliminar</button>
    </form>
  </div>
</div>
<section class="panel">
  <dl class="dl">
    <dt>Nombre</dt><dd><?= e($m['name']) ?></dd>
    <dt>Celular</dt><dd><?= e($m['phone'] ?: '—') ?></dd>
    <dt>Correo</dt><dd><?= e($m['email'] ?: '—') ?></dd>
    <dt>Enviado desde</dt><dd><?= e($m['source'] ?: '—') ?></dd>
    <dt>Fecha</dt><dd><?= e(format_date($m['created_at'], true)) ?></dd>
  </dl>
  <div class="message-body"><?= nl2br(e($m['message'])) ?></div>
</section>
