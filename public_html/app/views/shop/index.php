<?php
/**
 * Catálogo de la tienda: búsqueda, tipo, filtros (en la URL, funcionan sin JS), orden y paginación.
 * En móvil los filtros y el orden van en un panel deslizable; en escritorio, en la barra lateral.
 * @var ?array $category
 * @var ?array $vip  Tarjeta VIP (sección propia)
 * @var array $categories
 * @var array $products
 * @var array $filters
 * @var array $brands
 * @var array $priceRange ['min','max']
 * @var int $total
 * @var int $page
 * @var int $pages
 */
require_once APP_PATH . '/views/shop/_ui.php';
shop_assets();
$basePath = $category ? '/tienda/categoria/' . $category['slug'] . '/' : '/tienda/';
// Parámetros actuales de la URL (nombres en español, como el resto de la tienda)
$current = array_filter([
    'q' => $filters['q'],
    'tipo' => $filters['tipo'],
    'orden' => $filters['sort'],
    'marca' => $filters['brand'],
    'precio_min' => $filters['price_min'],
    'precio_max' => $filters['price_max'],
    'oferta' => $filters['on_sale'] ? '1' : '',
    'disponible' => $filters['in_stock'] ? '1' : '',
], fn ($v) => $v !== '' && $v !== null);
$link = function (array $changes = [], ?string $path = null) use ($current, $basePath): string {
    $params = array_merge($current, $changes);
    $params = array_filter($params, fn ($v) => $v !== '' && $v !== null && $v !== false);
    if (($params['pagina'] ?? null) === 1) {
        unset($params['pagina']);
    }
    return url($path ?? $basePath) . ($params ? '?' . http_build_query($params) : '') . '#catalogo';
};
$countBase = ['category_id' => $filters['category_id'], 'q' => $filters['q'], 'exclude' => $filters['exclude'] ?? null];
$typeCounts = [
    '' => Content::countProducts($countBase),
    'servicios' => Content::countProducts($countBase + ['type' => 'servicio']),
    'productos' => Content::countProducts($countBase + ['type' => 'fisico']),
];
$sorts = [
    '' => __('Destacados'),
    'vendidos' => __('Más vendidos'),
    'valorados' => __('Mejor valorados'),
    'ofertas' => __('Ofertas primero'),
    'nuevos' => __('Más recientes'),
    'precio-asc' => __('Precio: menor a mayor'),
    'precio-desc' => __('Precio: mayor a menor'),
    'nombre' => __('Nombre A-Z'),
];
// Filtros activos como chips removibles
$chips = [];
if ($category) {
    $chips[] = [tr($category, 'name'), $link([], '/tienda/')];
}
if ($filters['q'] !== '') {
    $chips[] = [__('“{q}”', ['q' => $filters['q']]), $link(['q' => null])];
}
if ($filters['brand'] !== '') {
    $chips[] = [$filters['brand'], $link(['marca' => null])];
}
if ($filters['price_min'] !== null || $filters['price_max'] !== null) {
    $range = $filters['price_min'] !== null && $filters['price_max'] !== null
        ? money($filters['price_min']) . ' – ' . money($filters['price_max'])
        : ($filters['price_min'] !== null ? __('Desde {monto}', ['monto' => money($filters['price_min'])]) : __('Hasta {monto}', ['monto' => money($filters['price_max'])]));
    $chips[] = [$range, $link(['precio_min' => null, 'precio_max' => null])];
}
if ($filters['on_sale']) {
    $chips[] = [__('En oferta'), $link(['oferta' => null])];
}
if ($filters['in_stock']) {
    $chips[] = [__('Disponible'), $link(['disponible' => null])];
}
$filterCount = ($filters['brand'] !== '' ? 1 : 0) + ($filters['price_min'] !== null || $filters['price_max'] !== null ? 1 : 0)
    + ($filters['on_sale'] ? 1 : 0) + ($filters['in_stock'] ? 1 : 0) + ($category ? 1 : 0);
