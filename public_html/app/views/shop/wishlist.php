<?php
/**
 * Favoritos: misma tarjeta de la tienda (al quitar el corazón la tarjeta sale de la lista sin recargar).
 * Con sesión se muestra dentro de "Mi cuenta" (navegación de la cuenta); para invitados, como página de la tienda.
 * @var array $products filas con precio efectivo (Content::priced)
 */
require_once APP_PATH . '/views/shop/_ui.php';
$user = auth_user();
if ($user) {
    include APP_PATH . '/views/account/_assets.php'; // define page_assets (account.css/js); shop_assets() los conserva
}
shop_assets();

// Lista y estado vacío (iguales en ambas versiones)
$list = function (array $products, bool $inAccount): void { ?>
    <div data-wish-page>
      <?php if ($products): ?>
        <p class="wish-count" data-wish-page-count><?= e(count($products) === 1 ? __('1 producto guardado') : __('{n} productos guardados', ['n' => count($products)])) ?></p>
        <div class="product-grid wish-grid<?= $inAccount ? '' : ' cols-4' ?>">
          <?php foreach ($products as $p): ?><?php partial('product-card', ['p' => $p]); ?><?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="empty-state shop-empty" data-wish-empty<?= $products ? ' hidden' : '' ?>>
        <span class="wish-empty-ico"><?= shop_heart() ?></span>
        <h2><?= e(__('Aún no tienes favoritos')) ?></h2>
        <p><?= e(__('Toca el corazón de los productos y paquetes que te gusten para encontrarlos fácil después.')) ?></p>
        <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Explorar la tienda')) ?></a>
      </div>
    </div>
<?php };
?>
<?php if ($user): ?>
<section class="section account-section wish-section">
  <div class="container">
    <div class="account-head">
      <h1><?= e(__('Mis favoritos')) ?></h1>
      <p><?= e(__('Los productos y paquetes que guardaste con el corazón, siempre a mano en tu cuenta.')) ?></p>
    </div>
    <div class="account-layout">
      <?= render_partial('account/nav', ['active' => 'favoritos']) ?>
      <div class="account-main">
        <?= render_partial('account/flash') ?>
        <?php $list($products, true); ?>
      </div>
    </div>
  </div>
</section>
<?php else: ?>
<?php partial('page-hero', [
    'title' => __('Mis favoritos'),
    'image' => '2025/10/home-2-scaled.jpg',
    'variant' => 'lila',
    'crumbs' => [[__('Inicio'), '/'], [__('Tienda'), '/tienda/'], [__('Mis favoritos')]],
]); ?>

<section class="section wish-section">
  <div class="container">
    <div class="wish-guest">
      <?= icon('user') ?>
      <p><?= e(__('Tus favoritos se guardan por ahora en este navegador.')) ?> <a href="<?= e(url('/mi-cuenta/ingresar/?volver=/favoritos/')) ?>"><?= e(__('Ingresa a tu cuenta')) ?></a> <?= e(__('y quedarán guardados para siempre, en cualquier dispositivo.')) ?></p>
    </div>
    <?php $list($products, false); ?>
  </div>
</section>
<?php endif; ?>
