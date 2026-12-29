<?php
// Marcas y tecnologías con las que trabaja el consultorio
$brands = [
    ['YVOIRE', 'marca_1'],
    ['Deleo', 'marca_2'],
    ['GlobalTee', 'marca_3'],
    ['DEKA', 'marca_4'],
    ['Sinclair', 'marca_5'],
    ['Asterasys', 'marca_6'],
];
?>
<section class="brands" aria-label="<?= e(__('Marcas aliadas')) ?>">
  <div class="container">
    <div class="brands-row">
      <?php foreach ($brands as [$name, $slot]): ?>
        <img src="<?= e(SiteImages::url($slot)) ?>"<?= SiteImages::attr($slot) ?> alt="<?= e($name) ?>" loading="lazy" width="150" height="46">
      <?php endforeach; ?>
    </div>
  </div>
</section>