$resultsLabel = $filters['tipo'] === 'servicios'
    ? ($total === 1 ? __('1 servicio') : __('{n} servicios', ['n' => $total]))
    : ($total === 1 ? __('1 producto') : __('{n} productos', ['n' => $total]));
?>
<?= shop_texts() ?>
<?= render_partial('shop/_hero', ['category' => $category]) ?>

<?php if (!empty($vip) && !$category): ?><?php partial('vip-band', ['card' => $vip]); ?><?php endif; ?>

<section class="section shop-section" id="catalogo">
  <div class="container">
    <?php if ($notice = setting('shop_notice')): ?>
      <div class="shop-notice"><?= icon('truck') ?><span><?= e($notice) ?></span></div>
    <?php endif; ?>

    <form class="shop-search" action="<?= e(url($basePath)) ?>#catalogo" method="get" role="search">
      <label class="sr-only" for="shop-q"><?= e(__('Buscar productos')) ?></label>
      <span class="shop-search-ico"><?= icon('search') ?></span>
      <input id="shop-q" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="<?= e(__('Buscar productos o paquetes…')) ?>" enterkeyhint="search">
      <?php foreach (array_diff_key($current, ['q' => 1]) as $k => $v): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endforeach; ?>
      <button class="btn btn-sm" type="submit"><?= e(__('Buscar')) ?></button>
    </form>

    <nav class="shop-types" aria-label="<?= e(__('Tipo')) ?>">
      <?php foreach ([
          '' => [__('Todo'), 'grid', ''],
          'servicios' => [__('Servicios'), 'sparkle', __('Tratamientos por sesión o en paquete, en el consultorio')],
          'productos' => [__('Productos'), 'bag', __('Cuidado en casa, envío a toda Colombia')],
      ] as $key => [$label, $ico, $desc]): ?>
        <?php $on = $filters['tipo'] === $key; ?>
        <a class="shop-type<?= $key === '' ? ' is-all' : '' ?><?= $on ? ' is-active' : '' ?>" href="<?= e($link(['tipo' => $key, 'marca' => null, 'pagina' => null])) ?>"<?= $on ? ' aria-current="true"' : '' ?>>
          <span class="shop-type-ico"><?= icon($ico) ?></span>
          <span class="shop-type-text">
            <span class="shop-type-title"><?= e($label) ?> <small class="shop-type-count"><?= (int) $typeCounts[$key] ?></small></span>
            <?php if ($desc): ?><span class="shop-type-desc"><?= e($desc) ?></span><?php endif; ?>
          </span>
          <span class="shop-type-check"><?= icon('check') ?></span>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="shop-bar">
      <p class="shop-count" aria-live="polite"><strong><?= e($resultsLabel) ?></strong></p>
      <button class="btn btn-outline shop-filter-btn" type="button" data-filters-open aria-controls="shop-filtros" aria-expanded="false">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M4 7h10M18 7h2M4 17h4M12 17h8M14 4v6M8 14v6"/></svg>
        <span><?= e(__('Filtrar y ordenar')) ?></span><?php if ($filterCount): ?><span class="shop-filter-n"><?= $filterCount ?></span><?php endif; ?>
      </button>
      <form class="shop-sort" action="<?= e(url($basePath)) ?>#catalogo" method="get">
        <?php foreach (array_diff_key($current, ['orden' => 1]) as $k => $v): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endforeach; ?>
        <label for="orden"><?= e(__('Ordenar por')) ?></label>
        <select id="orden" name="orden" data-shop-autosubmit>
          <?php foreach ($sorts as $value => $label): ?>
            <option value="<?= e($value) ?>"<?= $filters['sort'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
        <noscript><button class="btn btn-sm" type="submit"><?= e(__('Aplicar')) ?></button></noscript>
      </form>
    </div>

    <?php if ($chips): ?>
      <div class="shop-chips" aria-label="<?= e(__('Filtros activos')) ?>">
        <?php foreach ($chips as [$label, $href]): ?>
          <a class="chip" href="<?= e($href) ?>" aria-label="<?= e(__('Quitar filtro: {filtro}', ['filtro' => $label])) ?>"><span><?= e($label) ?></span><?= icon('close') ?></a>
        <?php endforeach; ?>
        <?php if (count($chips) > 1): ?><a class="chip-clear" href="<?= e(url('/tienda/') . '#catalogo') ?>"><?= e(__('Limpiar todo')) ?></a><?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="shop-main">
      <aside class="shop-filters" id="shop-filtros" data-filters aria-labelledby="shop-filtros-title">
        <div class="sf-head">
          <h2 id="shop-filtros-title" class="sf-title"><span class="sf-t-m"><?= e(__('Filtrar y ordenar')) ?></span><span class="sf-t-d"><?= e(__('Filtros')) ?></span></h2>
          <button class="icon-btn sf-close" type="button" data-filters-close aria-label="<?= e(__('Cerrar filtros')) ?>"><?= icon('close') ?></button>
        </div>
        <form class="sf-form" action="<?= e(url($basePath)) ?>#catalogo" method="get" data-filters-form>
          <?php if ($filters['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($filters['q']) ?>"><?php endif; ?>
          <?php if ($filters['tipo'] !== ''): ?><input type="hidden" name="tipo" value="<?= e($filters['tipo']) ?>"><?php endif; ?>
          <div class="sf-body">
            <fieldset class="sf-group sf-sort">
              <legend><?= e(__('Ordenar por')) ?></legend>
              <div class="sf-options">
                <?php foreach ($sorts as $value => $label): ?>
                  <label class="sf-radio"><input type="radio" name="orden" value="<?= e($value) ?>"<?= $filters['sort'] === $value ? ' checked' : '' ?>><span><?= e($label) ?></span></label>
                <?php endforeach; ?>
              </div>
            </fieldset>

            <div class="sf-group">
              <h3 class="sf-legend"><?= e(__('Categorías')) ?></h3>
              <ul class="sf-cats">
                <li><a class="<?= !$category ? 'is-active' : '' ?>" href="<?= e($link(['pagina' => null], '/tienda/')) ?>"<?= !$category ? ' aria-current="page"' : '' ?>><?= e(__('Todas')) ?> <small><?= (int) $typeCounts[$filters['tipo']] ?></small></a></li>
                <?php foreach ($categories as $c): ?>
                  <?php $on = ($category['slug'] ?? '') === $c['slug']; ?>
                  <li><a class="<?= $on ? 'is-active' : '' ?>" href="<?= e($link(['pagina' => null], '/tienda/categoria/' . $c['slug'] . '/')) ?>"<?= $on ? ' aria-current="page"' : '' ?>><?= e(tr($c, 'name')) ?> <small><?= (int) $c['product_count'] ?></small></a></li>
                <?php endforeach; ?>
              </ul>
            </div>

            <?php if ($brands): ?>
              <fieldset class="sf-group">
                <legend><?= e(__('Marca')) ?></legend>
                <div class="sf-options">
                  <label class="sf-radio"><input type="radio" name="marca" value=""<?= $filters['brand'] === '' ? ' checked' : '' ?>><span><?= e(__('Todas las marcas')) ?></span></label>
                  <?php foreach ($brands as $b): ?>
                    <label class="sf-radio"><input type="radio" name="marca" value="<?= e($b) ?>"<?= $filters['brand'] === $b ? ' checked' : '' ?>><span><?= e($b) ?></span></label>
                  <?php endforeach; ?>
                </div>
              </fieldset>
            <?php endif; ?>

            <fieldset class="sf-group">
              <legend><?= e(__('Precio')) ?></legend>
              <div class="sf-price">
                <div class="field">
                  <label for="sf-min"><?= e(__('Desde')) ?></label>
                  <input id="sf-min" type="number" inputmode="numeric" name="precio_min" min="0" step="1000" value="<?= e($filters['price_min'] ?? '') ?>" placeholder="<?= e(money(floor($priceRange['min'] / 1000) * 1000)) ?>">
                </div>
                <span class="sf-dash" aria-hidden="true">–</span>
                <div class="field">
                  <label for="sf-max"><?= e(__('Hasta')) ?></label>
                  <input id="sf-max" type="number" inputmode="numeric" name="precio_max" min="0" step="1000" value="<?= e($filters['price_max'] ?? '') ?>" placeholder="<?= e(money(ceil($priceRange['max'] / 1000) * 1000)) ?>">
                </div>
              </div>
            </fieldset>

            <fieldset class="sf-group">
              <legend><?= e(__('Mostrar')) ?></legend>
              <label class="sf-check"><input type="checkbox" name="oferta" value="1"<?= $filters['on_sale'] ? ' checked' : '' ?>><span><?= e(__('Solo en oferta')) ?></span></label>
              <label class="sf-check"><input type="checkbox" name="disponible" value="1"<?= $filters['in_stock'] ? ' checked' : '' ?>><span><?= e(__('Solo disponibles')) ?></span></label>
            </fieldset>
          </div>
          <div class="sf-actions">
            <a class="btn btn-outline" href="<?= e(url($basePath) . ($filters['tipo'] ? '?tipo=' . $filters['tipo'] : '') . '#catalogo') ?>"><?= e(__('Limpiar')) ?></a>
            <button class="btn" type="submit"><?= e(__('Aplicar filtros')) ?></button>
          </div>
        </form>
        <div class="sf-help">
          <h3><?= e(__('¿Necesitas asesoría?')) ?></h3>
          <p class="small"><?= e(__('Te ayudamos a elegir el producto o paquete ideal para ti.')) ?></p>
          <a class="btn btn-whatsapp btn-sm btn-block" href="<?= e(whatsapp_link(__('¡Hola! Necesito asesoría para comprar en la tienda.'))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('WhatsApp')) ?></a>
        </div>
      </aside>
      <div class="sf-backdrop" data-filters-close hidden></div>

      <div class="shop-results">
        <?php if ($products): ?>
          <div class="product-grid shop-grid">
            <?php foreach ($products as $p): ?><?php partial('product-card', ['p' => $p]); ?><?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <?= icon('search') ?>
            <h3><?= e(__('No encontramos productos')) ?></h3>
            <p><?= e($chips ? __('Prueba quitando algún filtro o con otra búsqueda.') : __('Prueba con otra búsqueda o explora todas las categorías.')) ?></p>
            <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ver todos los productos')) ?></a>
          </div>
        <?php endif; ?>

        <?php if ($pages > 1): ?>
          <?php
          // Páginas visibles: primera, última y las vecinas de la actual (con "…" en los saltos)
          $show = array_unique(array_filter([1, $page - 1, $page, $page + 1, $pages], fn ($n) => $n >= 1 && $n <= $pages));
          sort($show);
          ?>
          <nav class="pagination shop-pagination" aria-label="<?= e(__('Paginación')) ?>">
            <?php if ($page > 1): ?>
              <a class="pg-arrow" href="<?= e($link(['pagina' => $page - 1])) ?>" rel="prev" aria-label="<?= e(__('Página anterior')) ?>"><?= icon('arrow-left') ?></a>
            <?php endif; ?>
            <?php $prev = 0; foreach ($show as $n): ?>
              <?php if ($n - $prev > 1): ?><span class="pg-gap" aria-hidden="true">…</span><?php endif; ?>
              <?php if ($n === $page): ?>
                <span class="is-current" aria-current="page"><span class="sr-only"><?= e(__('Página')) ?> </span><?= $n ?></span>
              <?php else: ?>
                <a href="<?= e($link(['pagina' => $n])) ?>"><span class="sr-only"><?= e(__('Página')) ?> </span><?= $n ?></a>
              <?php endif; ?>
            <?php $prev = $n; endforeach; ?>
            <?php if ($page < $pages): ?>
              <a class="pg-arrow" href="<?= e($link(['pagina' => $page + 1])) ?>" rel="next" aria-label="<?= e(__('Página siguiente')) ?>"><?= icon('arrow-right') ?></a>
            <?php endif; ?>
          </nav>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
