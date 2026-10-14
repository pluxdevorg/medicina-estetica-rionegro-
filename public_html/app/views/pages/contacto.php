<?php
$mapUrl = 'https://maps.google.com/maps?q=' . rawurlencode((string) setting('maps_query')) . '&t=m&z=17&output=embed&iwloc=near';
?>
<?php partial('page-hero', ['title' => __('Contacto'), 'image' => '2025/01/TRATAMIENTOS-REJUVENECIMIENTO-VAGINAL-Y-VULVAR-RIONEGRO-scaled.jpg']); ?>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="contact-cards">
      <div class="contact-card reveal">
        <div class="icon-circle"><?= icon('map-pin') ?></div>
        <h3><?= e(__('Visítanos')) ?></h3>
        <p><?= e(setting_l('address')) ?><br><?= e(setting('city')) ?></p>
        <?php if ($mapsLink = setting('google_maps_url')): ?>
          <p><a class="link-arrow" href="<?= e($mapsLink) ?>" target="_blank" rel="noopener"><?= e(__('Cómo llegar')) ?> <?= icon('arrow-right') ?></a></p>
        <?php endif; ?>
      </div>
      <div class="contact-card reveal">
        <div class="icon-circle"><?= icon('whatsapp') ?></div>
        <h3><?= e(__('Escríbenos')) ?></h3>
        <p><a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= e(__('WhatsApp')) ?> <?= e(setting('phone')) ?></a></p>
        <?php if ($email = setting('email')): ?><p><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p><?php endif; ?>
      </div>
      <div class="contact-card reveal">
        <div class="icon-circle"><?= icon('clock') ?></div>
        <h3><?= e(__('Horario')) ?></h3>
        <p><?= e(__('Lunes a viernes:')) ?> <?= e(setting('hours_weekdays')) ?><br><?= e(__('Sábados:')) ?> <?= e(setting('hours_saturday')) ?></p>
      </div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head reveal"><h2><?= e(__('Nuestro Consultorio')) ?></h2></div>
    <div class="map reveal">
      <iframe src="<?= e($mapUrl) ?>" title="<?= e(__('Ubicación del consultorio en Google Maps')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
  </div>
</section>

<?php partial('contact-form', ['source' => '/contacto-medicina-estetica-rionegro/']); ?>
