<?php
/**
 * Banner superior de las páginas internas.
 * @var string $title
 * @var ?string $subtitle
 * @var ?string $slot      imagen de SiteImages::SLOTS (se cambia en el panel → Imágenes estáticas)
 * @var ?string $variant   'lila' (rosado claro) | 'morado' | '' (oscuro)
 * @var ?array  $crumbs    [['Inicio', '/'], ['Servicios', '/servicios/'], ['Actual']]
 * @var ?string $waveClass
 */
$style = !empty($slot) ? ' style="background-image:url(\'' . e(SiteImages::url($slot)) . '\')"' . SiteImages::attr($slot) : '';
?>
<section class="page-hero <?= !empty($variant) ? 'is-' . e($variant) : '' ?> <?= !empty($small) ? 'page-hero-sm' : '' ?>"<?= $style ?>>
  <div class="container">
    <?php if (!empty($crumbs)): ?>
      <nav class="breadcrumbs" aria-label="Ruta de navegación">
        <?php foreach ($crumbs as $i => $crumb): ?>
          <?php if ($i > 0): ?><span>/</span><?php endif; ?>
          <?php if (isset($crumb[1])): ?><a href="<?= e(url($crumb[1])) ?>"><?= e($crumb[0]) ?></a><?php else: ?><?= e($crumb[0]) ?><?php endif; ?>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
    <h1><?= e($title) ?></h1>
    <?php if (!empty($subtitle)): ?><p><?= e($subtitle) ?></p><?php endif; ?>
  </div>
  <?php partial('wave', ['class' => $waveClass ?? '']); ?>
</section>
