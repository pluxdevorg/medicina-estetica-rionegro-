<?php /** @var array $testimonials */ ?>
<?php if (!empty($testimonials)): ?>
<section class="testimonials">
  <div class="container">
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
  </div>
</section>
<?php endif; ?>
