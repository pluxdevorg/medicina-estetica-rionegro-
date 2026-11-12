<?php
/** @var string $active resumen | pedidos | favoritos | resenas | datos */
$favCount = Wishlist::count();
$items = [
    ['resumen', '/mi-cuenta/', 'home', __('Resumen'), 0],
    ['pedidos', '/mi-cuenta/pedidos/', 'bag', __('Mis pedidos'), 0],
    ['favoritos', '/favoritos/', 'heart', __('Favoritos'), $favCount],
    ['resenas', '/mi-cuenta/resenas/', 'star', __('Mis reseñas'), 0],
    ['datos', '/mi-cuenta/datos/', 'user', __('Mis datos'), 0],
];
?>
<nav class="account-nav" aria-label="<?= e(__('Mi cuenta')) ?>">
  <div class="account-nav-list">
    <?php foreach ($items as [$key, $path, $ico, $label, $count]): ?>
      <a class="<?= $active === $key ? 'is-active' : '' ?>" href="<?= e(url($path)) ?>" <?= $active === $key ? 'aria-current="page"' : '' ?>>
        <?= icon($ico) ?> <span><?= e($label) ?></span><?php if ($count > 0): ?><span class="count"><?= (int) $count ?></span><?php endif; ?>
      </a>
    <?php endforeach; ?>
    <div class="nav-sep" role="separator"></div>
    <?php if (Auth::isAdmin()): ?><a href="<?= e(url('/admin/')) ?>"><?= icon('settings') ?> <span><?= e(__('Panel administrativo')) ?></span></a><?php endif; ?>
    <a href="<?= e(url('/tienda/')) ?>"><?= icon('store') ?> <span><?= e(__('Ir a la tienda')) ?></span></a>
    <form action="<?= e(url('/mi-cuenta/salir/')) ?>" method="post">
      <?= csrf_field() ?>
      <button type="submit"><?= icon('logout') ?> <span><?= e(__('Salir')) ?></span></button>
    </form>
  </div>
</nav>
