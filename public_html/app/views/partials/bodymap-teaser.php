<?php
/**
 * Teaser del mapa corporal interactivo para la página de inicio.
 * Siluetas estáticas (primer fotograma del visor) con pines decorativos y enlace a /mapa-corporal/.
 */
$frames = 'bodymap/frames';
// Pines decorativos: [número de zona, % horizontal, % vertical] (mismas coordenadas que el visor, vista frontal)
$pinsMujer = [[1, 50, 16.5], [2, 66, 27.5], [7, 50, 46], [9, 66, 48.5], [10, 43, 57]];
$pinsHombre = [[1, 50, 17], [6, 50, 35], [7, 50, 45], [9, 61, 46.5], [10, 44.5, 57]];
?>
<section class="section section-rosa bm-teaser">
  <div class="container bm-teaser-grid">
    <a class="bm-teaser-figures reveal" href="<?= e(url('/mapa-corporal/')) ?>" aria-label="<?= e(__('Explorar mapa corporal')) ?>">
      <?php foreach ([['mujer', $pinsMujer], ['hombre', $pinsHombre]] as [$sex, $pins]): ?>
        <div class="bm-teaser-fig is-<?= $sex ?>" aria-hidden="true">
          <img src="<?= e(asset($frames . '/' . $sex . '/f_000.webp')) ?>" alt="" loading="lazy" width="540" height="960">
          <?php foreach ($pins as $i => [$n, $x, $y]): ?>
            <span class="bm-teaser-pin" style="left:<?= $x ?>%;top:<?= $y ?>%;--d:<?= $i * 0.35 ?>s"><?= $n ?></span>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </a>
    <div class="bm-teaser-copy reveal">
      <span class="eyebrow"><?= e(__('Mapa corporal interactivo')) ?></span>
      <h2><?= e(__('¿Qué zona quieres transformar?')) ?></h2>
      <p><?= e(__('Gira el modelo en 360°, toca las zonas que quieres mejorar y descubre los tratamientos indicados para cada una. Arma tu plan y agenda tu valoración en un par de clics.')) ?></p>
      <ul class="bm-teaser-points">
        <li><?= icon('check') ?> <?= e(__('13 zonas del cuerpo')) ?></li>
        <li><?= icon('check') ?> <?= e(__('Vista 360°')) ?></li>
        <li><?= icon('check') ?> <?= e(__('Para ella y para él')) ?></li>
      </ul>
      <div class="btn-row">
        <a class="btn" href="<?= e(url('/mapa-corporal/')) ?>"><?= e(__('Explorar mapa corporal')) ?></a>
        <a class="link-arrow" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= e(__('Prefiero escribir por WhatsApp')) ?> <?= icon('arrow-right') ?></a>
      </div>
    </div>
  </div>
</section>
