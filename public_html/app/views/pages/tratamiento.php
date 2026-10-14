<?php
/**
 * Detalle de un tratamiento.
 * @var array $treatment
 * @var array $related
 * @var array $relatedProducts
 * @var array $posts  artículos del blog sobre este tratamiento
 * @var ?array $prev
 * @var ?array $next
 */
$t = $treatment;
$title = tr($t, 'title');
$waText = __('¡Hola! Quiero más información sobre {tratamiento}.', ['tratamiento' => $title]);
?>
<?php partial('page-hero', [
    'title' => $title,
    'image' => '2024/02/cover-banner-home.jpg',
    'variant' => 'lila',
    'crumbs' => [[__('Inicio'), '/'], [__('Servicios'), '/servicios-medicina-estetica-rionegro/'], [tr($t, 'category_name') ?: __('Tratamiento')]],
]); ?>

<section class="section">
  <div class="container">
    <div class="section-head reveal" style="margin-bottom:40px"><h2><?= e(__('¿En qué consiste?')) ?></h2></div>
    <div class="treatment-intro">
      <?php if ($t['image']): ?>
        <div class="media reveal"><img src="<?= e(media($t['image'])) ?>" alt="<?= e(__('{tratamiento} en Rionegro', ['tratamiento' => $title])) ?>" width="683" height="1024"></div>
      <?php endif; ?>
      <div class="text reveal">
        <?= tr($t, 'intro_html') ?: '<p>' . e(tr($t, 'excerpt')) . '</p>' ?>
        <div class="btn-row mt-2">
          <a class="btn btn-whatsapp" href="<?= e(whatsapp_link($waText)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Agendar valoración')) ?></a>
          <a class="link-arrow" href="#detalles"><?= e(__('Ver detalles')) ?> <?= icon('arrow-right') ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if (trim(tr($t, 'body_html')) !== ''): ?>
<section class="section section-crema" id="detalles" style="padding-top:80px">
  <div class="container treatment-body">
    <article class="prose reveal">
      <?= tr($t, 'body_html') ?>
    </article>
    <aside class="sticky-card reveal">
      <?= icon('calendar', 'quote-icon') ?>
      <h3><?= e(__('¿Te interesa este tratamiento?')) ?></h3>
      <p><?= e(__('Agenda tu valoración con la Dra. Natalia Elejalde. Evaluamos tu caso y diseñamos un plan a tu medida.')) ?></p>
      <a class="btn btn-whatsapp" href="<?= e(whatsapp_link($waText)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Escribir por WhatsApp')) ?></a>
      <a class="btn btn-outline" href="<?= e(phone_link()) ?>"><?= icon('phone') ?> <?= e(setting('phone')) ?></a>
      <?php if ($relatedProducts): ?>
        <a class="btn btn-morado" href="#productos"><?= icon('bag') ?> <?= e(__('Comprar en línea')) ?></a>
      <?php endif; ?>
    </aside>
  </div>
</section>
<?php endif; ?>

<?php if ($relatedProducts): ?>
<section class="section" id="productos">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(__('Tienda')) ?></span>
      <h2><?= e(__('Compra en línea')) ?></h2>
      <p><?= e(__('Paquetes y productos relacionados con este tratamiento.')) ?></p>
    </div>
    <div class="product-grid cols-4">
      <?php foreach ($relatedProducts as $p): ?><?php partial('product-card', ['p' => $p]); ?><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($posts)): ?>
<section class="section section-sm">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(__('Blog')) ?></span>
      <h2><?= e(__('Lee más sobre este tratamiento')) ?></h2>
    </div>
    <div class="post-grid">
      <?php foreach ($posts as $b): ?><?php partial('post-card', ['b' => $b]); ?><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($related): ?>
<section class="section">
  <div class="container">
    <div class="section-head reveal"><h2><?= e(__('También te puede interesar')) ?></h2></div>
    <div class="treatment-grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
      <?php foreach ($related as $r): ?><?php partial('treatment-card', ['t' => $r]); ?><?php endforeach; ?>
    </div>
    <nav class="post-nav" aria-label="<?= e(__('Más tratamientos')) ?>">
      <?php if ($prev): ?><a class="prev" href="<?= e(url('/' . $prev['slug'] . '/')) ?>"><small><?= e(__('← Anterior')) ?></small><?= e(tr($prev, 'title')) ?></a><?php endif; ?>
      <?php if ($next): ?><a class="next" href="<?= e(url('/' . $next['slug'] . '/')) ?>"><small><?= e(__('Siguiente →')) ?></small><?= e(tr($next, 'title')) ?></a><?php endif; ?>
    </nav>
  </div>
</section>
<?php endif; ?>

<?php partial('contact-form', ['source' => '/' . $t['slug'] . '/']); ?>
