<?php
/**
 * Nuestra clínica: texto, fotos del consultorio y cómo llegar. Se edita en el panel → Sitio web → Nuestra clínica.
 * @var array $clinic   Clinic::data()
 * @var bool  $preview  vista previa de quien administra (la página está oculta)
 */
$GLOBALS['page_assets'] = ['styles' => ['css/clinic.css'], 'scripts' => ['js/clinic.js']];
$photos = $clinic['photos'];
$text = Clinic::text($clinic, 'text');
$mapsLink = (string) setting('google_maps_url');
?>
<?php partial('page-hero', ['title' => __('Nuestra clínica'), 'variant' => 'lila', 'crumbs' => [[__('Inicio'), '/'], [__('Nosotros'), '/nosotros-medicina-estetica-rionegro/'], [__('Nuestra clínica')]]]); ?>

<section class="section">
  <div class="container">
    <?php if ($preview): ?><p class="alert alert-inline alert-info"><?= icon('eye') ?><span>Vista previa: esta página está oculta y solo la ve quien administra.</span></p><?php endif; ?>
    <?php if ($text !== ''): ?><p class="clinic-text reveal"><?= nl2br(e($text)) ?></p><?php endif; ?>
    <?php if ($photos): ?>
      <ul class="clinic-grid" data-clinic-grid>
        <?php foreach ($photos as $i => $p): $caption = Clinic::text($p, 'caption'); ?>
          <li class="reveal">
            <a href="<?= e(media($p['path'])) ?>" data-caption="<?= e($caption) ?>">
              <img src="<?= e(media($p['path'])) ?>" alt="<?= e($caption !== '' ? $caption : __('Foto {n} de la clínica', ['n' => $i + 1])) ?>"<?= $i > 2 ? ' loading="lazy"' : '' ?>>
              <?php if ($caption !== ''): ?><span><?= e($caption) ?></span><?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php elseif ($preview): ?>
      <p class="muted" style="text-align:center">Aquí se verán las fotos que subas en el panel.</p>
    <?php endif; ?>
  </div>
</section>

<section class="section section-crema">
  <div class="container two-col">
    <div class="reveal">
      <h2><?= e(__('Visítanos')) ?></h2>
      <ul class="clinic-info">
        <li><?= icon('map-pin') ?><span><?= e(setting_l('address')) ?><br><?= e(setting('city')) ?></span></li>
        <li><?= icon('clock') ?><span><?= e(__('Lunes a viernes:')) ?> <?= e(setting('hours_weekdays')) ?><br><?= e(__('Sábados:')) ?> <?= e(setting('hours_saturday')) ?></span></li>
      </ul>
      <div class="btn-row mt-2">
        <a class="btn" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Agenda tu valoración')) ?></a>
        <?php if ($mapsLink !== ''): ?><a class="link-arrow" href="<?= e($mapsLink) ?>" target="_blank" rel="noopener"><?= e(__('Cómo llegar')) ?> <?= icon('arrow-right') ?></a><?php endif; ?>
      </div>
    </div>
    <div class="map reveal">
      <iframe src="<?= e('https://maps.google.com/maps?q=' . rawurlencode((string) setting('maps_query')) . '&t=m&z=17&output=embed&iwloc=near') ?>" title="<?= e(__('Ubicación del consultorio en Google Maps')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
  </div>
</section>

<dialog class="clinic-box" data-clinic-box aria-label="<?= e(__('Fotos de la clínica')) ?>">
  <figure><img alt=""><figcaption aria-live="polite"></figcaption></figure>
  <button class="clinic-box-close" type="button" data-close aria-label="<?= e(__('Cerrar')) ?>"><?= icon('close') ?></button>
  <button class="clinic-box-prev" type="button" data-prev aria-label="<?= e(__('Foto anterior')) ?>"><?= icon('arrow-left') ?></button>
  <button class="clinic-box-next" type="button" data-next aria-label="<?= e(__('Foto siguiente')) ?>"><?= icon('arrow-right') ?></button>
</dialog>
