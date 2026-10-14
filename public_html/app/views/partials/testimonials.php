<?php
/**
 * Sección "Lo que dicen nuestros pacientes".
 * Muestra los testimonios del panel. Si las reseñas de Google están activas
 * (Ajustes → Reseñas de Google), se reemplazan por las de Google cuando el
 * visitante llega a la sección; si Google no responde, quedan los testimonios.
 * @var array $testimonials
 */
$google = GoogleReviews::enabled();
if (empty($testimonials) && !$google) {
    return;
}
?>
<section class="testimonials<?= empty($testimonials) ? ' is-pending' : '' ?>" id="opiniones"<?= $google ? ' data-google-reviews="' . e(url('/resenas-google/')) . '"' : '' ?>>
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?= e(__('Opiniones')) ?></span>
      <h2><?= e(__('Lo que dicen nuestros pacientes')) ?></h2>
    </div>
    <div data-reviews-body>
      <?php if (!empty($testimonials)): ?>
        <div class="testimonial-slider" data-slider>
          <?php foreach ($testimonials as $i => $t): ?>
            <figure class="testimonial <?= $i === 0 ? 'is-active' : '' ?>" data-slide>
              <?= icon('quote', 'quote-icon') ?>
              <blockquote><?= e(tr($t, 'content')) ?></blockquote>
              <figcaption>
                <?php if ($t['photo']): ?><img src="<?= e(media($t['photo'])) ?>" alt="<?= e($t['name']) ?>" loading="lazy" width="84" height="84"><?php endif; ?>
                <div class="name"><?= e($t['name']) ?></div>
                <?php if ($role = tr($t, 'role')): ?><div class="role"><?= e($role) ?></div><?php endif; ?>
              </figcaption>
            </figure>
          <?php endforeach; ?>
          <?php if (count($testimonials) > 1): ?>
            <div class="slider-dots">
              <?php foreach ($testimonials as $i => $t): ?>
                <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-dot="<?= $i ?>" aria-label="<?= e(__('Testimonio')) ?> <?= $i + 1 ?>"></button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php if (!$google && ($mapsLink = setting('google_maps_url'))): ?>
      <p class="testimonials-more"><a class="link-arrow" href="<?= e($mapsLink) ?>" target="_blank" rel="noopener"><?= e(__('Lee más opiniones en Google')) ?> <?= icon('arrow-right') ?></a></p>
    <?php endif; ?>
  </div>
</section>
