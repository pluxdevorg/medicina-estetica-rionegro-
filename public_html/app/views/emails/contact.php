<?php /** @var array $data @var string $source */ ?>
<h1 style="color:#541f5c;font-family:Georgia,serif;font-weight:normal;margin:0 0 14px">Nueva consulta desde la web</h1>
<table role="presentation" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:1.7">
  <tr><td style="padding-right:16px;color:#541f5c"><strong>Nombre</strong></td><td><?= e($data['name']) ?></td></tr>
  <tr><td style="padding-right:16px;color:#541f5c"><strong>Celular</strong></td><td><?= e($data['phone'] ?: '—') ?></td></tr>
  <tr><td style="padding-right:16px;color:#541f5c"><strong>Correo</strong></td><td><?= e($data['email'] ?: '—') ?></td></tr>
  <tr><td style="padding-right:16px;color:#541f5c"><strong>Página</strong></td><td><?= e($source) ?></td></tr>
</table>
<p style="background:#fcf6f4;padding:16px 18px;border-radius:10px;margin-top:18px"><?= nl2br(e($data['message'])) ?></p>
<?php if ($data['phone']): ?>
  <?php $digits = preg_replace('/\D+/', '', $data['phone']); $digits = strlen($digits) === 10 ? '57' . $digits : $digits; ?>
  <p style="text-align:center;margin-top:24px"><a href="https://wa.me/<?= e($digits) ?>" style="display:inline-block;background:#25d366;color:#fff;text-decoration:none;padding:12px 26px;border-radius:30px;font-weight:bold">Responder por WhatsApp</a></p>
<?php endif; ?>
