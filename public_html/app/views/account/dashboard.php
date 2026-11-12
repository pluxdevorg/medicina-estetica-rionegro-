<?php
/**
 * Resumen de la cuenta.
 * @var array $user
 * @var ?array $last último pedido
 * @var array $summary @var array $packages
 * @var int $orderCount @var int $reviewCount
 */
include __DIR__ . '/_assets.php';
$first = explode(' ', trim($user['name']))[0];
$favCount = Wishlist::count();
?>
<section class="section account-section">
  <div class="container">
    <div class="account-head">
      <h1><?= e(__('Hola, {nombre}', ['nombre' => $first])) ?></h1>
      <p><?= e(__('Desde aquí sigues tus pedidos, guardas favoritos y compras más rápido.')) ?></p>
    </div>
    <div class="account-layout">
      <?= render_partial('account/nav', ['active' => 'resumen']) ?>
      <div class="account-main">
        <?= render_partial('account/flash') ?>

        <?php if ($last): ?>
          <div>
            <div class="acct-card-head">
              <h2 style="font-size:1.35rem;margin:0"><?= e(__('Tu último pedido')) ?></h2>
              <?php if ($orderCount > 1): ?><a href="<?= e(url('/mi-cuenta/pedidos/')) ?>"><?= e(__('Ver todos mis pedidos')) ?> (<?= (int) $orderCount ?>)</a><?php endif; ?>
            </div>
            <?= render_partial('account/order-card', ['o' => $last, 'names' => $summary[$last['id']] ?? [], 'hasPackage' => !empty($packages[$last['id']])]) ?>
          </div>
        <?php else: ?>
          <div class="acct-card acct-welcome">
            <h2><?= e(__('Aún no tienes pedidos')) ?></h2>
            <p class="sub" style="margin:0"><?= e(__('Cuando compres en la tienda, aquí podrás ver el estado de tus pedidos y volver a comprar con un clic.')) ?></p>
            <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ir a la tienda')) ?></a>
          </div>
        <?php endif; ?>

        <div class="acct-shortcuts">
          <a class="acct-shortcut" href="<?= e(url('/mi-cuenta/pedidos/')) ?>">
            <?= icon('bag') ?><strong><?= (int) $orderCount ?></strong><span><?= e(__('Mis pedidos')) ?></span>
          </a>
          <a class="acct-shortcut" href="<?= e(url('/favoritos/')) ?>">
            <?= icon('heart') ?><strong><?= (int) $favCount ?></strong><span><?= e(__('Favoritos')) ?></span>
          </a>
          <a class="acct-shortcut" href="<?= e(url('/mi-cuenta/datos/')) ?>">
            <?= icon('user') ?><span><?= e(__('Mis datos y dirección')) ?></span>
          </a>
        </div>

        <div class="acct-card">
          <div class="acct-pref">
            <div>
              <strong style="color:var(--morado)"><?= e(__('Ofertas y novedades por correo')) ?></strong><br>
              <span class="hint" style="color:var(--gris);font-size:13px">
                <?php if (!empty($user['marketing_opt_in'])): ?><?= e(__('Recibes nuestras ofertas. Puedes cambiarlo cuando quieras en Mis datos.')) ?>
                <?php else: ?><?= e(__('No recibes ofertas por correo. Puedes activarlas en Mis datos.')) ?><?php endif; ?>
              </span>
            </div>
            <span class="badge <?= !empty($user['marketing_opt_in']) ? 'badge-success' : 'badge-muted' ?>"><?= e(!empty($user['marketing_opt_in']) ? __('Activadas') : __('Desactivadas')) ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
