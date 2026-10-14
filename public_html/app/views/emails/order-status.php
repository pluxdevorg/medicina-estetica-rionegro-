<?php /** @var array $order */ $o = $order; ?>
<h1 style="color:#541f5c;font-family:Georgia,serif;font-weight:normal;margin:0 0 14px"><?= e(__('Tu pedido')) ?> <?= e($o['order_number']) ?> <?= e(__('fue actualizado')) ?></h1>
<p><?= e(__('Hola')) ?> <?= e(explode(' ', $o['customer_name'])[0]) ?>,</p>
<p><?= e(__('El estado de tu pedido ahora es:')) ?> <strong style="color:#e782a0"><?= e(__(Orders::STATUSES[$o['status']] ?? $o['status'])) ?></strong>.</p>
<?php if ($o['status'] === 'enviado'): ?><p><?= e(__('Tu pedido va en camino. Si tienes dudas sobre la entrega, escríbenos por WhatsApp.')) ?></p><?php endif; ?>
<?php if ($o['status'] === 'listo'): ?><p><?= e(__('Ya puedes recogerlo en el consultorio:')) ?> <?= e(setting_l('address')) ?>, <?= e(setting('city')) ?>.</p><?php endif; ?>
<p style="text-align:center;margin:28px 0 6px">
  <a href="<?= e(absolute_url(Orders::orderUrl($o))) ?>" style="display:inline-block;background:#e782a0;color:#fff;text-decoration:none;padding:13px 28px;border-radius:30px;font-weight:bold"><?= e(__('Ver mi pedido')) ?></a>
</p>
