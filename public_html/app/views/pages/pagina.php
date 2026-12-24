<?php /** @var array $page */ ?>
<?php partial('page-hero', ['title' => tr($page, 'title'), 'variant' => 'morado', 'small' => true]); ?>
<section class="section">
  <div class="container container-sm">
    <?php if (!empty($preview)): ?><p class="alert alert-inline alert-info"><?= icon('eye') ?><span>Vista previa: solo la ve quien administra.</span></p><?php endif; ?>
    <?php if ($page['slug'] === Content::VIP_TERMS): ?>
      <p class="vip-terms-tools"><?php if ($card = Content::vipCard(!empty($preview))): ?><a class="link-arrow" href="<?= e(url('/tarjeta-vip/' . (!empty($preview) ? '?previa=1' : ''))) ?>"><?= e(tr($card, 'name')) ?> <?= icon('arrow-right') ?></a><?php endif; ?>
      <button class="btn btn-outline btn-sm" type="button" data-print><?= e(__('Imprimir condiciones')) ?></button></p>
    <?php endif; ?>
    <article class="prose"><?= tr($page, 'content_html') ?></article>
    <?php if ($page['updated_at']): ?><p class="muted small mt-4"><?= e(__('Última actualización:')) ?> <?= e(format_date($page['updated_at'])) ?></p><?php endif; ?>
  </div>
</section>
