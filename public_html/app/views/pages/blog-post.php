<?php
/**
 * Artículo del blog.
 * @var array $post
 * @var array $more  otros artículos
 */
$title = tr($post, 'title');
$tag = tr($post, 'tag');
$summary = tr($post, 'excerpt');
$body = tr($post, 'content_html');
$treatmentTitle = tr($post, 'treatment_title');
$waText = __('¡Hola! Leí el artículo “{articulo}” y quiero más información.', ['articulo' => $title]);
?>
<?php partial('page-hero', [
    'title' => $title,
    'image' => '2024/02/cover-banner-home.jpg',
    'variant' => 'lila',
    'crumbs' => [[__('Inicio'), '/'], [__('Blog'), '/blog/']],
]); ?>

<section class="section article-section">
  <div class="container treatment-body">
    <article class="article reveal">
      <p class="article-meta">
        <?php if ($tag !== ''): ?><span class="article-tag"><?= e($tag) ?></span><?php endif; ?>
        <span><?= icon('calendar') ?><time datetime="<?= e(date('Y-m-d', strtotime($post['published_at']))) ?>"><?= e(format_date($post['published_at'])) ?></time></span>
        <span><?= icon('clock') ?><?= e(__('{n} min de lectura', ['n' => Content::readingMinutes($body)])) ?></span>
        <span><?= icon('user') ?><?= e(__('Por {autor}', ['autor' => __($post['author'] ?: 'Dra. Natalia Elejalde')])) ?></span>
      </p>
      <?php if ($post['image']): ?>
        <figure class="article-cover"><img src="<?= e(media($post['image'])) ?>" alt="<?= e($title) ?>" width="1024" height="640"></figure>
      <?php endif; ?>
      <?php if ($summary !== ''): ?><p class="article-lead"><?= e($summary) ?></p><?php endif; ?>
      <div class="prose prose-article">
        <?= $body ?>
      </div>
      <p class="article-note"><?= icon('alert') ?><span><?= e(__('Este artículo es informativo y no reemplaza una valoración médica. Los resultados varían de una persona a otra.')) ?></span></p>
    </article>
    <aside class="sticky-card reveal">
      <?= icon('calendar', 'quote-icon') ?>
      <h3><?= e(__('¿Quieres saber si es para ti?')) ?></h3>
      <p><?= e(__('Agenda tu valoración con la Dra. Natalia Elejalde. Evaluamos tu caso y diseñamos un plan a tu medida.')) ?></p>
      <a class="btn btn-whatsapp" href="<?= e(whatsapp_link($waText)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Escribir por WhatsApp')) ?></a>
      <a class="btn btn-outline" href="<?= e(phone_link()) ?>"><?= icon('phone') ?> <?= e(setting('phone')) ?></a>
      <?php if (!empty($post['treatment_slug'])): ?>
        <a class="btn btn-morado" href="<?= e(url('/' . $post['treatment_slug'] . '/')) ?>"><?= icon('sparkle') ?> <?= e(__('Ver el tratamiento')) ?></a>
        <p class="small muted mt-2 mb-0"><?= e(__('Toda la información de {tratamiento}: indicaciones, sesiones y cuidados.', ['tratamiento' => $treatmentTitle])) ?></p>
      <?php endif; ?>
      <?php if ($igUrl = setting('instagram')): ?>
        <p class="aside-ig"><a href="<?= e($igUrl) ?>" target="_blank" rel="noopener"><?= icon('instagram') ?> <?= e(__('Más consejos de la doctora en Instagram')) ?></a></p>
      <?php endif; ?>
    </aside>
  </div>
</section>

<?php if ($more): ?>
<section class="section section-crema">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(__('Blog')) ?></span>
      <h2><?= e(__('Sigue leyendo')) ?></h2>
    </div>
    <div class="post-grid">
      <?php foreach ($more as $b): ?><?php partial('post-card', ['b' => $b]); ?><?php endforeach; ?>
    </div>
    <p class="text-center mt-4 mb-0"><a class="link-arrow" href="<?= e(url('/blog/')) ?>"><?= e(__('Ver todos los artículos')) ?> <?= icon('arrow-right') ?></a></p>
  </div>
</section>
<?php endif; ?>

<?php partial('contact-form', ['source' => '/blog/' . $post['slug'] . '/']); ?>
