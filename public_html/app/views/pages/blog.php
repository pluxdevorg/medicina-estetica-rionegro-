<?php
/**
 * Listado del blog.
 * @var array $posts
 * @var int $page
 * @var int $pages
 */
$lead = $page === 1 && $posts ? array_shift($posts) : null;
?>
<?php partial('page-hero', [
    'title' => __('Blog'),
    'subtitle' => __('Nuestras tecnologías y tratamientos, explicados por la Dra. Natalia Elejalde.'),
    'image' => '2024/02/cover-banner-home.jpg',
    'crumbs' => [[__('Inicio'), '/'], [__('Blog')]],
]); ?>

<section class="section blog">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(__('Tecnología y bienestar')) ?></span>
      <h2><?= e(__('Conoce lo nuevo en nuestro consultorio')) ?></h2>
      <p><?= e(__('Te contamos cómo funcionan nuestros equipos, para quién son, qué resultados es razonable esperar y cómo prepararte.')) ?></p>
    </div>

    <?php if ($lead): ?>
      <?php partial('post-card', ['b' => $lead, 'large' => true]); ?>
    <?php endif; ?>

    <?php if ($posts): ?>
      <div class="post-grid">
        <?php foreach ($posts as $b): ?><?php partial('post-card', ['b' => $b]); ?><?php endforeach; ?>
      </div>
    <?php elseif (!$lead): ?>
      <div class="empty-state">
        <?= icon('edit') ?>
        <h3><?= e(__('Muy pronto publicaremos nuestros primeros artículos')) ?></h3>
        <p><?= e(__('Mientras tanto, escríbenos y con gusto resolvemos tus dudas.')) ?></p>
        <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Escribir por WhatsApp')) ?></a>
      </div>
    <?php endif; ?>

    <?php if ($pages > 1): ?>
      <nav class="pagination" aria-label="<?= e(__('Paginación')) ?>">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <?php if ($i === $page): ?>
            <span class="is-current" aria-current="page"><?= $i ?></span>
          <?php else: ?>
            <a href="<?= e(url('/blog/' . ($i > 1 ? '?pagina=' . $i : ''))) ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  </div>
</section>

<?php partial('instagram-cta'); ?>

<?php partial('contact-form', ['source' => '/blog/']); ?>
