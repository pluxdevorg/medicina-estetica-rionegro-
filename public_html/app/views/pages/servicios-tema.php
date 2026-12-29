<?php
/**
 * Todos los tratamientos de un tema: se abre desde las tarjetas de la galería (Content::THEMES).
 * @var string $theme
 * @var string $title
 * @var array $treatments
 */
$services = '/servicios-medicina-estetica-rionegro/';
?>
<?php partial('page-hero', ['title' => $title, 'slot' => 'servicios_portada', 'crumbs' => [[__('Inicio'), '/'], [__('Servicios'), $services], [$title]]]); ?>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <h2><?= e(__('Conoce todas las opciones')) ?></h2>
      <p><?= e(__('En tu valoración, la Dra. Natalia Elejalde te ayuda a escoger el tratamiento indicado para ti.')) ?></p>
    </div>
    <div class="treatment-grid">
      <?php foreach ($treatments as $t): ?>
        <?php partial('treatment-card', ['t' => $t]); ?>
      <?php endforeach; ?>
    </div>
    <div class="theme-more">
      <h2><?= e(__('Explora otros temas')) ?></h2>
      <div class="chips">
        <?php foreach (Content::THEMES as $key => $other): if ($key === $theme) { continue; } ?>
          <a class="chip" href="<?= e(url($services . '?tema=' . $key)) ?>"><?= e(__($other['title'])) ?></a>
        <?php endforeach; ?>
        <a class="chip" href="<?= e(url($services)) ?>"><?= e(__('Ver todos los servicios')) ?></a>
      </div>
    </div>
  </div>
</section>

<?php partial('contact-form', ['source' => $services]); ?>
