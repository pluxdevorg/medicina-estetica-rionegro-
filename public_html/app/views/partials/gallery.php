<?php
// Galería de tratamientos destacados (tarjetas con imagen): cada una abre todos los tratamientos de su tema (Content::THEMES)
$items = [
    [__('Tratamientos antiarrugas'), __('Antiedad'), 'galeria_1', 'antiarrugas'],
    [__('Tratamientos para cuidar tu piel'), __('Piel sana'), 'galeria_2', 'piel'],
    [__('Tratamientos para glúteos'), __('Moldea tu figura'), 'galeria_3', 'gluteos'],
    [__('Hilos de colágeno'), __('Tensar la piel'), 'galeria_4', 'colageno'],
    [__('Tratamiento de la fibra capilar'), __('Cuidados capilares'), 'galeria_5', 'capilares'],
    [__('Tratamientos de reducción'), __('Moldea tu cuerpo'), 'galeria_6', 'reduccion'],
];
?>
<?php if (empty($noBand)): ?>
<div class="gallery-band"><div class="container"><h2><?= e(__('Galería')) ?></h2></div></div>
<?php endif; ?>
<section class="section">
  <div class="container">
    <div class="gallery-grid">
      <?php foreach ($items as [$title, $subtitle, $slot, $theme]): ?>
        <a class="gallery-card reveal" href="<?= e(url('/servicios-medicina-estetica-rionegro/?tema=' . $theme)) ?>">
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
