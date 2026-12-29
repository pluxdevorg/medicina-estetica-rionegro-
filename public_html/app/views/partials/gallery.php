<?php
// Galería de tratamientos destacados (tarjetas con imagen)
$items = [
    [__('Tratamientos antiarrugas'), __('Antiedad'), 'galeria_1', '/tratamiento-antiedad/'],
    [__('Tratamientos para cuidar tu piel'), __('Piel sana'), 'galeria_2', '/clean-skin-pro/'],
    [__('Tratamientos para glúteos'), __('Moldea tu figura'), 'galeria_3', '/tratamientos-para-gluteos/'],
    [__('Hilos de colágeno'), __('Tensar la piel'), 'galeria_4', '/rejuvenecimiento-facial-con-hilos/'],
    [__('Tratamiento de la fibra capilar'), __('Cuidados capilares'), 'galeria_5', '/tratamiento-preventivo-capilar/'],
    [__('Tratamientos de reducción'), __('Moldea tu cuerpo'), 'galeria_6', '/tratamientos-de-reduccion-y-moldeamiento-corporal/'],
];
?>
<?php if (empty($noBand)): ?>
<div class="gallery-band"><div class="container"><h2><?= e(__('Galería')) ?></h2></div></div>
<?php endif; ?>
<section class="section">
  <div class="container">
    <div class="gallery-grid">
      <?php foreach ($items as [$title, $subtitle, $slot, $link]): ?>
        <a class="gallery-card reveal" href="<?= e(url($link)) ?>">
          <span class="bg" style="background-image:url('<?= e(SiteImages::url($slot)) ?>')"<?= SiteImages::attr($slot) ?>></span>
          <span class="content">
            <h3><?= e($title) ?></h3>
            <p><?= e($subtitle) ?></p>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
