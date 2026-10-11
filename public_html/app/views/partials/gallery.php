<?php
// Galería de tratamientos destacados (tarjetas con imagen)
$items = [
    [__('tratamientos antiarrugas'), __('Antiedad'), '2024/02/que-ofrecemos4.jpg', '/tratamiento-antiedad/'],
    [__('Tratamientos para cuidar tu piel'), __('Piel sana'), '2025/01/TRATAMIENTOS-CON-LUZ-PULSADA-INTENSA-IPL-RIONEGRO-scaled.jpg', '/clean-skin-pro/'],
    [__('Tratamientos para glúteos'), __('Moldea tu figura'), '2025/01/TRATAMIENTO-PARA-GLUTEOS-RIONEGRO-scaled.jpg', '/tratamientos-para-gluteos/'],
    [__('Hilos de Colágeno'), __('Tensar la piel'), '2024/02/que-ofrecemos5.jpg', '/rejuvenecimiento-facial-con-hilos/'],
    [__('Tratamiento de la fibra capilar'), __('Cuidados capilares'), '2024/02/Fortalecimiento-prevencion-y-tratamiento-de-la-fibra-capilar.jpg', '/tratamiento-preventivo-capilar/'],
    [__('tratamientos de reducción'), __('Moldea tu cuerpo'), '2024/02/Moldea-tu-cuerpo-y-obten-tu-peso-saludable.jpg', '/tratamientos-de-reduccion-y-moldeamiento-corporal/'],
];
?>
<?php if (empty($noBand)): ?>
<div class="gallery-band"><div class="container"><h2><?= e(__('Galería')) ?></h2></div></div>
<?php endif; ?>
<section class="section">
  <div class="container">
    <div class="gallery-grid">
      <?php foreach ($items as [$title, $subtitle, $img, $link]): ?>
        <a class="gallery-card reveal" href="<?= e(url($link)) ?>">
          <span class="bg" style="background-image:url('<?= e(media($img)) ?>')"></span>
          <span class="content">
            <h3><?= e($title) ?></h3>
            <p><?= e($subtitle) ?></p>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
