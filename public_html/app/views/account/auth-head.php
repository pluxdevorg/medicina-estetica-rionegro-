<?php
/** @var string $active 'ingresar' | 'registro' | '' */
$active = $active ?? '';
?>
<?php if ($active !== ''): ?>
<div class="auth-tabs">
  <a href="<?= e(url('/mi-cuenta/ingresar/')) ?>" class="<?= $active === 'ingresar' ? 'is-active' : '' ?>" <?= $active === 'ingresar' ? 'aria-current="page"' : '' ?>><?= e(__('Ingresar')) ?></a>
  <a href="<?= e(url('/mi-cuenta/registro/')) ?>" class="<?= $active === 'registro' ? 'is-active' : '' ?>" <?= $active === 'registro' ? 'aria-current="page"' : '' ?>><?= e(__('Crear cuenta')) ?></a>
</div>
<?php endif; ?>
