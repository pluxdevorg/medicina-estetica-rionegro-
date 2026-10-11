<?php /** @var string $name */ ?>
<h1 style="color:#541f5c;font-family:Georgia,serif;font-weight:normal;margin:0 0 14px"><?= e(__('¡Te damos la bienvenida,')) ?> <?= e(explode(' ', $name)[0]) ?>!</h1>
<p><?= e(__('Tu cuenta en Medicina Estética Rionegro fue creada correctamente. Desde ella podrás consultar tus pedidos y comprar más rápido.')) ?></p>
<?php if ($coupon = setting('offer_coupon')): ?>
  <p><?= e(__('Como regalo de bienvenida, usa el cupón')) ?> <strong style="color:#e782a0;letter-spacing:1px"><?= e($coupon) ?></strong> <?= e(__('en tu primera compra.')) ?></p>
<?php endif; ?>
<p style="text-align:center;margin:28px 0 6px"><a href="<?= e(absolute_url('/tienda/')) ?>" style="display:inline-block;background:#e782a0;color:#fff;text-decoration:none;padding:13px 28px;border-radius:30px;font-weight:bold"><?= e(__('Ir a la tienda')) ?></a></p>
