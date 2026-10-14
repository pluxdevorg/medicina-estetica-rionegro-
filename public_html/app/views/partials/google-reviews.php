<?php
/**
 * Reseñas de Google: HTML que se inserta en la sección de opiniones (ver GoogleReviews).
 * Requisitos de Google que se cumplen aquí: nombre, foto y enlace de cada autor,
 * enlace a cada reseña en Google Maps, logo de Google Maps y aviso de cómo se
 * eligen las reseñas que se muestran.
 * @var array $place  ver GoogleReviews::load()
 */
$decimal = is_en() ? '.' : ',';
$thousands = is_en() ? ',' : '.';
$stars = function (float $rating) use ($decimal): string {
    $pct = max(0, min(100, $rating / 5 * 100));
    return '<span class="stars" role="img" aria-label="' . e(__('{n} de 5 estrellas', ['n' => number_format($rating, 1, $decimal, '')])) . '">'
        . '<span class="stars-base">' . str_repeat(icon('star'), 5) . '</span>'
        . '<span class="stars-fill" style="width:' . round($pct, 1) . '%">' . str_repeat(icon('star'), 5) . '</span>'
        . '</span>';
};
?>
<div class="reviews-summary">
  <div class="reviews-score">
    <strong class="reviews-avg"><?= e(number_format($place['rating'], 1, $decimal, '')) ?></strong>
    <div>
      <?= $stars($place['rating']) ?>
      <span class="reviews-count">
        <?= e(__('{n} reseñas en', ['n' => number_format($place['total'], 0, $decimal, $thousands)])) ?>
        <img class="gmaps-logo" src="<?= asset('img/google-maps-logo.svg') ?>" alt="Google Maps" width="98" height="18">
      </span>
    </div>
  </div>
  <div class="btn-row">
    <?php if ($place['reviewsUrl']): ?>
      <a class="btn btn-outline btn-sm" href="<?= e($place['reviewsUrl']) ?>" target="_blank" rel="noopener"><?= e(__('Ver todas las reseñas')) ?></a>
    <?php endif; ?>
    <?php if ($place['writeUrl']): ?>
      <a class="btn btn-sm" href="<?= e($place['writeUrl']) ?>" target="_blank" rel="noopener"><?= icon('star') ?> <?= e(__('Escribir una reseña')) ?></a>
    <?php endif; ?>
  </div>
</div>

<div class="review-grid">
  <?php foreach ($place['reviews'] as $r): ?>
    <article class="review-card">
      <header class="review-author">
        <?php if ($r['photo']): ?>
          <img src="<?= e($r['photo']) ?>" alt="" width="44" height="44" loading="lazy" referrerpolicy="no-referrer">
        <?php else: ?>
          <span class="review-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($r['author'], 0, 1))) ?></span>
        <?php endif; ?>
        <div>
          <?php if ($r['authorUrl']): ?>
            <a class="review-name" href="<?= e($r['authorUrl']) ?>" target="_blank" rel="noopener nofollow"><?= e($r['author']) ?></a>
          <?php else: ?>
            <span class="review-name"><?= e($r['author']) ?></span>
          <?php endif; ?>
          <span class="review-time"><?= e($r['time']) ?></span>
        </div>
      </header>
      <?= $stars((float) $r['rating']) ?>
      <p class="review-text"><?= nl2br(e($r['text'])) ?></p>
      <?php if ($r['url']): ?>
        <a class="review-link" href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><?= e(__('Ver en Google Maps')) ?> <?= icon('external') ?></a>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
</div>

<p class="reviews-note"><?= e(__('Se muestran las reseñas más relevantes según Google (hasta 5, solo las que tienen comentario).')) ?></p>
