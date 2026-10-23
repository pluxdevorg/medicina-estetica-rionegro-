<?php
/**
 * Banner compacto que enlaza al mapa corporal interactivo.
 * @var string $sex 'mujer' | 'hombre'
 */
$sex = ($sex ?? 'mujer') === 'hombre' ? 'hombre' : 'mujer';
?>
<section class="bm-banner-wrap">
  <div class="container">
    <a class="bm-banner reveal" href="<?= e(url('/mapa-corporal/')) ?>">
      <span class="bm-banner-thumb"><img src="<?= e(asset('bodymap/frames/' . $sex . '/f_000.webp')) ?>" alt="" loading="lazy" width="540" height="960"></span>
      <span class="bm-banner-text">
        <span class="eyebrow"><?= e(__('Mapa corporal interactivo')) ?></span>
        <strong class="bm-banner-title"><?= e(__('¿No sabes qué tratamiento elegir? Encuéntralo por zona del cuerpo')) ?></strong>
      </span>
      <span class="bm-banner-cta"><?= e(__('Explorar mapa corporal')) ?> <?= icon('arrow-right') ?></span>
    </a>
  </div>
</section>
