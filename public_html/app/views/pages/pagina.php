<?php /** @var array $page */ ?>
<?php partial('page-hero', ['title' => tr($page, 'title'), 'variant' => 'morado', 'small' => true]); ?>
<section class="section">
  <div class="container container-sm">
    <article class="prose"><?= tr($page, 'content_html') ?></article>
    <?php if ($page['updated_at']): ?><p class="muted small mt-4"><?= e(__('Última actualización:')) ?> <?= e(format_date($page['updated_at'])) ?></p><?php endif; ?>
  </div>
</section>
