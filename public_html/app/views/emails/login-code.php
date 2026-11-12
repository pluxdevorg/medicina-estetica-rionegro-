<?php /** @var string $code @var int $minutes */ ?>
<h1 style="color:#541f5c;font-family:Georgia,serif;font-weight:normal;margin:0 0 14px"><?= e(__('Tu código para ingresar')) ?></h1>
<p><?= e(__('Usa este código para entrar a tu cuenta en Medicina Estética Rionegro:')) ?></p>
<p style="text-align:center;margin:28px 0"><span style="display:inline-block;background:#fdeef3;color:#541f5c;font-family:'Courier New',monospace;font-size:34px;font-weight:bold;letter-spacing:8px;padding:14px 26px;border-radius:12px"><?= e($code) ?></span></p>
<p style="font-size:13px"><?= e(__('El código vence en {minutes} minutos y solo sirve una vez. Si no lo solicitaste, ignora este correo: nadie podrá entrar sin él.', ['minutes' => $minutes])) ?></p>
<p style="font-size:13px"><?= e(__('Nunca compartas este código con nadie. Nuestro equipo no te lo pedirá.')) ?></p>
