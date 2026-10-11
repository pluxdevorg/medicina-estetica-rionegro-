<?php /** @var string $active */ ?>
<nav class="account-nav" aria-label="<?= e(__('Mi cuenta')) ?>">
  <a class="<?= $active === 'pedidos' ? 'is-active' : '' ?>" href="<?= e(url('/mi-cuenta/')) ?>"><?= icon('bag') ?> <?= e(__('Mis pedidos')) ?></a>
  <a class="<?= $active === 'datos' ? 'is-active' : '' ?>" href="<?= e(url('/mi-cuenta/datos/')) ?>"><?= icon('user') ?> <?= e(__('Mis datos')) ?></a>
  <?php if (Auth::isAdmin()): ?><a href="<?= e(url('/admin/')) ?>"><?= icon('settings') ?> <?= e(__('Panel administrativo')) ?></a><?php endif; ?>
  <a href="<?= e(url('/tienda/')) ?>"><?= icon('store') ?> <?= e(__('Ir a la tienda')) ?></a>
  <form action="<?= e(url('/mi-cuenta/salir/')) ?>" method="post">
    <?= csrf_field() ?>
    <button type="submit"><?= icon('logout') ?> <?= e(__('Cerrar sesión')) ?></button>
  </form>
</nav>
