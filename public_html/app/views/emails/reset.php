<?php /** @var string $name @var string $link */ ?>
<h1 style="color:#541f5c;font-family:Georgia,serif;font-weight:normal;margin:0 0 14px"><?= e(__('Restablece tu contraseña')) ?></h1>
<p><?= e(__('Hola')) ?> <?= e(explode(' ', $name)[0]) ?><?= e(__(', recibimos una solicitud para cambiar la contraseña de tu cuenta.')) ?></p>
<p style="text-align:center;margin:28px 0"><a href="<?= e($link) ?>" style="display:inline-block;background:#e782a0;color:#fff;text-decoration:none;padding:13px 28px;border-radius:30px;font-weight:bold"><?= e(__('Crear nueva contraseña')) ?></a></p>
<p style="font-size:13px"><?= e(__('El enlace vence en 1 hora. Si no solicitaste este cambio, ignora este correo: tu contraseña seguirá igual.')) ?></p>
