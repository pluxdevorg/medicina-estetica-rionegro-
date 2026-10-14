<?php
/**
 * @var string $q
 * @var array $treatments
 * @var array $products
 * @var array $posts
 */
?>
<?php partial('page-hero', ['title' => __('Buscar'), 'variant' => 'morado', 'small' => true, 'subtitle' => $q !== '' ? __('Resultados para “{q}”', ['q' => $q]) : __('Encuentra tratamientos, productos y artículos')]); ?>

<section class="section search-results">
  <div class="container">
    <form class="search-form container-sm" style="margin:0 auto 20px" action="<?= e(url('/buscar/')) ?>" method="get" role="search">
      <label class="sr-only" for="q"><?= e(__('Buscar')) ?></label>
      <input id="q" type="search" name="q" value="<?= e($q) ?>" placeholder="<?= e(__('¿Qué buscas?')) ?>">
      <button class="btn" type="submit"><?= icon('search') ?> <?= e(__('Buscar')) ?></button>
    </form>

    <?php if ($q !== '' && !$treatments && !$products && !$posts): ?>
      <div class="empty-state mt-4">
        <?= icon('search') ?>
        <h3><?= e(__('No encontramos resultados')) ?></h3>
        <p><?= e(__('Intenta con otras palabras o escríbenos y te ayudamos.')) ?></p>
        <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Escribir por WhatsApp')) ?></a>
      </div>
    <?php endif; ?>

    <?php if ($treatments): ?>
      <h2><?= e(__('Tratamientos (')) ?><?= count($treatments) ?>)</h2>
      <div class="treatment-grid">
        <?php foreach ($treatments as $t): ?><?php partial('treatment-card', ['t' => $t]); ?><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($products): ?>
      <h2><?= e(__('Productos (')) ?><?= count($products) ?>)</h2>
      <div class="product-grid cols-4">
        <?php foreach ($products as $p): ?><?php partial('product-card', ['p' => $p]); ?><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($posts): ?>
      <h2><?= e(__('Artículos del blog (')) ?><?= count($posts) ?>)</h2>
      <div class="post-grid">
        <?php foreach ($posts as $b): ?><?php partial('post-card', ['b' => $b]); ?><?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
