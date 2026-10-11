<?php
/**
 * Catálogo de la tienda.
 * @var ?array $category
 * @var array $categories
 * @var array $products
 * @var array $filters
 * @var int $total
 * @var int $page
 * @var int $pages
 */
$basePath = $category ? '/tienda/categoria/' . $category['slug'] . '/' : '/tienda/';
$query = function (array $changes) use ($filters, $basePath): string {
    $params = array_filter([
        'q' => $filters['q'],
        'orden' => $filters['sort'],
    ] + [], fn ($v) => $v !== '' && $v !== null);
    $params = array_merge($params, $changes);
    $params = array_filter($params, fn ($v) => $v !== '' && $v !== null && $v !== 1);
    return url($basePath) . ($params ? '?' . http_build_query($params) : '');
};
?>
<?php partial('page-hero', [
    'title' => $category ? tr($category, 'name') : __('Tienda'),
    'subtitle' => ($category ? tr($category, 'description') : '') ?: __('Paquetes de tratamientos y productos recomendados por la Dra. Natalia Elejalde.'),
    'image' => $category['image'] ?? '2025/10/home-2-scaled.jpg',
    'variant' => 'lila',
    'crumbs' => $category ? [[__('Inicio'), '/'], [__('Tienda'), '/tienda/'], [tr($category, 'name')]] : [[__('Inicio'), '/'], [__('Tienda')]],
]); ?>

<section class="section">
  <div class="container">
    <?php if ($notice = setting('shop_notice')): ?>
      <div class="shop-notice"><?= icon('truck') ?><span><?= e($notice) ?></span></div>
    <?php endif; ?>

    <div class="shop-layout">
      <aside class="shop-sidebar">
        <form action="<?= e(url($basePath)) ?>" method="get" role="search">
          <h4><?= e(__('Buscar')) ?></h4>
          <div class="search-form" style="margin:0">
            <label class="sr-only" for="shop-q"><?= e(__('Buscar productos')) ?></label>
            <input id="shop-q" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="<?= e(__('Buscar productos…')) ?>">
            <?php if ($filters['sort']): ?><input type="hidden" name="orden" value="<?= e($filters['sort']) ?>"><?php endif; ?>
          </div>
        </form>
        <div>
          <h4><?= e(__('Categorías')) ?></h4>
          <ul class="cat-list">
            <li><a class="<?= !$category ? 'is-active' : '' ?>" href="<?= e(url('/tienda/')) ?>"><?= e(__('Todos los productos')) ?></a></li>
            <?php foreach ($categories as $c): ?>
              <li><a class="<?= ($category['slug'] ?? '') === $c['slug'] ? 'is-active' : '' ?>" href="<?= e(url('/tienda/categoria/' . $c['slug'] . '/')) ?>"><?= e(tr($c, 'name')) ?> <small><?= (int) $c['product_count'] ?></small></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="sticky-card" style="position:static;text-align:left;padding:24px">
          <h4 style="margin-bottom:8px"><?= e(__('¿Necesitas asesoría?')) ?></h4>
          <p class="small"><?= e(__('Te ayudamos a elegir el producto o paquete ideal para ti.')) ?></p>
          <a class="btn btn-whatsapp btn-sm btn-block" href="<?= e(whatsapp_link('¡Hola! Necesito asesoría para comprar en la tienda.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('WhatsApp')) ?></a>
        </div>
      </aside>

      <div>
        <div class="shop-toolbar">
          <p class="mb-0"><?= e($total === 1 ? __('1 producto') : __('{n} productos', ['n' => $total])) ?><?= $filters['q'] !== '' ? ' ' . e(__('para “{q}”', ['q' => $filters['q']])) : '' ?></p>
          <form action="<?= e(url($basePath)) ?>" method="get">
            <?php if ($filters['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($filters['q']) ?>"><?php endif; ?>
            <label class="sr-only" for="orden"><?= e(__('Ordenar')) ?></label>
            <select id="orden" name="orden" data-autosubmit>
              <option value=""><?= e(__('Ordenar: destacados')) ?></option>
              <option value="nuevos" <?= $filters['sort'] === 'nuevos' ? 'selected' : '' ?>><?= e(__('Más recientes')) ?></option>
              <option value="precio-asc" <?= $filters['sort'] === 'precio-asc' ? 'selected' : '' ?>><?= e(__('Precio: menor a mayor')) ?></option>
              <option value="precio-desc" <?= $filters['sort'] === 'precio-desc' ? 'selected' : '' ?>><?= e(__('Precio: mayor a menor')) ?></option>
              <option value="nombre" <?= $filters['sort'] === 'nombre' ? 'selected' : '' ?>><?= e(__('Nombre A-Z')) ?></option>
            </select>
            <noscript><button class="btn btn-sm" type="submit"><?= e(__('Aplicar')) ?></button></noscript>
          </form>
        </div>

        <?php if ($products): ?>
          <div class="product-grid">
            <?php foreach ($products as $p): ?><?php partial('product-card', ['p' => $p]); ?><?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <?= icon('bag') ?>
            <h3><?= e(__('No encontramos productos')) ?></h3>
            <p><?= e(__('Prueba con otra búsqueda o explora todas las categorías.')) ?></p>
            <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ver todos los productos')) ?></a>
          </div>
        <?php endif; ?>

        <?php if ($pages > 1): ?>
          <nav class="pagination" aria-label="<?= e(__('Paginación')) ?>">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
              <?php if ($i === $page): ?>
                <span class="is-current" aria-current="page"><?= $i ?></span>
              <?php else: ?>
                <a href="<?= e($query(['pagina' => $i])) ?>"><?= $i ?></a>
              <?php endif; ?>
            <?php endfor; ?>
          </nav>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
