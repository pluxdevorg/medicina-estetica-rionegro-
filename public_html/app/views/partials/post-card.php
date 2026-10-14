<?php
/**
 * Tarjeta de un artículo del blog.
 * @var array $b      artículo
 * @var ?bool $large  versión grande (artículo principal del listado)
 */
$title = tr($b, 'title');
$tag = tr($b, 'tag');
$summary = tr($b, 'excerpt');
$large = !empty($large);
?>
<article class="post-card<?= $large ? ' post-card-lg' : '' ?> reveal">
  <div class="media">
    <?php if ($tag !== ''): ?><span class="tag"><?= e($tag) ?></span><?php endif; ?>
    <?php if ($b['image']): ?>
      <img src="<?= e(media($b['image'])) ?>" alt="<?= e($title) ?>" loading="<?= $large ? 'eager' : 'lazy' ?>" width="800" height="500">
    <?php else: ?>
      <span class="placeholder"><?= icon('leaf') ?></span>
    <?php endif; ?>
  </div>
  <div class="body">
    <p class="post-meta">
      <time datetime="<?= e(date('Y-m-d', strtotime($b['published_at']))) ?>"><?= e(format_date($b['published_at'])) ?></time>
      · <?= e(__('{n} min de lectura', ['n' => Content::readingMinutes(tr($b, 'content_html'))])) ?>
    </p>
    <h3><a href="<?= e(url('/blog/' . $b['slug'] . '/')) ?>"><?= e($title) ?></a></h3>
    <?php if ($summary !== ''): ?><p class="excerpt"><?= e($large ? $summary : excerpt($summary, 150)) ?></p><?php endif; ?>
    <span class="more"><?= e(__('Leer artículo')) ?> <?= icon('arrow-right') ?></span>
  </div>
</article>
